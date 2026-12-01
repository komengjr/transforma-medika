<?php

namespace App\Http\Controllers\Farmasi;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PhpParser\Node\Stmt\TryCatch;

class FarmasiController extends Controller
{
    /**
     * Helper penjurnalan otomatis (Double-Entry: Debit harus sama dengan Kredit)
     */
    private function catatJurnalKeuangan(
        string $tipe,
        string $refCode,
        string $tanggal,
        string $deskripsi,
        array $barisJurnal,
        ?string $userName = null
    ): string {
        $totalDebit  = 0.0;
        $totalKredit = 0.0;
        $rowsDetail  = [];

        $jurnalCode = 'JRN-' . date('YmdHis') . '-' . rand(100, 999);

        foreach ($barisJurnal as $row) {
            $nominal = round((float) ($row['nominal'] ?? 0), 2);
            if ($nominal <= 0) {
                continue;
            }

            $posisi = strtoupper((string) ($row['posisi'] ?? 'DEBIT'));
            if ($posisi === 'DEBIT') {
                $totalDebit = round($totalDebit + $nominal, 2);
            } elseif ($posisi === 'KREDIT') {
                $totalKredit = round($totalKredit + $nominal, 2);
            } else {
                throw new \Exception("Posisi jurnal tidak valid: {$posisi}");
            }

            $rowsDetail[] = [
                'farm_jurnal_code' => $jurnalCode,
                'farm_akun_code'   => (string) $row['akun_code'],
                'farm_akun_name'   => (string) $row['akun_name'],
                'farm_posisi'      => $posisi,
                'farm_nominal'     => $nominal,
                'farm_keterangan'  => $row['keterangan'] ?? $deskripsi,
                'created_at'       => now(),
                'updated_at'       => now(),
            ];
        }

        if (empty($rowsDetail) || $totalDebit <= 0 || abs($totalDebit - $totalKredit) > 0.01) {
            throw new \Exception("Jurnal tidak seimbang (Debit: {$totalDebit}, Kredit: {$totalKredit}).");
        }

        DB::table('farm_jurnal_umum')->insert([
            'farm_jurnal_code'      => $jurnalCode,
            'farm_jurnal_date'      => $tanggal,
            'farm_jurnal_tipe'      => $tipe,
            'farm_jurnal_ref_code'  => $refCode,
            'farm_jurnal_deskripsi' => $deskripsi,
            'farm_total_debit'      => $totalDebit,
            'farm_total_kredit'     => $totalKredit,
            'farm_jurnal_status'    => 'POSTED',
            'created_by'            => $userName ?? (Auth::user()->name ?? 'Sistem'),
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);

        DB::table('farm_jurnal_detail')->insert($rowsDetail);

        return $jurnalCode;
    }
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
    // PENJUALAN NON RESEP
    public function menu_farmasi_order_internal($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            return view('app-farmasi.menu-farmasi.order-list-pasien-internal', ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function getOrderInternalData(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        $kategori  = $request->input('kategori_layanan');
        $keyword   = $request->input('keyword');

        // 1. Query ke tabel medical_registrasi dengan relasinya
        $query = DB::table('medical_registrasi as r')
            ->join('medical_patient as p', 'r.pasien_id', '=', 'p.id')
            ->leftJoin('medical_master_doctor as d', 'r.doctor_poli_id', '=', 'd.id')
            ->leftJoin('medical_master_ruangan as ru', 'r.ruangan_id', '=', 'ru.id')
            ->leftJoin('medical_master_poli as po', 'r.poli_id', '=', 'po.id')
            // =========================================================================
            // FILTER UTAMA: HANYA TAMPILKAN JIKA PASIEN MEMILIKI ORDER RESEP OBAT
            // =========================================================================
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('medical_ranap_resep as rr')
                    ->whereColumn('rr.registrasi_id', 'r.id');
            })
            ->select(
                'r.id as registrasi_id',
                'r.no_registrasi',
                'r.tanggal_registrasi as tgl_order',
                'p.nama as nama_pasien',
                'p.pid',
                'r.jenis_layanan as kategori',
                DB::raw('COALESCE(ru.nama_ruangan, po.nama_poli, "IGD / Non-Ruangan") as nama_ruangan'),
                DB::raw('COALESCE(d.nama_lengkap, "-") as nama_dokter'),
                'r.status_kunjungan as status_order'
            );

        // 2. Filter Rentang Tanggal
        if (!empty($startDate) && !empty($endDate)) {
            $query->whereDate('r.tanggal_registrasi', '>=', $startDate)
                ->whereDate('r.tanggal_registrasi', '<=', $endDate);
        }

        // 3. Filter Kategori (Konversi nilai frontend ke ENUM tabel)
        if (!empty($kategori) && $kategori !== 'ALL') {
            $enumLayanan = $kategori;
            if ($kategori === 'RANAP') {
                $enumLayanan = 'RAWAT_INAP';
            } elseif ($kategori === 'POLIKLINIK') {
                $enumLayanan = 'RAWAT_JALAN';
            }
            $query->where('r.jenis_layanan', $enumLayanan);
        }

        // 4. Filter Pencarian Keyword (No Reg, Nama Pasien, RM)
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('r.no_registrasi', 'LIKE', "%{$keyword}%")
                    ->orWhere('p.nama', 'LIKE', "%{$keyword}%")
                    ->orWhere('p.pid', 'LIKE', "%{$keyword}%");
            });
        }

        // Ambil data terbaru di atas
        $data = $query->orderBy('r.tanggal_registrasi', 'DESC')->get();

        // 5. Format kembalian DataTables
        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $data->count(),
            'recordsFiltered' => $data->count(),
            'data'            => $data
        ]);
    }

    public function getDetailOrderInternal(Request $request)
    {
        $registrasiId = $request->input('registrasi_id');
        $kategori     = $request->input('kategori'); // RAWAT_INAP, RAWAT_JALAN, atau IGD

        try {
            // Catatan: Jika resep IGD/Poli memiliki tabel yang berbeda (misal: medical_rajal_resep),
            // Anda dapat menggunakan kondisi IF($kategori == 'RAWAT_JALAN') di sini.
            // Untuk saat ini disesuaikan dengan tabel resep rawat inap yang kita bangun sebelumnya.
            $dataObat = DB::table('medical_ranap_resep as rr')
                ->join('farm_data_obat as fo', 'rr.farm_data_obat_code', '=', 'fo.farm_data_obat_code')
                ->select(
                    'fo.farm_data_obat_code', // <--- TAMBAHKAN INI
                    'fo.farm_data_obat_name as nama_obat',
                    'rr.qty',
                    'rr.signa',
                    'rr.harga'
                )
                ->where('rr.registrasi_id', $registrasiId)
                ->get();

            return response()->json([
                'success' => true,
                'data'    => $dataObat
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail order obat: ' . $e->getMessage()
            ]);
        }
    }
    // PENJUALAN NON RESEP
    public function penjualan_non_resep($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $gudangCode = 'GDG-UTAMA';

            // 1. Subquery harga jual default & aktif
            $hargaExpr = \Illuminate\Support\Facades\Schema::hasColumn('farm_data_obat_sale', 'farm_data_obat_sale_sell')
                ? 'MAX(farm_data_obat_sale_sell)'
                : '0';

            $hargaQuery = DB::table('farm_data_obat_sale')
                ->select('farm_data_obat_code', DB::raw("COALESCE({$hargaExpr}, 0) as harga_katalog"));

            if (\Illuminate\Support\Facades\Schema::hasColumn('farm_data_obat_sale', 'is_default')) {
                $hargaQuery->where('is_default', 1);
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('farm_data_obat_sale', 'is_active')) {
                $hargaQuery->where('is_active', 1);
            }
            $hargaSub = $hargaQuery->groupBy('farm_data_obat_code');

            // 2. Subquery stok gudang utama
            $stokExpr = \Illuminate\Support\Facades\Schema::hasColumn('farm_gudang_stok', 'farm_stok_qty')
                ? 'SUM(farm_stok_qty)'
                : '0';

            $stokQuery = DB::table('farm_gudang_stok')
                ->select('farm_data_obat_code', DB::raw("COALESCE({$stokExpr}, 0) as stok_katalog"));

            if (\Illuminate\Support\Facades\Schema::hasColumn('farm_gudang_stok', 'farm_gudang_code')) {
                $stokQuery->where('farm_gudang_code', '=', $gudangCode);
            }
            $stokSub = $stokQuery->groupBy('farm_data_obat_code');

            // 3. Query utama katalog obat non resep
            $obatQuery = DB::table('farm_data_obat as o')
                ->leftJoinSub($hargaSub, 's', function ($join) {
                    $join->on('s.farm_data_obat_code', '=', 'o.farm_data_obat_code');
                })
                ->leftJoinSub($stokSub, 'st', function ($join) {
                    $join->on('st.farm_data_obat_code', '=', 'o.farm_data_obat_code');
                });

            if (\Illuminate\Support\Facades\Schema::hasColumn('farm_data_obat', 'is_active')) {
                $obatQuery->where('o.is_active', 1);
            }

            $data = $obatQuery
                ->select(
                    'o.*',
                    DB::raw('COALESCE(s.harga_katalog, 0) as harga_katalog'),
                    DB::raw('COALESCE(st.stok_katalog, 0) as stok_katalog')
                )
                ->orderBy('o.farm_data_obat_name', 'asc')
                ->get();

            return view('app-farmasi.penjualan.penjualan-non-resep', [
                'data'  => $data,
                'akses' => $akses,
                'code'  => $id,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function penjualan_non_resep_cari_data(Request $request)
    {
        $gudangCode = $request->gudang_code ?? 'GDG-UTAMA';
        $kodeObat   = $request->code;
        $penjaminId = $request->penjamin_id;
        $subPenjaminId = $request->sub_penjamin_id;

        $obat = DB::table('farm_data_obat')
            ->where('farm_data_obat_code', $kodeObat)
            ->first();

        if (!$obat) {
            return response()->json([
                'status'  => 'not_found',
                'message' => 'Data obat tidak ditemukan.',
                'harga'   => 0,
                'stok'    => 0,
            ]);
        }

        $harga = 0;

        // 1. Cek harga berdasarkan Sub Penjamin (jika dipilih)
        if (!empty($subPenjaminId)) {
            $harga = (float) DB::table('farm_data_obat_sale')
                ->where('farm_data_obat_code', $kodeObat)
                ->where('sub_penjamin_id', $subPenjaminId)
                ->where('is_active', 1)
                ->orderByDesc('id_farm_data_obat_sale')
                ->value('farm_data_obat_sale_sell');
        }

        // 2. Cek harga berdasarkan Penjamin Utama (jika ada & belum ketemu)
        if ($harga <= 0 && !empty($penjaminId)) {
            $harga = (float) DB::table('farm_data_obat_sale')
                ->where('farm_data_obat_code', $kodeObat)
                ->where('penjamin_id', $penjaminId)
                ->whereNull('sub_penjamin_id')
                ->where('is_active', 1)
                ->orderByDesc('id_farm_data_obat_sale')
                ->value('farm_data_obat_sale_sell');
        }

        // 3. Ambil harga default dari farm_data_obat_sale
        if ($harga <= 0) {
            $harga = (float) DB::table('farm_data_obat_sale')
                ->where('farm_data_obat_code', $kodeObat)
                ->where('is_default', 1)
                ->where('is_active', 1)
                ->orderByDesc('id_farm_data_obat_sale')
                ->value('farm_data_obat_sale_sell');
        }

        // 4. Fallback ke harga beli terakhir dari penerimaan barang (jika harga default belum diset)
        if ($harga <= 0) {
            $harga = (float) DB::table('farm_penerimaan_barang_detail as d')
                ->join('farm_penerimaan_barang as g', 'g.farm_grn_code', '=', 'd.farm_grn_code')
                ->where('d.farm_data_obat_code', $kodeObat)
                ->where('g.farm_grn_status', 'POSTED')
                ->orderBy('g.farm_grn_date', 'desc')
                ->orderBy('d.id_grn_detail', 'desc')
                ->value('d.farm_grn_harga_beli');
        }

        if (!$harga || $harga <= 0) {
            return response()->json([
                'status'  => 'no_price',
                'message' => 'Setting harga terlebih dahulu.',
                'harga'   => 0,
                'stok'    => 0,
            ]);
        }

        $stok = (int) DB::table('farm_gudang_stok')
            ->where('farm_gudang_code', $gudangCode)
            ->where('farm_data_obat_code', $kodeObat)
            ->sum('farm_stok_qty');

        return response()->json([
            'status' => 'ok',
            'harga'  => $harga,
            'stok'   => max($stok, 0),
        ]);
    }
    public function penjualan_non_resep_save_data(Request $request)
    {
        try {
            $cek = DB::table('farm_list_log')->where('farm_list_log_reg', $request->no_reg)->where('farm_data_obat_code', $request->namaObat)->first();
            if ($cek) {
                DB::table('farm_list_log')->where('farm_list_log_reg', $request->no_reg)->where('farm_data_obat_code', $request->namaObat)->update([
                    'farm_list_log_qty' => $request->jumlahObat + $cek->farm_list_log_qty,
                ]);
            } else {
                DB::table('farm_list_log')->insert([
                    'farm_list_log_code' => str::uuid(),
                    'farm_list_log_reg' => $request->no_reg,
                    'farm_data_obat_code' => $request->namaObat,
                    'farm_list_log_qty' => $request->jumlahObat,
                    'farm_list_log_harga' => $request->hargaObat,
                    'created_at' => now()
                ]);
            }
            $data = DB::table('farm_list_log')->join('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_list_log.farm_data_obat_code')
                ->where('farm_list_log_reg', $request->no_reg)->get();
            return view('app-farmasi.penjualan.non-resep.table-list-obat', ['data' => $data]);
        } catch (\Throwable $e) {
            return 0;
        }
    }
    public function penjualan_non_resep_remove_data(Request $request)
    {
        DB::table('farm_list_log')->where('farm_list_log_code', $request->code)->delete();
        $data = DB::table('farm_list_log')->join('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_list_log.farm_data_obat_code')
            ->where('farm_list_log_reg', $request->no_reg)->get();
        return view('app-farmasi.penjualan.non-resep.table-list-obat', ['data' => $data]);
    }
    public function penjualan_non_resep_show_data_list(Request $request)
    {
        $list = DB::table('farm_list_log')
            ->join('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_list_log.farm_data_obat_code')
            ->where('farm_list_log_reg', $request->code)
            ->get();
        return view('app-farmasi.penjualan.non-resep.form-data-list', [
            'code' => $request->code,
            'list' => $list
        ]);
    }
    public function penjualan_non_resep_payment_data_list(Request $request)
    {
        return view('app-farmasi.penjualan.non-resep.form-pembayaran');
    }
    public function penjualan_non_resep_payment_pilih(Request $request)
    {
        $total = DB::table('farm_list_log')->select(DB::raw('SUM(farm_list_log_harga * farm_list_log_qty) as total'))
            ->where('farm_list_log_reg', $request->code)->first();
        return view('app-farmasi.penjualan.non-resep.form-pembayaran-method', [
            'key' => $request->key,
            'total' => $total,
            'code' => $request->code
        ]);
    }
    public function penjualan_non_resep_payment_confrim(Request $request)
    {
        $gudangCode = $request->gudang_code ?? 'GDG-UTAMA';
        $petugas = auth()->user()->name ?? auth()->user()->email ?? 'SYSTEM';

        DB::transaction(function () use ($request, $gudangCode, $petugas) {
            if ($request->method_payment == 'cod') {
                $order = DB::table('farm_order_data')
                    ->where('farm_order_data_code', $request->no_reg)
                    ->first();

                if (!$order) {
                    DB::table('farm_order_data')->insert([
                        'farm_order_data_code' => $request->no_reg,
                        'farm_order_data_date' => now(),
                        'farm_order_data_type' => 'NON RESEP',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $list = DB::table('farm_list_log')
                    ->join('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_list_log.farm_data_obat_code')
                    ->where('farm_list_log_reg', $request->no_reg)
                    ->get();

                foreach ($list as $value) {
                    $qtyButuh = (int) ($value->farm_list_log_qty ?? 0);
                    if ($qtyButuh <= 0) {
                        continue;
                    }

                    $cek = DB::table('farm_order_data_list')
                        ->where('farm_order_data_code', $request->no_reg)
                        ->where('farm_data_obat_code', $value->farm_data_obat_code)
                        ->first();

                    if ($cek) {
                        continue;
                    }

                    DB::table('farm_order_data_list')->insert([
                        'farm_order_data_list_code' => (string) Str::uuid(),
                        'farm_order_data_code' => $request->no_reg,
                        'farm_data_obat_code' => $value->farm_data_obat_code,
                        'farm_order_data_list_price' => $value->farm_list_log_harga,
                        'farm_order_data_list_qty' => $qtyButuh,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    // Ambil batch dengan tanggal kadaluarsa (exp) paling pendek terlebih dahulu (FEFO)
                    $batches = DB::table('farm_gudang_stok')
                        ->where('farm_gudang_code', $gudangCode)
                        ->where('farm_data_obat_code', $value->farm_data_obat_code)
                        ->where('farm_stok_qty', '>', 0)
                        ->orderBy('farm_exp_date', 'asc')
                        ->orderBy('id_gudang_stok', 'asc')
                        ->lockForUpdate()
                        ->get();

                    $sisaKebutuhan = $qtyButuh;

                    foreach ($batches as $batch) {
                        if ($sisaKebutuhan <= 0) {
                            break;
                        }

                        $stokAwal = (int) $batch->farm_stok_qty;
                        $qtyKeluar = min($stokAwal, $sisaKebutuhan);
                        $stokAkhir = $stokAwal - $qtyKeluar;

                        DB::table('farm_gudang_stok')
                            ->where('id_gudang_stok', $batch->id_gudang_stok)
                            ->update([
                                'farm_stok_qty' => $stokAkhir,
                                'updated_at' => now(),
                            ]);

                        DB::table('farm_gudang_mutasi')->insert([
                            'farm_gudang_code' => $gudangCode,
                            'farm_data_obat_code' => $value->farm_data_obat_code,
                            'farm_batch_no' => $batch->farm_batch_no,
                            'farm_exp_date' => $batch->farm_exp_date,
                            'farm_mutasi_jenis' => 'KELUAR_NON_RESEP',
                            'farm_mutasi_ref_code' => $request->no_reg,
                            'farm_stok_awal' => $stokAwal,
                            'farm_qty_masuk' => 0,
                            'farm_qty_keluar' => $qtyKeluar,
                            'farm_stok_akhir' => $stokAkhir,
                            'farm_mutasi_keterangan' => 'Penjualan Non-Resep #' . $request->no_reg . ' (' . $value->farm_data_obat_name . ')',
                            'created_by' => $petugas,
                            'created_at' => now(),
                        ]);

                        $sisaKebutuhan -= $qtyKeluar;
                    }

                    if ($sisaKebutuhan > 0) {
                        throw new \RuntimeException(
                            'Stok batch untuk obat ' . $value->farm_data_obat_name . ' tidak mencukupi (kurang ' . $sisaKebutuhan . ').'
                        );
                    }
                }
            } else {
                # code...
            }
        });

        $list = DB::table('farm_list_log')
            ->join('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_list_log.farm_data_obat_code')
            ->where('farm_list_log_reg', $request->no_reg)
            ->get();

        $logoPath = public_path('img/logo.png');
        $image = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : null;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('app-farmasi.penjualan.non-resep.report.report-invoice', [
            'no_reg' => $request->no_reg,
            'list' => $list,
            'image' => $image,
        ])
            ->setPaper('a6', 'portrait')
            ->setOptions([
                'defaultFont' => 'Helvetica',
                'isRemoteEnabled' => true,
            ]);

        $pdf->render();

        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->get_font('helvetica', 'bold');
        $canvas->page_text(255, 406, '{PAGE_NUM}/{PAGE_COUNT}', $font, 7, [100, 116, 139]);

        return base64_encode($pdf->output());
    }
    // PENJUALAN NON RESEP
    public function penjualan_farmasi_resep($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $gudangCode = 'GDG-UTAMA';
            $doctor = DB::table('master_doctor')->get();

            // 1. Subquery harga jual default & aktif
            $hargaExpr = \Illuminate\Support\Facades\Schema::hasColumn('farm_data_obat_sale', 'farm_data_obat_sale_sell')
                ? 'MAX(farm_data_obat_sale_sell)'
                : '0';

            $hargaQuery = DB::table('farm_data_obat_sale')
                ->select('farm_data_obat_code', DB::raw("COALESCE({$hargaExpr}, 0) as harga_katalog"));

            if (\Illuminate\Support\Facades\Schema::hasColumn('farm_data_obat_sale', 'is_default')) {
                $hargaQuery->where('is_default', 1);
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('farm_data_obat_sale', 'is_active')) {
                $hargaQuery->where('is_active', 1);
            }
            $hargaSub = $hargaQuery->groupBy('farm_data_obat_code');

            // 2. Subquery stok gudang utama
            $stokExpr = \Illuminate\Support\Facades\Schema::hasColumn('farm_gudang_stok', 'farm_stok_qty')
                ? 'SUM(farm_stok_qty)'
                : '0';

            $stokQuery = DB::table('farm_gudang_stok')
                ->select('farm_data_obat_code', DB::raw("COALESCE({$stokExpr}, 0) as stok_katalog"));

            if (\Illuminate\Support\Facades\Schema::hasColumn('farm_gudang_stok', 'farm_gudang_code')) {
                $stokQuery->where('farm_gudang_code', '=', $gudangCode);
            }
            $stokSub = $stokQuery->groupBy('farm_data_obat_code');

            // 3. Query utama katalog obat resep
            $obatQuery = DB::table('farm_data_obat as o')
                ->leftJoinSub($hargaSub, 's', function ($join) {
                    $join->on('s.farm_data_obat_code', '=', 'o.farm_data_obat_code');
                })
                ->leftJoinSub($stokSub, 'st', function ($join) {
                    $join->on('st.farm_data_obat_code', '=', 'o.farm_data_obat_code');
                });

            if (\Illuminate\Support\Facades\Schema::hasColumn('farm_data_obat', 'is_active')) {
                $obatQuery->where('o.is_active', 1);
            }

            $data = $obatQuery
                ->select(
                    'o.*',
                    DB::raw('COALESCE(s.harga_katalog, 0) as harga_katalog'),
                    DB::raw('COALESCE(st.stok_katalog, 0) as stok_katalog')
                )
                ->orderBy('o.farm_data_obat_name', 'asc')
                ->get();

            return view('app-farmasi.penjualan.penjualan-resep', [
                'data'   => $data,
                'doctor' => $doctor,
                'akses'  => $akses,
                'code'   => $id,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function penjualan_resep_cari_data(Request $request)
    {
        try {
            $data = DB::table('farm_data_obat')
                ->join('farm_data_obat_sale', 'farm_data_obat_sale.farm_data_obat_code', '=', 'farm_data_obat.farm_data_obat_code')
                ->where('farm_data_obat.farm_data_obat_code', $request->code)->first();
            return $data->farm_data_obat_sale_sell;
        } catch (\Throwable $e) {
            return 0;
        }
    }
    public function penjualan_resep_show_data_list(Request $request)
    {
        $rawItems = $request->input('items', []);

        $list = collect($rawItems)->map(function ($item) {
            $code   = $item['code'] ?? '';
            $harga  = (float) ($item['harga'] ?? 0);
            $jumlah = (int) ($item['jumlah'] ?? 0);

            $obat = !empty($code)
                ? DB::table('farm_data_obat')->where('farm_data_obat_code', $code)->first()
                : null;

            return (object) [
                'farm_data_obat_code' => $code,
                'farm_data_obat_name' => $item['nama'] ?? ($obat->farm_data_obat_name ?? '-'),
                'farm_list_log_harga' => $harga,
                'farm_list_log_qty'   => $jumlah,
                'subtotal'            => $harga * $jumlah,
            ];
        });

        $dokter = !empty($request->namaDokter)
            ? DB::table('master_doctor')->where('master_doctor_code', $request->namaDokter)->first()
            : null;

        return view('app-farmasi.penjualan.resep.form-data-list', [
            'code'            => $request->code,
            'list'            => $list,
            'total'           => (float) $request->input('total', $list->sum('subtotal')),
            'noResep'         => $request->noResep,
            'namaPasien'      => $request->namaPasien,
            'namaDokter'      => $request->namaDokter,
            'namaDokterLabel' => $dokter->master_doctor_name ?? $request->namaDokter,
            'tglResep'        => $request->tglResep,
            'keteranganResep' => $request->keteranganResep,
        ]);
    }
    public function penjualan_resep_payment_data_list(Request $request)
    {
        return view('app-farmasi.penjualan.resep.form-pembayaran');
    }
    public function penjualan_resep_payment_pilih(Request $request)
    {
        $total = DB::table('farm_list_log')->select(DB::raw('SUM(farm_list_log_harga * farm_list_log_qty) as total'))
            ->where('farm_list_log_reg', $request->code)->first();
        return view('app-farmasi.penjualan.resep.form-pembayaran-method', [
            'key' => $request->key,
            'total' => $total,
            'code' => $request->code,
            "noResep" => $request->noResep,
            "namaPasien" => $request->namaPasien,
            "namaDokter" => $request->namaDokter,
            "tglResep" => $request->tglResep,
            "keteranganResep" => $request->keteranganResep,
        ]);
    }
    public function penjualan_resep_payment_confrim(Request $request)
    {
        $noReg = trim((string) ($request->no_reg ?: $request->code));
        $gudangCode = $request->input('gudang_code');
        $rawItems = $request->input('items', []);

        if ($noReg === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Nomor registrasi / transaksi tidak valid.',
            ], 422);
        }

        $items = collect($rawItems)
            ->filter(function ($item) {
                return !empty($item['code']) && ((int) ($item['jumlah'] ?? 0)) > 0;
            })
            ->map(function ($item) {
                $type = strtoupper((string) ($item['type'] ?? 'NON_RACIK'));
                $code = trim((string) $item['code']);
                $harga = max(0, (float) ($item['harga'] ?? 0));
                $jumlah = max(1, (int) ($item['jumlah'] ?? 1));

                $obat = $type === 'NON_RACIK'
                    ? DB::table('farm_data_obat')->where('farm_data_obat_code', $code)->first()
                    : null;

                $komposisi = collect($item['komposisi'] ?? [])
                    ->filter(fn($b) => !empty($b['code']) && ((int) ($b['jumlah'] ?? 0)) > 0)
                    ->map(function ($b) {
                        $bCode = trim((string) $b['code']);
                        $bHarga = max(0, (float) ($b['harga'] ?? 0));
                        $bQty = max(1, (int) ($b['jumlah'] ?? 1));
                        $bObat = DB::table('farm_data_obat')->where('farm_data_obat_code', $bCode)->first();

                        return [
                            'code'     => $bCode,
                            'nama'     => $b['nama'] ?? ($bObat->farm_data_obat_name ?? $bCode),
                            'harga'    => $bHarga,
                            'jumlah'   => $bQty,
                            'subtotal' => $bHarga * $bQty,
                        ];
                    })
                    ->values()
                    ->all();

                return (object) [
                    'type'                => $type,
                    'farm_data_obat_code' => $type === 'RACIKAN' ? null : $code,
                    'item_ref_code'       => $code,
                    'farm_data_obat_name' => $item['nama'] ?? ($obat->farm_data_obat_name ?? '-'),
                    'farm_list_log_harga' => $harga,
                    'farm_list_log_qty'   => $jumlah,
                    'jumlah_paket'        => max(1, (int) ($item['jumlah_paket'] ?? 1)),
                    'biaya_kemasan'       => max(0, (float) ($item['biaya_kemasan'] ?? 0)),
                    'jasa_racik'          => max(0, (float) ($item['jasa_racik'] ?? 0)),
                    'subtotal'            => $harga * $jumlah,
                    'komposisi'           => $komposisi,
                ];
            })
            ->values();

        if ($items->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Daftar obat resep kosong.',
            ], 422);
        }

        $kurangiStokGudang = function (string $obatCode, int $qtyKeluar) use ($gudangCode) {
            $query = DB::table('farm_gudang_stok')
                ->where('farm_data_obat_code', $obatCode);

            if (!empty($gudangCode)) {
                $query->where('farm_gudang_code', $gudangCode);
            }

            $stokRow = $query->orderByDesc('farm_stok_qty')->lockForUpdate()->first();

            if (!$stokRow) {
                throw new \RuntimeException("Data stok gudang untuk obat {$obatCode} tidak ditemukan.");
            }

            if ((int) $stokRow->farm_stok_qty < $qtyKeluar) {
                throw new \RuntimeException("Stok obat {$obatCode} tidak mencukupi (sisa: {$stokRow->farm_stok_qty}, dibutuhkan: {$qtyKeluar}).");
            }

            $updateQuery = DB::table('farm_gudang_stok')
                ->where('farm_data_obat_code', $stokRow->farm_data_obat_code);

            if (!empty($stokRow->farm_gudang_code)) {
                $updateQuery->where('farm_gudang_code', $stokRow->farm_gudang_code);
            } else {
                $updateQuery->whereNull('farm_gudang_code');
            }

            $updateQuery->decrement('farm_stok_qty', $qtyKeluar);
        };

        if (in_array($request->method_payment, ['cod', 'card'], true)) {
            try {
                DB::transaction(function () use ($request, $noReg, $items, $kurangiStokGudang) {
                    $order = DB::table('farm_order_data')
                        ->where('farm_order_data_code', $noReg)
                        ->first();

                    if (!$order) {
                        DB::table('farm_order_data')->insert([
                            'farm_order_data_code' => $noReg,
                            'farm_order_data_date' => now(),
                            'farm_order_data_type' => 'RESEP',
                            'created_at'           => now(),
                        ]);
                    }

                    $pasienExists = DB::table('farm_order_data_pasien')
                        ->where('farm_order_data_code', $noReg)
                        ->exists();

                    if (!$pasienExists) {
                        DB::table('farm_order_data_pasien')->insert([
                            'farm_order_data_pasien_code'    => (string) \Illuminate\Support\Str::uuid(),
                            'farm_order_data_code'         => $noReg,
                            'farm_order_data_pasien_name'  => $request->namaPasien,
                            'farm_order_data_pasien_date'  => $request->tglResep,
                            'farm_order_data_pasien_no'    => $request->noResep,
                            'farm_order_data_pasien_doctor' => $request->namaDokter,
                            'farm_order_data_pasien_desc'  => $request->keteranganResep,
                            'created_at'                   => now(),
                        ]);
                    }

                    foreach ($items as $value) {
                        if ($value->type === 'RACIKAN' && empty($value->komposisi)) {
                            throw new \RuntimeException("Komposisi bahan untuk racikan {$value->farm_data_obat_name} kosong.");
                        }

                        $listCode = (string) \Illuminate\Support\Str::uuid();

                        DB::table('farm_order_data_list')->insert([
                            'farm_order_data_list_code'  => $listCode,
                            'farm_order_data_code'       => $noReg,
                            'farm_data_obat_code'        => $value->farm_data_obat_code,
                            'farm_order_data_list_type'  => $value->type,
                            'farm_order_data_list_name'  => $value->farm_data_obat_name,
                            'farm_order_data_list_price' => $value->farm_list_log_harga,
                            'farm_order_data_list_qty'   => $value->farm_list_log_qty,
                            'farm_order_data_list_jasa'  => $value->biaya_kemasan + $value->jasa_racik,
                            'created_at'                 => now(),
                        ]);

                        if ($value->type === 'RACIKAN') {
                            foreach ($value->komposisi as $bahan) {
                                $kurangiStokGudang($bahan['code'], $bahan['jumlah']);
                            }
                        } elseif (!empty($value->farm_data_obat_code)) {
                            $kurangiStokGudang($value->farm_data_obat_code, $value->farm_list_log_qty);
                        }
                    }
                });
            } catch (\Throwable $e) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $e->getMessage(),
                ], 422);
            }
        }

        $list = DB::table('farm_order_data_list')
            ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_list.farm_data_obat_code')
            ->where('farm_order_data_list.farm_order_data_code', $noReg)
            ->select(
                'farm_order_data_list.*',
                DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_name, farm_data_obat.farm_data_obat_name) as farm_data_obat_name'),
                'farm_order_data_list.farm_order_data_list_price as farm_list_log_harga',
                'farm_order_data_list.farm_order_data_list_qty as farm_list_log_qty'
            )
            ->get();

        if ($list->isEmpty()) {
            $list = $items;
        }

        $pasien = DB::table('farm_order_data_pasien')
            ->where('farm_order_data_code', $noReg)
            ->first();

        $logoPath = public_path('img/logo.png');
        $image = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('app-farmasi.penjualan.resep.report.report-invoice-resep', [
            'no_reg'          => $noReg,
            'list'            => $list,
            'pasien'          => $pasien,
            'noResep'         => $request->noResep,
            'namaPasien'      => $request->namaPasien,
            'namaDokter'      => $request->namaDokter,
            'tglResep'        => $request->tglResep,
            'keteranganResep' => $request->keteranganResep,
            'method_payment'  => $request->method_payment,
            'image'           => $image,
        ])->setPaper('A6', 'potrait')->setOptions(['defaultFont' => 'Helvetica']);

        $pdf->render();
        $dompdf = $pdf->getDomPDF();
        $font = $dompdf->getFontMetrics()->get_font("helvetica", "bold");
        $dompdf->get_canvas()->page_text(245, 405, "{PAGE_NUM} / {PAGE_COUNT}", $font, 7, array(100, 116, 139));

        return base64_encode($pdf->output());
    }
    // PENJUALAN VERIFIKASI RESEP
    public function penjualan_verifikasi_dosis_resep(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $daftarResep = DB::table('farm_order_data')
                ->orderByDesc('created_at')
                ->get();

            $selectedCode = $request->query('no_resep') ?: ($daftarResep->first()->farm_order_data_code ?? $id);

            $resepInfo = DB::table('farm_order_data')
                ->where('farm_order_data_code', $selectedCode)
                ->first();

            $pasienInfo = DB::table('farm_order_data_pasien')
                ->where('farm_order_data_code', $selectedCode)
                ->first();

            $itemsResep = DB::table('farm_order_data_list')
                ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_list.farm_data_obat_code')
                ->where('farm_order_data_list.farm_order_data_code', $selectedCode)
                ->select(
                    'farm_order_data_list.*',
                    'farm_data_obat.farm_data_obat_name',
                    DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_name, farm_data_obat.farm_data_obat_name, farm_order_data_list.farm_data_obat_code, "Item Racikan") as nama_item_tampil'),
                    DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_type, "NON_RACIK") as tipe_item'),
                    DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_jasa, 0) as biaya_jasa')
                )
                ->get();

            $racikanDetails = collect();
            if (\Illuminate\Support\Facades\Schema::hasTable('farm_order_data_racikan_detail')) {
                $racikanDetails = DB::table('farm_order_data_racikan_detail')
                    ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_racikan_detail.farm_data_obat_code')
                    ->where('farm_order_data_racikan_detail.farm_order_data_code', $selectedCode)
                    ->select(
                        'farm_order_data_racikan_detail.*',
                        DB::raw('COALESCE(farm_data_obat.farm_data_obat_name, farm_order_data_racikan_detail.farm_data_obat_code) as nama_bahan')
                    )
                    ->get()
                    ->groupBy('farm_order_data_list_code');
            }

            return view('app-farmasi.penjualan.verifikasi-dosis-resep', [
                'akses'          => $akses,
                'code'           => $id,
                'selectedCode'   => $selectedCode,
                'daftarResep'    => $daftarResep,
                'resepInfo'      => $resepInfo,
                'pasienInfo'     => $pasienInfo,
                'itemsResep'     => $itemsResep,
                'racikanDetails' => $racikanDetails,
            ]);
        }

        return Redirect::to('dashboard/home');
    }

    // CETAK NOTA FARMASI
    public function penjualan_cetak_nota_farmmasi(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $orders = DB::table('farm_order_data')
                ->orderByDesc('farm_order_data_date')
                ->orderByDesc('created_at')
                ->get()
                ->map(function ($order) {
                    $jurnal = DB::table('farm_jurnal_umum')
                        ->where('farm_jurnal_ref_code', $order->farm_order_data_code)
                        ->where('farm_jurnal_tipe', 'PENJUALAN')
                        ->where('farm_jurnal_status', '!=', 'VOID')
                        ->orderByDesc('id_jurnal')
                        ->first();

                    $posted = (bool) $jurnal || !empty($order->is_posted) || !empty($order->no_jurnal);
                    $order->is_posted_jurnal = $posted;
                    $order->no_jurnal_display = $jurnal->farm_jurnal_code ?? ($order->no_jurnal ?? null);
                    $order->tgl_jurnal_display = $jurnal->farm_jurnal_date ?? ($order->posted_at ?? null);
                    return $order;
                });

            $coaQuery = DB::table('acc_master_coa_data')
                ->whereIn('acc_coa_data_opt', ['0', 0]);

            $coaCols = \Illuminate\Support\Facades\Schema::getColumnListing('acc_master_coa_data');
            if (in_array('acc_coa_data_status', $coaCols, true)) {
                $coaQuery->where(function ($q) {
                    $q->where('acc_coa_data_status', '1')
                        ->orWhere('acc_coa_data_status', 1)
                        ->orWhereRaw("LOWER(acc_coa_data_status) IN ('aktif', 'active')");
                });
            }

            $accounts = $coaQuery
                ->select(
                    'acc_coa_data_code',
                    'acc_master_coa_code',
                    'acc_coa_data_no as kode_akun',
                    'acc_coa_data_name as nama_akun',
                    'acc_coa_data_type',
                    'acc_coa_data_level'
                )
                ->orderBy('acc_coa_data_no')
                ->get();

            return view('app-farmasi.penjualan.percetakan-nota-farmasi', [
                'akses'    => $akses,
                'code'     => $id,
                'orders'   => $orders,
                'accounts' => $accounts,
            ]);
        }

        return Redirect::to('dashboard/home');
    }

    public function penjualan_post_jurnal_farmasi(Request $request)
    {
        $code       = trim((string) $request->input('code', ''));
        $akunDebit  = trim((string) $request->input('akun_debit', ''));
        $akunKredit = trim((string) $request->input('akun_kredit', ''));
        $keterangan = trim((string) $request->input('keterangan', ''));

        if ($code === '') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode order / nota tidak ditemukan.',
            ], 422);
        }

        if ($akunDebit === '' || $akunKredit === '') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Silakan pilih Akun Debit dan Akun Kredit terlebih dahulu.',
            ], 422);
        }

        if ($akunDebit === $akunKredit) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akun Debit dan Akun Kredit tidak boleh sama.',
            ], 422);
        }

        $coaDebit = DB::table('acc_master_coa_data')
            ->where('acc_coa_data_no', $akunDebit)
            ->whereIn('acc_coa_data_opt', ['0', 0])
            ->first();

        $coaKredit = DB::table('acc_master_coa_data')
            ->where('acc_coa_data_no', $akunKredit)
            ->whereIn('acc_coa_data_opt', ['0', 0])
            ->first();

        if (!$coaDebit || !$coaKredit) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akun COA tidak valid atau merupakan akun kepala (opt = 1).',
            ], 422);
        }

        $order = DB::table('farm_order_data')
            ->where('farm_order_data_code', $code)
            ->first();

        if (!$order) {
            return response()->json([
                'status'  => 'error',
                'message' => "Transaksi {$code} tidak ditemukan.",
            ], 404);
        }

        $existingJurnal = DB::table('farm_jurnal_umum')
            ->where('farm_jurnal_ref_code', $code)
            ->where('farm_jurnal_tipe', 'PENJUALAN')
            ->where('farm_jurnal_status', '!=', 'VOID')
            ->orderByDesc('id_jurnal')
            ->first();

        if ($existingJurnal) {
            return response()->json([
                'status'  => 'error',
                'message' => "Transaksi {$code} sudah diposting ke jurnal ({$existingJurnal->farm_jurnal_code}).",
            ], 422);
        }

        $namaAkunDebit  = (string) ($coaDebit->acc_coa_data_name ?? $akunDebit);
        $namaAkunKredit = (string) ($coaKredit->acc_coa_data_name ?? $akunKredit);

        $items = DB::table('farm_order_data_list')
            ->where('farm_order_data_code', $code)
            ->get();

        $totalNilai = (float) $items->sum(function ($r) {
            return ((float) ($r->farm_order_data_list_price ?? 0) * (int) ($r->farm_order_data_list_qty ?? 0))
                + (float) ($r->farm_order_data_list_jasa ?? 0);
        });

        if ($totalNilai <= 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Total nominal transaksi bernilai 0, tidak dapat diposting ke jurnal.',
            ], 422);
        }

        $todayPrefix = 'JRN-' . date('Ymd') . '-';
        $lastSeq = DB::table('farm_jurnal_umum')
            ->where('farm_jurnal_code', 'like', $todayPrefix . '%')
            ->count();
        $noJurnal = $todayPrefix . str_pad((string) ($lastSeq + 1), 3, '0', STR_PAD_LEFT);

        $now = now();
        $createdBy = auth()->user()->name ?? (auth()->user()->email ?? (auth()->id() ? (string) auth()->id() : 'System'));
        $deskripsiFinal = $keterangan !== ''
            ? $keterangan
            : 'Penjualan Farmasi #' . $code . ' (' . ($order->farm_order_data_type ?? 'FARMASI') . ')';

        try {
            DB::transaction(function () use (
                $code,
                $noJurnal,
                $now,
                $deskripsiFinal,
                $totalNilai,
                $akunDebit,
                $namaAkunDebit,
                $akunKredit,
                $namaAkunKredit,
                $createdBy
            ) {
                DB::table('farm_jurnal_umum')->insert([
                    'farm_jurnal_code'      => $noJurnal,
                    'farm_jurnal_date'      => $now->toDateString(),
                    'farm_jurnal_tipe'      => 'PENJUALAN',
                    'farm_jurnal_ref_code'  => $code,
                    'farm_jurnal_deskripsi' => $deskripsiFinal,
                    'farm_total_debit'      => $totalNilai,
                    'farm_total_kredit'     => $totalNilai,
                    'farm_jurnal_status'    => 'POSTED',
                    'created_by'            => $createdBy,
                    'created_at'            => $now,
                    'updated_at'            => $now,
                ]);

                DB::table('farm_jurnal_detail')->insert([
                    [
                        'farm_jurnal_code' => $noJurnal,
                        'farm_akun_code'   => $akunDebit,
                        'farm_akun_name'   => $namaAkunDebit,
                        'farm_posisi'      => 'DEBIT',
                        'farm_nominal'     => $totalNilai,
                        'farm_keterangan'  => 'Debit penjualan farmasi #' . $code,
                        'created_at'       => $now,
                        'updated_at'       => $now,
                    ],
                    [
                        'farm_jurnal_code' => $noJurnal,
                        'farm_akun_code'   => $akunKredit,
                        'farm_akun_name'   => $namaAkunKredit,
                        'farm_posisi'      => 'KREDIT',
                        'farm_nominal'     => $totalNilai,
                        'farm_keterangan'  => 'Kredit penjualan farmasi #' . $code,
                        'created_at'       => $now,
                        'updated_at'       => $now,
                    ],
                ]);

                $orderCols = \Illuminate\Support\Facades\Schema::getColumnListing('farm_order_data');
                $updateOrder = [];
                if (in_array('is_posted', $orderCols, true)) {
                    $updateOrder['is_posted'] = 1;
                }
                if (in_array('no_jurnal', $orderCols, true)) {
                    $updateOrder['no_jurnal'] = $noJurnal;
                }
                if (in_array('posted_at', $orderCols, true)) {
                    $updateOrder['posted_at'] = $now;
                }
                if (in_array('updated_at', $orderCols, true)) {
                    $updateOrder['updated_at'] = $now;
                }
                if (!empty($updateOrder)) {
                    DB::table('farm_order_data')
                        ->where('farm_order_data_code', $code)
                        ->update($updateOrder);
                }
            });

            return response()->json([
                'status'      => 'success',
                'message'     => "Transaksi {$code} berhasil diposting ke jurnal farmasi.",
                'no_jurnal'   => $noJurnal,
                'posted_at'   => $now->format('Y-m-d H:i:s'),
                'total_nilai' => number_format($totalNilai, 0, ',', '.'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    private function buildDataNotaFarmasi(string $code): ?array
    {
        $order = DB::table('farm_order_data')
            ->where('farm_order_data_code', $code)
            ->first();

        if (!$order) {
            return null;
        }

        $pasien = DB::table('farm_order_data_pasien')
            ->where('farm_order_data_code', $code)
            ->first();

        $listObat = DB::table('farm_order_data_list')
            ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_list.farm_data_obat_code')
            ->where('farm_order_data_list.farm_order_data_code', $code)
            ->select(
                'farm_order_data_list.*',
                DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_name, farm_data_obat.farm_data_obat_name, "-") as nama_item'),
                DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_type, "NON_RACIK") as tipe_item'),
                DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_jasa, 0) as biaya_jasa')
            )
            ->get();

        $racikanDetails = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('farm_order_data_racikan_detail')) {
            $racikanDetails = DB::table('farm_order_data_racikan_detail')
                ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_racikan_detail.farm_data_obat_code')
                ->where('farm_order_data_racikan_detail.farm_order_data_code', $code)
                ->select(
                    'farm_order_data_racikan_detail.*',
                    DB::raw('COALESCE(farm_data_obat.farm_data_obat_name, farm_order_data_racikan_detail.farm_data_obat_code) as nama_bahan')
                )
                ->get()
                ->groupBy('farm_order_data_list_code');
        }

        $jurnal = DB::table('farm_jurnal_umum')
            ->where('farm_jurnal_ref_code', $code)
            ->where('farm_jurnal_tipe', 'PENJUALAN')
            ->where('farm_jurnal_status', '!=', 'VOID')
            ->orderByDesc('id_jurnal')
            ->first();

        $isPostedJurnal = (bool) $jurnal || !empty($order->is_posted) || !empty($order->no_jurnal);
        $noJurnal = $jurnal->farm_jurnal_code ?? ($order->no_jurnal ?? null);

        return [
            'code'           => $code,
            'order'          => $order,
            'pasien'         => $pasien,
            'listObat'       => $listObat,
            'racikanDetails' => $racikanDetails,
            'isPostedJurnal' => $isPostedJurnal,
            'noJurnal'       => $noJurnal,
        ];
    }
    public function penjualan_cetak_nota_preview(Request $request)
    {
        $code = trim((string)$request->input('code', ''));
        if ($code === '') {
            return response('<div class="alert alert-warning mb-0">Nomor nota / registrasi tidak boleh kosong.</div>', 422);
        }

        $payload = $this->buildDataNotaFarmasi($code);
        if (!$payload) {
            return response(
                '<div class="alert alert-danger mb-0"><i class="fas fa-exclamation-circle me-1"></i> Data nota <strong>' . e($code) . '</strong> tidak ditemukan.</div>',
                404
            );
        }

        return view('app-farmasi.penjualan.preview-nota', $payload);
    }
    public function penjualan_cetak_nota_print(Request $request, string $code)
    {
        $code = trim($code);
        $payload = $this->buildDataNotaFarmasi($code);

        if (!$payload) {
            abort(404, "Data nota {$code} tidak ditemukan.");
        }

        $payload['autoPrint'] = $request->boolean('autoprint', true);
        return view('app-farmasi.penjualan.report.cetak-nota', $payload);
    }
    // HISTORY PENJUALAN
    public function penjualan_history_penjualan(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $startDate = $request->input('start_date', date('Y-m-01'));
            $endDate   = $request->input('end_date', date('Y-m-d'));
            $keyword   = trim((string)$request->input('keyword', ''));

            $query = DB::table('farm_order_data')
                ->whereDate('farm_order_data_date', '>=', $startDate)
                ->whereDate('farm_order_data_date', '<=', $endDate);

            if ($keyword !== '') {
                $query->where(function ($q) use ($keyword) {
                    $q->where('farm_order_data.farm_order_data_code', 'LIKE', '\%' . $keyword . '%')
                        ->orWhereExists(function ($sub) use ($keyword) {
                            $sub->select(DB::raw(1))
                                ->from('farm_order_data_pasien')
                                ->whereColumn('farm_order_data_pasien.farm_order_data_code', 'farm_order_data.farm_order_data_code')
                                ->where(function ($p) use ($keyword) {
                                    $p->where('farm_order_data_pasien_name', 'LIKE', '\%' . $keyword . '%')
                                        ->orWhere('farm_order_data_pasien_no', 'LIKE', '%' . $keyword . '%');
                                });
                        })
                        ->orWhereExists(function ($sub) use ($keyword) {
                            $sub->select(DB::raw(1))
                                ->from('farm_order_data_list')
                                ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_list.farm_data_obat_code')
                                ->whereColumn('farm_order_data_list.farm_order_data_code', 'farm_order_data.farm_order_data_code')
                                ->where(function ($l) use ($keyword) {
                                    $l->where('farm_order_data_list.farm_order_data_list_name', 'LIKE', '\%' . $keyword . '%')
                                        ->orWhere('farm_data_obat.farm_data_obat_name', 'LIKE', '%' . $keyword . '%');
                                });
                        });
                });
            }

            $orders = $query->orderBy('farm_order_data_date', 'DESC')->get();
            $orderCodes = $orders->pluck('farm_order_data_code')->filter()->values()->all();

            $listsByOrder = collect();
            $pasienByOrder = collect();

            if (!empty($orderCodes)) {
                $allLists = DB::table('farm_order_data_list')
                    ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_list.farm_data_obat_code')
                    ->whereIn('farm_order_data_list.farm_order_data_code', $orderCodes)
                    ->select(
                        'farm_order_data_list.*',
                        DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_name, farm_data_obat.farm_data_obat_name, "-") as nama_item'),
                        DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_type, "NON_RACIK") as tipe_item'),
                        DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_jasa, 0) as biaya_jasa')
                    )
                    ->get();

                $listsByOrder = $allLists->groupBy('farm_order_data_code');

                $pasienByOrder = DB::table('farm_order_data_pasien')
                    ->whereIn('farm_order_data_code', $orderCodes)
                    ->get()
                    ->keyBy('farm_order_data_code');
            }

            $data = $orders->map(function ($order) use ($listsByOrder, $pasienByOrder) {
                $items = $listsByOrder->get($order->farm_order_data_code, collect());
                $totalBayar = $items->sum(function ($row) {
                    $qty = (int) ($row->farm_order_data_list_qty ?? 0);
                    $price = (float) ($row->farm_order_data_list_price ?? 0);
                    $jasa = (float) ($row->biaya_jasa ?? 0);
                    return ($price * $qty) + $jasa;
                });

                $order->pasien = $pasienByOrder->get($order->farm_order_data_code);
                $order->detail_items = $items;
                $order->total_pembayaran = $totalBayar;
                return $order;
            });

            return view('app-farmasi.penjualan.history-penjualan', [
                'data'      => $data,
                'akses'     => $akses,
                'code'      => $id,
                'startDate' => $startDate,
                'endDate'   => $endDate,
                'keyword'   => $keyword
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function penjualan_history_penjualan_detail(Request $request)
    {
        $code = trim((string) $request->code);

        $order = DB::table('farm_order_data')
            ->where('farm_order_data_code', $code)
            ->first();

        $pasien = DB::table('farm_order_data_pasien')
            ->where('farm_order_data_code', $code)
            ->first();

        $listObat = DB::table('farm_order_data_list')
            ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_list.farm_data_obat_code')
            ->where('farm_order_data_list.farm_order_data_code', $code)
            ->select(
                'farm_order_data_list.*',
                DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_name, farm_data_obat.farm_data_obat_name, "-") as nama_item'),
                DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_type, "NON_RACIK") as tipe_item'),
                DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_jasa, 0) as biaya_jasa')
            )
            ->get();

        // Ambil komposisi bahan racikan jika tabel detail tersedia
        $racikanDetails = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('farm_order_data_racikan_detail')) {
            $racikanDetails = DB::table('farm_order_data_racikan_detail')
                ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_racikan_detail.farm_data_obat_code')
                ->where('farm_order_data_racikan_detail.farm_order_data_code', $code)
                ->select(
                    'farm_order_data_racikan_detail.*',
                    DB::raw('COALESCE(farm_data_obat.farm_data_obat_name, farm_order_data_racikan_detail.farm_data_obat_code) as nama_bahan')
                )
                ->get()
                ->groupBy('farm_order_data_list_code');
        }

        // Deteksi status posting jurnal (dari kolom di farm_order_data maupun tabel jurnal)
        $isPostedJurnal = false;
        $noJurnal = null;
        $tglJurnal = null;

        if ($order) {
            $orderArr = (array) $order;
            foreach (['is_posted', 'posted_jurnal', 'status_jurnal', 'farm_order_data_jurnal_status'] as $flagCol) {
                if (array_key_exists($flagCol, $orderArr)) {
                    $val = strtoupper((string) $orderArr[$flagCol]);
                    if (in_array($val, ['1', 'Y', 'YES', 'POSTED', 'SUDAH'], true)) {
                        $isPostedJurnal = true;
                    }
                }
            }
            foreach (['no_jurnal', 'jurnal_code', 'acc_jurnal_code', 'farm_order_data_jurnal_code'] as $codeCol) {
                if (!empty($orderArr[$codeCol])) {
                    $isPostedJurnal = true;
                    $noJurnal = $orderArr[$codeCol];
                    break;
                }
            }
            foreach (['posted_at', 'jurnal_date', 'farm_order_data_jurnal_date'] as $dateCol) {
                if (!empty($orderArr[$dateCol])) {
                    $tglJurnal = $orderArr[$dateCol];
                    break;
                }
            }
        }

        // Cek tabel jurnal umum jika belum terdeteksi dari header order
        if (!$isPostedJurnal && $code !== '') {
            $candidateJurnalTables = [
                ['table' => 'acc_jurnal',      'ref_cols' => ['no_referensi', 'ref_code', 'kode_transaksi', 'no_bukti', 'acc_jurnal_ref'], 'no_cols' => ['no_jurnal', 'acc_jurnal_code', 'kode_jurnal'], 'date_cols' => ['tanggal', 'tgl_jurnal', 'acc_jurnal_date', 'created_at']],
                ['table' => 'acc_jurnal_umum', 'ref_cols' => ['no_referensi', 'ref_code', 'kode_transaksi', 'no_bukti'],                     'no_cols' => ['no_jurnal', 'kode_jurnal'],                    'date_cols' => ['tanggal', 'tgl_jurnal', 'created_at']],
                ['table' => 'jurnal_umum',     'ref_cols' => ['no_referensi', 'ref_code', 'kode_transaksi', 'no_bukti'],                     'no_cols' => ['no_jurnal', 'kode_jurnal'],                    'date_cols' => ['tanggal', 'tgl_jurnal', 'created_at']],
                ['table' => 'gl_jurnal',       'ref_cols' => ['no_referensi', 'ref_code', 'kode_transaksi', 'no_bukti'],                     'no_cols' => ['no_jurnal', 'kode_jurnal'],                    'date_cols' => ['tanggal', 'tgl_jurnal', 'created_at']],
            ];

            foreach ($candidateJurnalTables as $cfg) {
                if (!\Illuminate\Support\Facades\Schema::hasTable($cfg['table'])) {
                    continue;
                }
                $cols = \Illuminate\Support\Facades\Schema::getColumnListing($cfg['table']);
                $refCol = collect($cfg['ref_cols'])->first(fn($c) => in_array($c, $cols, true));
                if (!$refCol) {
                    continue;
                }

                $jurnalRow = DB::table($cfg['table'])->where($refCol, $code)->first();
                if ($jurnalRow) {
                    $jArr = (array) $jurnalRow;
                    $isPostedJurnal = true;
                    $noCol = collect($cfg['no_cols'])->first(fn($c) => !empty($jArr[$c]));
                    $dateCol = collect($cfg['date_cols'])->first(fn($c) => !empty($jArr[$c]));
                    $noJurnal = $noCol ? $jArr[$noCol] : null;
                    $tglJurnal = $dateCol ? $jArr[$dateCol] : null;
                    break;
                }
            }
        }

        return view('app-farmasi.penjualan.history-penjualan.detail-history', [
            'code'           => $code,
            'order'          => $order,
            'pasien'         => $pasien,
            'listObat'       => $listObat,
            'racikanDetails' => $racikanDetails,
            'isPostedJurnal' => $isPostedJurnal,
            'noJurnal'       => $noJurnal,
            'tglJurnal'      => $tglJurnal,
        ]);
    }
    // DATA PEMBELIAN PO
    public function manajemen_farmasi_pembelian_obat($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('farm_data_obat')->get();
            return view('app-farmasi.manajemen.pembelian-purchase-order', ['data' => $data, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function pembelian_po_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_po'         => 'required|string|max:40',
            'tgl_po'        => 'required|date',
            'supplier'      => 'required|string|max:150',
            'petugas'       => 'required|string|max:100',
            'items'         => 'required|array|min:1',
            'items.*.kode'  => 'required|string',
            'items.*.nama'  => 'nullable|string',
            'items.*.qty'   => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:1',
            'items.*.exp'   => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            DB::transaction(function () use ($request) {
                $noPo = $request->no_po;

                // Cegah duplikasi nomor PO jika klik ganda
                if (DB::table('farm_purchase_order')->where('farm_po_code', $noPo)->exists()) {
                    $noPo = 'PO-' . date('YmdHis') . '-' . rand(10, 99);
                }

                $grandTotal = 0;
                foreach ($request->items as $item) {
                    $grandTotal += ((int) $item['qty'] * (float) $item['harga']);
                }

                // Simpan Header PO
                DB::table('farm_purchase_order')->insert([
                    'farm_po_code'        => $noPo,
                    'farm_po_date'        => $request->tgl_po,
                    'farm_supplier_name'  => $request->supplier,
                    'farm_po_petugas'     => $request->petugas,
                    'farm_po_subtotal'    => $grandTotal,
                    'farm_po_ppn'         => 0,
                    'farm_po_grand_total' => $grandTotal,
                    'farm_po_status'      => 'APPROVED',
                    'created_by'          => Auth::user()->name ?? $request->petugas,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]);

                // Simpan Detail Item PO
                foreach ($request->items as $item) {
                    $qty      = (int) $item['qty'];
                    $harga    = (float) $item['harga'];
                    $subtotal = $qty * $harga;

                    DB::table('farm_purchase_order_detail')->insert([
                        'farm_po_code'         => $noPo,
                        'farm_data_obat_code'  => $item['kode'],
                        'farm_data_obat_name'  => $item['nama'],
                        'farm_po_qty_order'    => $qty,
                        'farm_po_qty_received' => 0,
                        'farm_po_satuan'       => $item['satuan'] ?? 'PCS',
                        'farm_po_harga_satuan' => $harga,
                        'farm_po_subtotal'     => $subtotal,
                        'farm_po_est_exp_date' => !empty($item['exp']) ? $item['exp'] : null,
                        'created_at'           => now(),
                        'updated_at'           => now(),
                    ]);
                }
            });

            return response()->json([
                'status'  => true,
                'message' => 'Data Purchase Order berhasil disimpan ke database!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan PO: ' . $e->getMessage()
            ], 500);
        }
    }

    // DATA PENERIMAAN BARANG PO
    public function manajemen_farmasi_penerimaan_barang($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('farm_data_obat')
                ->orderBy('farm_data_obat_name', 'asc')
                ->get();

            return view('app-farmasi.manajemen.penerimaan-barang', [
                'akses' => $akses,
                'code'  => $id,
                'data'  => $data,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function penerimaan_get_po_detail(Request $request)
    {
        $noPo = trim((string) $request->no_po);

        $po = DB::table('farm_purchase_order')
            ->where('farm_po_code', $noPo)
            ->first();

        if (!$po) {
            return response()->json([
                'status'  => false,
                'code'    => 'PO_NOT_FOUND',
                'message' => 'Nomor PO tidak ditemukan di database.'
            ], 404);
        }

        $details = DB::table('farm_purchase_order_detail')
            ->where('farm_po_code', $po->farm_po_code)
            ->get();

        $riwayatGrn = DB::table('farm_penerimaan_barang')
            ->where('farm_po_code', $po->farm_po_code)
            ->where('farm_grn_status', 'POSTED')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalSisaQty = $details->sum(function ($row) {
            return max(0, (int) $row->farm_po_qty_order - (int) $row->farm_po_qty_received);
        });

        // Jika status RECEIVED atau tidak ada sisa qty sama sekali -> blokir generate GRN baru
        if ($po->farm_po_status === 'RECEIVED' || $totalSisaQty <= 0) {
            return response()->json([
                'status'      => false,
                'code'        => 'PO_ALREADY_COMPLETED',
                'message'     => "PO {$po->farm_po_code} sudah selesai diterima penuh dan sudah di-generate GRN.",
                'po'          => $po,
                'riwayat_grn' => $riwayatGrn,
            ], 409);
        }

        return response()->json([
            'status'      => true,
            'code'        => 'PO_OPEN_PARTIAL',
            'po'          => $po,
            'details'     => $details,
            'riwayat_grn' => $riwayatGrn,
            'total_sisa'  => $totalSisaQty,
        ]);
    }
    public function penerimaan_barang_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_po'              => 'required|string|max:40',
            'no_faktur'          => 'nullable|string|max:60',
            'tgl_terima'         => 'required|date',
            'supplier'           => 'required|string|max:150',
            'diterima_oleh'      => 'required|string|max:100',
            'gudang_code'        => 'nullable|string|max:30',
            'items'              => 'required|array|min:1',
            'items.*.obat_code'  => 'required|string',
            'items.*.qty_po'     => 'required|integer|min:0',
            'items.*.qty_terima' => 'required|integer|min:1',
            'items.*.satuan'     => 'nullable|string|max:30',
            'items.*.batch_no'   => 'nullable|string|max:50',
            'items.*.exp_date'   => 'nullable|date',
            'items.*.keterangan' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $grnCode = 'GRN-' . date('YmdHis') . '-' . rand(10, 99);
            $noPo    = trim((string) $request->no_po);

            DB::transaction(function () use ($request, $grnCode, $noPo) {
                $po = DB::table('farm_purchase_order')
                    ->where('farm_po_code', $noPo)
                    ->lockForUpdate()
                    ->first();

                if (!$po) {
                    throw new \Exception("Nomor PO {$noPo} tidak ditemukan.");
                }

                if ($po->farm_po_status === 'RECEIVED') {
                    throw new \Exception("PO {$noPo} sudah diterima penuh (status RECEIVED). Tidak dapat generate GRN ganda.");
                }

                $gudangCode = trim((string) ($request->gudang_code ?: 'GDG-UTAMA'));
                $userName   = Auth::user()->name ?? $request->diterima_oleh;

                // Validasi setiap item tidak melebihi sisa qty PO
                foreach ($request->items as $item) {
                    $obatCode  = $item['obat_code'];
                    $qtyTerima = (int) $item['qty_terima'];

                    $poDetail = DB::table('farm_purchase_order_detail')
                        ->where('farm_po_code', $noPo)
                        ->where('farm_data_obat_code', $obatCode)
                        ->first();

                    if ($poDetail) {
                        $sisaQty = max(0, (int) $poDetail->farm_po_qty_order - (int) $poDetail->farm_po_qty_received);
                        if ($sisaQty <= 0) {
                            throw new \Exception("Obat {$poDetail->farm_data_obat_name} pada PO {$noPo} sudah diterima penuh.");
                        }
                        if ($qtyTerima > $sisaQty) {
                            throw new \Exception("Qty terima {$poDetail->farm_data_obat_name} ({$qtyTerima}) melebihi sisa PO ({$sisaQty}).");
                        }
                    }
                }

                DB::table('farm_penerimaan_barang')->insert([
                    'farm_grn_code'      => $grnCode,
                    'farm_po_code'       => $noPo,
                    'farm_grn_no_faktur' => $request->no_faktur,
                    'farm_grn_date'      => $request->tgl_terima,
                    'farm_supplier_name' => $request->supplier,
                    'farm_grn_penerima'  => $request->diterima_oleh,
                    'farm_gudang_code'   => $gudangCode,
                    'farm_grn_status'    => 'POSTED',
                    'created_by'         => $userName,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);

                foreach ($request->items as $item) {
                    $obatCode  = $item['obat_code'];
                    $qtyPo     = (int) $item['qty_po'];
                    $qtyTerima = (int) $item['qty_terima'];
                    $satuan    = !empty($item['satuan']) ? trim((string) $item['satuan']) : 'PCS';
                    $batchNo   = !empty($item['batch_no']) ? trim((string) $item['batch_no']) : 'BATCH-' . date('Ym');
                    $expDate   = !empty($item['exp_date']) ? $item['exp_date'] : date('Y-m-d', strtotime('+2 years'));

                    $masterObat = DB::table('farm_data_obat')
                        ->where('farm_data_obat_code', $obatCode)
                        ->first();

                    $poDetail = DB::table('farm_purchase_order_detail')
                        ->where('farm_po_code', $noPo)
                        ->where('farm_data_obat_code', $obatCode)
                        ->first();

                    $namaObat  = $masterObat->farm_data_obat_name ?? ($poDetail->farm_data_obat_name ?? $obatCode);
                    $hargaBeli = $poDetail->farm_po_harga_satuan ?? 0;

                    DB::table('farm_penerimaan_barang_detail')->insert([
                        'farm_grn_code'       => $grnCode,
                        'farm_data_obat_code' => $obatCode,
                        'farm_data_obat_name' => $namaObat,
                        'farm_grn_batch_no'   => $batchNo,
                        'farm_grn_exp_date'   => $expDate,
                        'farm_grn_qty_po'     => $qtyPo,
                        'farm_grn_qty_terima' => $qtyTerima,
                        'farm_grn_satuan'     => $satuan,
                        'farm_grn_harga_beli' => $hargaBeli,
                        'farm_grn_subtotal'   => $qtyTerima * $hargaBeli,
                        'farm_grn_kondisi'    => $item['keterangan'] ?? 'BAIK',
                        'created_at'          => now(),
                        'updated_at'          => now(),
                    ]);

                    if ($poDetail) {
                        DB::table('farm_purchase_order_detail')
                            ->where('id_po_detail', $poDetail->id_po_detail)
                            ->increment('farm_po_qty_received', $qtyTerima, [
                                'updated_at' => now()
                            ]);
                    }

                    $stokAwalTotal = (int) DB::table('farm_gudang_stok')
                        ->where('farm_gudang_code', $gudangCode)
                        ->where('farm_data_obat_code', $obatCode)
                        ->sum('farm_stok_qty');

                    $existingStok = DB::table('farm_gudang_stok')
                        ->where('farm_gudang_code', $gudangCode)
                        ->where('farm_data_obat_code', $obatCode)
                        ->where('farm_batch_no', $batchNo)
                        ->where('farm_exp_date', $expDate)
                        ->first();

                    if ($existingStok) {
                        DB::table('farm_gudang_stok')
                            ->where('id_gudang_stok', $existingStok->id_gudang_stok)
                            ->update([
                                'farm_stok_qty'            => $existingStok->farm_stok_qty + $qtyTerima,
                                'farm_harga_beli_terakhir' => $hargaBeli > 0 ? $hargaBeli : $existingStok->farm_harga_beli_terakhir,
                                'updated_at'               => now(),
                            ]);
                    } else {
                        DB::table('farm_gudang_stok')->insert([
                            'farm_gudang_code'         => $gudangCode,
                            'farm_data_obat_code'      => $obatCode,
                            'farm_batch_no'            => $batchNo,
                            'farm_exp_date'            => $expDate,
                            'farm_stok_qty'            => $qtyTerima,
                            'farm_harga_beli_terakhir' => $hargaBeli,
                            'updated_at'               => now(),
                        ]);
                    }

                    $stokAkhirTotal = $stokAwalTotal + $qtyTerima;

                    DB::table('farm_gudang_mutasi')->insert([
                        'farm_gudang_code'       => $gudangCode,
                        'farm_data_obat_code'    => $obatCode,
                        'farm_batch_no'          => $batchNo,
                        'farm_exp_date'          => $expDate,
                        'farm_mutasi_jenis'      => 'MASUK_PO',
                        'farm_mutasi_ref_code'   => $grnCode,
                        'farm_stok_awal'         => $stokAwalTotal,
                        'farm_qty_masuk'         => $qtyTerima,
                        'farm_qty_keluar'        => 0,
                        'farm_stok_akhir'        => $stokAkhirTotal,
                        'farm_mutasi_keterangan' => 'Penerimaan PO ' . $noPo . ' (' . $request->supplier . ')',
                        'created_by'             => $userName,
                        'created_at'             => now(),
                    ]);
                }

                $allPoDetails = DB::table('farm_purchase_order_detail')
                    ->where('farm_po_code', $noPo)
                    ->get();

                if ($allPoDetails->isNotEmpty()) {
                    $masihKurang = $allPoDetails->contains(function ($row) {
                        return (int) $row->farm_po_qty_received < (int) $row->farm_po_qty_order;
                    });

                    DB::table('farm_purchase_order')
                        ->where('farm_po_code', $noPo)
                        ->update([
                            'farm_po_status' => $masihKurang ? 'PARTIAL_RECEIVED' : 'RECEIVED',
                            'updated_at'     => now(),
                        ]);
                }
            });

            return response()->json([
                'status'   => true,
                'grn_code' => $grnCode,
                'message'  => "Penerimaan barang ($grnCode) berhasil disimpan dan masuk stok gudang!"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
    // PEMBUATAN FAKTUR
    private function getDaftarCoaFarmasi()
    {
        return DB::table('acc_master_coa_data as d')
            ->leftJoin('acc_master_coa as m', 'd.acc_master_coa_code', '=', 'm.acc_master_coa_code')
            ->select(
                'd.id_acc_master_coa_data as id_coa',
                'd.acc_coa_data_no as coa_code',
                'd.acc_coa_data_no as acc_coa_data_no',
                'd.acc_coa_data_name as coa_name',
                'd.acc_coa_data_name as acc_coa_data_name',
                'd.acc_coa_data_no as coa_no',
                'd.acc_coa_data_code as coa_data_code',
                'd.acc_coa_data_type as coa_type',
                'd.acc_coa_data_level as coa_level',
                'd.acc_coa_data_opt as coa_opt',
                'd.acc_coa_data_status as coa_status',
                'd.acc_master_coa_code as master_code',
                'm.acc_master_coa_name as master_name'
            )
            ->orderBy('d.acc_coa_data_no', 'asc')
            ->get();
    }

    public function manajemen_farmasi_pembuatan_faktur($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $daftarGrnTersedia = DB::table('farm_penerimaan_barang as grn')
                ->leftJoin('farm_faktur_pembelian as fkt', 'fkt.farm_grn_code', '=', 'grn.farm_grn_code')
                ->where('grn.farm_grn_status', 'POSTED')
                ->whereNull('fkt.id_faktur')
                ->select('grn.*')
                ->orderBy('grn.farm_grn_date', 'desc')
                ->get();

            $daftarFakturTagihan = DB::table('farm_faktur_pembelian')
                ->whereIn('farm_faktur_status', ['UNPAID', 'PARTIAL_PAID'])
                ->orderBy('farm_faktur_due_date', 'asc')
                ->get();

            $daftarJurnalTerbaru = DB::table('farm_jurnal_umum')
                ->whereIn('farm_jurnal_tipe', ['FAKTUR_BELI', 'BAYAR_FAKTUR'])
                ->orderBy('id_jurnal', 'desc')
                ->limit(15)
                ->get();

            $coa = $this->getDaftarCoaFarmasi();

            return view('app-farmasi.manajemen.pembuatan-faktur', [
                'akses'               => $akses,
                'code'                => $id,
                'daftarGrnTersedia'   => $daftarGrnTersedia,
                'daftarFakturTagihan' => $daftarFakturTagihan,
                'daftarJurnalTerbaru' => $daftarJurnalTerbaru,
                'coa'                 => $coa,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    private function generateNoJurnalFarmasi(string $tanggal): string
    {
        $ymd    = date('Ymd', strtotime($tanggal));
        $prefix = "JRN-{$ymd}-";

        $last = DB::table('farm_jurnal_umum')
            ->where('farm_jurnal_code', 'like', $prefix . '%')
            ->orderBy('farm_jurnal_code', 'desc')
            ->value('farm_jurnal_code');

        $nextNum = 1;
        if ($last && preg_match('/(\d+)$/', $last, $m)) {
            $nextNum = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
    }

    private function simpanJurnalDoubleEntryFarmasi(
        string $tanggal,
        string $tipe,
        string $refCode,
        string $deskripsi,
        string $coaDebitCode,
        string $coaDebitName,
        string $coaKreditCode,
        string $coaKreditName,
        float $nominal
    ): string {
        $jurnalCode = $this->generateNoJurnalFarmasi($tanggal);
        $nominal    = round($nominal, 2);
        $userName   = Auth::user()->name ?? Auth::user()->nama ?? 'SYSTEM';
        $now        = now();

        $coaMap = DB::table('acc_master_coa_data')
            ->pluck('acc_coa_data_name', 'acc_coa_data_no');

        $namaDebit  = $coaDebitName ?: ($coaMap[$coaDebitCode] ?? $coaDebitCode);
        $namaKredit = $coaKreditName ?: ($coaMap[$coaKreditCode] ?? $coaKreditCode);

        DB::table('farm_jurnal_umum')->insert([
            'farm_jurnal_code'      => $jurnalCode,
            'farm_jurnal_date'      => $tanggal,
            'farm_jurnal_tipe'      => $tipe,
            'farm_jurnal_ref_code'  => $refCode,
            'farm_jurnal_deskripsi' => $deskripsi,
            'farm_total_debit'      => $nominal,
            'farm_total_kredit'     => $nominal,
            'farm_jurnal_status'    => 'POSTED',
            'created_by'            => $userName,
            'created_at'            => $now,
            'updated_at'            => $now,
        ]);

        DB::table('farm_jurnal_detail')->insert([
            [
                'farm_jurnal_code' => $jurnalCode,
                'farm_akun_code'   => $coaDebitCode,
                'farm_akun_name'   => $namaDebit,
                'farm_posisi'      => 'DEBIT',
                'farm_nominal'     => $nominal,
                'farm_keterangan'  => $deskripsi,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'farm_jurnal_code' => $jurnalCode,
                'farm_akun_code'   => $coaKreditCode,
                'farm_akun_name'   => $namaKredit,
                'farm_posisi'      => 'KREDIT',
                'farm_nominal'     => $nominal,
                'farm_keterangan'  => $deskripsi,
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ]);

        return $jurnalCode;
    }
    public function faktur_cari_grn(Request $request)
    {
        $kodeCari = trim((string) $request->kode_grn);

        if ($kodeCari === '') {
            return response()->json([
                'status'  => false,
                'code'    => 'EMPTY_CODE',
                'message' => 'Masukkan Nomor GRN atau Nomor PO terlebih dahulu.'
            ], 422);
        }

        // Cari berdasarkan No GRN dulu, jika tidak ada cari No PO
        $grn = DB::table('farm_penerimaan_barang')
            ->where('farm_grn_code', $kodeCari)
            ->where('farm_grn_status', 'POSTED')
            ->first();

        if (!$grn) {
            $grn = DB::table('farm_penerimaan_barang')
                ->where('farm_po_code', $kodeCari)
                ->where('farm_grn_status', 'POSTED')
                ->orderBy('id_penerimaan', 'desc')
                ->first();
        }

        if (!$grn) {
            return response()->json([
                'status'  => false,
                'code'    => 'GRN_NOT_FOUND',
                'message' => "Data penerimaan (GRN) dengan kode \"{$kodeCari}\" tidak ditemukan."
            ], 404);
        }

        // Cek apakah GRN ini sudah pernah diterbitkan fakturnya
        $fakturSudahAda = DB::table('farm_faktur_pembelian')
            ->where('farm_grn_code', $grn->farm_grn_code)
            ->where('farm_faktur_status', '!=', 'CANCELLED')
            ->first();

        if ($fakturSudahAda) {
            return response()->json([
                'status'  => false,
                'code'    => 'GRN_ALREADY_INVOICED',
                'message' => "GRN {$grn->farm_grn_code} sudah diterbitkan fakturnya dengan No. Faktur {$fakturSudahAda->farm_faktur_code}."
            ], 409);
        }

        $details = DB::table('farm_penerimaan_barang_detail as d')
            ->leftJoin('farm_purchase_order_detail as pod', function ($join) use ($grn) {
                $join->on('pod.farm_data_obat_code', '=', 'd.farm_data_obat_code')
                    ->where('pod.farm_po_code', '=', $grn->farm_po_code);
            })
            ->where('d.farm_grn_code', $grn->farm_grn_code)
            ->select(
                'd.*',
                DB::raw('COALESCE(pod.farm_po_harga_satuan, d.farm_grn_harga_beli, 0) as harga_satuan_po')
            )
            ->get();

        return response()->json([
            'status'  => true,
            'grn'     => $grn,
            'details' => $details
        ]);
    }
    public function faktur_pembelian_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_faktur'          => 'required|string|max:50',
            'grn_code'           => 'required|string|max:40',
            'po_code'            => 'nullable|string|max:40',
            'supplier'           => 'required|string|max:150',
            'tgl_faktur'         => 'required|date',
            'top_days'           => 'nullable|integer|min:0|max:365',
            'tgl_jatuh_tempo'    => 'nullable|date',
            'diskon_global'      => 'nullable|numeric|min:0',
            'ppn_persen'         => 'nullable|numeric|min:0|max:100',
            'petugas'            => 'nullable|string|max:100',
            'catatan'            => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.obat_code'  => 'required|string',
            'items.*.obat_name'  => 'required|string',
            'items.*.qty'        => 'required|integer|min:1',
            'items.*.satuan'     => 'nullable|string|max:30',
            'items.*.harga'      => 'required|numeric|min:0',
            'items.*.diskon'     => 'nullable|numeric|min:0',
            'items.*.batch_no'   => 'nullable|string|max:50',
            'items.*.exp_date'   => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $noFaktur = trim((string) $request->no_faktur);
            $grnCode  = trim((string) $request->grn_code);

            DB::transaction(function () use ($request, $noFaktur, $grnCode) {
                if (DB::table('farm_faktur_pembelian')->where('farm_faktur_code', $noFaktur)->exists()) {
                    throw new \Exception("Nomor Faktur {$noFaktur} sudah terdaftar.");
                }

                $sudahAda = DB::table('farm_faktur_pembelian')
                    ->where('farm_grn_code', $grnCode)
                    ->where('farm_faktur_status', '!=', 'CANCELLED')
                    ->lockForUpdate()
                    ->first();

                if ($sudahAda) {
                    throw new \Exception("GRN {$grnCode} sudah memiliki faktur ({$sudahAda->farm_faktur_code}).");
                }

                $subtotalNetto = 0;
                $rowsDetail    = [];

                foreach ($request->items as $item) {
                    $qty     = (int) $item['qty'];
                    $harga   = (float) $item['harga'];
                    $diskon  = (float) ($item['diskon'] ?? 0);
                    $subItem = max(0, ($qty * $harga) - $diskon);
                    $subtotalNetto += $subItem;

                    $rowsDetail[] = [
                        'farm_faktur_code'       => $noFaktur,
                        'farm_grn_code'        => $grnCode,
                        'farm_data_obat_code'  => $item['obat_code'],
                        'farm_data_obat_name'  => $item['obat_name'],
                        'farm_grn_batch_no'    => $item['batch_no'] ?? null,
                        'farm_grn_exp_date'    => !empty($item['exp_date']) ? $item['exp_date'] : null,
                        'farm_faktur_qty'      => $qty,
                        'farm_faktur_satuan'   => $item['satuan'] ?? 'PCS',
                        'farm_faktur_harga_satuan' => $harga,
                        'farm_faktur_diskon_item'  => $diskon,
                        'farm_faktur_subtotal' => $subItem,
                        'created_at'           => now(),
                        'updated_at'           => now(),
                    ];
                }

                $diskonGlobal = (float) ($request->diskon_global ?? 0);
                $dpp          = max(0, $subtotalNetto - $diskonGlobal);
                $ppnPersen    = (float) ($request->ppn_persen ?? 11);
                $ppnNominal   = round($dpp * ($ppnPersen / 100), 2);
                $grandTotal   = round($dpp + $ppnNominal, 2);
                $topDays      = (int) ($request->top_days ?? 30);
                $dueDate      = !empty($request->tgl_jatuh_tempo)
                    ? $request->tgl_jatuh_tempo
                    : date('Y-m-d', strtotime($request->tgl_faktur . " +{$topDays} days"));

                $userName = Auth::user()->name ?? ($request->petugas ?? 'Admin Farmasi');

                DB::table('farm_faktur_pembelian')->insert([
                    'farm_faktur_code'        => $noFaktur,
                    'farm_grn_code'         => $grnCode,
                    'farm_po_code'          => $request->po_code,
                    'farm_supplier_name'    => $request->supplier,
                    'farm_faktur_date'      => $request->tgl_faktur,
                    'farm_faktur_due_date'  => $dueDate,
                    'farm_faktur_top_days'  => $topDays,
                    'farm_faktur_subtotal'  => $subtotalNetto,
                    'farm_faktur_diskon'    => $diskonGlobal,
                    'farm_faktur_ppn'       => $ppnNominal,
                    'farm_faktur_grand_total' => $grandTotal,
                    'farm_faktur_dibayar'   => 0,
                    'farm_faktur_sisa'      => $grandTotal,
                    'farm_faktur_status'    => 'UNPAID',
                    'farm_faktur_petugas'   => $userName,
                    'farm_faktur_note'      => $request->catatan,
                    'created_by'            => $userName,
                    'created_at'            => now(),
                    'updated_at'            => now(),
                ]);

                DB::table('farm_faktur_pembelian_detail')->insert($rowsDetail);
            });

            return response()->json([
                'status'  => true,
                'message' => "Faktur {$noFaktur} (berdasarkan GRN {$grnCode}) berhasil diterbitkan!"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
    public function faktur_cari_tagihan(Request $request)
    {
        $noFaktur = trim((string) $request->no_faktur);

        $faktur = DB::table('farm_faktur_pembelian')
            ->where('farm_faktur_code', $noFaktur)
            ->first();

        if (!$faktur) {
            return response()->json([
                'status'  => false,
                'message' => "Nomor Faktur \"{$noFaktur}\" tidak ditemukan."
            ], 404);
        }

        return response()->json([
            'status' => true,
            'faktur' => $faktur
        ]);
    }
    public function faktur_pembayaran_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_faktur'       => 'required|string|max:50',
            'tgl_bayar'       => 'required|date',
            'metode_bayar'    => 'required|in:TRANSFER_BANK,VIRTUAL_ACCOUNT,QRIS,CASH,GIRO_CEK',
            'coa_debit_code'  => 'nullable|string|max:50',
            'coa_debit_name'  => 'nullable|string|max:150',
            'coa_kredit_code' => 'nullable|string|max:50',
            'coa_kredit_name' => 'nullable|string|max:150',
            'akun_kas'        => 'nullable|string|max:100',
            'no_ref_bank'     => 'nullable|string|max:100',
            'nominal_bayar'   => 'required|numeric|min:1',
            'petugas'         => 'nullable|string|max:100',
            'catatan'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $bayarCode  = 'PAY-' . date('YmdHis') . '-' . rand(10, 99);
            $noFaktur   = trim((string) $request->no_faktur);
            $nominal    = round((float) $request->nominal_bayar, 2);
            $jurnalCode = '';

            DB::transaction(function () use ($request, $bayarCode, $noFaktur, $nominal, &$jurnalCode) {
                $faktur = DB::table('farm_faktur_pembelian')
                    ->where('farm_faktur_code', $noFaktur)
                    ->lockForUpdate()
                    ->first();

                if (!$faktur) {
                    throw new \Exception("Faktur {$noFaktur} tidak ditemukan.");
                }

                if ($faktur->farm_faktur_status === 'PAID' || (float) $faktur->farm_faktur_sisa <= 0) {
                    throw new \Exception("Faktur {$noFaktur} sudah lunas dibayar.");
                }

                if ($nominal > (float) $faktur->farm_faktur_sisa) {
                    throw new \Exception(
                        "Nominal bayar (Rp " . number_format($nominal, 0, ',', '.') .
                            ") melebihi sisa faktur (Rp " . number_format($faktur->farm_faktur_sisa, 0, ',', '.') . ")."
                    );
                }

                $kodeDebitInput  = trim((string) ($request->coa_debit_code ?? ''));
                $kodeKreditInput = trim((string) ($request->coa_kredit_code ?? ''));

                $kodeAkunDebit  = $kodeDebitInput !== '' ? $kodeDebitInput : '2110';
                $kodeAkunKredit = $kodeKreditInput !== '' ? $kodeKreditInput : ($mapAkunKas[$request->metode_bayar] ?? '1111');

                $coaMasterMap = DB::table('acc_master_coa_data')
                    ->whereIn('acc_coa_data_no', array_values(array_filter([$kodeAkunDebit, $kodeAkunKredit])))
                    ->pluck('acc_coa_data_name', 'acc_coa_data_no');

                if ($kodeDebitInput !== '' && !$coaMasterMap->has($kodeAkunDebit)) {
                    throw new \Exception("COA Debit ({$kodeAkunDebit}) tidak ditemukan pada master COA.");
                }

                if ($kodeKreditInput !== '' && !$coaMasterMap->has($kodeAkunKredit)) {
                    throw new \Exception("COA Kredit ({$kodeAkunKredit}) tidak ditemukan pada master COA.");
                }

                $namaAkunDebit = $coaMasterMap[$kodeAkunDebit]
                    ?? (trim((string) ($request->coa_debit_name ?? '')) ?: 'Hutang Usaha Supplier');

                $namaAkunKredit = $coaMasterMap[$kodeAkunKredit]
                    ?? (trim((string) ($request->coa_kredit_name ?? ''))
                        ?: (!empty($request->akun_kas)
                            ? trim((string) $request->akun_kas)
                            : 'Kas / Bank (' . str_replace('_', ' ', $request->metode_bayar) . ')'));

                $keteranganKas = !empty($request->akun_kas)
                    ? trim((string) $request->akun_kas)
                    : $namaAkunKredit;

                $userName = Auth::user()->name ?? ($request->petugas ?? 'Keuangan Farmasi');

                DB::table('farm_pembayaran_faktur')->insert([
                    'farm_bayar_code'     => $bayarCode,
                    'farm_bayar_date'     => $request->tgl_bayar,
                    'farm_supplier_name'  => $faktur->farm_supplier_name,
                    'farm_bayar_metode'   => $request->metode_bayar,
                    'farm_bayar_akun_kas' => $keteranganKas,
                    'farm_bayar_ref_no'   => $request->no_ref_bank,
                    'farm_bayar_total'    => $nominal,
                    'farm_bayar_petugas'  => $userName,
                    'farm_bayar_note'     => $request->catatan,
                    'created_by'          => $userName,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]);

                DB::table('farm_pembayaran_faktur_detail')->insert([
                    'farm_bayar_code'    => $bayarCode,
                    'farm_faktur_code'   => $noFaktur,
                    'farm_nominal_bayar' => $nominal,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);

                $dibayarBaru = round((float) $faktur->farm_faktur_dibayar + $nominal, 2);
                $sisaBaru    = max(0, round((float) $faktur->farm_faktur_grand_total - $dibayarBaru, 2));
                $statusBaru  = $sisaBaru <= 0 ? 'PAID' : 'PARTIAL_PAID';

                DB::table('farm_faktur_pembelian')
                    ->where('id_faktur', $faktur->id_faktur)
                    ->update([
                        'farm_faktur_dibayar' => $dibayarBaru,
                        'farm_faktur_sisa'    => $sisaBaru,
                        'farm_faktur_status'  => $statusBaru,
                        'updated_at'          => now(),
                    ]);

                $refInfo = !empty($request->no_ref_bank) ? " [Ref: {$request->no_ref_bank}]" : '';

                $jurnalCode = $this->catatJurnalKeuangan(
                    'BAYAR_FAKTUR',
                    $bayarCode,
                    $request->tgl_bayar,
                    "Pembayaran Faktur {$noFaktur} ({$faktur->farm_supplier_name}) - {$bayarCode}{$refInfo}",
                    [
                        [
                            'akun_code'  => $kodeAkunDebit,
                            'akun_name'  => $namaAkunDebit,
                            'posisi'     => 'DEBIT',
                            'nominal'    => $nominal,
                            'keterangan' => "Pelunasan/angsuran Faktur {$noFaktur} ({$bayarCode})",
                        ],
                        [
                            'akun_code'  => $kodeAkunKredit,
                            'akun_name'  => $namaAkunKredit,
                            'posisi'     => 'KREDIT',
                            'nominal'    => $nominal,
                            'keterangan' => "Pembayaran {$keteranganKas} atas Faktur {$noFaktur}{$refInfo}",
                        ],
                    ],
                    $userName
                );
            });

            return response()->json([
                'status'      => true,
                'bayar_code'  => $bayarCode,
                'jurnal_code' => $jurnalCode,
                'message'     => "Pembayaran {$bayarCode} untuk Faktur {$noFaktur} berhasil dicatat dan masuk jurnal ({$jurnalCode})!"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
    // RIWAYAT TRANSAKSI
    public function manajemen_farmasi_riwayat_transaksi($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $riwayatFaktur = DB::table('farm_faktur_pembelian as f')
                ->leftJoin('farm_penerimaan_barang as g', 'g.farm_grn_code', '=', 'f.farm_grn_code')
                ->select(
                    'f.*',
                    'g.farm_grn_date'
                )
                ->orderBy('f.farm_faktur_date', 'desc')
                ->orderBy('f.id_faktur', 'desc')
                ->get();

            $detailItems = DB::table('farm_faktur_pembelian_detail')
                ->orderBy('id_faktur_detail', 'asc')
                ->get()
                ->groupBy('farm_faktur_code');

            return view('app-farmasi.manajemen.riwayat-transaksi-po', [
                'riwayatFaktur' => $riwayatFaktur,
                'detailItems'   => $detailItems,
                'akses'         => $akses,
                'code'          => $id,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function riwayat_faktur_hapus(Request $request)
    {
        $noFaktur = trim((string)$request->no_faktur);

        if ($noFaktur === '') {
            return response()->json([
                'status'  => false,
                'message' => 'Nomor Faktur tidak valid.'
            ], 422);
        }

        try {
            DB::transaction(function () use ($noFaktur) {
                $faktur = DB::table('farm_faktur_pembelian')
                    ->where('farm_faktur_code', $noFaktur)
                    ->lockForUpdate()
                    ->first();

                if (!$faktur) {
                    throw new \Exception("Faktur {$noFaktur} tidak ditemukan.");
                }

                if ((float) $faktur->farm_faktur_dibayar > 0) {
                    throw new \Exception("Faktur {$noFaktur} sudah memiliki riwayat pembayaran dan tidak dapat dihapus langsung.");
                }

                DB::table('farm_faktur_pembelian_detail')
                    ->where('farm_faktur_code', $noFaktur)
                    ->delete();

                DB::table('farm_faktur_pembelian')
                    ->where('id_faktur', $faktur->id_faktur)
                    ->delete();
            });

            return response()->json([
                'status'  => true,
                'message' => "Faktur {$noFaktur} berhasil dihapus."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
    // DATA OBAT
    public function manajemen_farmasi_data_obat($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('farm_data_obat')
                ->leftJoin('farm_data_satuan', 'farm_data_satuan.farm_data_satuan_code', '=', 'farm_data_obat.farm_data_obat_satuan')
                ->leftJoin('farm_data_jenis', 'farm_data_jenis.farm_data_jenis_code', '=', 'farm_data_obat.farm_data_obat_jenis')
                ->select([
                    'farm_data_obat.*',
                    'farm_data_satuan.farm_data_satuan_name',
                    'farm_data_jenis.farm_data_jenis_name'
                ])
                ->get();

            // Cek jika request dari AJAX (untuk refresh partial table)
            if (request()->ajax()) {
                return view('app-farmasi.manajemen.partials.table-data-obat', ['data' => $data])->render();
            }

            return view('app-farmasi.manajemen.data-obat', [
                'data'  => $data,
                'akses' => $akses,
                'code'  => $id
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function manajemen_farmasi_data_obat_add(Request $request)
    {
        return view('app-farmasi.manajemen.master-obat.form-add');
    }

    public function manajemen_farmasi_data_obat_save(Request $request)
    {
        try {
            $gambarPath = null;

            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $uploadDir = public_path('img/obat');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $fileName);
                $gambarPath = 'img/obat/' . $fileName;
            }

            DB::table('farm_data_obat')->insert([
                'farm_data_obat_code'         => (string) Str::uuid(),
                'farm_data_obat_name'         => $request->name,
                'farm_data_obat_generik'      => $request->generik ?: null,
                'farm_data_obat_cat'          => $request->kategori,
                'farm_data_obat_golongan'     => $request->golongan ?: null,
                'farm_data_obat_jenis'        => $request->jenis,
                'farm_data_obat_satuan'       => $request->satuan,
                'farm_data_obat_pabrik'       => $request->pabrik ?: null,
                'farm_data_obat_gambar'       => $gambarPath,
                'farm_data_obat_stok'         => 0,
                'farm_data_obat_stok_minimum' => $request->stok_min ?? 0,
                'is_active'                   => $request->has('is_active') ? ((int) $request->is_active ? 1 : 0) : 1,
                'farm_data_obat_keterangan'   => $request->keterangan ?: null,
                'created_at'                  => now(),
                'updated_at'                  => now(),
            ]);

            $data = DB::table('farm_data_obat')->get();
            return view('app-farmasi.manajemen.master-obat.data-table-obat', ['data' => $data]);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function manajemen_farmasi_data_obat_update(Request $request)
    {
        $data = DB::table('farm_data_obat')->where('farm_data_obat_code', $request->code)->first();
        return view('app-farmasi.manajemen.master-obat.form-update', ['data' => $data]);
    }

    public function manajemen_farmasi_data_obat_update_save(Request $request)
    {
        try {
            $existing = DB::table('farm_data_obat')->where('farm_data_obat_code', $request->code)->first();
            if (!$existing) {
                return 0;
            }

            $gambarPath = $existing->farm_data_obat_gambar ?? null;

            if ($request->hasFile('gambar')) {
                if (!empty($gambarPath) && File::exists(public_path($gambarPath))) {
                    File::delete(public_path($gambarPath));
                }

                $file = $request->file('gambar');
                $uploadDir = public_path('img/obat');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $fileName);
                $gambarPath = 'img/obat/' . $fileName;
            }

            DB::table('farm_data_obat')->where('farm_data_obat_code', $request->code)->update([
                'farm_data_obat_name'         => $request->name,
                'farm_data_obat_generik'      => $request->generik ?: null,
                'farm_data_obat_cat'          => $request->kategori,
                'farm_data_obat_golongan'     => $request->golongan ?: null,
                'farm_data_obat_jenis'        => $request->jenis,
                'farm_data_obat_satuan'       => $request->satuan,
                'farm_data_obat_pabrik'       => $request->pabrik ?: null,
                'farm_data_obat_gambar'       => $gambarPath,
                'farm_data_obat_stok_minimum' => $request->stok_min ?? 0,
                'is_active'                   => $request->has('is_active') ? ((int) $request->is_active ? 1 : 0) : ($existing->is_active ?? 1),
                'farm_data_obat_keterangan'   => $request->keterangan ?: null,
                'updated_at'                  => now(),
            ]);

            $data = DB::table('farm_data_obat')->get();
            return view('app-farmasi.manajemen.master-obat.data-table-obat', ['data' => $data]);
        } catch (\Throwable $e) {
            return 0;
        }
    }
    public function manajemen_farmasi_data_obat_add_batch(Request $request)
    {
        $grn = DB::table('farm_penerimaan_barang')
            ->where('farm_grn_status', 'POSTED')
            ->orderBy('farm_grn_date', 'desc')
            ->get();

        return view('app-farmasi.manajemen.master-obat.form-add-batch', [
            'code' => $request->code,
            'grns' => $grn
        ]);
    }
    public function manajemen_farmasi_data_obat_save_batch(Request $request)
    {
        try {
            DB::table('farm_data_obat_exp')->insert([
                'farm_data_obat_exp_code' => str::uuid(),
                'farm_data_obat_code' => $request->code,
                'pem_grn_token_code' => $request->grn,
                'data_obat_tanggal_masuk' => $request->masuk,
                'data_obat_tanggal_exp' => $request->exp,
                'data_obat_stok' => $request->stok,
                'data_obat_rak' => $request->rak,
                'created_at' => now()
            ]);
            $data = DB::table('farm_data_obat')->get();
            return view('app-farmasi.manajemen.master-obat.data-table-obat', ['data' => $data]);
        } catch (\Throwable $e) {
            return 0;
        }
    }
    public function manajemen_farmasi_data_obat_batch_detail(Request $request)
    {
        $obat = DB::table('farm_data_obat')
            ->where('farm_data_obat_code', $request->code)
            ->first();

        $data = DB::table('farm_penerimaan_barang_detail as d')
            ->join('farm_penerimaan_barang as g', 'g.farm_grn_code', '=', 'd.farm_grn_code')
            ->where('d.farm_data_obat_code', $request->code)
            ->where('g.farm_grn_status', 'POSTED')
            ->select([
                'd.id_grn_detail',
                'd.farm_grn_code',
                'd.farm_data_obat_code',
                'd.farm_data_obat_name',
                'd.farm_grn_batch_no',
                'd.farm_grn_exp_date',
                'd.farm_grn_qty_po',
                'd.farm_grn_qty_terima',
                'd.farm_grn_satuan',
                'd.farm_grn_harga_beli',
                'd.farm_grn_subtotal',
                'd.farm_grn_kondisi',
                'g.farm_po_code',
                'g.farm_grn_no_faktur',
                'g.farm_grn_date',
                'g.farm_supplier_name',
                'g.farm_gudang_code',
                'g.farm_grn_status',
            ])
            ->orderBy('d.farm_grn_exp_date', 'asc')
            ->orderBy('g.farm_grn_date', 'desc')
            ->get()
            ->map(function ($row) {
                $awal = (int) ($row->farm_grn_qty_terima ?? 0);

                $terpakai = (int) DB::table('farm_gudang_mutasi')
                    ->where('farm_data_obat_code', $row->farm_data_obat_code)
                    ->where('farm_batch_no', $row->farm_grn_batch_no)
                    ->where('farm_exp_date', $row->farm_grn_exp_date)
                    ->whereIn('farm_mutasi_jenis', [
                        'KELUAR_RESEP',
                        'KELUAR_NON_RESEP',
                        'RETUR_SUPPLIER',
                    ])
                    ->sum('farm_qty_keluar');

                $stokGudang = DB::table('farm_gudang_stok')
                    ->where('farm_data_obat_code', $row->farm_data_obat_code)
                    ->where('farm_batch_no', $row->farm_grn_batch_no)
                    ->where('farm_exp_date', $row->farm_grn_exp_date)
                    ->when(!empty($row->farm_gudang_code), function ($q) use ($row) {
                        $q->where('farm_gudang_code', $row->farm_gudang_code);
                    })
                    ->sum('farm_stok_qty');

                $row->qty_awal = $awal;
                $row->qty_terpakai = $terpakai;
                $row->qty_sisa = $stokGudang !== null ? (int) $stokGudang : max($awal - $terpakai, 0);

                return $row;
            });

        return view('app-farmasi.manajemen.master-obat.form-batch-detail', [
            'data' => $data,
            'obat' => $obat
        ]);
    }
    public function manajemen_farmasi_data_obat_obat_sale(Request $request)
    {
        $grn = DB::table('pem_grn_token')->get();
        $data = DB::table('farm_data_obat_sale')
            ->join('pem_grn_token', 'pem_grn_token.pem_grn_token_code', '=', 'farm_data_obat_sale.pem_grn_token_code')
            ->where('farm_data_obat_code', $request->code)->get();
        return view('app-farmasi.manajemen.master-obat.form-sale-data-obat', [
            'data' => $data,
            'code' => $request->code,
            'grn' => $grn
        ]);
    }
    public function manajemen_farmasi_data_obat_obat_sale_add(Request $request)
    {
        try {
            $cek = DB::table('farm_data_obat_sale')->where('farm_data_obat_code', $request->code)->where('pem_grn_token_code', $request->grn)->first();
            if ($cek) {
                return 1;
            } else {
                DB::table('farm_data_obat_sale')->insert([
                    'farm_data_obat_sale_code' => str::uuid(),
                    'farm_data_obat_code' => $request->code,
                    'pem_grn_token_code' => $request->grn,
                    'farm_data_obat_sale_buy' => $request->harga,
                    'farm_data_obat_sale_sell' => $request->harga,
                    'farm_data_obat_sale_date' => now(),
                    'farm_data_obat_sale_desc' => 'text',
                    'created_at' => now()
                ]);
                $data = DB::table('farm_data_obat_sale')
                    ->join('pem_grn_token', 'pem_grn_token.pem_grn_token_code', '=', 'farm_data_obat_sale.pem_grn_token_code')
                    ->where('farm_data_obat_code', $request->code)->get();
                return view('app-farmasi.manajemen.master-obat.data-table-sale-obat', ['data' => $data]);
            }
        } catch (\Throwable $e) {
            return 0;
        }
    }
    // DATA MASUK DAN KELUAR
    public function manajemen_farmasi_obat_in_out($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('farm_data_obat')->get();
            return view('app-farmasi.manajemen.obat-in-out', ['data' => $data, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    // DATA MASUK DAN KELUAR
    public function manajemen_farmasi_stock_min_max($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('farm_data_obat as fo')
                ->leftJoin('farm_data_satuan as fs', 'fs.farm_data_satuan_code', '=', 'fo.farm_data_obat_satuan')
                ->leftJoin('farm_data_jenis as fj', 'fj.farm_data_jenis_code', '=', 'fo.farm_data_obat_jenis')
                ->select([
                    'fo.*',
                    'fs.farm_data_satuan_name',
                    'fj.farm_data_jenis_name',
                    // Menghitung total stok aktif dari tabel batch/expired
                    DB::raw('(SELECT COALESCE(SUM(data_obat_stok), 0) FROM farm_data_obat_exp WHERE farm_data_obat_exp.farm_data_obat_code = fo.farm_data_obat_code) as total_stok')
                ])
                ->get();

            return view('app-farmasi.manajemen.stox-min-max', [
                'data'  => $data,
                'akses' => $akses,
                'code'  => $id
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    // DATA SUPPLIER
    public function manajemen_farmasi_data_supplier($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('farm_data_obat')->get();
            return view('app-farmasi.manajemen.master-data-supplier', ['data' => $data, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    // DATA SUPPLIER
    public function manajemen_farmasi_data_pelanggan($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('farm_data_obat')->get();
            return view('app-farmasi.manajemen.master-data-pelanggan', ['data' => $data, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    // DATA JURNAL
    private function getDaftarCoa()
    {
        return DB::table('acc_master_coa_data as d')
            ->leftJoin('acc_master_coa as m', 'd.acc_master_coa_code', '=', 'm.acc_master_coa_code')
            ->select(
                'd.id_acc_master_coa_data as id_coa',
                'd.acc_coa_data_no as coa_code',
                'd.acc_coa_data_no as coa_no',
                'd.acc_coa_data_code as coa_data_code',
                'd.acc_coa_data_name as coa_name',
                'd.acc_coa_data_type as coa_type',
                'd.acc_coa_data_level as coa_level',
                'd.acc_coa_data_opt as coa_opt',
                'd.acc_coa_data_status as coa_status',
                'd.acc_master_coa_code as master_code',
                'm.acc_master_coa_name as master_name'
            )
            ->orderBy('d.acc_coa_data_no', 'asc')
            ->get();
    }
    public function manajemen_farmasi_jurnal_umum($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            return view('app-farmasi.manajemen.jurnal-umum', [
                'akses' => $akses,
                'code'  => $id,
                'coa'   => $this->getDaftarCoa(),
            ]);
        }

        return Redirect::to('dashboard/home');
    }
    public function jurnal_umum_data(Request $request)
    {
        $tglMulai   = $request->get('tgl_mulai');
        $tglSelesai = $request->get('tgl_selesai');
        $tipe       = $request->get('tipe');
        $status     = $request->get('status');

        $query = DB::table('farm_jurnal_detail as jd')
            ->join('farm_jurnal_umum as ju', 'jd.farm_jurnal_code', '=', 'ju.farm_jurnal_code')
            ->leftJoin('acc_master_coa_data as c', 'jd.farm_akun_code', '=', 'c.acc_coa_data_no')
            ->select(
                'jd.id_jurnal_detail as id',
                'ju.farm_jurnal_code as jurnal_no_bukti',
                'ju.farm_jurnal_date as jurnal_tgl',
                'ju.farm_jurnal_tipe as jurnal_tipe',
                'ju.farm_jurnal_ref_code as jurnal_ref_code',
                'ju.farm_jurnal_deskripsi as jurnal_keterangan',
                'ju.farm_jurnal_status as jurnal_status',
                'ju.created_by',
                'jd.farm_akun_code as coa_code',
                DB::raw("COALESCE(NULLIF(jd.farm_akun_name, ''), c.acc_coa_data_name, jd.farm_akun_code) as coa_name"),
                'jd.farm_posisi',
                'jd.farm_nominal',
                'jd.farm_keterangan as detail_keterangan',
                DB::raw("CASE WHEN jd.farm_posisi = 'DEBIT' THEN jd.farm_nominal ELSE 0 END as jurnal_debit"),
                DB::raw("CASE WHEN jd.farm_posisi = 'KREDIT' THEN jd.farm_nominal ELSE 0 END as jurnal_kredit")
            );

        if (!empty($tglMulai)) {
            $query->whereDate('ju.farm_jurnal_date', '>=', $tglMulai);
        }
        if (!empty($tglSelesai)) {
            $query->whereDate('ju.farm_jurnal_date', '<=', $tglSelesai);
        }
        if (!empty($tipe)) {
            $query->where('ju.farm_jurnal_tipe', $tipe);
        }
        if (!empty($status)) {
            $query->where('ju.farm_jurnal_status', $status);
        }

        $rows = $query
            ->orderBy('ju.farm_jurnal_date', 'desc')
            ->orderBy('ju.farm_jurnal_code', 'asc')
            ->orderBy('jd.id_jurnal_detail', 'asc')
            ->get();

        return response()->json($rows);
    }
    private function generateJurnalCode(string $tanggal): string
    {
        $ymd    = date('Ymd', strtotime($tanggal));
        $prefix = "JRN-{$ymd}-";

        $last = DB::table('farm_jurnal_umum')
            ->where('farm_jurnal_code', 'like', $prefix . '%')
            ->orderBy('farm_jurnal_code', 'desc')
            ->value('farm_jurnal_code');

        $nextNum = 1;
        if ($last && preg_match('/(\d+)$/', $last, $m)) {
            $nextNum = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
    }
    public function jurnal_umum_store(Request $request)
    {
        $request->validate([
            'jurnal_tgl'              => 'required|date',
            'jurnal_tipe'             => 'nullable|in:FAKTUR_BELI,BAYAR_FAKTUR,GRN_MASUK,PENJUALAN,PENYESUAIAN',
            'jurnal_ref_code'         => 'nullable|string|max:50',
            'jurnal_keterangan'       => 'required|string|max:255',
            'details'                 => 'required|array|min:2',
            'details.*.coa_code'      => 'required|string|exists:acc_master_coa_data,acc_coa_data_no',
            'details.*.jurnal_debit'  => 'required|numeric|min:0',
            'details.*.jurnal_kredit' => 'required|numeric|min:0',
        ]);

        $totalDebit  = round((float) collect($request->details)->sum('jurnal_debit'), 2);
        $totalKredit = round((float) collect($request->details)->sum('jurnal_kredit'), 2);

        if ($totalDebit <= 0 || abs($totalDebit - $totalKredit) > 0.01) {
            return response()->json([
                'message' => 'Total Debit dan Kredit harus lebih dari 0 dan seimbang (balance).'
            ], 422);
        }

        $jurnalCode = $request->jurnal_no_bukti ?: $this->generateJurnalCode($request->jurnal_tgl);
        $tipe       = $request->jurnal_tipe ?: 'PENYESUAIAN';
        $refCode    = $request->jurnal_ref_code ?: $jurnalCode;
        $userName   = Auth::user()->name ?? Auth::user()->nama ?? 'SYSTEM';

        $coaMap = DB::table('acc_master_coa_data')
            ->pluck('acc_coa_data_name', 'acc_coa_data_no');

        DB::beginTransaction();
        try {
            $now = now();

            DB::table('farm_jurnal_umum')->insert([
                'farm_jurnal_code'      => $jurnalCode,
                'farm_jurnal_date'      => $request->jurnal_tgl,
                'farm_jurnal_tipe'      => $tipe,
                'farm_jurnal_ref_code'  => $refCode,
                'farm_jurnal_deskripsi' => $request->jurnal_keterangan,
                'farm_total_debit'      => $totalDebit,
                'farm_total_kredit'     => $totalKredit,
                'farm_jurnal_status'    => 'POSTED',
                'created_by'            => $userName,
                'created_at'            => $now,
                'updated_at'            => $now,
            ]);

            foreach ($request->details as $d) {
                $debit  = round((float) $d['jurnal_debit'], 2);
                $kredit = round((float) $d['jurnal_kredit'], 2);
                if ($debit <= 0 && $kredit <= 0) {
                    continue;
                }

                DB::table('farm_jurnal_detail')->insert([
                    'farm_jurnal_code' => $jurnalCode,
                    'farm_akun_code'   => $d['coa_code'],
                    'farm_akun_name'   => $coaMap[$d['coa_code']] ?? $d['coa_code'],
                    'farm_posisi'      => $debit > 0 ? 'DEBIT' : 'KREDIT',
                    'farm_nominal'     => $debit > 0 ? $debit : $kredit,
                    'farm_keterangan'  => $request->jurnal_keterangan,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => "Jurnal umum ({$jurnalCode}) berhasil disimpan."
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
    public function jurnal_umum_update(Request $request)
    {
        $request->validate([
            'jurnal_no_bukti'         => 'required|string|exists:farm_jurnal_umum,farm_jurnal_code',
            'jurnal_tgl'              => 'required|date',
            'jurnal_tipe'             => 'nullable|in:FAKTUR_BELI,BAYAR_FAKTUR,GRN_MASUK,PENJUALAN,PENYESUAIAN',
            'jurnal_ref_code'         => 'nullable|string|max:50',
            'jurnal_keterangan'       => 'required|string|max:255',
            'details'                 => 'required|array|min:2',
            'details.*.coa_code'      => 'required|string|exists:acc_master_coa_data,acc_coa_data_no',
            'details.*.jurnal_debit'  => 'required|numeric|min:0',
            'details.*.jurnal_kredit' => 'required|numeric|min:0',
        ]);

        $totalDebit  = round((float) collect($request->details)->sum('jurnal_debit'), 2);
        $totalKredit = round((float) collect($request->details)->sum('jurnal_kredit'), 2);

        if ($totalDebit <= 0 || abs($totalDebit - $totalKredit) > 0.01) {
            return response()->json([
                'message' => 'Total Debit dan Kredit harus lebih dari 0 dan seimbang (balance).'
            ], 422);
        }

        $jurnalCode = $request->jurnal_no_bukti;
        $existing   = DB::table('farm_jurnal_umum')->where('farm_jurnal_code', $jurnalCode)->first();
        $tipe       = $request->jurnal_tipe ?: ($existing->farm_jurnal_tipe ?? 'PENYESUAIAN');
        $refCode    = $request->jurnal_ref_code ?: ($existing->farm_jurnal_ref_code ?? $jurnalCode);

        $coaMap = DB::table('acc_master_coa_data')
            ->pluck('acc_coa_data_name', 'acc_coa_data_no');

        DB::beginTransaction();
        try {
            $now = now();

            DB::table('farm_jurnal_umum')
                ->where('farm_jurnal_code', $jurnalCode)
                ->update([
                    'farm_jurnal_date'      => $request->jurnal_tgl,
                    'farm_jurnal_tipe'      => $tipe,
                    'farm_jurnal_ref_code'  => $refCode,
                    'farm_jurnal_deskripsi' => $request->jurnal_keterangan,
                    'farm_total_debit'      => $totalDebit,
                    'farm_total_kredit'     => $totalKredit,
                    'updated_at'            => $now,
                ]);

            DB::table('farm_jurnal_detail')
                ->where('farm_jurnal_code', $jurnalCode)
                ->delete();

            foreach ($request->details as $d) {
                $debit  = round((float) $d['jurnal_debit'], 2);
                $kredit = round((float) $d['jurnal_kredit'], 2);
                if ($debit <= 0 && $kredit <= 0) {
                    continue;
                }

                DB::table('farm_jurnal_detail')->insert([
                    'farm_jurnal_code' => $jurnalCode,
                    'farm_akun_code'   => $d['coa_code'],
                    'farm_akun_name'   => $coaMap[$d['coa_code']] ?? $d['coa_code'],
                    'farm_posisi'      => $debit > 0 ? 'DEBIT' : 'KREDIT',
                    'farm_nominal'     => $debit > 0 ? $debit : $kredit,
                    'farm_keterangan'  => $request->jurnal_keterangan,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => "Koreksi jurnal ({$jurnalCode}) berhasil disimpan."
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
    public function jurnal_umum_delete(Request $request)
    {
        $request->validate(['jurnal_no_bukti' => 'required|string']);

        DB::table('farm_jurnal_umum')
            ->where('farm_jurnal_code', $request->jurnal_no_bukti)
            ->delete();

        return response()->json([
            'message' => "Jurnal ({$request->jurnal_no_bukti}) berhasil dihapus."
        ]);
    }
    // DATA SUPPLIER
    public function master_data_farmasi_harga_obat($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $penjamins = DB::table('medical_penjamin')->get();

            $obats = DB::table('farm_data_obat as fo')
                ->leftJoin('farm_data_satuan as fs', 'fs.farm_data_satuan_code', '=', 'fo.farm_data_obat_satuan')
                ->select('fo.*', 'fs.farm_data_satuan_name')
                ->get();

            return view('app-farmasi.master-data.master-harga-obat', [
                'akses'     => $akses,
                'code'      => $id,
                'penjamins' => $penjamins,
                'obats'     => $obats
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function master_data_farmasi_harga_obat_save(Request $request)
    {
        $subPenjaminId = $request->input('sub_penjamin_id');
        $penjaminId    = $request->input('penjamin_id');
        $items         = $request->input('item', []); // Format: [ obat_code => [ 'harga' => 1000, 'status' => 1 ] ]

        if (!$subPenjaminId) {
            return response()->json(['success' => false, 'message' => 'Sub penjamin belum dipilih!']);
        }

        foreach ($items as $obatCode => $data) {
            $isActive = isset($data['status']) ? 1 : 0;
            $harga    = str_replace('.', '', $data['harga'] ?? 0); // Bersihkan format rupiah jika ada

            if ($isActive) {
                // Jika diaktifkan, simpan atau update harganya
                DB::table('farm_penjamin_obat')->updateOrInsert(
                    [
                        'farm_data_obat_code' => $obatCode,
                        'sub_penjamin_id'     => $subPenjaminId,
                    ],
                    [
                        'penjamin_id'         => $penjaminId,
                        'harga_jual'          => $harga,
                        'status'              => 1,
                        'updated_at'          => now(),
                        'created_at'          => now()
                    ]
                );
            } else {
                // Jika dinonaktifkan, Anda bisa menghapusnya dari database atau mengubah statusnya jadi 0
                DB::table('farm_penjamin_obat')
                    ->where('farm_data_obat_code', $obatCode)
                    ->where('sub_penjamin_id', $subPenjaminId)
                    ->update(['status' => 0, 'updated_at' => now()]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Pengaturan master harga obat berhasil disimpan!']);
    }
    public function master_data_farmasi_harga_obat_get(Request $request)
    {
        $subPenjaminId = $request->input('sub_penjamin_id');

        // Mengambil data harga dan status aktif per kode obat
        $pricesData = DB::table('farm_penjamin_obat')
            ->where('sub_penjamin_id', $subPenjaminId)
            ->select('farm_data_obat_code', 'harga_jual', 'status')
            ->get()
            ->keyBy('farm_data_obat_code');

        return response()->json([
            'prices' => $pricesData
        ]);
    }
    // DATA SUPPLIER
    public function master_data_farmasi_harga_obat_default($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $obats = DB::table('farm_data_obat')
                ->orderBy('farm_data_obat_name', 'asc')
                ->get()
                ->map(function ($obat) {
                    $defaultSale = DB::table('farm_data_obat_sale')
                        ->where('farm_data_obat_code', $obat->farm_data_obat_code)
                        ->where('is_default', 1)
                        ->whereNull('penjamin_id')
                        ->whereNull('sub_penjamin_id')
                        ->orderByDesc('id_farm_data_obat_sale')
                        ->first();

                    if ($defaultSale) {
                        $isAktif = (int) ($defaultSale->is_active ?? 0) === 1;
                        $hargaDefault = (float) ($defaultSale->farm_data_obat_sale_sell ?? 0);
                    } else {
                        $hargaBeliTerakhir = DB::table('farm_penerimaan_barang_detail as d')
                            ->join('farm_penerimaan_barang as g', 'g.farm_grn_code', '=', 'd.farm_grn_code')
                            ->where('d.farm_data_obat_code', $obat->farm_data_obat_code)
                            ->where('g.farm_grn_status', 'POSTED')
                            ->orderBy('g.farm_grn_date', 'desc')
                            ->orderBy('d.id_grn_detail', 'desc')
                            ->value('d.farm_grn_harga_beli');

                        $hargaDefault = (float) ($hargaBeliTerakhir ?? 0);
                        $isAktif = $hargaDefault > 0;
                    }

                    $obat->harga_default_aktif = $hargaDefault;
                    $obat->status_aktif = $isAktif ? 1 : 0;

                    return $obat;
                });

            return view('app-farmasi.master-data.master-harga-default', [
                'akses' => $akses,
                'code'  => $id,
                'obats' => $obats,
            ]);
        }

        return Redirect::to('dashboard/home');
    }

    public function master_data_farmasi_harga_obat_default_save(Request $request)
    {
        $items = $request->input('item', []);

        if (!is_array($items) || empty($items)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data harga obat yang dikirim.',
            ]);
        }

        try {
            DB::transaction(function () use ($items) {
                foreach ($items as $kodeObat => $row) {
                    $isActive = isset($row['status']) && (string) $row['status'] === '1' ? 1 : 0;
                    $hargaRaw = preg_replace('/[^0-9]/', '', (string) ($row['harga'] ?? '0'));
                    $hargaJual = $isActive === 1 ? (int) ($hargaRaw ?: 0) : 0;

                    $hargaBeli = (int) (DB::table('farm_penerimaan_barang_detail as d')
                        ->join('farm_penerimaan_barang as g', 'g.farm_grn_code', '=', 'd.farm_grn_code')
                        ->where('d.farm_data_obat_code', $kodeObat)
                        ->where('g.farm_grn_status', 'POSTED')
                        ->orderBy('g.farm_grn_date', 'desc')
                        ->orderBy('d.id_grn_detail', 'desc')
                        ->value('d.farm_grn_harga_beli') ?? 0);

                    $existing = DB::table('farm_data_obat_sale')
                        ->where('farm_data_obat_code', $kodeObat)
                        ->where('is_default', 1)
                        ->whereNull('penjamin_id')
                        ->whereNull('sub_penjamin_id')
                        ->orderByDesc('id_farm_data_obat_sale')
                        ->first();

                    $payload = [
                        'farm_data_obat_sale_buy'  => $hargaBeli,
                        'farm_data_obat_sale_sell' => $hargaJual,
                        'is_active'                => $isActive,
                        'farm_data_obat_sale_date' => now()->toDateString(),
                        'farm_data_obat_sale_desc' => 'Harga default obat',
                        'updated_at'               => now(),
                    ];

                    if ($existing) {
                        DB::table('farm_data_obat_sale')
                            ->where('id_farm_data_obat_sale', $existing->id_farm_data_obat_sale)
                            ->update($payload);
                    } else {
                        DB::table('farm_data_obat_sale')->insert(array_merge($payload, [
                            'farm_data_obat_sale_code' => 'DEF-' . $kodeObat . '-' . now()->format('YmdHis') . rand(10, 99),
                            'farm_data_obat_code'      => $kodeObat,
                            'pem_grn_token_code'       => null,
                            'penjamin_id'              => null,
                            'sub_penjamin_id'          => null,
                            'is_default'               => 1,
                            'created_at'               => now(),
                        ]));
                    }
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Harga default obat berhasil disimpan ke farm_data_obat_sale.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan harga default obat: ' . $e->getMessage(),
            ], 500);
        }
    }
}
