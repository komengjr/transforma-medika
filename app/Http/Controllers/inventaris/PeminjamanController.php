<?php

namespace App\Http\Controllers\inventaris;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use Maatwebsite\Excel\Facades\Excel;

class PeminjamanController extends Controller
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
    public function menu_data_peminjaman($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            return view('app-inventaris.peminjaman.data-peminjaman', [
                'akses' => $akses,
                'code'  => $id,
            ]);
        }
        return Redirect::to('dashboard/home');
    }
    public function get_data_peminjaman(Request $request)
    {
        $cabang       = Auth::user()->access_cabang;
        $statusFilter = trim((string)$request->input('status', ''));
        $search       = trim((string)$request->input('search', ''));

        $query = DB::table('inv_peminjaman as p')
            ->leftJoin('inv_data_location as l', 'p.inv_location_tujuan_code', '=', 'l.inv_data_location_code')
            ->where('p.inv_peminjaman_cabang', $cabang)
            ->select(
                'p.*',
                'l.inv_data_location_name as lokasi_tujuan_nama'
            );

        if ($statusFilter !== '') {
            $query->where('p.inv_peminjaman_status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('p.inv_peminjaman_code', 'like', '\%' . $search . '%')
                    ->orWhere('p.inv_peminjaman_title', 'like', '%' . $search . '%')
                    ->orWhere('p.inv_peminjaman_type', 'like', '%' . $search . '%')
                    ->orWhere('p.inv_peminjaman_peminjam_nama', 'like', '%' . $search . '%')
                    ->orWhere('p.inv_peminjaman_peminjam_unit', 'like', '%' . $search . '%')
                    ->orWhere('l.inv_data_location_name', 'like', '%' . $search . '%');
            });
        }

        $rows = $query->orderByDesc('p.id_inv_peminjaman')->get();

        // Hitung ringkasan jumlah item per kode peminjaman
        $codes = $rows->pluck('inv_peminjaman_code')->toArray();
        $itemStats = DB::table('inv_peminjaman_detail')
            ->whereIn('inv_peminjaman_code', $codes)
            ->select(
                'inv_peminjaman_code',
                DB::raw('COUNT(*) as total_item'),
                DB::raw("SUM(CASE WHEN inv_peminjaman_status_item = 'Dikembalikan' THEN 1 ELSE 0 END) as kembali_item")
            )
            ->groupBy('inv_peminjaman_code')
            ->get()
            ->keyBy('inv_peminjaman_code');

        $data = [];
        $no = 1;

        foreach ($rows as $row) {
            $stat = $itemStats->get($row->inv_peminjaman_code);
            $totalItem   = (int) ($stat->total_item ?? 0);
            $kembaliItem = (int) ($stat->kembali_item ?? 0);

            switch ($row->inv_peminjaman_status) {
                case 'Diajukan':
                    $statusBadge = '<span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle">Diajukan</span>';
                    break;
                case 'Disetujui':
                    $statusBadge = '<span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle">Disetujui</span>';
                    break;
                case 'Dipinjam':
                    $statusBadge = '<span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle">Dipinjam</span>';
                    break;
                case 'Sebagian Dikembalikan':
                    $statusBadge = '<span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle">Sebagian Kembali</span>';
                    break;
                case 'Dikembalikan':
                    $statusBadge = '<span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Dikembalikan</span>';
                    break;
                case 'Ditolak':
                case 'Dibatalkan':
                    $statusBadge = '<span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle">' . e($row->inv_peminjaman_status) . '</span>';
                    break;
                default:
                    $statusBadge = '<span class="badge rounded-pill bg-secondary">' . e($row->inv_peminjaman_status) . '</span>';
                    break;
            }

            $tglPinjam   = !empty($row->inv_peminjaman_tgl_pinjam) ? date('d-m-Y', strtotime($row->inv_peminjaman_tgl_pinjam)) : '-';
            $tglKembali  = !empty($row->inv_peminjaman_tgl_kembali_rencana) ? date('d-m-Y', strtotime($row->inv_peminjaman_tgl_kembali_rencana)) : '-';
            $lokasiLabel = $row->lokasi_tujuan_nama ?: ($row->inv_peminjaman_lokasi_luar ?: ($row->inv_location_tujuan_code ?: '-'));

            $aksiHtml = '
            <div class="d-inline-flex gap-1">
                <button type="button" class="btn btn-sm btn-outline-primary btn-detail-peminjaman"
                    data-code="' . e($row->inv_peminjaman_code) . '" title="Detail &amp; Proses">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        ';

            $data[] = [
                'no'            => '<span class="font-mono-code fw-semibold">' . $no++ . '</span>',
                'kode'          => '<div class="font-mono-code fw-bold">' . e($row->inv_peminjaman_code) . '</div><small class="text-muted">' . e($row->inv_peminjaman_type) . '</small>',
                'judul'         => '<div class="fw-bold">' . e($row->inv_peminjaman_title) . '</div><small class="text-muted">' . e($row->inv_peminjaman_keperluan ?: '-') . '</small>',
                'peminjam'      => '<div class="fw-semibold">' . e($row->inv_peminjaman_peminjam_nama) . '</div><small class="text-muted">' . e($row->inv_peminjaman_peminjam_unit ?: '-') . '</small>',
                'lokasi_tujuan' => '<span>' . e($lokasiLabel) . '</span>',
                'jadwal'        => '<div class="font-mono-code small">Pinjam: ' . $tglPinjam . '</div><div class="font-mono-code small text-muted">Kembali: ' . $tglKembali . '</div>',
                'item_info'     => '<span class="font-mono-code fw-semibold">' . $kembaliItem . '/' . $totalItem . '</span> <small class="text-muted">Kembali</small>',
                'status'        => $statusBadge,
                'aksi'          => $aksiHtml,
            ];
        }

        return response()->json([
            'data' => $data,
        ]);
    }
    public function detail_peminjaman(Request $request)
    {
        $code   = $request->input('code');
        $cabang = Auth::user()->access_cabang;

        $header = DB::table('inv_peminjaman as p')
            ->leftJoin('inv_data_location as l', 'p.inv_location_tujuan_code', '=', 'l.inv_data_location_code')
            ->where('p.inv_peminjaman_code', $code)
            ->where('p.inv_peminjaman_cabang', $cabang)
            ->select('p.*', 'l.inv_data_location_name as lokasi_tujuan_nama')
            ->first();

        if (!$header) {
            return response()->json(['status' => false, 'message' => 'Data peminjaman tidak ditemukan.'], 404);
        }

        $details = DB::table('inv_peminjaman_detail as d')
            ->leftJoin('inv_data_master as m', 'd.inv_data_master_code', '=', 'm.inv_data_master_code')
            ->leftJoin('inv_data_class as c', 'd.id_inv_data_class_code', '=', 'c.id_inv_data_class_code')
            ->where('d.inv_peminjaman_code', $code)
            ->select(
                'd.*',
                'm.inv_data_master_name',
                'm.inv_data_master_no',
                'm.inv_data_master_merk',
                'm.inv_data_master_type',
                'm.inv_data_master_seri',
                'c.id_inv_data_class_name'
            )
            ->get();

        $logs = DB::table('inv_peminjaman_log')
            ->where('inv_peminjaman_code', $code)
            ->orderByDesc('id_inv_peminjaman_log')
            ->get();

        return response()->json([
            'status'  => true,
            'header'  => $header,
            'details' => $details,
            'logs'    => $logs,
        ]);
    }
    public function update_status_peminjaman(Request $request)
    {
        $request->validate([
            'code'   => 'required|string',
            'status' => 'required|in:Disetujui,Dipinjam,Ditolak',
        ]);

        $code   = $request->input('code');
        $status = $request->input('status');
        $cabang = Auth::user()->access_cabang;
        $user   = Auth::user()->name ?? (string) Auth::id();

        $header = DB::table('inv_peminjaman')
            ->where('inv_peminjaman_code', $code)
            ->where('inv_peminjaman_cabang', $cabang)
            ->first();

        if (!$header) {
            return response()->json(['status' => false, 'message' => 'Data peminjaman tidak ditemukan.'], 404);
        }

        DB::beginTransaction();
        try {
            $updatePayload = [
                'inv_peminjaman_status' => $status,
                'updated_at'            => now(),
            ];

            if ($status === 'Disetujui') {
                $updatePayload['inv_peminjaman_approved_by'] = $user;
                $updatePayload['inv_peminjaman_approved_at'] = now();
            } elseif ($status === 'Dipinjam') {
                $updatePayload['inv_peminjaman_handed_by'] = $user;
            }

            DB::table('inv_peminjaman')
                ->where('inv_peminjaman_code', $code)
                ->update($updatePayload);

            if (Schema::hasTable('inv_peminjaman_log')) {
                DB::table('inv_peminjaman_log')->insert([
                    'inv_peminjaman_code'            => $code,
                    'inv_peminjaman_log_aksi'        => strtoupper($status),
                    'inv_peminjaman_log_status_lama' => $header->inv_peminjaman_status,
                    'inv_peminjaman_log_status_baru' => $status,
                    'inv_peminjaman_log_keterangan'  => $request->input('catatan') ?: ('Status diubah menjadi ' . $status),
                    'inv_peminjaman_log_user'        => $user,
                    'created_at'                     => now(),
                    'updated_at'                     => now(),
                ]);
            }

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Status peminjaman diperbarui menjadi ' . $status]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Gagal memperbarui status: ' . $e->getMessage()], 500);
        }
    }
    public function proses_pengembalian_barang(Request $request)
    {
        $request->validate([
            'code'       => 'required|string',
            'detail_ids' => 'required|array|min:1',
        ]);

        $code      = $request->input('code');
        $detailIds = $request->input('detail_ids');
        $kondisi   = $request->input('kondisi_kembali', 'Baik');
        $catatan   = $request->input('catatan_kembali');
        $cabang    = Auth::user()->access_cabang;
        $user      = Auth::user()->name ?? (string) Auth::id();

        $header = DB::table('inv_peminjaman')
            ->where('inv_peminjaman_code', $code)
            ->where('inv_peminjaman_cabang', $cabang)
            ->first();

        if (!$header) {
            return response()->json(['status' => false, 'message' => 'Data peminjaman tidak ditemukan.'], 404);
        }

        DB::beginTransaction();
        try {
            DB::table('inv_peminjaman_detail')
                ->where('inv_peminjaman_code', $code)
                ->whereIn('id_inv_peminjaman_detail', $detailIds)
                ->update([
                    'inv_peminjaman_kondisi_kembali' => $kondisi,
                    'inv_peminjaman_catatan_kembali' => $catatan,
                    'inv_peminjaman_tgl_kembali_item' => now(),
                    'inv_peminjaman_status_item'     => 'Dikembalikan',
                    'updated_at'                     => now(),
                ]);

            $totalDetail   = DB::table('inv_peminjaman_detail')->where('inv_peminjaman_code', $code)->count();
            $sudahKembali  = DB::table('inv_peminjaman_detail')
                ->where('inv_peminjaman_code', $code)
                ->where('inv_peminjaman_status_item', 'Dikembalikan')
                ->count();

            $statusHeaderBaru = $sudahKembali >= $totalDetail ? 'Dikembalikan' : 'Sebagian Dikembalikan';

            DB::table('inv_peminjaman')
                ->where('inv_peminjaman_code', $code)
                ->update([
                    'inv_peminjaman_status'            => $statusHeaderBaru,
                    'inv_peminjaman_tgl_kembali_aktual' => $statusHeaderBaru === 'Dikembalikan' ? now() : $header->inv_peminjaman_tgl_kembali_aktual,
                    'inv_peminjaman_returned_by'       => $user,
                    'updated_at'                       => now(),
                ]);

            if (Schema::hasTable('inv_peminjaman_log')) {
                DB::table('inv_peminjaman_log')->insert([
                    'inv_peminjaman_code'            => $code,
                    'inv_peminjaman_log_aksi'        => $statusHeaderBaru === 'Dikembalikan' ? 'RETURN_ALL' : 'RETURN_ITEM',
                    'inv_peminjaman_log_status_lama' => $header->inv_peminjaman_status,
                    'inv_peminjaman_log_status_baru' => $statusHeaderBaru,
                    'inv_peminjaman_log_keterangan'  => 'Pengembalian ' . count($detailIds) . ' item (Kondisi: ' . $kondisi . '). ' . ($catatan ?: ''),
                    'inv_peminjaman_log_user'        => $user,
                    'created_at'                     => now(),
                    'updated_at'                     => now(),
                ]);
            }

            DB::commit();
            return response()->json([
                'status'  => true,
                'message' => 'Proses pengembalian barang berhasil dicatat.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Gagal memproses pengembalian: ' . $e->getMessage()], 500);
        }
    }
    public function menu_order_peminjaman($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $locations = DB::table('inv_data_location')
                ->orderBy('inv_data_location_name', 'asc')
                ->get();

            return view('app-inventaris.peminjaman.order-peminjaman', [
                'akses'     => $akses,
                'code'      => $id,
                'locations' => $locations,
            ]);
        }

        return Redirect::to('dashboard/home');
    }
    public function get_barang_peminjaman(Request $request)
    {
        $cabang = Auth::user()->access_cabang;
        $search = trim((string) $request->input('search', ''));

        $query = DB::table('inv_data_master as m')
            ->leftJoin('inv_data_class as c', 'm.id_inv_data_class_code', '=', 'c.id_inv_data_class_code')
            ->leftJoin('inv_data_location as l', 'm.inv_data_location_code', '=', 'l.inv_data_location_code')
            ->where('m.inv_data_master_cabang', $cabang)
            ->where('m.inv_data_master_status', '1')
            ->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('inv_peminjaman_detail as d')
                    ->whereColumn('d.inv_data_master_code', 'm.inv_data_master_code')
                    ->where('d.inv_peminjaman_status_item', 'Dipinjam');
            })
            ->select(
                'm.id_inv_data_master',
                'm.inv_data_master_code',
                'm.inv_data_master_no',
                'm.inv_data_master_name',
                'm.inv_data_master_merk',
                'm.inv_data_master_type',
                'm.inv_data_master_seri',
                'm.inv_data_location_code',
                'm.id_inv_data_class_code',
                'c.id_inv_data_class_name',
                'l.inv_data_location_name',
                'l.inv_master_location_code'
            );

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('m.inv_data_master_name', 'like', '%' . $search . '%')
                    ->orWhere('m.inv_data_master_code', 'like', '%' . $search . '%')
                    ->orWhere('m.inv_data_master_no', 'like', '%' . $search . '%')
                    ->orWhere('m.inv_data_master_merk', 'like', '%' . $search . '%')
                    ->orWhere('m.inv_data_master_type', 'like', '%' . $search . '%')
                    ->orWhere('m.inv_data_master_seri', 'like', '%' . $search . '%')
                    ->orWhere('c.id_inv_data_class_name', 'like', '%' . $search . '%')
                    ->orWhere('l.inv_data_location_name', 'like', '%' . $search . '%');
            });
        }

        $items = $query->orderBy('m.inv_data_master_name', 'asc')->limit(50)->get();

        return response()->json([
            'status' => true,
            'data'   => $items,
        ]);
    }

    public function simpan_order_peminjaman(Request $request)
    {
        $request->validate([
            'judul_peminjaman'    => 'required|string|max:200',
            'tipe_peminjaman'     => 'required|string|max:100',
            'peminjam_nama'       => 'required|string|max:150',
            'tgl_pinjam'          => 'required|date',
            'tgl_kembali_rencana' => 'required|date|after_or_equal:tgl_pinjam',
            'items'               => 'required|array|min:1',
            'items.*.code'        => 'required|string',
        ]);

        $cabang = Auth::user()->access_cabang;
        $kodePeminjaman = 'PJM-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        try {
            DB::beginTransaction();

            $selectedCodes = collect($request->input('items'))->pluck('code')->unique()->values();

            $sedangDipinjam = DB::table('inv_peminjaman_detail')
                ->whereIn('inv_data_master_code', $selectedCodes)
                ->where('inv_peminjaman_status_item', 'Dipinjam')
                ->pluck('inv_data_master_code');

            if ($sedangDipinjam->isNotEmpty()) {
                DB::rollBack();
                return response()->json([
                    'status'  => false,
                    'message' => 'Barang dengan kode berikut sedang dipinjam: ' . $sedangDipinjam->implode(', '),
                ], 422);
            }

            // Ambil snapshot klasifikasi & lokasi asal dari inv_data_master
            $masterMap = DB::table('inv_data_master')
                ->whereIn('inv_data_master_code', $selectedCodes)
                ->get()
                ->keyBy('inv_data_master_code');

            DB::table('inv_peminjaman')->insert([
                'inv_peminjaman_code'               => $kodePeminjaman,
                'inv_peminjaman_title'              => $request->input('judul_peminjaman'),
                'inv_peminjaman_type'               => $request->input('tipe_peminjaman'),
                'inv_peminjaman_peminjam_nama'      => $request->input('peminjam_nama'),
                'inv_peminjaman_peminjam_unit'      => $request->input('peminjam_unit'),
                'inv_location_tujuan_code'          => $request->input('lokasi_tujuan_code'),
                'inv_peminjaman_tgl_pinjam'         => $request->input('tgl_pinjam'),
                'inv_peminjaman_jam_pinjam'         => $request->input('jam_pinjam'),
                'inv_peminjaman_tgl_kembali_rencana' => $request->input('tgl_kembali_rencana'),
                'inv_peminjaman_jam_kembali_rencana' => $request->input('jam_kembali_rencana'),
                'inv_peminjaman_keperluan'          => $request->input('keperluan'),
                'inv_peminjaman_status'             => 'Diajukan',
                'inv_peminjaman_cabang'             => $cabang,
                'inv_peminjaman_created_by'         => Auth::user()->name ?? (string) Auth::id(),
                'created_at'                        => now(),
                'updated_at'                        => now(),
            ]);

            foreach ($request->input('items') as $item) {
                $master = $masterMap->get($item['code']);

                DB::table('inv_peminjaman_detail')->insert([
                    'inv_peminjaman_code'         => $kodePeminjaman,
                    'inv_data_master_code'        => $item['code'],
                    'id_inv_data_class_code'      => $master->id_inv_data_class_code ?? null,
                    'inv_data_location_code'      => $master->inv_data_location_code ?? null,
                    'inv_peminjaman_detail_qty'   => (int) ($item['qty'] ?? 1),
                    'inv_peminjaman_kondisi_keluar' => $item['kondisi'] ?? 'Baik',
                    'inv_peminjaman_status_item'  => 'Dipinjam',
                    'created_at'                  => now(),
                    'updated_at'                  => now(),
                ]);
            }

            if (Schema::hasTable('inv_peminjaman_log')) {
                DB::table('inv_peminjaman_log')->insert([
                    'inv_peminjaman_code'        => $kodePeminjaman,
                    'inv_peminjaman_log_aksi'        => 'CREATE_ORDER',
                    'inv_peminjaman_log_status_lama' => null,
                    'inv_peminjaman_log_status_baru' => 'Diajukan',
                    'inv_peminjaman_log_keterangan'  => 'Order peminjaman dibuat: ' . $request->input('judul_peminjaman'),
                    'inv_peminjaman_log_user'        => Auth::user()->name ?? (string) Auth::id(),
                    'created_at'                     => now(),
                    'updated_at'                     => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'status'         => true,
                'no_peminjaman'  => $kodePeminjaman,
                'message'        => 'Order peminjaman berhasil dibuat dengan nomor ' . $kodePeminjaman,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan order peminjaman: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function menu_data_mutasi($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $mutasiList = (Schema::hasTable('inv_mutasi_header') && Schema::hasTable('inv_mutasi_detail'))
            ? DB::table('inv_mutasi_header as h')
            ->leftJoin('inv_data_location as la', 'h.asal_location_code', '=', 'la.inv_data_location_code')
            ->leftJoin('inv_data_location as lt', 'h.tujuan_location_code', '=', 'lt.inv_data_location_code')
            ->leftJoin('inv_master_location as mla', 'la.inv_master_location_code', '=', 'mla.inv_master_location_code')
            ->leftJoin('inv_master_location as mlt', 'lt.inv_master_location_code', '=', 'mlt.inv_master_location_code')
            ->select(
                'h.*',
                'la.inv_data_location_name as asal_location_name',
                'la.inv_data_location_pic as asal_location_pic',
                'mla.inv_master_location_name as asal_master_name',
                'lt.inv_data_location_name as tujuan_location_name',
                'lt.inv_data_location_pic as tujuan_location_pic',
                'mlt.inv_master_location_name as tujuan_master_name',
                DB::raw('(SELECT COUNT(*) FROM inv_mutasi_detail d WHERE d.id_inv_mutasi = h.id_inv_mutasi) as total_item'),
                DB::raw('(SELECT COALESCE(SUM(d.qty_mutasi), 0) FROM inv_mutasi_detail d WHERE d.id_inv_mutasi = h.id_inv_mutasi) as total_qty')
            )
            ->orderByDesc('h.id_inv_mutasi')
            ->get()
            : collect();

        $headerIds = $mutasiList->pluck('id_inv_mutasi')->filter()->values();

        $detailsByHeader = (Schema::hasTable('inv_mutasi_detail') && $headerIds->isNotEmpty())
            ? DB::table('inv_mutasi_detail as d')
            ->leftJoin('inv_data_master as m', 'd.inv_data_master_code', '=', 'm.inv_data_master_code')
            ->leftJoin('inv_data_class as c', 'm.id_inv_data_class_code', '=', 'c.id_inv_data_class_code')
            ->whereIn('d.id_inv_mutasi', $headerIds)
            ->select(
                'd.*',
                'm.inv_data_master_name',
                'm.inv_data_master_merk',
                'm.inv_data_master_type',
                'm.inv_data_master_seri',
                'm.inv_data_master_harga',
                'c.id_inv_data_class_name'
            )
            ->get()
            ->groupBy('id_inv_mutasi')
            : collect();

        return view('app-inventaris.mutasi.data-mutasi', [
            'akses'           => $akses,
            'code'            => $id,
            'mutasiList'      => $mutasiList,
            'detailsByHeader' => $detailsByHeader,
        ]);
    }

    public function print_mutasi_bast($akses, $id, $mutasiId)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $header = DB::table('inv_mutasi_header as h')
            ->leftJoin('inv_data_location as la', 'h.asal_location_code', '=', 'la.inv_data_location_code')
            ->leftJoin('inv_data_location as lt', 'h.tujuan_location_code', '=', 'lt.inv_data_location_code')
            ->leftJoin('inv_master_location as mla', 'la.inv_master_location_code', '=', 'mla.inv_master_location_code')
            ->leftJoin('inv_master_location as mlt', 'lt.inv_master_location_code', '=', 'mlt.inv_master_location_code')
            ->select(
                'h.*',
                'la.inv_data_location_name as asal_location_name',
                'la.inv_data_location_pic as asal_location_pic',
                'mla.inv_master_location_name as asal_master_name',
                'lt.inv_data_location_name as tujuan_location_name',
                'lt.inv_data_location_pic as tujuan_location_pic',
                'mlt.inv_master_location_name as tujuan_master_name'
            )
            ->where('h.id_inv_mutasi', $mutasiId)
            ->first();

        if (!$header) {
            abort(404, 'Data mutasi tidak ditemukan.');
        }

        $details = DB::table('inv_mutasi_detail as d')
            ->leftJoin('inv_data_master as m', 'd.inv_data_master_code', '=', 'm.inv_data_master_code')
            ->leftJoin('inv_data_class as c', 'm.id_inv_data_class_code', '=', 'c.id_inv_data_class_code')
            ->where('d.id_inv_mutasi', $mutasiId)
            ->select(
                'd.*',
                'm.inv_data_master_name',
                'm.inv_data_master_merk',
                'm.inv_data_master_type',
                'm.inv_data_master_seri',
                'm.inv_data_master_harga',
                'c.id_inv_data_class_name'
            )
            ->orderBy('d.id_inv_mutasi_detail')
            ->get();

        return view('app-inventaris.mutasi.print-bast', [
            'akses'   => $akses,
            'code'    => $id,
            'header'  => $header,
            'details' => $details,
        ]);
    }

    public function reject_order_mutasi(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $mutasiId = $request->input('id_inv_mutasi');
        $alasan   = trim((string) $request->input('alasan_reject', ''));

        $header = DB::table('inv_mutasi_header')->where('id_inv_mutasi', $mutasiId)->first();
        if (!$header) {
            return response()->json(['success' => false, 'message' => 'Data mutasi tidak ditemukan.'], 404);
        }
        if ($header->status_mutasi !== 'DRAFT') {
            return response()->json(['success' => false, 'message' => 'Hanya status DRAFT yang dapat ditolak.'], 422);
        }

        $catatanBaru = $header->keterangan;
        if ($alasan !== '') {
            $catatanBaru = trim(($catatanBaru ? $catatanBaru . ' | ' : '') . 'Ditolak: ' . $alasan);
        }

        DB::table('inv_mutasi_header')
            ->where('id_inv_mutasi', $mutasiId)
            ->update([
                'status_mutasi' => 'REJECTED',
                'keterangan'    => $catatanBaru,
                'updated_at'    => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => "Order {$header->inv_mutasi_no} telah ditolak (REJECTED).",
        ]);
    }

    public function menu_order_mutasi($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $locations = Schema::hasTable('inv_data_location')
            ? DB::table('inv_data_location')->orderBy('inv_data_location_name')->get()
            : collect();

        $masterLocations = Schema::hasTable('inv_master_location')
            ? DB::table('inv_master_location')
            ->where('inv_master_location_status', 'AKTIF')
            ->orderBy('inv_master_location_name')
            ->get()
            : collect();

        $classes = Schema::hasTable('inv_data_class')
            ? DB::table('inv_data_class')->orderBy('id_inv_data_class_name')->get()
            : collect();

        $locCol = (Schema::hasTable('inv_data_master') && Schema::hasColumn('inv_data_master', 'inv_location_code'))
            ? 'inv_location_code'
            : 'inv_data_location_code';

        $assets = Schema::hasTable('inv_data_master')
            ? DB::table('inv_data_master as m')
            ->leftJoin('inv_data_location as l', "m.{$locCol}", '=', 'l.inv_data_location_code')
            ->leftJoin('inv_data_class as c', 'm.id_inv_data_class_code', '=', 'c.id_inv_data_class_code')
            ->select(
                'm.*',
                DB::raw("m.{$locCol} as inv_location_code"),
                'l.inv_data_location_name',
                'l.inv_master_location_code',
                'c.id_inv_data_class_name'
            )
            ->orderBy('m.inv_data_master_name')
            ->get()
            : collect();

        $cabangs = Schema::hasTable('inv_data_master')
            ? DB::table('inv_data_master')
            ->whereNotNull('inv_data_master_cabang')
            ->where('inv_data_master_cabang', '!=', '')
            ->distinct()
            ->orderBy('inv_data_master_cabang')
            ->pluck('inv_data_master_cabang')
            : collect();

        $mutasiList = (Schema::hasTable('inv_mutasi_header') && Schema::hasTable('inv_mutasi_detail'))
            ? DB::table('inv_mutasi_header as h')
            ->leftJoin('inv_data_location as la', 'h.asal_location_code', '=', 'la.inv_data_location_code')
            ->leftJoin('inv_data_location as lt', 'h.tujuan_location_code', '=', 'lt.inv_data_location_code')
            ->select(
                'h.*',
                'la.inv_data_location_name as asal_location_name',
                'lt.inv_data_location_name as tujuan_location_name',
                DB::raw('(SELECT COUNT(*) FROM inv_mutasi_detail d WHERE d.id_inv_mutasi = h.id_inv_mutasi) as total_item'),
                DB::raw('(SELECT COALESCE(SUM(d.qty_mutasi), 0) FROM inv_mutasi_detail d WHERE d.id_inv_mutasi = h.id_inv_mutasi) as total_qty')
            )
            ->orderByDesc('h.id_inv_mutasi')
            ->limit(30)
            ->get()
            : collect();

        $headerIds = $mutasiList->pluck('id_inv_mutasi')->filter()->values();

        $detailsByHeader = (Schema::hasTable('inv_mutasi_detail') && $headerIds->isNotEmpty())
            ? DB::table('inv_mutasi_detail as d')
            ->leftJoin('inv_data_master as m', 'd.inv_data_master_code', '=', 'm.inv_data_master_code')
            ->whereIn('d.id_inv_mutasi', $headerIds)
            ->select(
                'd.id_inv_mutasi',
                'd.inv_data_master_code',
                'd.qty_mutasi',
                'd.kondisi_aset',
                'd.catatan_item',
                'm.inv_data_master_name'
            )
            ->get()
            ->groupBy('id_inv_mutasi')
            : collect();

        return view('app-inventaris.mutasi.order-mutasi', [
            'akses'           => $akses,
            'code'            => $id,
            'locations'       => $locations,
            'masterLocations' => $masterLocations,
            'classes'         => $classes,
            'assets'          => $assets,
            'cabangs'         => $cabangs,
            'mutasiList'      => $mutasiList,
            'detailsByHeader' => $detailsByHeader,
        ]);
    }
    public function store_order_mutasi(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'inv_mutasi_tgl'       => 'required|date',
            'inv_mutasi_jenis'     => 'required|in:MUTASI,DISPOSAL',
            'asal_cabang'          => 'required|string|max:100',
            'tujuan_cabang'        => 'required_if:inv_mutasi_jenis,MUTASI|nullable|string|max:100',
            'asal_location_code'   => 'required|string|max:100',
            'tujuan_location_code' => 'required_if:inv_mutasi_jenis,MUTASI|nullable|string|max:100',
            'penanggung_jawab'     => 'nullable|string|max:150',
            'keterangan'           => 'nullable|string|max:1000',
            'items'                => 'required|array|min:1',
            'items.*.code'         => 'required|string|exists:inv_data_master,inv_data_master_code',
            'items.*.qty'          => 'required|integer|min:1',
            'items.*.kondisi'      => 'required|in:BAIK,RUSAK_RINGAN,RUSAK_BERAT',
            'items.*.catatan'      => 'nullable|string|max:500',
        ], [
            'items.required' => 'Pilih minimal 1 barang inventaris untuk dimutasi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            foreach ($request->items as $row) {
                $master = DB::table('inv_data_master')
                    ->where('inv_data_master_code', $row['code'])
                    ->lockForUpdate()
                    ->first();

                if (!$master) {
                    throw new \RuntimeException("Aset {$row['code']} tidak ditemukan.");
                }
                if ((int) $master->inv_data_master_aset < (int) $row['qty']) {
                    throw new \RuntimeException("Unit aset {$master->inv_data_master_name} ({$master->inv_data_master_code}) tidak mencukupi.");
                }
            }

            $prefix   = $request->inv_mutasi_jenis === 'DISPOSAL' ? 'DSP' : 'MTS';
            $noMutasi = $prefix . '-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

            $mutasiId = DB::table('inv_mutasi_header')->insertGetId([
                'inv_mutasi_no'        => $noMutasi,
                'inv_mutasi_tgl'       => $request->inv_mutasi_tgl,
                'inv_mutasi_jenis'     => $request->inv_mutasi_jenis,
                'asal_cabang'          => $request->asal_cabang,
                'tujuan_cabang'        => $request->inv_mutasi_jenis === 'DISPOSAL' ? null : $request->tujuan_cabang,
                'asal_location_code'   => $request->asal_location_code,
                'tujuan_location_code' => $request->inv_mutasi_jenis === 'DISPOSAL' ? null : $request->tujuan_location_code,
                'penanggung_jawab'     => $request->penanggung_jawab,
                'keterangan'           => $request->keterangan,
                'status_mutasi'        => 'DRAFT',
                'created_by'           => Auth::user()->fullname ?? Auth::user()->name ?? Auth::id(),
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);

            foreach ($request->items as $row) {
                DB::table('inv_mutasi_detail')->insert([
                    'id_inv_mutasi'        => $mutasiId,
                    'inv_data_master_code' => $row['code'],
                    'qty_mutasi'           => (int) $row['qty'],
                    'kondisi_aset'         => $row['kondisi'],
                    'catatan_item'         => $row['catatan'] ?? null,
                    'created_at'           => now(),
                    'updated_at'           => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Order {$request->inv_mutasi_jenis} ({$noMutasi}) berhasil disimpan sebagai DRAFT.",
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function approve_order_mutasi(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $mutasiId = $request->input('id_inv_mutasi');

        $locCol = (Schema::hasTable('inv_data_master') && Schema::hasColumn('inv_data_master', 'inv_location_code'))
            ? 'inv_location_code'
            : 'inv_data_location_code';

        DB::beginTransaction();
        try {
            $header = DB::table('inv_mutasi_header')
                ->where('id_inv_mutasi', $mutasiId)
                ->lockForUpdate()
                ->first();

            if (!$header) {
                throw new \RuntimeException('Data mutasi tidak ditemukan.');
            }
            if ($header->status_mutasi !== 'DRAFT') {
                throw new \RuntimeException('Hanya mutasi berstatus DRAFT yang dapat di-approve.');
            }

            $details = DB::table('inv_mutasi_detail')
                ->where('id_inv_mutasi', $mutasiId)
                ->get();

            foreach ($details as $d) {
                $master = DB::table('inv_data_master')
                    ->where('inv_data_master_code', $d->inv_data_master_code)
                    ->lockForUpdate()
                    ->first();

                if (!$master || (int) $master->inv_data_master_aset < (int) $d->qty_mutasi) {
                    throw new \RuntimeException("Unit aset {$d->inv_data_master_code} tidak mencukupi saat approval.");
                }

                if ($header->inv_mutasi_jenis === 'DISPOSAL') {
                    $sisa = (int) $master->inv_data_master_aset - (int) $d->qty_mutasi;
                    DB::table('inv_data_master')
                        ->where('id_inv_data_master', $master->id_inv_data_master)
                        ->update([
                            'inv_data_master_aset'   => max(0, $sisa),
                            'inv_data_master_status' => $sisa <= 0 ? 'Disposed' : $master->inv_data_master_status,
                            'updated_at'             => now(),
                        ]);
                } else {
                    DB::table('inv_data_master')
                        ->where('id_inv_data_master', $master->id_inv_data_master)
                        ->update([
                            'inv_data_master_cabang' => $header->tujuan_cabang ?: $master->inv_data_master_cabang,
                            $locCol                  => $header->tujuan_location_code ?: $master->{$locCol},
                            'updated_at'             => now(),
                        ]);
                }
            }

            DB::table('inv_mutasi_header')
                ->where('id_inv_mutasi', $mutasiId)
                ->update([
                    'status_mutasi' => 'APPROVED',
                    'updated_at'    => now(),
                ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Order {$header->inv_mutasi_no} berhasil di-approve dan master aset diperbarui.",
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function destroy_order_mutasi($akses, $id, $mutasiId)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $header = DB::table('inv_mutasi_header')->where('id_inv_mutasi', $mutasiId)->first();
        if (!$header) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }
        if ($header->status_mutasi === 'APPROVED') {
            return response()->json(['success' => false, 'message' => 'Mutasi yang sudah APPROVED tidak dapat dihapus.'], 422);
        }

        DB::table('inv_mutasi_header')->where('id_inv_mutasi', $mutasiId)->delete();

        return response()->json(['success' => true, 'message' => 'Draft mutasi berhasil dihapus.']);
    }
}
