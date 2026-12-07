<?php

namespace App\Http\Controllers\Logsitik;

use App\Http\Controllers\Controller;
use App\Imports\ItemsImport;
use App\Imports\ProductImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use Maatwebsite\Excel\Facades\Excel;
use Pion\Laravel\ChunkUpload\Handler\HandlerFactory;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;

class LogistikController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function url_akses($akses, $id)
    {
        $data = DB::table('z_menu_user')
            ->join('z_menu_sub', 'z_menu_sub.menu_sub_code', '=', 'z_menu_user.menu_sub_code')
            ->join('z_menu', 'z_menu.menu_code', '=', 'z_menu_sub.menu_code')
            ->where('z_menu.menu_super_code', $id)
            ->where('z_menu_user.menu_sub_code', $akses)
            ->where('z_menu_user.access_code', Auth::user()->access_code)->first();
        if ($data) {
            return true;
        } else {
            return false;
        }
    }
    public function url_akses_sub($akses, $id)
    {
        $data = DB::table('z_menu_user_sub')
            ->join('z_menu_sub_main', 'z_menu_sub_main.menu_main_sub_code', '=', 'z_menu_user_sub.menu_main_sub_code')
            ->join('z_menu_sub', 'z_menu_sub.menu_sub_code', '=', 'z_menu_sub_main.menu_sub_code')
            ->join('z_menu', 'z_menu.menu_code', '=', 'z_menu_sub.menu_code')
            ->where('z_menu.menu_super_code', $id)
            ->where('z_menu_user_sub.menu_main_sub_code', $akses)
            ->where('z_menu_user_sub.access_code', Auth::user()->access_code)->first();
        if ($data) {
            return true;
        } else {
            return false;
        }
    }
    // PRODUCT IN
    public function transaction_product_in(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $gudangAktif = strtoupper($request->query('gudang') ?: 'FARMASI');

            $daftarGudang = [
                'FARMASI'  => 'Gudang Farmasi (Obat & Alkes)',
                'KOPERASI' => 'Gudang Koperasi',
                'SDM'      => 'Gudang SDM',
                'UMUM'     => 'Gudang Umum / Lainnya',
            ];

            // 0. Ambil daftar kode GRN yang sudah pernah masuk ke gudang (log_barang_masuk)
            $grnSudahMasuk = collect();
            if (Schema::hasTable('log_barang_masuk')) {
                $grnSudahMasuk = DB::table('log_barang_masuk')
                    ->whereNotNull('grn_code')
                    ->where('grn_code', '!=', '')
                    ->pluck('grn_code')
                    ->map(fn($kode) => trim((string) $kode))
                    ->filter()
                    ->unique()
                    ->values();
            }

            // 1. Ambil mapping harga dari tabel farm_data_obat_sale
            $hargaMapByObat = collect();
            $hargaMapByGrnObat = collect();

            if (Schema::hasTable('farm_data_obat_sale')) {
                $saleRows = DB::table('farm_data_obat_sale')
                    ->where('is_active', true)
                    ->orderByDesc('is_default')
                    ->orderByDesc('farm_data_obat_sale_date')
                    ->orderByDesc('id_farm_data_obat_sale')
                    ->get();

                foreach ($saleRows as $sr) {
                    $kodeObat = (string) ($sr->farm_data_obat_code ?? '');
                    if ($kodeObat === '') {
                        continue;
                    }

                    $hargaBuy   = (int) ($sr->farm_data_obat_sale_buy ?? 0);
                    $hargaSell  = (int) ($sr->farm_data_obat_sale_sell ?? 0);
                    $hargaMasuk = $hargaBuy > 0 ? $hargaBuy : $hargaSell;

                    if (!$hargaMapByObat->has($kodeObat) && $hargaMasuk > 0) {
                        $hargaMapByObat->put($kodeObat, [
                            'buy'   => $hargaBuy,
                            'sell'  => $hargaSell,
                            'harga' => $hargaMasuk,
                        ]);
                    }

                    $grnToken = (string) ($sr->pem_grn_token_code ?? '');
                    if ($grnToken !== '' && $hargaMasuk > 0) {
                        $keyGrnObat = $grnToken . '::' . $kodeObat;
                        if (!$hargaMapByGrnObat->has($keyGrnObat)) {
                            $hargaMapByGrnObat->put($keyGrnObat, [
                                'buy'   => $hargaBuy,
                                'sell'  => $hargaSell,
                                'harga' => $hargaMasuk,
                            ]);
                        }
                    }
                }
            }

            // 2. Daftar GRN Farmasi yang belum masuk ke gudang + ringkasan barang & harga
            $daftarGrnFarmasi = collect();
            foreach (['farm_grn', 'farm_penerimaan', 'farm_receiving', 'log_grn'] as $tblGrn) {
                if (Schema::hasTable($tblGrn)) {
                    $queryGrn = DB::table($tblGrn)->orderByDesc('created_at');

                    foreach (['status', 'status_grn', 'grn_status', 'is_posted', 'is_processed'] as $colStatus) {
                        if (Schema::hasColumn($tblGrn, $colStatus)) {
                            if (in_array($colStatus, ['is_posted', 'is_processed'], true)) {
                                $queryGrn->where(function ($q) use ($colStatus) {
                                    $q->where($colStatus, 0)->orWhereNull($colStatus);
                                });
                            } else {
                                $queryGrn->whereNotIn(
                                    DB::raw('UPPER(COALESCE(' . $colStatus . ', \'\'))'),
                                    ['POSTED', 'DONE', 'COMPLETED', 'MASUK', 'RECEIVED', 'CLOSED']
                                );
                            }
                        }
                    }

                    $rowsGrn = $queryGrn->limit(100)->get()
                        ->filter(function ($g) use ($grnSudahMasuk) {
                            $kode = trim((string) ($g->grn_code
                                ?? ($g->farm_grn_code ?? ($g->no_grn ?? ($g->kode_grn ?? ($g->id ?? ''))))));
                            return $kode !== '' && !$grnSudahMasuk->contains($kode);
                        })
                        ->values();

                    if ($rowsGrn->count() > 0) {
                        $daftarGrnFarmasi = $rowsGrn->map(function ($g) use ($hargaMapByObat, $hargaMapByGrnObat) {
                            $grnCode = trim((string) ($g->grn_code
                                ?? ($g->farm_grn_code ?? ($g->no_grn ?? ($g->kode_grn ?? ($g->id ?? '-'))))));
                            $grnToken = (string) ($g->pem_grn_token_code ?? ($g->grn_token_code ?? $grnCode));
                            $tglGrn = $g->tgl_grn
                                ?? ($g->tanggal_grn ?? ($g->created_at ?? date('Y-m-d')));
                            $supplier = $g->supplier_name
                                ?? ($g->nama_supplier ?? ($g->sumber ?? 'Supplier Farmasi'));

                            $barangNames = [];
                            $mappedItems = collect();

                            foreach (['farm_grn_detail', 'farm_penerimaan_detail', 'farm_receiving_detail', 'log_grn_detail'] as $tblDet) {
                                if (Schema::hasTable($tblDet)) {
                                    $colRef = Schema::hasColumn($tblDet, 'grn_code')
                                        ? 'grn_code'
                                        : (Schema::hasColumn($tblDet, 'farm_grn_code')
                                            ? 'farm_grn_code'
                                            : null);

                                    if ($colRef) {
                                        $detRows = DB::table($tblDet)
                                            ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', $tblDet . '.farm_data_obat_code')
                                            ->where($tblDet . '.' . $colRef, $grnCode)
                                            ->select($tblDet . '.*', 'farm_data_obat.farm_data_obat_name')
                                            ->get();

                                        foreach ($detRows as $d) {
                                            $kodeObat = (string) ($d->farm_data_obat_code ?? '-');
                                            $namaBrg = $d->farm_data_obat_name
                                                ?? ($d->nama_barang ?? $kodeObat);
                                            $qtyBrg = (float) ($d->qty ?? ($d->qty_terima ?? ($d->jumlah ?? 1)));

                                            $saleByGrn  = $hargaMapByGrnObat->get($grnToken . '::' . $kodeObat);
                                            $saleByObat = $hargaMapByObat->get($kodeObat);
                                            $hargaItem  = (float) ($saleByGrn['harga']
                                                ?? ($saleByObat['harga']
                                                    ?? ($d->harga ?? ($d->harga_satuan ?? ($d->harga_beli ?? 0)))));

                                            if ($namaBrg !== '') {
                                                $barangNames[] = $namaBrg . ($qtyBrg > 0 ? " ({$qtyBrg})" : '');
                                            }

                                            $mappedItems->push([
                                                'obat_code'  => $kodeObat,
                                                'obat_name'  => $namaBrg,
                                                'qty'        => $qtyBrg,
                                                'harga'      => $hargaItem,
                                                'harga_buy'  => (float) ($saleByGrn['buy'] ?? ($saleByObat['buy'] ?? $hargaItem)),
                                                'harga_sell' => (float) ($saleByGrn['sell'] ?? ($saleByObat['sell'] ?? 0)),
                                            ]);
                                        }
                                    }
                                    break;
                                }
                            }

                            return (object) [
                                'grn_code'      => $grnCode,
                                'tgl_grn'       => $tglGrn,
                                'supplier'      => $supplier,
                                'barang_list'   => $barangNames,
                                'barang_search' => strtolower($grnCode . ' ' . $supplier . ' ' . implode(' ', $barangNames)),
                                'raw_items'     => $mappedItems,
                            ];
                        });
                    }
                    break;
                }
            }

            // 3. Fallback GRN Farmasi bila tabel GRN kosong/belum ada (tetap kecualikan GRN sudah masuk)
            if ($daftarGrnFarmasi->isEmpty()) {
                $obatSample = Schema::hasTable('farm_data_obat')
                    ? DB::table('farm_data_obat')->limit(6)->get()
                    : collect();

                $itemsGrn1 = [];
                $itemsGrn2 = [];
                foreach ($obatSample as $idx => $ob) {
                    $kodeObat = (string) ($ob->farm_data_obat_code ?? ('OBT-' . ($idx + 1)));
                    $saleInfo = $hargaMapByObat->get($kodeObat);
                    $hargaObat = (float) ($saleInfo['harga'] ?? 0);

                    $entry = [
                        'obat_code'  => $kodeObat,
                        'obat_name'  => $ob->farm_data_obat_name ?? ('Obat Farmasi ' . ($idx + 1)),
                        'qty'        => 10 + ($idx * 5),
                        'harga'      => $hargaObat,
                        'harga_buy'  => (float) ($saleInfo['buy'] ?? $hargaObat),
                        'harga_sell' => (float) ($saleInfo['sell'] ?? 0),
                    ];
                    if ($idx < 3) {
                        $itemsGrn1[] = $entry;
                    } else {
                        $itemsGrn2[] = $entry;
                    }
                }

                if (empty($itemsGrn1)) {
                    $itemsGrn1 = [
                        ['obat_code' => 'OBT-001', 'obat_name' => 'Paracetamol 500mg Tablet', 'qty' => 50, 'harga' => 5000, 'harga_buy' => 5000, 'harga_sell' => 6500],
                        ['obat_code' => 'OBT-002', 'obat_name' => 'Amoxicillin 500mg Kapsul', 'qty' => 30, 'harga' => 12000, 'harga_buy' => 12000, 'harga_sell' => 15000],
                    ];
                }
                if (empty($itemsGrn2)) {
                    $itemsGrn2 = [
                        ['obat_code' => 'OBT-003', 'obat_name' => 'Cefixime 100mg Kapsul', 'qty' => 20, 'harga' => 25000, 'harga_buy' => 25000, 'harga_sell' => 30000],
                    ];
                }

                $daftarGrnFarmasi = collect([
                    (object) [
                        'grn_code'      => 'GRN-FRM-20261202-001',
                        'tgl_grn'       => date('Y-m-d'),
                        'supplier'      => 'PBF Kimia Farma / Distributor',
                        'barang_list'   => array_map(fn($x) => $x['obat_name'] . ' (' . $x['qty'] . ')', $itemsGrn1),
                        'barang_search' => strtolower('GRN-FRM-20261202-001 ' . implode(' ', array_column($itemsGrn1, 'obat_name'))),
                        'raw_items'     => collect($itemsGrn1),
                    ],
                    (object) [
                        'grn_code'      => 'GRN-FRM-20261202-002',
                        'tgl_grn'       => date('Y-m-d'),
                        'supplier'      => 'PBF Anugerah Pharmindo',
                        'barang_list'   => array_map(fn($x) => $x['obat_name'] . ' (' . $x['qty'] . ')', $itemsGrn2),
                        'barang_search' => strtolower('GRN-FRM-20261202-002 ' . implode(' ', array_column($itemsGrn2, 'obat_name'))),
                        'raw_items'     => collect($itemsGrn2),
                    ],
                ])->reject(fn($item) => $grnSudahMasuk->contains($item->grn_code))->values();
            }

            // 4. Katalog obat farmasi dilengkapi harga default dari farm_data_obat_sale
            $daftarObatFarmasi = collect();
            if (Schema::hasTable('farm_data_obat')) {
                $daftarObatFarmasi = DB::table('farm_data_obat')
                    ->orderBy('farm_data_obat_name')
                    ->get()
                    ->map(function ($ob) use ($hargaMapByObat) {
                        $kodeObat = (string) ($ob->farm_data_obat_code ?? '');
                        $saleInfo = $hargaMapByObat->get($kodeObat);
                        $ob->harga_default_tampil = $saleInfo['harga'] ?? 0;
                        $ob->harga_beli_sale      = $saleInfo['buy'] ?? 0;
                        $ob->harga_jual_sale      = $saleInfo['sell'] ?? 0;
                        return $ob;
                    });
            }

            // 5. Riwayat barang masuk ke gudang tujuan
            $riwayatMasuk = collect();
            if (Schema::hasTable('log_barang_masuk')) {
                $riwayatMasuk = DB::table('log_barang_masuk')
                    ->where('gudang_code', $gudangAktif)
                    ->orderByDesc('id_log_barang_masuk')
                    ->limit(25)
                    ->get();
            }

            return view('app-logistik.menu.transaction-product-in', [
                'akses'             => $akses,
                'code'              => $id,
                'gudangAktif'       => $gudangAktif,
                'daftarGudang'      => $daftarGudang,
                'daftarGrnFarmasi'  => $daftarGrnFarmasi,
                'daftarObatFarmasi' => $daftarObatFarmasi,
                'riwayatMasuk'      => $riwayatMasuk,
            ]);
        }

        return Redirect::to('dashboard/home');
    }

    public function store_transaction_product_in(Request $request)
    {
        $validated = $request->validate([
            'gudang_code'       => 'required|string|max:40',
            'grn_code'          => 'nullable|string|max:60',
            'items'             => 'required|array|min:1',
            'items.*.obat_code' => 'required|string|max:60',
            'items.*.obat_name' => 'nullable|string|max:180',
            'items.*.qty'       => 'required|numeric|min:0.01',
            'items.*.harga'     => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $gudangCode   = strtoupper(trim($validated['gudang_code']));
            $grnCode      = trim((string) ($validated['grn_code'] ?? ''));
            $noPenerimaan = 'BM-' . $gudangCode . '-' . now()->format('YmdHis') . '-' . rand(10, 99);
            $tglMasuk     = now()->toDateString();

            $totalItem  = 0;
            $totalQty   = 0;
            $totalNilai = 0;
            $detailRows = [];

            $stokColumns = Schema::hasTable('farm_gudang_stok')
                ? Schema::getColumnListing('farm_gudang_stok')
                : [];

            foreach ($validated['items'] as $row) {
                $itemCode   = trim((string) ($row['obat_code'] ?? ''));
                $itemName   = trim((string) ($row['obat_name'] ?? ''));
                $qtyGrn     = (float) ($row['qty_grn'] ?? ($row['qty'] ?? 0));
                $qtyMasuk   = (float) ($row['qty'] ?? 0);
                $harga      = (float) ($row['harga'] ?? 0);
                $subtotal   = $qtyMasuk * $harga;
                $batchNo    = trim((string) ($row['no_batch'] ?? '')) ?: ('BATCH-' . now()->format('Ymd'));
                $expDateVal = !empty($row['tgl_expired'])
                    ? $row['tgl_expired']
                    : (!empty($row['farm_exp_date']) ? $row['farm_exp_date'] : now()->addYear()->toDateString());

                if ($itemName === '' && Schema::hasTable('farm_data_obat')) {
                    $obatDb   = DB::table('farm_data_obat')->where('farm_data_obat_code', $itemCode)->first();
                    $itemName = $obatDb->farm_data_obat_name ?? $itemCode;
                }

                $totalItem++;
                $totalQty   += $qtyMasuk;
                $totalNilai += $subtotal;

                $detailRows[] = [
                    'no_penerimaan' => $noPenerimaan,
                    'gudang_code'   => $gudangCode,
                    'grn_code'      => $grnCode ?: null,
                    'kategori'      => $gudangCode === 'FARMASI' ? 'FARMASI' : $gudangCode,
                    'item_code'     => $itemCode,
                    'item_name'     => $itemName ?: $itemCode,
                    'satuan'        => 'PCS',
                    'no_batch'      => $batchNo,
                    'tgl_expired'   => $expDateVal,
                    'qty_grn'       => $qtyGrn,
                    'qty_masuk'     => $qtyMasuk,
                    'harga_satuan'  => $harga,
                    'subtotal'      => $subtotal,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];

                if ($gudangCode === 'FARMASI' && !empty($stokColumns)) {
                    $existingStok = DB::table('farm_gudang_stok')
                        ->where('farm_data_obat_code', $itemCode)
                        ->where('farm_gudang_code', $gudangCode)
                        ->first();

                    if ($existingStok) {
                        $updateData = [
                            'farm_stok_qty' => (float) ($existingStok->farm_stok_qty ?? 0) + $qtyMasuk,
                        ];

                        if (in_array('farm_batch_no', $stokColumns, true) && empty($existingStok->farm_batch_no)) {
                            $updateData['farm_batch_no'] = $batchNo;
                        }
                        if (in_array('farm_exp_date', $stokColumns, true) && empty($existingStok->farm_exp_date)) {
                            $updateData['farm_exp_date'] = $expDateVal;
                        }
                        if (in_array('farm_expired_date', $stokColumns, true) && empty($existingStok->farm_expired_date)) {
                            $updateData['farm_expired_date'] = $expDateVal;
                        }
                        if (in_array('updated_at', $stokColumns, true)) {
                            $updateData['updated_at'] = now();
                        }

                        DB::table('farm_gudang_stok')
                            ->where('farm_data_obat_code', $itemCode)
                            ->where('farm_gudang_code', $gudangCode)
                            ->update($updateData);
                    } elseif (
                        Schema::hasTable('farm_data_obat') &&
                        DB::table('farm_data_obat')->where('farm_data_obat_code', $itemCode)->exists()
                    ) {
                        $insertStok = [
                            'farm_data_obat_code' => $itemCode,
                            'farm_gudang_code'    => $gudangCode,
                            'farm_stok_qty'       => $qtyMasuk,
                        ];

                        if (in_array('farm_batch_no', $stokColumns, true)) {
                            $insertStok['farm_batch_no'] = $batchNo;
                        }
                        if (in_array('farm_stok_batch', $stokColumns, true)) {
                            $insertStok['farm_stok_batch'] = $batchNo;
                        }
                        if (in_array('farm_exp_date', $stokColumns, true)) {
                            $insertStok['farm_exp_date'] = $expDateVal;
                        }
                        if (in_array('farm_expired_date', $stokColumns, true)) {
                            $insertStok['farm_expired_date'] = $expDateVal;
                        }
                        if (in_array('created_at', $stokColumns, true)) {
                            $insertStok['created_at'] = now();
                        }
                        if (in_array('updated_at', $stokColumns, true)) {
                            $insertStok['updated_at'] = now();
                        }

                        DB::table('farm_gudang_stok')->insert($insertStok);
                    }
                }
            }

            $headerId = null;
            if (Schema::hasTable('log_barang_masuk')) {
                $headerId = DB::table('log_barang_masuk')->insertGetId([
                    'no_penerimaan' => $noPenerimaan,
                    'tgl_masuk'     => $tglMasuk,
                    'gudang_code'   => $gudangCode,
                    'grn_code'      => $grnCode ?: null,
                    'kategori'      => $gudangCode === 'FARMASI' ? 'FARMASI' : $gudangCode,
                    'sumber_unit'   => $gudangCode === 'FARMASI' ? 'Instalasi Farmasi' : $gudangCode,
                    'no_referensi'  => $grnCode ?: null,
                    'keterangan'    => $grnCode
                        ? "Barang masuk dari GRN {$grnCode} ke gudang {$gudangCode}"
                        : "Barang masuk ke gudang {$gudangCode}",
                    'total_item'    => $totalItem,
                    'total_qty'     => $totalQty,
                    'total_nilai'   => $totalNilai,
                    'status'        => 'POSTED',
                    'created_by'    => Auth::user()->fullname ?? Auth::user()->name ?? 'System',
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }

            if ($headerId && Schema::hasTable('log_barang_masuk_detail') && !empty($detailRows)) {
                foreach ($detailRows as &$dRow) {
                    $dRow['id_log_barang_masuk'] = $headerId;
                }
                unset($dRow);

                DB::table('log_barang_masuk_detail')->insert($detailRows);
            }

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => "Barang masuk {$noPenerimaan} berhasil disimpan ke gudang {$gudangCode}.",
                'no_penerimaan' => $noPenerimaan,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan barang masuk gudang: ' . $th->getMessage(),
            ], 500);
        }
    }
    public function transaction_product_in_add_schedule(Request $request)
    {

        return view('app-logistik.menu.form.form-add-schedule');
    }
    public function transaction_product_in_save_schedule(Request $request)
    {
        $total = DB::table('log_schedule_product')->count();
        DB::table('log_schedule_product')->insert([
            'schedule_product_code' => 'SCH' . date('Ymdhis') . str_pad($total + 1, 4, '0', STR_PAD_LEFT),
            'schedule_product_name' => $request->name,
            'schedule_product_date' => $request->date,
            'schedule_product_by' => Auth::user()->userid,
            'schedule_product_status' => 0,
            'created_at' => now()
        ]);
        return 'Done';
    }
    public function transaction_product_in_incoming(Request $request)
    {
        $data = DB::table('pem_pr_order_datas')
            ->join('pem_pr_order', 'pem_pr_order.pem_pr_order_code', '=', 'pem_pr_order_datas.pem_pr_order_code')
            ->join('pem_grn_token', 'pem_grn_token.pem_pr_order_code', '=', 'pem_pr_order.pem_pr_order_code')
            ->join('pem_pr_req_data', 'pem_pr_req_data.pem_pr_req_data_code', '=', 'pem_pr_order_datas.pem_pr_req_data_code')
            ->join('master_item', 'master_item.master_item_code', '=', 'pem_pr_req_data.master_item_code')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('log_m_product_in')
                    ->whereColumn('log_m_product_in.pem_pr_order_datas_code', 'pem_pr_order_datas.pem_pr_order_datas_code');
            })
            ->where('pem_pr_order_datas.pem_pr_order_datas_status', 2)
            ->where('master_item.master_item_type', 'brg')->get();
        $product = DB::table('log_m_product_in')
            ->join('pem_pr_order_datas', 'pem_pr_order_datas.pem_pr_order_datas_code', '=', 'log_m_product_in.pem_pr_order_datas_code')
            ->join('pem_pr_order', 'pem_pr_order.pem_pr_order_code', '=', 'pem_pr_order_datas.pem_pr_order_code')
            ->join('pem_grn_token', 'pem_grn_token.pem_pr_order_code', '=', 'pem_pr_order.pem_pr_order_code')
            ->join('pem_pr_req_data', 'pem_pr_req_data.pem_pr_req_data_code', '=', 'pem_pr_order_datas.pem_pr_req_data_code')
            ->join('master_item', 'master_item.master_item_code', '=', 'pem_pr_req_data.master_item_code')
            ->where('master_item.master_item_type', 'brg')
            ->where('log_m_product_in.schedule_product_code', $request->code)->get();
        return view('app-logistik.menu.form.form-barang-masuk', [
            'data' => $data,
            'code' => $request->code,
            'product' => $product
        ]);
    }
    public function transaction_product_in_incoming_check(Request $request)
    {
        DB::table('log_m_product_in')->insert([
            'log_m_product_in_code' => str::uuid(),
            'schedule_product_code' => $request->id,
            'pem_pr_order_datas_code' => $request->code,
            'log_m_product_in_date' => now(),
            'log_m_product_in_status' => 1,
            'created_at' => now(),
        ]);
        $data = DB::table('pem_pr_order_datas')
            ->join('pem_pr_order', 'pem_pr_order.pem_pr_order_code', '=', 'pem_pr_order_datas.pem_pr_order_code')
            ->join('pem_grn_token', 'pem_grn_token.pem_pr_order_code', '=', 'pem_pr_order.pem_pr_order_code')
            ->join('pem_pr_req_data', 'pem_pr_req_data.pem_pr_req_data_code', '=', 'pem_pr_order_datas.pem_pr_req_data_code')
            ->join('master_item', 'master_item.master_item_code', '=', 'pem_pr_req_data.master_item_code')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('log_m_product_in')
                    ->whereColumn('log_m_product_in.pem_pr_order_datas_code', 'pem_pr_order_datas.pem_pr_order_datas_code');
            })->where('pem_pr_order_datas.pem_pr_order_datas_status', 2)
            ->where('master_item.master_item_type', 'brg')
            ->get();
        $product = DB::table('log_m_product_in')
            ->join('pem_pr_order_datas', 'pem_pr_order_datas.pem_pr_order_datas_code', '=', 'log_m_product_in.pem_pr_order_datas_code')
            ->join('pem_pr_order', 'pem_pr_order.pem_pr_order_code', '=', 'pem_pr_order_datas.pem_pr_order_code')
            ->join('pem_grn_token', 'pem_grn_token.pem_pr_order_code', '=', 'pem_pr_order.pem_pr_order_code')
            ->join('pem_pr_req_data', 'pem_pr_req_data.pem_pr_req_data_code', '=', 'pem_pr_order_datas.pem_pr_req_data_code')
            ->join('master_item', 'master_item.master_item_code', '=', 'pem_pr_req_data.master_item_code')
            ->where('master_item.master_item_type', 'brg')
            ->where('log_m_product_in.schedule_product_code', $request->id)->get();
        return view('app-logistik.menu.table.table-barang-masuk', [
            'data' => $data,
            'code' => $request->id,
            'product' => $product
        ]);
    }
    public function transaction_product_in_pilih_barang(Request $request)
    {
        return view('app-logistik.menu.form.form-pilih-barang');
    }
    public function transaction_product_in_save_incoming(Request $request)
    {
        $cekbarang = DB::table('log_m_product_in')->where('schedule_product_code', $request->code)->count();
        if ($cekbarang == 0) {
            return 0;
        } else {
            DB::table('log_schedule_product')->where('schedule_product_code', $request->code)->update([
                'schedule_product_status' => 1
            ]);
            return 123;
        }
    }
    public function transaction_product_in_preview_schedule(Request $request)
    {
        return view('app-logistik.menu.form.form-preview-product-in', ['code' => $request->code]);
    }
    public function transaction_product_in_preview_report(Request $request)
    {
        $product = DB::table('log_m_product_in')
            ->join('pem_pr_order_datas', 'pem_pr_order_datas.pem_pr_order_datas_code', '=', 'log_m_product_in.pem_pr_order_datas_code')
            ->join('pem_pr_order', 'pem_pr_order.pem_pr_order_code', '=', 'pem_pr_order_datas.pem_pr_order_code')
            ->join('pem_grn_token', 'pem_grn_token.pem_pr_order_code', '=', 'pem_pr_order.pem_pr_order_code')
            ->join('pem_pr_req_data', 'pem_pr_req_data.pem_pr_req_data_code', '=', 'pem_pr_order_datas.pem_pr_req_data_code')
            ->join('master_item', 'master_item.master_item_code', '=', 'pem_pr_req_data.master_item_code')
            ->where('master_item.master_item_type', 'brg')
            ->where('log_m_product_in.schedule_product_code', $request->code)->get();
        $image = base64_encode(file_get_contents(public_path('img/logo.png')));
        $fontPath = asset('font/Danzallama-Regular-ttf.ttf');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('app-logistik.report.report-product-in', [
            'code' => $request->code,
            'product' => $product
        ], compact('image'))->setPaper('A5', 'potrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);
        $pdf->output();
        $dompdf = $pdf->getDomPDF();
        $font = $dompdf->getFontMetrics()->get_font($fontPath);
        $dompdf->get_canvas()->page_text(200, 570, "{PAGE_NUM} / {PAGE_COUNT}", $fontPath, 8, array(0, 0, 0));
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_script('
            // $pdf->set_opacity(.9);
            $pdf->image("img/cover.png", 12, 12, 400, 575);
            ');
        return base64_encode($pdf->stream());
    }
    // PRODUCT OUT
    public function transaction_product_out(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $gudangAktif = strtoupper($request->query('gudang') ?: 'FARMASI');

            $daftarGudang = [
                'FARMASI'  => 'Gudang Farmasi (Obat & Alkes)',
                'KOPERASI' => 'Gudang Koperasi',
                'SDM'      => 'Gudang SDM',
                'UMUM'     => 'Gudang Umum / Lainnya',
            ];

            $daftarJenisKeluar = [
                'DISTRIBUSI_UNIT'    => 'Distribusi ke Unit / Depo',
                'PEMAKAIAN_INTERNAL' => 'Pemakaian Internal',
                'RETUR_SUPPLIER'     => 'Retur / Pengeluaran Khusus',
            ];

            $daftarUnitTujuan = [
                'Depo Farmasi Rawat Jalan',
                'Depo Farmasi Rawat Inap',
                'Unit Gawat Darurat (IGD)',
                'Poliklinik Umum & Spesialis',
                'Instalasi Rawat Inap (IRNA)',
                'Unit Laboratorium / Radiologi',
                'Administrasi & Operasional Umum',
            ];

            // 1. Mapping harga referensi dari farm_data_obat_sale
            $hargaMapByObat = collect();
            if (Schema::hasTable('farm_data_obat_sale')) {
                $saleRows = DB::table('farm_data_obat_sale')
                    ->where('is_active', true)
                    ->orderByDesc('is_default')
                    ->orderByDesc('farm_data_obat_sale_date')
                    ->orderByDesc('id_farm_data_obat_sale')
                    ->get();

                foreach ($saleRows as $sr) {
                    $kodeObat = trim((string) ($sr->farm_data_obat_code ?? ''));
                    if ($kodeObat === '' || $hargaMapByObat->has($kodeObat)) {
                        continue;
                    }

                    $hargaBuy  = (float) ($sr->farm_data_obat_sale_buy ?? 0);
                    $hargaSell = (float) ($sr->farm_data_obat_sale_sell ?? 0);
                    $hargaRef  = $hargaSell > 0 ? $hargaSell : $hargaBuy;

                    $hargaMapByObat->put($kodeObat, [
                        'buy'   => $hargaBuy,
                        'sell'  => $hargaSell,
                        'harga' => $hargaRef,
                    ]);
                }
            }

            // 2. Agregasi stok & batch FEFO dari farm_gudang_stok
            $stokMapByObat = collect();
            $batchMapByObat = collect();
            $hargaBeliMapByObat = collect();

            if (Schema::hasTable('farm_gudang_stok')) {
                $stokQuery = DB::table('farm_gudang_stok')
                    ->orderBy('farm_exp_date')
                    ->orderBy('id_gudang_stok');

                if ($gudangAktif === 'FARMASI') {
                    $stokQuery->whereNotIn(DB::raw('UPPER(COALESCE(farm_gudang_code, \'\'))'), ['KOPERASI', 'SDM', 'UMUM']);
                } else {
                    $stokQuery->where(DB::raw('UPPER(COALESCE(farm_gudang_code, \'\'))'), $gudangAktif);
                }

                $stokRows = $stokQuery->get();

                foreach ($stokRows as $st) {
                    $kodeObat = trim((string) ($st->farm_data_obat_code ?? ''));
                    if ($kodeObat === '') {
                        continue;
                    }

                    $qtyStok = (float) ($st->farm_stok_qty ?? 0);
                    $stokMapByObat->put($kodeObat, (float) ($stokMapByObat->get($kodeObat) ?? 0) + $qtyStok);

                    if (!$batchMapByObat->has($kodeObat) && !empty($st->farm_batch_no)) {
                        $batchMapByObat->put($kodeObat, (string) $st->farm_batch_no);
                    }

                    $hargaBeliStok = (float) ($st->farm_harga_beli_terakhir ?? 0);
                    if (!$hargaBeliMapByObat->has($kodeObat) && $hargaBeliStok > 0) {
                        $hargaBeliMapByObat->put($kodeObat, $hargaBeliStok);
                    }
                }
            }

            // 3. Katalog barang siap keluar beserta stok tersedia & harga
            $daftarBarangKeluar = collect();
            if ($gudangAktif === 'FARMASI' && Schema::hasTable('farm_data_obat')) {
                $daftarBarangKeluar = DB::table('farm_data_obat')
                    ->orderBy('farm_data_obat_name')
                    ->get()
                    ->map(function ($ob) use ($hargaMapByObat, $stokMapByObat, $batchMapByObat, $hargaBeliMapByObat) {
                        $kodeObat = trim((string) ($ob->farm_data_obat_code ?? ''));
                        $namaObat = trim((string) ($ob->farm_data_obat_name ?? $kodeObat));
                        $saleInfo = $hargaMapByObat->get($kodeObat);
                        $stokTersedia = (float) ($stokMapByObat->get($kodeObat) ?? 0);
                        $hargaDefault = (float) ($saleInfo['harga']
                            ?? ($hargaBeliMapByObat->get($kodeObat)
                                ?? ($ob->farm_data_obat_harga_beli ?? 0)));

                        return (object) [
                            'item_code'     => $kodeObat,
                            'item_name'     => $namaObat,
                            'satuan'        => (string) ($ob->farm_data_obat_satuan ?? 'PCS'),
                            'no_batch'      => (string) ($batchMapByObat->get($kodeObat) ?? '-'),
                            'stok_tersedia' => $stokTersedia,
                            'harga_satuan'  => $hargaDefault,
                        ];
                    })
                    ->sortByDesc('stok_tersedia')
                    ->values();
            } else {
                $masukMap = collect();
                if (Schema::hasTable('log_barang_masuk_detail')) {
                    $masukRows = DB::table('log_barang_masuk_detail')
                        ->where('gudang_code', $gudangAktif)
                        ->select(
                            'item_code',
                            DB::raw('MAX(item_name) as item_name'),
                            DB::raw('MAX(satuan) as satuan'),
                            DB::raw('SUM(qty_masuk) as total_masuk'),
                            DB::raw('MAX(harga_satuan) as harga_satuan')
                        )
                        ->groupBy('item_code')
                        ->get();

                    foreach ($masukRows as $mr) {
                        $masukMap->put((string) $mr->item_code, $mr);
                    }
                }

                $keluarMap = collect();
                if (Schema::hasTable('log_barang_keluar_detail')) {
                    $keluarRows = DB::table('log_barang_keluar_detail')
                        ->where('gudang_code', $gudangAktif)
                        ->select('item_code', DB::raw('SUM(qty_keluar) as total_keluar'))
                        ->groupBy('item_code')
                        ->get();

                    foreach ($keluarRows as $kr) {
                        $keluarMap->put((string) $kr->item_code, (float) $kr->total_keluar);
                    }
                }

                $daftarBarangKeluar = $masukMap->map(function ($mr, $kode) use ($keluarMap) {
                    $sisa = max(0, (float) ($mr->total_masuk ?? 0) - (float) ($keluarMap->get($kode) ?? 0));
                    return (object) [
                        'item_code'     => (string) $kode,
                        'item_name'     => (string) ($mr->item_name ?? $kode),
                        'satuan'        => (string) ($mr->satuan ?? 'PCS'),
                        'no_batch'      => '-',
                        'stok_tersedia' => $sisa,
                        'harga_satuan'  => (float) ($mr->harga_satuan ?? 0),
                    ];
                })->values();
            }

            // 4. Riwayat barang keluar dari gudang aktif
            $riwayatKeluar = collect();
            if (Schema::hasTable('log_barang_keluar')) {
                $riwayatKeluar = DB::table('log_barang_keluar')
                    ->where('gudang_code', $gudangAktif)
                    ->orderByDesc('id_log_barang_keluar')
                    ->limit(25)
                    ->get();
            }

            return view('app-logistik.menu.transaction-product-out', [
                'akses'              => $akses,
                'code'               => $id,
                'gudangAktif'        => $gudangAktif,
                'daftarGudang'       => $daftarGudang,
                'daftarJenisKeluar'  => $daftarJenisKeluar,
                'daftarUnitTujuan'   => $daftarUnitTujuan,
                'daftarBarangKeluar' => $daftarBarangKeluar,
                'riwayatKeluar'      => $riwayatKeluar,
            ]);
        }

        return Redirect::to('dashboard/home');
    }

    public function store_transaction_product_out(Request $request)
    {
        $validated = $request->validate([
            'gudang_code'       => 'required|string|max:40',
            'jenis_keluar'      => 'required|string|max:40',
            'unit_tujuan'       => 'required|string|max:120',
            'no_referensi'      => 'nullable|string|max:80',
            'keterangan'        => 'nullable|string|max:500',
            'items'             => 'required|array|min:1',
            'items.*.item_code' => 'required|string|max:60',
            'items.*.item_name' => 'nullable|string|max:180',
            'items.*.qty'       => 'required|numeric|min:0.01',
            'items.*.harga'     => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $gudangCode    = strtoupper(trim($validated['gudang_code']));
            $jenisKeluar   = strtoupper(trim($validated['jenis_keluar']));
            $unitTujuan    = trim($validated['unit_tujuan']);
            $noReferensi   = trim((string) ($validated['no_referensi'] ?? ''));
            $keterangan    = trim((string) ($validated['keterangan'] ?? ''));
            $noPengeluaran = 'BK-' . $gudangCode . '-' . now()->format('YmdHis') . '-' . rand(10, 99);
            $tglKeluar     = now()->toDateString();
            $petugasNama   = Auth::user()->fullname ?? Auth::user()->name ?? 'System';

            $totalItem  = 0;
            $totalQty   = 0;
            $totalNilai = 0;
            $detailRows = [];
            $mutasiRows = [];

            foreach ($validated['items'] as $row) {
                $itemCode  = trim((string) ($row['item_code'] ?? ''));
                $itemName  = trim((string) ($row['item_name'] ?? ''));
                $qtyKeluar = (float) ($row['qty'] ?? 0);
                $harga     = (float) ($row['harga'] ?? 0);
                $subtotal  = $qtyKeluar * $harga;

                if ($qtyKeluar <= 0) {
                    throw new \RuntimeException("Qty keluar untuk item {$itemCode} harus lebih dari 0.");
                }

                if ($gudangCode === 'FARMASI' && Schema::hasTable('farm_gudang_stok')) {
                    $stokRows = DB::table('farm_gudang_stok')
                        ->where('farm_data_obat_code', $itemCode)
                        ->whereNotIn(DB::raw('UPPER(COALESCE(farm_gudang_code, \'\'))'), ['KOPERASI', 'SDM', 'UMUM'])
                        ->orderBy('farm_exp_date')
                        ->orderBy('id_gudang_stok')
                        ->lockForUpdate()
                        ->get();

                    $totalStokTersedia = (float) $stokRows->sum('farm_stok_qty');
                    if ($totalStokTersedia < $qtyKeluar) {
                        $labelItem = $itemName ?: $itemCode;
                        throw new \RuntimeException(
                            "Stok {$labelItem} ({$itemCode}) tidak mencukupi. Tersedia: {$totalStokTersedia}, diminta keluar: {$qtyKeluar}."
                        );
                    }

                    $stokSebelum = (int) round($totalStokTersedia);
                    $sisaDikurangi = $qtyKeluar;
                    $batchDigunakan = (string) ($stokRows->first()->farm_batch_no ?? '-');
                    $expDigunakan = $stokRows->first()->farm_exp_date ?? null;
                    $gudangStokAsal = (string) ($stokRows->first()->farm_gudang_code ?? 'GDG-UTAMA');

                    foreach ($stokRows as $stRow) {
                        if ($sisaDikurangi <= 0) {
                            break;
                        }

                        $qtyBaris = (float) ($stRow->farm_stok_qty ?? 0);
                        if ($qtyBaris <= 0) {
                            continue;
                        }

                        $potong = min($qtyBaris, $sisaDikurangi);
                        $qtySisaBaris = (int) max(0, round($qtyBaris - $potong));

                        $updateStok = ['farm_stok_qty' => $qtySisaBaris];
                        if (Schema::hasColumn('farm_gudang_stok', 'updated_at')) {
                            $updateStok['updated_at'] = now();
                        }

                        DB::table('farm_gudang_stok')
                            ->where('id_gudang_stok', $stRow->id_gudang_stok)
                            ->update($updateStok);

                        $sisaDikurangi -= $potong;
                    }

                    $stokSesudah = (int) max(0, round($totalStokTersedia - $qtyKeluar));

                    if (Schema::hasTable('farm_gudang_mutasi')) {
                        $mutasiRows[] = [
                            'farm_gudang_code'       => $gudangStokAsal,
                            'farm_data_obat_code'    => $itemCode,
                            'farm_batch_no'          => $batchDigunakan !== '-' ? $batchDigunakan : null,
                            'farm_exp_date'          => $expDigunakan,
                            'farm_mutasi_jenis'      => $jenisKeluar === 'RETUR_SUPPLIER' ? 'RETUR_SUPPLIER' : 'KELUAR_NON_RESEP',
                            'farm_mutasi_ref_code'   => $noPengeluaran,
                            'farm_stok_awal'         => $stokSebelum,
                            'farm_qty_masuk'         => 0,
                            'farm_qty_keluar'        => (int) round($qtyKeluar),
                            'farm_stok_akhir'        => $stokSesudah,
                            'farm_mutasi_keterangan' => "Keluar ke {$unitTujuan}" . ($noReferensi ? " ({$noReferensi})" : ''),
                            'created_by'             => mb_substr($petugasNama, 0, 50),
                            'created_at'             => now(),
                        ];
                    }
                } else {
                    $totalMasuk = 0;
                    if (Schema::hasTable('log_barang_masuk_detail')) {
                        $totalMasuk = (float) DB::table('log_barang_masuk_detail')
                            ->where('gudang_code', $gudangCode)
                            ->where('item_code', $itemCode)
                            ->sum('qty_masuk');
                    }

                    $totalKeluarSebelumnya = 0;
                    if (Schema::hasTable('log_barang_keluar_detail')) {
                        $totalKeluarSebelumnya = (float) DB::table('log_barang_keluar_detail')
                            ->where('gudang_code', $gudangCode)
                            ->where('item_code', $itemCode)
                            ->sum('qty_keluar');
                    }

                    $stokSebelum = max(0, $totalMasuk - $totalKeluarSebelumnya);
                    if ($stokSebelum < $qtyKeluar) {
                        $labelItem = $itemName ?: $itemCode;
                        throw new \RuntimeException(
                            "Stok {$labelItem} ({$itemCode}) di gudang {$gudangCode} tidak mencukupi. Tersedia: {$stokSebelum}, diminta keluar: {$qtyKeluar}."
                        );
                    }

                    $stokSesudah = max(0, $stokSebelum - $qtyKeluar);
                    $batchDigunakan = '-';
                }

                if ($itemName === '' && Schema::hasTable('farm_data_obat')) {
                    $obatDb = DB::table('farm_data_obat')->where('farm_data_obat_code', $itemCode)->first();
                    $itemName = $obatDb->farm_data_obat_name ?? $itemCode;
                }

                $totalItem++;
                $totalQty   += $qtyKeluar;
                $totalNilai += $subtotal;

                $detailRows[] = [
                    'no_pengeluaran' => $noPengeluaran,
                    'gudang_code'    => $gudangCode,
                    'unit_tujuan'    => $unitTujuan,
                    'kategori'       => $gudangCode === 'FARMASI' ? 'FARMASI' : $gudangCode,
                    'item_code'      => $itemCode,
                    'item_name'      => $itemName ?: $itemCode,
                    'satuan'         => 'PCS',
                    'no_batch'       => $batchDigunakan,
                    'stok_sebelum'   => $stokSebelum,
                    'qty_keluar'     => $qtyKeluar,
                    'stok_sesudah'   => $stokSesudah,
                    'harga_satuan'   => $harga,
                    'subtotal'       => $subtotal,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }

            if (!empty($mutasiRows) && Schema::hasTable('farm_gudang_mutasi')) {
                DB::table('farm_gudang_mutasi')->insert($mutasiRows);
            }

            $headerId = null;
            if (Schema::hasTable('log_barang_keluar')) {
                $headerId = DB::table('log_barang_keluar')->insertGetId([
                    'no_pengeluaran' => $noPengeluaran,
                    'tgl_keluar'     => $tglKeluar,
                    'gudang_code'    => $gudangCode,
                    'jenis_keluar'   => $jenisKeluar,
                    'unit_tujuan'    => $unitTujuan,
                    'no_referensi'   => $noReferensi ?: null,
                    'keterangan'     => $keterangan !== ''
                        ? $keterangan
                        : "Pengeluaran barang ({$jenisKeluar}) dari gudang {$gudangCode} ke {$unitTujuan}",
                    'total_item'     => $totalItem,
                    'total_qty'      => $totalQty,
                    'total_nilai'    => $totalNilai,
                    'status'         => 'POSTED',
                    'created_by'     => $petugasNama,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }

            if ($headerId && Schema::hasTable('log_barang_keluar_detail') && !empty($detailRows)) {
                foreach ($detailRows as &$dRow) {
                    $dRow['id_log_barang_keluar'] = $headerId;
                }
                unset($dRow);

                DB::table('log_barang_keluar_detail')->insert($detailRows);
            }

            DB::commit();

            return response()->json([
                'status'         => 'success',
                'message'        => "Barang keluar {$noPengeluaran} berhasil diproses ke {$unitTujuan}.",
                'no_pengeluaran' => $noPengeluaran,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memproses barang keluar gudang: ' . $th->getMessage(),
            ], 500);
        }
    }
    // PRODUCT IN & OUT
    public function transaction_product_in_and_out(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $tglAwal      = $request->query('tgl_awal') ?: now()->startOfMonth()->toDateString();
            $tglAkhir     = $request->query('tgl_akhir') ?: now()->toDateString();
            $gudangFilter = strtoupper(trim((string) ($request->query('gudang') ?: 'SEMUA')));
            $jenisFilter  = strtoupper(trim((string) ($request->query('jenis') ?: 'SEMUA')));
            $statusJurnal = strtoupper(trim((string) ($request->query('status_jurnal') ?: 'SEMUA')));

            $daftarGudang = [
                'SEMUA'    => 'Semua Gudang Logistik',
                'FARMASI'  => 'Gudang Farmasi (Obat & Alkes)',
                'KOPERASI' => 'Gudang Koperasi',
                'SDM'      => 'Gudang SDM',
                'UMUM'     => 'Gudang Umum / Lainnya',
            ];

            $daftarAkunJurnal = [
                ['kode' => '1140-01', 'nama' => 'Persediaan Gudang Farmasi & Alkes'],
                ['kode' => '1140-02', 'nama' => 'Persediaan Gudang Logistik & Umum'],
                ['kode' => '2110-01', 'nama' => 'Hutang Usaha / Penerimaan Barang (GRN)'],
                ['kode' => '5110-01', 'nama' => 'Beban Pemakaian Obat & Alkes Unit'],
                ['kode' => '5110-02', 'nama' => 'Beban Distribusi & Operasional Unit'],
                ['kode' => '5190-01', 'nama' => 'Beban Selisih / Retur Persediaan'],
            ];

            // 1. Peta dokumen yang sudah diposting ke log_jurnal_mutasi
            $jurnalPostedMap = collect();
            if (Schema::hasTable('log_jurnal_mutasi')) {
                $queryJurnal = DB::table('log_jurnal_mutasi')->orderByDesc('id_jurnal');
                if (Schema::hasColumn('log_jurnal_mutasi', 'status_jurnal')) {
                    $queryJurnal->where(function ($q) {
                        $q->where('status_jurnal', 'POSTED')
                            ->orWhereNull('status_jurnal');
                    });
                }

                foreach ($queryJurnal->get() as $jr) {
                    $keyDok = strtoupper(trim((string) ($jr->jenis_transaksi ?? ''))) . '::' . trim((string) ($jr->no_dokumen_ref ?? ''));
                    if ($keyDok !== '::' && !$jurnalPostedMap->has($keyDok)) {
                        $jurnalPostedMap->put($keyDok, $jr);
                    }
                }
            }

            // 2. Rincian item barang masuk & keluar
            $detailMasukMap = collect();
            if (Schema::hasTable('log_barang_masuk_detail')) {
                $detailMasukMap = DB::table('log_barang_masuk_detail')
                    ->get()
                    ->groupBy('no_penerimaan');
            }

            $detailKeluarMap = collect();
            if (Schema::hasTable('log_barang_keluar_detail')) {
                $detailKeluarMap = DB::table('log_barang_keluar_detail')
                    ->orderBy('id_log_barang_keluar_detail')
                    ->get()
                    ->groupBy('no_pengeluaran');
            }

            $daftarMutasi = collect();

            // 3. Data Barang Masuk (log_barang_masuk)
            if (($jenisFilter === 'SEMUA' || $jenisFilter === 'MASUK') && Schema::hasTable('log_barang_masuk')) {
                $qMasuk = DB::table('log_barang_masuk')
                    ->whereBetween('tgl_masuk', [$tglAwal, $tglAkhir]);

                if ($gudangFilter !== 'SEMUA') {
                    $qMasuk->where(DB::raw('UPPER(COALESCE(gudang_code, \'\'))'), $gudangFilter);
                }

                $rowsMasuk = $qMasuk->orderByDesc('tgl_masuk')->orderByDesc('id_log_barang_masuk')->get();

                foreach ($rowsMasuk as $m) {
                    $noDok = trim((string) ($m->no_penerimaan ?? '-'));
                    $gudang = strtoupper(trim((string) ($m->gudang_code ?? 'FARMASI')));
                    $jurnalRef = $jurnalPostedMap->get('MASUK::' . $noDok);
                    $isPosted = $jurnalRef !== null || (bool) ($m->is_journal_posted ?? false);

                    if ($statusJurnal === 'BELUM_POSTED' && $isPosted) {
                        continue;
                    }
                    if ($statusJurnal === 'SUDAH_POSTED' && !$isPosted) {
                        continue;
                    }

                    $itemsDok = $detailMasukMap->get($noDok, collect())->map(function ($d) {
                        return [
                            'item_code'    => $d->item_code ?? '-',
                            'item_name'    => $d->item_name ?? '-',
                            'satuan'       => $d->satuan ?? 'PCS',
                            'no_batch'     => $d->no_batch ?? '-',
                            'qty'          => (float) ($d->qty_masuk ?? 0),
                            'harga_satuan' => (float) ($d->harga_satuan ?? 0),
                            'subtotal'     => (float) ($d->subtotal ?? 0),
                        ];
                    })->values();

                    $daftarMutasi->push((object) [
                        'row_key'             => 'MASUK::' . ($m->id_log_barang_masuk ?? $noDok),
                        'source_id'           => (int) ($m->id_log_barang_masuk ?? 0),
                        'jenis_mutasi'        => 'MASUK',
                        'no_dokumen'          => $noDok,
                        'tanggal'             => (string) ($m->tgl_masuk ?? '-'),
                        'gudang_code'         => $gudang,
                        'pihak_terkait'       => (string) ($m->sumber_unit ?? ($m->grn_code ? 'GRN: ' . $m->grn_code : 'Penerimaan Gudang')),
                        'no_referensi'        => (string) ($m->grn_code ?? ($m->no_referensi ?? '-')),
                        'keterangan'          => (string) ($m->keterangan ?? '-'),
                        'total_item'          => (int) ($m->total_item ?? 0),
                        'total_qty'           => (float) ($m->total_qty ?? 0),
                        'total_nilai'         => (float) ($m->total_nilai ?? 0),
                        'is_journal_posted'   => $isPosted,
                        'journal_code'        => (string) ($jurnalRef->journal_code ?? ($m->journal_code ?? '')),
                        'journal_posted_at'   => (string) ($jurnalRef->created_at ?? ($m->journal_posted_at ?? '')),
                        'default_debit_kode'  => $gudang === 'FARMASI' ? '1140-01' : '1140-02',
                        'default_debit_nama'  => $gudang === 'FARMASI' ? 'Persediaan Gudang Farmasi & Alkes' : 'Persediaan Gudang Logistik & Umum',
                        'default_kredit_kode' => '2110-01',
                        'default_kredit_nama' => 'Hutang Usaha / Penerimaan Barang (GRN)',
                        'items'               => $itemsDok,
                    ]);
                }
            }

            // 4. Data Barang Keluar (log_barang_keluar)
            if (($jenisFilter === 'SEMUA' || $jenisFilter === 'KELUAR') && Schema::hasTable('log_barang_keluar')) {
                $qKeluar = DB::table('log_barang_keluar')
                    ->whereBetween('tgl_keluar', [$tglAwal, $tglAkhir]);

                if ($gudangFilter !== 'SEMUA') {
                    $qKeluar->where(DB::raw('UPPER(COALESCE(gudang_code, \'\'))'), $gudangFilter);
                }

                $rowsKeluar = $qKeluar->orderByDesc('tgl_keluar')->orderByDesc('id_log_barang_keluar')->get();

                foreach ($rowsKeluar as $k) {
                    $noDok = trim((string) ($k->no_pengeluaran ?? '-'));
                    $gudang = strtoupper(trim((string) ($k->gudang_code ?? 'FARMASI')));
                    $jurnalRef = $jurnalPostedMap->get('KELUAR::' . $noDok);
                    $isPosted = $jurnalRef !== null || (bool) ($k->is_journal_posted ?? false);

                    if ($statusJurnal === 'BELUM_POSTED' && $isPosted) {
                        continue;
                    }
                    if ($statusJurnal === 'SUDAH_POSTED' && !$isPosted) {
                        continue;
                    }

                    $itemsDok = $detailKeluarMap->get($noDok, collect())->map(function ($d) {
                        return [
                            'item_code'    => $d->item_code ?? '-',
                            'item_name'    => $d->item_name ?? '-',
                            'satuan'       => $d->satuan ?? 'PCS',
                            'no_batch'     => $d->no_batch ?? '-',
                            'stok_sebelum' => (float) ($d->stok_sebelum ?? 0),
                            'qty'          => (float) ($d->qty_keluar ?? 0),
                            'stok_sesudah' => (float) ($d->stok_sesudah ?? 0),
                            'harga_satuan' => (float) ($d->harga_satuan ?? 0),
                            'subtotal'     => (float) ($d->subtotal ?? 0),
                        ];
                    })->values();

                    $daftarMutasi->push((object) [
                        'row_key'             => 'KELUAR::' . ($k->id_log_barang_keluar ?? $noDok),
                        'source_id'           => (int) ($k->id_log_barang_keluar ?? 0),
                        'jenis_mutasi'        => 'KELUAR',
                        'no_dokumen'          => $noDok,
                        'tanggal'             => (string) ($k->tgl_keluar ?? '-'),
                        'gudang_code'         => $gudang,
                        'pihak_terkait'       => (string) ($k->unit_tujuan ?? 'Unit Internal'),
                        'no_referensi'        => (string) ($k->no_referensi ?? ($k->jenis_keluar ?? '-')),
                        'keterangan'          => (string) ($k->keterangan ?? '-'),
                        'total_item'          => (int) ($k->total_item ?? 0),
                        'total_qty'           => (float) ($k->total_qty ?? 0),
                        'total_nilai'         => (float) ($k->total_nilai ?? 0),
                        'is_journal_posted'   => $isPosted,
                        'journal_code'        => (string) ($jurnalRef->journal_code ?? ($k->journal_code ?? '')),
                        'journal_posted_at'   => (string) ($jurnalRef->created_at ?? ($k->journal_posted_at ?? '')),
                        'default_debit_kode'  => $gudang === 'FARMASI' ? '5110-01' : '5110-02',
                        'default_debit_nama'  => $gudang === 'FARMASI' ? 'Beban Pemakaian Obat & Alkes Unit' : 'Beban Distribusi & Operasional Unit',
                        'default_kredit_kode' => $gudang === 'FARMASI' ? '1140-01' : '1140-02',
                        'default_kredit_nama' => $gudang === 'FARMASI' ? 'Persediaan Gudang Farmasi & Alkes' : 'Persediaan Gudang Logistik & Umum',
                        'items'               => $itemsDok,
                    ]);
                }
            }

            $daftarMutasi = $daftarMutasi->sortByDesc(function ($row) {
                return $row->tanggal . ' ' . $row->no_dokumen;
            })->values();

            // 5. Ringkasan KPI
            $ringkasan = [
                'total_masuk_nilai'   => $daftarMutasi->where('jenis_mutasi', 'MASUK')->sum('total_nilai'),
                'total_masuk_qty'     => $daftarMutasi->where('jenis_mutasi', 'MASUK')->sum('total_qty'),
                'total_keluar_nilai'  => $daftarMutasi->where('jenis_mutasi', 'KELUAR')->sum('total_nilai'),
                'total_keluar_qty'    => $daftarMutasi->where('jenis_mutasi', 'KELUAR')->sum('total_qty'),
                'selisih_nilai'       => $daftarMutasi->where('jenis_mutasi', 'MASUK')->sum('total_nilai')
                    - $daftarMutasi->where('jenis_mutasi', 'KELUAR')->sum('total_nilai'),
                'jumlah_belum_posted' => $daftarMutasi->where('is_journal_posted', false)->count(),
                'jumlah_sudah_posted' => $daftarMutasi->where('is_journal_posted', true)->count(),
            ];

            // 6. Riwayat jurnal dari log_jurnal_mutasi
            $riwayatJurnal = collect();
            if (Schema::hasTable('log_jurnal_mutasi')) {
                $riwayatJurnal = DB::table('log_jurnal_mutasi')
                    ->whereBetween('tgl_jurnal', [$tglAwal, $tglAkhir])
                    ->orderByDesc('id_jurnal')
                    ->limit(30)
                    ->get();
            }

            return view('app-logistik.menu.laporan-barang-masuk-keluar', [
                'akses'            => $akses,
                'code'             => $id,
                'tglAwal'          => $tglAwal,
                'tglAkhir'         => $tglAkhir,
                'gudangFilter'     => $gudangFilter,
                'jenisFilter'      => $jenisFilter,
                'statusJurnal'     => $statusJurnal,
                'daftarGudang'     => $daftarGudang,
                'daftarAkunJurnal' => $daftarAkunJurnal,
                'daftarMutasi'     => $daftarMutasi,
                'ringkasan'        => $ringkasan,
                'riwayatJurnal'    => $riwayatJurnal,
            ]);
        }

        return Redirect::to('dashboard/home');
    }
    public function post_journal_product_in_out(Request $request)
    {
        $validated = $request->validate([
            'tgl_jurnal'              => 'required|date',
            'catatan_jurnal'          => 'nullable|string|max:500',
            'entries'                 => 'required|array|min:1',
            'entries.*.jenis_mutasi'  => 'required|in:MASUK,KELUAR',
            'entries.*.source_id'     => 'required|integer|min:1',
            'entries.*.no_dokumen'    => 'required|string|max:80',
            'entries.*.gudang_code'   => 'required|string|max:40',
            'entries.*.nominal'       => 'required|numeric|min:0',
            'entries.*.debit_kode'    => 'required|string|max:30',
            'entries.*.debit_nama'    => 'required|string|max:120',
            'entries.*.kredit_kode'   => 'required|string|max:30',
            'entries.*.kredit_nama'   => 'required|string|max:120',
        ]);

        try {
            DB::beginTransaction();

            $tglJurnal     = $validated['tgl_jurnal'];
            $catatanGlobal = trim((string) ($validated['catatan_jurnal'] ?? ''));
            $petugasNama   = Auth::user()->fullname ?? Auth::user()->name ?? 'System';
            $postedCount   = 0;
            $journalCodes  = [];

            foreach ($validated['entries'] as $idx => $entry) {
                $jenisMutasi = strtoupper(trim($entry['jenis_mutasi']));
                $sourceId    = (int)$entry['source_id'];
                $noDokumen   = trim($entry['no_dokumen']);
                $gudangCode  = strtoupper(trim($entry['gudang_code']));
                $nominal     = (float)$entry['nominal'];
                $debitKode   = trim($entry['debit_kode']);
                $debitNama   = trim($entry['debit_nama']);
                $kreditKode  = trim($entry['kredit_kode']);
                $kreditNama  = trim($entry['kredit_nama']);

                $tableName = $jenisMutasi === 'MASUK' ? 'log_barang_masuk' : 'log_barang_keluar';
                $pkColumn  = $jenisMutasi === 'MASUK' ? 'id_log_barang_masuk' : 'id_log_barang_keluar';

                if (!Schema::hasTable($tableName)) {
                    throw new \RuntimeException("Tabel {$tableName} tidak ditemukan.");
                }

                $trxRow = DB::table($tableName)
                    ->where($pkColumn, $sourceId)
                    ->lockForUpdate()
                    ->first();

                if (!$trxRow) {
                    throw new \RuntimeException("Dokumen {$noDokumen} tidak ditemukan di database.");
                }

                if (Schema::hasTable('log_jurnal_mutasi')) {
                    $existingQuery = DB::table('log_jurnal_mutasi')
                        ->where('no_dokumen_ref', $noDokumen)
                        ->where('jenis_transaksi', $jenisMutasi);

                    if (Schema::hasColumn('log_jurnal_mutasi', 'status_jurnal')) {
                        $existingQuery->where(function ($q) {
                            $q->where('status_jurnal', 'POSTED')
                                ->orWhereNull('status_jurnal');
                        });
                    }

                    if ($existingQuery->first()) {
                        throw new \RuntimeException("Dokumen {$noDokumen} sudah diposting ke jurnal.");
                    }
                }

                if (Schema::hasColumn($tableName, 'is_journal_posted') && (bool) ($trxRow->is_journal_posted ?? false)) {
                    throw new \RuntimeException("Dokumen {$noDokumen} sudah pernah diposting ke jurnal.");
                }

                $journalCode = 'JRN-LOG-' . now()->format('YmdHis') . '-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) . rand(10, 99);
                $keteranganJurnal = $catatanGlobal !== ''
                    ? "{$catatanGlobal} \vert{} Ref: {$noDokumen}"
                    : "Posting Mutasi {$jenisMutasi} Gudang {$gudangCode} - Dokumen {$noDokumen}";

                if (Schema::hasTable('log_jurnal_mutasi')) {
                    $insertJurnal = [
                        'journal_code'     => $journalCode,
                        'tgl_jurnal'       => $tglJurnal,
                        'gudang_code'      => $gudangCode,
                        'jenis_transaksi'  => $jenisMutasi,
                        'no_dokumen_ref'   => $noDokumen,
                        'akun_debit_kode'  => $debitKode,
                        'akun_debit_nama'  => $debitNama,
                        'akun_kredit_kode' => $kreditKode,
                        'akun_kredit_nama' => $kreditNama,
                        'nominal_debit'    => $nominal,
                        'nominal_kredit'   => $nominal,
                        'keterangan'       => $keteranganJurnal,
                        'posted_by'        => mb_substr($petugasNama, 0, 100),
                        'created_at'       => now(),
                        'updated_at'       => now(),
                    ];

                    if (Schema::hasColumn('log_jurnal_mutasi', 'status_jurnal')) {
                        $insertJurnal['status_jurnal'] = 'POSTED';
                    }

                    DB::table('log_jurnal_mutasi')->insert($insertJurnal);
                }

                $updateLog = [];
                if (Schema::hasColumn($tableName, 'is_journal_posted')) {
                    $updateLog['is_journal_posted'] = 1;
                }
                if (Schema::hasColumn($tableName, 'journal_code')) {
                    $updateLog['journal_code'] = $journalCode;
                }
                if (Schema::hasColumn($tableName, 'journal_posted_at')) {
                    $updateLog['journal_posted_at'] = now();
                }
                if (Schema::hasColumn($tableName, 'journal_posted_by')) {
                    $updateLog['journal_posted_by'] = $petugasNama;
                }
                if (!empty($updateLog)) {
                    DB::table($tableName)->where($pkColumn, $sourceId)->update($updateLog);
                }

                $postedCount++;
                $journalCodes[] = $journalCode;
            }

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'message'       => "{$postedCount} transaksi berhasil diposting ke jurnal (" . implode(', ', $journalCodes) . ').',
                'journal_codes' => $journalCodes,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memposting ke jurnal: ' . $th->getMessage(),
            ], 500);
        }
    }
    // STOCKOPNAME
    public function menu_logistik_stockopname(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $daftarGudang = [
                'FARMASI'  => 'Gudang Farmasi (Obat & Alkes)',
                'KOPERASI' => 'Gudang Koperasi',
                'SDM'      => 'Gudang SDM',
                'UMUM'     => 'Gudang Umum / Lainnya',
            ];

            $jadwalList = collect();
            $activeSchedule = null;
            $detailItems = collect();
            $kategoriList = collect();

            if (Schema::hasTable('log_stockopname')) {
                $jadwalList = DB::table('log_stockopname')
                    ->orderByDesc('id_stockopname')
                    ->limit(30)
                    ->get();

                $selectedId = (int) $request->query('id_opname', 0);
                if ($selectedId > 0) {
                    $activeSchedule = DB::table('log_stockopname')
                        ->where('id_stockopname', $selectedId)
                        ->first();
                }

                if (!$activeSchedule && $jadwalList->isNotEmpty()) {
                    $activeSchedule = $jadwalList->firstWhere('status', 'IN_PROGRESS')
                        ?? $jadwalList->firstWhere('status', 'DRAFT')
                        ?? $jadwalList->first();
                }
            }

            $kategoriFilter = strtoupper(trim((string) $request->query('kategori', 'SEMUA')));
            $statusFilter   = strtoupper(trim((string) $request->query('filter_selisih', 'SEMUA')));

            if ($activeSchedule && Schema::hasTable('log_stockopname_detail')) {
                $allDetails = DB::table('log_stockopname_detail')
                    ->where('id_stockopname', $activeSchedule->id_stockopname)
                    ->orderBy('kategori')
                    ->orderBy('item_name')
                    ->get();

                $kategoriList = $allDetails->pluck('kategori')
                    ->filter()
                    ->map(fn($v) => strtoupper(trim((string) $v)))
                    ->unique()
                    ->values();

                $detailItems = $allDetails->filter(function ($row) use ($kategoriFilter, $statusFilter) {
                    $katRow = strtoupper(trim((string) ($row->kategori ?? 'UMUM')));
                    if ($kategoriFilter !== 'SEMUA' && $katRow !== $kategoriFilter) {
                        return false;
                    }

                    $selisih = (float) ($row->selisih_qty ?? 0);
                    if ($statusFilter === 'SESUAI' && abs($selisih) > 0.0001) {
                        return false;
                    }
                    if ($statusFilter === 'SELISIH' && abs($selisih) <= 0.0001) {
                        return false;
                    }
                    if ($statusFilter === 'BELUM_CEK' && (int) ($row->is_checked ?? 0) === 1) {
                        return false;
                    }

                    return true;
                })->values();
            }

            // Ambil daftar kategori master yang tersedia untuk form pembuatan jadwal
            $masterKategori = $this->getAvailableLogisticCategories();

            return view('app-logistik.menu.stockopname-logistik', [
                'akses'          => $akses,
                'code'           => $id,
                'daftarGudang'   => $daftarGudang,
                'jadwalList'     => $jadwalList,
                'activeSchedule' => $activeSchedule,
                'detailItems'    => $detailItems,
                'kategoriList'   => $kategoriList,
                'masterKategori' => $masterKategori,
                'kategoriFilter' => $kategoriFilter,
                'statusFilter'   => $statusFilter,
            ]);
        }

        return Redirect::to('dashboard/home');
    }

    private function getAvailableLogisticCategories()
    {
        $kats = collect(['OBAT', 'ALKES', 'ATK', 'KOPERASI', 'SDM', 'UMUM']);

        $candidateTables = [
            'log_stok_gudang',
            'log_master_item',
            'log_barang_masuk_detail',
            'master_barang_logistik',
        ];

        foreach ($candidateTables as $tbl) {
            if (Schema::hasTable($tbl) && Schema::hasColumn($tbl, 'kategori')) {
                $dbKats = DB::table($tbl)
                    ->whereNotNull('kategori')
                    ->where('kategori', '!=', '')
                    ->distinct()
                    ->pluck('kategori')
                    ->map(fn($v) => strtoupper(trim((string) $v)));

                $kats = $kats->merge($dbKats);
            }
        }

        return $kats->unique()->sort()->values();
    }

    private function fetchActiveStockItemsByGudang(string $gudangCode, string $kategoriFilter = 'SEMUA')
    {
        $gudangCode = strtoupper(trim($gudangCode));
        $kategoriFilter = strtoupper(trim($kategoriFilter));

        // Opsi 1: Tabel log_stok_gudang (stok real per gudang)
        if (Schema::hasTable('log_stok_gudang')) {
            $q = DB::table('log_stok_gudang')->where('stok', '>', 0);

            if (Schema::hasColumn('log_stok_gudang', 'gudang_code')) {
                $q->where(DB::raw('UPPER(COALESCE(gudang_code, \'\'))'), $gudangCode);
            }
            if (Schema::hasColumn('log_stok_gudang', 'is_active')) {
                $q->where('is_active', 1);
            }
            if ($kategoriFilter !== 'SEMUA' && Schema::hasColumn('log_stok_gudang', 'kategori')) {
                $q->where(DB::raw('UPPER(COALESCE(kategori, \'\'))'), $kategoriFilter);
            }

            return $q->get()->map(function ($r) {
                return (object) [
                    'item_code'    => $r->item_code ?? $r->kode_barang ?? '-',
                    'item_name'    => $r->item_name ?? $r->nama_barang ?? '-',
                    'kategori'     => strtoupper(trim((string) ($r->kategori ?? 'UMUM'))),
                    'satuan'       => $r->satuan ?? 'PCS',
                    'no_batch'     => $r->no_batch ?? null,
                    'tgl_expired'  => $r->tgl_expired ?? null,
                    'stok_sistem'  => (float) ($r->stok ?? $r->qty_stok ?? 0),
                    'harga_satuan' => (float) ($r->harga_satuan ?? $r->harga_beli ?? 0),
                ];
            });
        }

        // Opsi 2: Tabel log_master_item / master_barang_logistik
        foreach (['log_master_item', 'master_barang_logistik'] as $tblMaster) {
            if (Schema::hasTable($tblMaster)) {
                $stokCol = Schema::hasColumn($tblMaster, 'stok') ? 'stok'
                    : (Schema::hasColumn($tblMaster, 'stok_akhir') ? 'stok_akhir' : null);

                if ($stokCol) {
                    $q = DB::table($tblMaster)->where($stokCol, '>', 0);

                    if (Schema::hasColumn($tblMaster, 'gudang_code')) {
                        $q->where(DB::raw('UPPER(COALESCE(gudang_code, \'\'))'), $gudangCode);
                    }
                    if (Schema::hasColumn($tblMaster, 'status')) {
                        $q->whereIn(DB::raw('UPPER(COALESCE(status, \'AKTIF\'))'), ['AKTIF', 'ACTIVE', '1']);
                    }
                    if ($kategoriFilter !== 'SEMUA' && Schema::hasColumn($tblMaster, 'kategori')) {
                        $q->where(DB::raw('UPPER(COALESCE(kategori, \'\'))'), $kategoriFilter);
                    }

                    return $q->get()->map(function ($r) use ($stokCol) {
                        return (object) [
                            'item_code'    => $r->item_code ?? $r->kode_barang ?? '-',
                            'item_name'    => $r->item_name ?? $r->nama_barang ?? '-',
                            'kategori'     => strtoupper(trim((string) ($r->kategori ?? 'UMUM'))),
                            'satuan'       => $r->satuan ?? 'PCS',
                            'no_batch'     => $r->no_batch ?? null,
                            'tgl_expired'  => $r->tgl_expired ?? null,
                            'stok_sistem'  => (float) ($r->{$stokCol} ?? 0),
                            'harga_satuan' => (float) ($r->harga_satuan ?? $r->harga_beli ?? 0),
                        ];
                    });
                }
            }
        }

        // Opsi 3: Fallback hitung saldo stok aktif (Masuk - Keluar) dari log_barang_masuk_detail & log_barang_keluar_detail
        $masukRows = collect();
        if (Schema::hasTable('log_barang_masuk_detail')) {
            $qM = DB::table('log_barang_masuk_detail')
                ->where(DB::raw('UPPER(COALESCE(gudang_code, \'\'))'), $gudangCode);
            if ($kategoriFilter !== 'SEMUA' && Schema::hasColumn('log_barang_masuk_detail', 'kategori')) {
                $qM->where(DB::raw('UPPER(COALESCE(kategori, \'\'))'), $kategoriFilter);
            }
            $masukRows = $qM->get();
        }

        $keluarMap = collect();
        if (Schema::hasTable('log_barang_keluar_detail')) {
            $keluarMap = DB::table('log_barang_keluar_detail')
                ->where(DB::raw('UPPER(COALESCE(gudang_code, \'\'))'), $gudangCode)
                ->get()
                ->groupBy(fn($d) => ($d->item_code ?? '') . '::' . ($d->no_batch ?? ''));
        }

        return $masukRows
            ->groupBy(fn($d) => ($d->item_code ?? '') . '::' . ($d->no_batch ?? ''))
            ->map(function ($rows, $key) use ($keluarMap) {
                $first = $rows->first();
                $totalMasuk = $rows->sum(fn($r) => (float) ($r->qty_masuk ?? 0));
                $totalKeluar = $keluarMap->get($key, collect())->sum(fn($r) => (float) ($r->qty_keluar ?? 0));
                $sisaStok = $totalMasuk - $totalKeluar;

                return (object) [
                    'item_code'    => $first->item_code ?? '-',
                    'item_name'    => $first->item_name ?? '-',
                    'kategori'     => strtoupper(trim((string) ($first->kategori ?? 'UMUM'))),
                    'satuan'       => $first->satuan ?? 'PCS',
                    'no_batch'     => $first->no_batch ?? null,
                    'tgl_expired'  => $first->tgl_expired ?? null,
                    'stok_sistem'  => $sisaStok,
                    'harga_satuan' => (float) ($rows->last()->harga_satuan ?? 0),
                ];
            })
            ->filter(fn($item) => $item->stok_sistem > 0)
            ->values();
    }

    public function create_schedule_stockopname(Request $request)
    {
        $validated = $request->validate([
            'tgl_opname'      => 'required|date',
            'gudang_code'     => 'required|string|max:40',
            'kategori_filter' => 'nullable|string|max:60',
            'keterangan'      => 'nullable|string|max:500',
        ]);

        try {
            if (!Schema::hasTable('log_stockopname') || !Schema::hasTable('log_stockopname_detail')) {
                throw new \RuntimeException('Tabel log_stockopname / log_stockopname_detail belum dibuat di database.');
            }

            DB::beginTransaction();

            $gudangCode     = strtoupper(trim($validated['gudang_code']));
            $kategoriFilter = strtoupper(trim((string) ($validated['kategori_filter'] ?: 'SEMUA')));
            $tglOpname      = $validated['tgl_opname'];
            $keterangan     = trim((string) ($validated['keterangan'] ?? ''));
            $petugasNama    = Auth::user()->fullname ?? Auth::user()->name ?? 'System';

            // Ambil semua barang aktif yang masih memiliki stok (> 0)
            $activeItems = $this->fetchActiveStockItemsByGudang($gudangCode, $kategoriFilter);

            if ($activeItems->isEmpty()) {
                throw new \RuntimeException("Tidak ditemukan barang aktif dengan stok > 0 pada gudang {$gudangCode} (Kategori: {$kategoriFilter}).");
            }

            $noOpname = 'SO-' . $gudangCode . '-' . now()->format('YmdHis') . '-' . rand(10, 99);

            $totalNilaiSistem = $activeItems->sum(fn($it) => (float) $it->stok_sistem * (float) $it->harga_satuan);

            $idStockopname = DB::table('log_stockopname')->insertGetId([
                'no_opname'           => $noOpname,
                'tgl_opname'          => $tglOpname,
                'gudang_code'         => $gudangCode,
                'kategori_filter'     => $kategoriFilter,
                'keterangan'          => $keterangan !== '' ? $keterangan : "Jadwal Stock Opname Gudang {$gudangCode}",
                'total_item'          => $activeItems->count(),
                'total_item_sesuai'   => $activeItems->count(),
                'total_item_selisih'  => 0,
                'total_nilai_sistem'  => $totalNilaiSistem,
                'total_nilai_fisik'   => $totalNilaiSistem,
                'total_nilai_selisih' => 0,
                'status'              => 'IN_PROGRESS',
                'created_by'          => $petugasNama,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);

            $detailPayload = [];
            foreach ($activeItems as $it) {
                $stokSistem  = (float) $it->stok_sistem;
                $hargaSatuan = (float) $it->harga_satuan;
                $nilaiSistem = $stokSistem * $hargaSatuan;

                $detailPayload[] = [
                    'id_stockopname'  => $idStockopname,
                    'no_opname'       => $noOpname,
                    'gudang_code'     => $gudangCode,
                    'kategori'        => $it->kategori ?: 'UMUM',
                    'item_code'       => $it->item_code,
                    'item_name'       => $it->item_name,
                    'satuan'          => $it->satuan ?: 'PCS',
                    'no_batch'        => $it->no_batch,
                    'tgl_expired'     => $it->tgl_expired,
                    'stok_sistem'     => $stokSistem,
                    'stok_fisik'      => $stokSistem, // Default terisi sama dengan stok sistem agar cepat dicek
                    'selisih_qty'     => 0,
                    'harga_satuan'    => $hargaSatuan,
                    'nilai_sistem'    => $nilaiSistem,
                    'nilai_fisik'     => $nilaiSistem,
                    'nilai_selisih'   => 0,
                    'is_checked'      => 0,
                    'catatan_selisih' => null,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ];
            }

            foreach (array_chunk($detailPayload, 250) as $chunk) {
                DB::table('log_stockopname_detail')->insert($chunk);
            }

            DB::commit();

            return response()->json([
                'status'         => 'success',
                'message'        => "Jadwal {$noOpname} berhasil dibuat dengan {$activeItems->count()} barang aktif berstok.",
                'id_stockopname' => $idStockopname,
                'no_opname'      => $noOpname,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal membuat jadwal stock opname: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function save_items_stockopname(Request $request)
    {
        $validated = $request->validate([
            'id_stockopname'          => 'required|integer|min:1',
            'items'                   => 'nullable|array',
            'items.*.id_detail'       => 'required|integer|min:1',
            'items.*.stok_fisik'      => 'required|numeric|min:0',
            'items.*.is_checked'      => 'nullable|boolean',
            'items.*.catatan_selisih' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $idOpname = (int) $validated['id_stockopname'];
            $header = DB::table('log_stockopname')->where('id_stockopname', $idOpname)->lockForUpdate()->first();

            if (!$header) {
                throw new \RuntimeException('Jadwal stock opname tidak ditemukan.');
            }
            if ($header->status === 'COMPLETED') {
                throw new \RuntimeException('Jadwal stock opname ini sudah difinalisasi dan terkunci.');
            }

            $petugasNama = Auth::user()->fullname ?? Auth::user()->name ?? 'System';
            $inputItems = $validated['items'] ?? [];

            foreach ($inputItems as $row) {
                $idDetail = (int) $row['id_detail'];
                $det = DB::table('log_stockopname_detail')
                    ->where('id_stockopname_detail', $idDetail)
                    ->where('id_stockopname', $idOpname)
                    ->first();

                if (!$det) {
                    continue;
                }

                $stokSistem   = (float) $det->stok_sistem;
                $stokFisik    = (float) $row['stok_fisik'];
                $selisihQty   = $stokFisik - $stokSistem;
                $hargaSatuan  = (float) $det->harga_satuan;
                $nilaiSistem  = $stokSistem * $hargaSatuan;
                $nilaiFisik   = $stokFisik * $hargaSatuan;
                $nilaiSelisih = $nilaiFisik - $nilaiSistem;
                $isChecked    = !empty($row['is_checked']) ? 1 : 0;

                DB::table('log_stockopname_detail')
                    ->where('id_stockopname_detail', $idDetail)
                    ->update([
                        'stok_fisik'      => $stokFisik,
                        'selisih_qty'     => $selisihQty,
                        'nilai_sistem'    => $nilaiSistem,
                        'nilai_fisik'     => $nilaiFisik,
                        'nilai_selisih'   => $nilaiSelisih,
                        'is_checked'      => $isChecked,
                        'catatan_selisih' => trim((string) ($row['catatan_selisih'] ?? '')) ?: null,
                        'checked_by'      => $isChecked ? $petugasNama : $det->checked_by,
                        'checked_at'      => $isChecked ? now() : $det->checked_at,
                        'updated_at'      => now(),
                    ]);
            }

            $allDetails = DB::table('log_stockopname_detail')
                ->where('id_stockopname', $idOpname)
                ->get();

            $totalItem        = $allDetails->count();
            $totalItemSelisih = $allDetails->filter(fn($d) => abs((float) $d->selisih_qty) > 0.0001)->count();
            $totalItemSesuai  = $totalItem - $totalItemSelisih;

            DB::table('log_stockopname')
                ->where('id_stockopname', $idOpname)
                ->update([
                    'total_item'          => $totalItem,
                    'total_item_sesuai'   => $totalItemSesuai,
                    'total_item_selisih'  => $totalItemSelisih,
                    'total_nilai_sistem'  => $allDetails->sum('nilai_sistem'),
                    'total_nilai_fisik'   => $allDetails->sum('nilai_fisik'),
                    'total_nilai_selisih' => $allDetails->sum('nilai_selisih'),
                    'status'              => 'IN_PROGRESS',
                    'updated_at'          => now(),
                ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Hasil pengecekan fisik berhasil disimpan.',
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan hasil stock opname: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function finalize_stockopname(Request $request)
    {
        $validated = $request->validate([
            'id_stockopname' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $idOpname = (int) $validated['id_stockopname'];
            $header = DB::table('log_stockopname')->where('id_stockopname', $idOpname)->lockForUpdate()->first();

            if (!$header) {
                throw new \RuntimeException('Jadwal stock opname tidak ditemukan.');
            }
            if ($header->status === 'COMPLETED') {
                throw new \RuntimeException('Jadwal stock opname ini sudah difinalisasi sebelumnya.');
            }

            $details = DB::table('log_stockopname_detail')
                ->where('id_stockopname', $idOpname)
                ->get();

            $petugasNama = Auth::user()->fullname ?? Auth::user()->name ?? 'System';
            $selisihPlus = collect();
            $selisihMinus = collect();

            foreach ($details as $det) {
                $selisih = (float) $det->selisih_qty;
                $stokFisik = (float) $det->stok_fisik;

                // Sinkronisasi stok akhir pada tabel master stok jika ada
                if (Schema::hasTable('log_stok_gudang')) {
                    $qStok = DB::table('log_stok_gudang')
                        ->where('item_code', $det->item_code)
                        ->where(DB::raw('UPPER(COALESCE(gudang_code, \'\'))'), strtoupper($header->gudang_code));
                    if (!empty($det->no_batch) && Schema::hasColumn('log_stok_gudang', 'no_batch')) {
                        $qStok->where('no_batch', $det->no_batch);
                    }
                    $qStok->update([
                        'stok'       => $stokFisik,
                        'updated_at' => now(),
                    ]);
                }

                if ($selisih > 0.0001) {
                    $selisihPlus->push($det);
                } elseif ($selisih < -0.0001) {
                    $selisihMinus->push($det);
                }
            }

            // Catat penyesuaian selisih LEBIH ke log_barang_masuk
            if ($selisihPlus->isNotEmpty() && Schema::hasTable('log_barang_masuk') && Schema::hasTable('log_barang_masuk_detail')) {
                $noPenyesuaianMasuk = 'ADJ-IN-' . now()->format('YmdHis');
                $idMasuk = DB::table('log_barang_masuk')->insertGetId([
                    'no_penerimaan' => $noPenyesuaianMasuk,
                    'tgl_masuk'     => $header->tgl_opname,
                    'gudang_code'   => $header->gudang_code,
                    'sumber_unit'   => 'PENYESUAIAN STOCK OPNAME (' . $header->no_opname . ')',
                    'keterangan'    => 'Selisih Lebih Stock Opname ' . $header->no_opname,
                    'total_item'    => $selisihPlus->count(),
                    'total_qty'     => $selisihPlus->sum('selisih_qty'),
                    'total_nilai'   => $selisihPlus->sum('nilai_selisih'),
                    'status'        => 'POSTED',
                    'created_by'    => $petugasNama,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);

                foreach ($selisihPlus as $sp) {
                    DB::table('log_barang_masuk_detail')->insert([
                        'id_log_barang_masuk' => $idMasuk,
                        'no_penerimaan'       => $noPenyesuaianMasuk,
                        'gudang_code'         => $header->gudang_code,
                        'kategori'            => $sp->kategori,
                        'item_code'           => $sp->item_code,
                        'item_name'           => $sp->item_name,
                        'satuan'              => $sp->satuan,
                        'no_batch'            => $sp->no_batch,
                        'qty_masuk'           => abs((float) $sp->selisih_qty),
                        'harga_satuan'        => (float) $sp->harga_satuan,
                        'subtotal'            => abs((float) $sp->nilai_selisih),
                        'created_at'          => now(),
                        'updated_at'          => now(),
                    ]);
                }
            }

            // Catat penyesuaian selisih KURANG ke log_barang_keluar
            if ($selisihMinus->isNotEmpty() && Schema::hasTable('log_barang_keluar') && Schema::hasTable('log_barang_keluar_detail')) {
                $noPenyesuaianKeluar = 'ADJ-OUT-' . now()->format('YmdHis');
                $idKeluar = DB::table('log_barang_keluar')->insertGetId([
                    'no_pengeluaran' => $noPenyesuaianKeluar,
                    'tgl_keluar'     => $header->tgl_opname,
                    'gudang_code'    => $header->gudang_code,
                    'jenis_keluar'   => 'PENYESUAIAN_OPNAME',
                    'unit_tujuan'    => 'SELISIH STOCK OPNAME (' . $header->no_opname . ')',
                    'no_referensi'   => $header->no_opname,
                    'keterangan'     => 'Selisih Kurang Stock Opname ' . $header->no_opname,
                    'total_item'     => $selisihMinus->count(),
                    'total_qty'      => abs((float) $selisihMinus->sum('selisih_qty')),
                    'total_nilai'    => abs((float) $selisihMinus->sum('nilai_selisih')),
                    'status'         => 'POSTED',
                    'created_by'     => $petugasNama,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                foreach ($selisihMinus as $sm) {
                    DB::table('log_barang_keluar_detail')->insert([
                        'id_log_barang_keluar' => $idKeluar,
                        'no_pengeluaran'       => $noPenyesuaianKeluar,
                        'gudang_code'          => $header->gudang_code,
                        'unit_tujuan'          => 'SELISIH STOCK OPNAME',
                        'kategori'             => $sm->kategori,
                        'item_code'            => $sm->item_code,
                        'item_name'            => $sm->item_name,
                        'satuan'               => $sm->satuan,
                        'no_batch'             => $sm->no_batch,
                        'stok_sebelum'         => (float) $sm->stok_sistem,
                        'qty_keluar'           => abs((float) $sm->selisih_qty),
                        'stok_sesudah'         => (float) $sm->stok_fisik,
                        'harga_satuan'         => (float) $sm->harga_satuan,
                        'subtotal'             => abs((float) $sm->nilai_selisih),
                        'created_at'           => now(),
                        'updated_at'           => now(),
                    ]);
                }
            }

            // Tandai semua item telah dicek dan kunci sesi opname
            DB::table('log_stockopname_detail')
                ->where('id_stockopname', $idOpname)
                ->where('is_checked', 0)
                ->update([
                    'is_checked' => 1,
                    'checked_by' => $petugasNama,
                    'checked_at' => now(),
                    'updated_at' => now(),
                ]);

            DB::table('log_stockopname')
                ->where('id_stockopname', $idOpname)
                ->update([
                    'status'       => 'COMPLETED',
                    'finalized_by' => $petugasNama,
                    'finalized_at' => now(),
                    'updated_at'   => now(),
                ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => "Stock Opname {$header->no_opname} berhasil difinalisasi dan stok telah disesuaikan.",
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memfinalisasi stock opname: ' . $th->getMessage(),
            ], 500);
        }
    }
    // STOK AND INVENTORI
    public function menu_logistik_stok_inventori($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            return view('app-logistik.menu.stok-and-inevntori', ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    // MASTER ITEM
    public function master_logistik_item($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            return view('app-logistik.master.master-item', ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function master_logistik_data_item(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value

        // Total records
        $totalRecords = DB::table('master_item')->count();
        $totalRecordswithFilter = DB::table('master_item')->select('count(*) as allcount')->where('master_item_name', 'like', '%' . $searchValue . '%')->count();

        // Fetch records
        $records = DB::table('master_item')->orderBy('id_master_item', $columnSortOrder)
            ->where('master_item.master_item_name', 'like', '%' . $searchValue . '%')
            ->select('master_item.*')
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data_arr = array();
        $no = $start + 1;
        foreach ($records as $record) {
            $id = $no++;
            $item_code = $record->master_item_code;
            $item_name = $record->master_item_name;
            $item_type = $record->master_item_type;
            $item_opt = $record->master_item_opt;
            $item_class = $record->master_item_class;
            $barcode = $record->master_item_barcode;
            $button = '<div class="btn-group" role="group">
                            <button class="btn btn-sm btn-falcon-primary dropdown-toggle" id="btnGroupVerticalDrop2"
                                type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-Option="false"><span
                                    class="fas fa-align-left me-1" data-fa-transform="shrink-3"></span>Menu</button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                                <button class="dropdown-item" data-bs-toggle="modal"
                                    data-bs-target="#modal-master-barang-xl" id="button-update-deskripsi-product"
                                    data-code="' . $record->master_item_code . '"><span class="far fa-edit"></span>
                                    Update Deskripsi Product</button>
                                <div class="dropdown-divider"></div>
                                <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-cabang"
                                    // id="button-data-barang-cabang" data-code="' . $record->master_item_code . '"><span
                                        class="fas fa-file-import"></span> -
                                    Import Excel</button>
                            </div>
                        </div>';
            // $ruangan = DB::table('tbl_nomor_ruangan_cabang')->where('id_nomor_ruangan_cbaang', $record->id_nomor_ruangan_cbaang)->first();
            if ($record->master_item_pic == "") {
                $gambar = '<div class="avatar avatar-3xl"> <img src="' . asset("img/product.png") . '" alt="" /> </div>';
            } else {
                $gambar = '<div class="avatar avatar-3xl"> <img src="' . Storage::url($record->master_item_pic) . '" alt="" /> </div>';
            }
            if ($record->master_item_status == 0) {
                $status = '<span class="badge bg-danger">Belum Aktif</span>';
            } elseif ($record->master_item_status == 1) {
                $status = '<span class="badge bg-primary">Aktif</span>';
            }
            if ($record->master_item_class == 'BHP') {
                $class = '<span class="text-warning">Bahan Habis Pakai</span>';
            } elseif ($record->master_item_class == 'BTHP') {
                $class = '<span class="text-success">Bahan Tak Habis Pakai</span>';
            } else {
                $class = '<span class="text-danger">Tidak ditemukan</span>';
            }

            $data_arr[] = array(
                "id" => $id,
                "item_code" => $item_code,
                "item_name" => $item_name,
                "item_type" => $item_type,
                "item_opt" => $item_opt,
                "item_class" => $class,
                "item_status" => $status,
                "barcode" => $barcode,
                "gambar" => $gambar,
                "btn" => $button
            );
        }

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr
        );

        echo json_encode($response);
        exit;
    }
    public function master_logistik_add_item(Request $request)
    {
        return view('app-logistik.master.form.form-add-item');
    }
    public function master_logistik_add_item_upload_file(Request $request)
    {
        $receiver = new FileReceiver('file', $request, HandlerFactory::classFromRequest($request));
        if (!$receiver->isUploaded()) {
            // file not uploaded
        }
        $fileReceived = $receiver->receive(); // receive file
        if ($fileReceived->isFinished()) { // file uploading is complete / all chunks are uploaded
            $file = $fileReceived->getFile(); // get file
            $extension = $file->getClientOriginalExtension();
            $fileName = str_replace('.' . $extension, '', $file->getClientOriginalName()); //file name without extenstion
            $fileName .= '_' . md5(time()) . '.' . $extension; // a unique file name
            $disk = Storage::disk(config('filesystems.default'));
            $path = $disk->putFileAs('public/logistik/data_item/' . auth::user()->access_cabang, $file, $fileName);
            // $path1 = $disk('videos', $file, $fileName);
            // delete chunked file
            unlink($file->getPathname());
            return [
                'path' => Storage::url('logistik/data_item/' . auth::user()->access_cabang . '/' . $fileName),
                'filename' => $fileName
            ];
        }
        // otherwise return percentage informatoin
        $handler = $fileReceived->handler();
        return [
            'done' => $handler->getPercentageDone(),
            'status' => true
        ];
    }
    public function master_logistik_add_item_clear_file(Request $request)
    {
        Storage::delete('public/logistik/data_item/' . auth::user()->access_cabang . '/' . $request->link);
        return 'ok';
    }
    public function master_logistik_save_item(Request $request)
    {
        if ($request->link == null) {
            $link = null;
        } else {
            $link = 'logistik/data_item/' . Auth::user()->access_cabang . '/' . $request->link;
        }
        $total = DB::table('master_item')->count();
        try {
            DB::table('master_item')->insert([
                'master_item_code' => str::uuid() . '-' . str_pad($total + 1, 10, '0', STR_PAD_LEFT),
                'master_item_name' => $request->name,
                'master_item_type' => $request->type,
                'master_item_class' => $request->class,
                'master_item_opt' => $request->satuan,
                'master_item_barcode' => $request->barcode,
                'master_item_status' => 1,
                'master_item_pic' => $link,
                'created_at' => now()
            ]);
            return '<button class="btn btn-outline-success">Berhasil</button>';
        } catch (\Throwable $e) {
            return 0;
        }
    }
    public function master_logistik_save_item_upload_file(Request $request)
    {
        return view('app-logistik.master.form.form-upload-file-item');
    }
    public function master_logistik_proses_item_upload_file(Request $request)
    {
        Excel::import(new ItemsImport('class', 'brg'), request()->file('file'));
        return redirect()->back()->withSuccess('Great! Berhasil Menambahkan Data Perusahaan');
    }
    // MASTER PRODUCT
    public function master_logistik_product($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $data = DB::table('pem_pr_req')->orderBy('id_pem_pr_req', 'DESC')->get();
            return view('app-logistik.master.master-product', ['akses' => $akses, 'code' => $id, 'data' => $data]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function master_logistik_data_product(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value

        // Total records
        $totalRecords = DB::table('log_m_product')->count();
        $totalRecordswithFilter = DB::table('log_m_product')->select('count(*) as allcount')->where('log_m_product_name', 'like', '%' . $searchValue . '%')->count();

        // Fetch records
        $records = DB::table('log_m_product')->orderBy('id_log_m_product', $columnSortOrder)
            ->join('log_m_class', 'log_m_class.log_m_class_code', '=', 'log_m_product.log_m_class_code')
            ->join('log_m_type', 'log_m_type.log_m_type_code', '=', 'log_m_product.log_m_type_code')
            ->where('log_m_product.log_m_product_name', 'like', '%' . $searchValue . '%')
            ->select('log_m_product.*', 'log_m_class.*', 'log_m_type.*')
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data_arr = array();
        // $no = 1;
        foreach ($records as $record) {
            $id = $record->id_log_m_product;
            $id_product = $record->log_m_product_code;
            $nama_product = $record->log_m_product_name;
            $class = $record->log_m_class_name;
            $type = $record->log_m_type_name;
            $qr = $record->log_m_product_name;
            $button = '<div class="btn-group" role="group">
                            <button class="btn btn-sm btn-falcon-primary dropdown-toggle" id="btnGroupVerticalDrop2"
                                type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-Option="false"><span
                                    class="fas fa-align-left me-1" data-fa-transform="shrink-3"></span>Menu</button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop2">
                                <button class="dropdown-item" data-bs-toggle="modal"
                                    data-bs-target="#modal-product-xl" id="button-update-deskripsi-product"
                                    data-code="' . $record->log_m_product_code . '"><span class="far fa-edit"></span>
                                    Update Deskripsi Product</button>
                                <div class="dropdown-divider"></div>
                                <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-product"
                                     id="button-data-barang-cabang" data-code="' . $record->log_m_product_code . '"><span
                                        class="fas fa-file-import"></span> -
                                    Import Excel</button>
                            </div>
                        </div>';
            // $ruangan = DB::table('tbl_nomor_ruangan_cabang')->where('id_nomor_ruangan_cbaang', $record->id_nomor_ruangan_cbaang)->first();
            if ($record->log_m_product_file == "") {
                $gambar = '<div class="avatar avatar-3xl"> <img src="' . asset("img/product.png") . '" alt="" /> </div>';
            } else {
                $gambar = '<div class="avatar avatar-3xl"> <img src="' . Storage::url($record->log_m_product_file) . '" alt="" /> </div>';
            }
            if ($record->log_m_product_status == 0) {
                $status = '<span class="text-danger">Belum Aktif</span>';
            } elseif ($record->log_m_product_status == 1) {
                $status = '<span class="text-primary">Aktif</span>';
            }


            $data_arr[] = array(
                "id" => $id,
                "id_product" => $id_product,
                "nama_product" => $nama_product,
                "class" => $class,
                "type" => $type,
                "status" => $status,
                "qr" => $qr,
                "gambar" => $gambar,
                "btn" => $button
            );
        }

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr
        );

        echo json_encode($response);
        exit;
    }
    public function master_logistik_add_product(Request $request)
    {
        $type = DB::table('log_m_type')->get();
        $class = DB::table('log_m_class')->get();
        return view('app-logistik.master.form.form-add-product', ['type' => $type, 'class' => $class]);
    }
    public function master_logistik_add_product_upload_file(Request $request)
    {
        $receiver = new FileReceiver('file', $request, HandlerFactory::classFromRequest($request));
        if (!$receiver->isUploaded()) {
            // file not uploaded
        }
        $fileReceived = $receiver->receive(); // receive file
        if ($fileReceived->isFinished()) { // file uploading is complete / all chunks are uploaded
            $file = $fileReceived->getFile(); // get file
            $extension = $file->getClientOriginalExtension();
            $fileName = str_replace('.' . $extension, '', $file->getClientOriginalName()); //file name without extenstion
            $fileName .= '_' . md5(time()) . '.' . $extension; // a unique file name
            $disk = Storage::disk(config('filesystems.default'));
            $path = $disk->putFileAs('public/logistik/data_product/' . auth::user()->access_cabang, $file, $fileName);
            // $path1 = $disk('videos', $file, $fileName);
            // delete chunked file
            unlink($file->getPathname());
            return [
                'path' => Storage::url('logistik/data_product/' . auth::user()->access_cabang . '/' . $fileName),
                'filename' => $fileName
            ];
        }
        // otherwise return percentage informatoin
        $handler = $fileReceived->handler();
        return [
            'done' => $handler->getPercentageDone(),
            'status' => true
        ];
    }
    public function master_logistik_add_product_clear_file(Request $request)
    {
        Storage::delete('public/logistik/data_product/' . auth::user()->access_cabang . '/' . $request->link);
        return 'ok';
    }
    public function master_logistik_save_product(Request $request)
    {
        if ($request->link == null) {
            $link = null;
        } else {
            $link = 'logistik/data_product/' . Auth::user()->access_cabang . '/' . $request->link;
        }
        $total = DB::table('log_m_product')->count();
        try {
            DB::table('log_m_product')->insert([
                'log_m_product_code' => 'PRO' . str_pad($total + 1, 10, '0', STR_PAD_LEFT),
                'log_m_product_name' => $request->nama_product,
                'log_m_class_code' => $request->klasifikasi,
                'log_m_type_code' => $request->jenis,
                'log_m_product_status' => 1,
                'log_m_product_qr' => str::uuid(),
                'log_m_product_file' => $link,
                'created_at' => now()
            ]);
            return '<button class="btn btn-outline-success">Berhasil</button>';
        } catch (\Throwable $e) {
            return 0;
        }
    }
    public function master_logistik_upload_file_product(Request $request)
    {
        return view('app-logistik.master.form.form-upload-file-product');
    }
    public function master_logistik_proses_product_upload_file(Request $request)
    {
        Excel::import(new ProductImport($request->type, 454), request()->file('file'));
        return redirect()->back()->withSuccess('Great! Berhasil Menambahkan Data Perusahaan');
    }
    public function master_logistik_add_desc_product(Request $request)
    {
        $data = DB::table('log_m_product_desc')->where('log_m_product_code', $request->code)->first();
        return view('app-logistik.master.form.form-add-product-desc', [
            'code' => $request->code,
            'data' => $data
        ]);
    }
    public function master_logistik_save_desc_product(Request $request)
    {
        $cek = DB::table('log_m_product_desc')->where('log_m_product_code', $request->code)->first();
        if ($cek) {
            DB::table('log_m_product_desc')->where('log_m_product_code', $request->code)->update([
                'log_m_product_desc_text' => $request->text,
                'updated_at' => now()
            ]);
        } else {
            DB::table('log_m_product_desc')->insert([
                'log_m_product_code' => $request->code,
                'log_m_product_desc_text' => $request->text,
                'created_at' => now()
            ]);
        }
        return 123;
    }
}
