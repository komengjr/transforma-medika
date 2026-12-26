<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Spatie\PdfToImage\Pdf;
use App\Services\ZebraPrinterService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class LaboratoriumController extends Controller
{
    protected $printerService;
    public function __construct(ZebraPrinterService $printerService)
    {
        $this->middleware('auth');
        $this->printerService = $printerService;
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
    // DATA REGISTRASI LAB
    // 1. Render Halaman Utama Lab
    public function data_registrasi_lab($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            return view('application.laboratorium.data-registrasi-lab', [
                'akses' => $akses,
                'code' => $id
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function data_registrasi_lab_table(Request $request)
    {
        $query = DB::table('medical_transaksi_detail as td')
            ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
            ->leftJoin('medical_master_doctor as doc_pengirim', 'doc_pengirim.id', '=', 'reg.doctor_id')
            ->where(function ($q) {
                $q->where('tl.prefix', 'LIKE', '%LAB%')
                    ->orWhere('td.no_pemeriksaan', 'LIKE', 'LAB%')
                    ->orWhere(function ($subQ) {
                        $subQ->where('mp.is_paket', 1)
                            ->whereExists(function ($query) {
                                $query->select(DB::raw(1))
                                    ->from('medical_paket_detail as pd')
                                    ->join('medical_master_pemeriksaan as sub_mp', 'pd.pemeriksaan_id', '=', 'sub_mp.id')
                                    ->join('medical_tipe_layanan as sub_tl', 'sub_mp.tipe_layanan_id', '=', 'sub_tl.id')
                                    ->whereColumn('pd.paket_id', 'mp.id')
                                    ->where('sub_tl.prefix', 'LIKE', '%LAB%');
                            });
                    });
            });

        // Filter Rentang Tanggal
        $tglAwal = $request->input('tgl1');
        $tglAkhir = $request->input('tgl2');
        if ($tglAwal && $tglAkhir) {
            $query->whereBetween('reg.tanggal_registrasi', [
                $tglAwal . ' 00:00:00',
                $tglAkhir . ' 23:59:59'
            ]);
        }

        // Filter Dokter / Rujukan
        if ($dokter = $request->input('dokter')) {
            $query->where('doc_pengirim.nama_lengkap', 'like', "%{$dokter}%");
        }

        // Filter Kelompok Penjamin
        if ($penjamin = $request->input('penjamin')) {
            $query->join('medical_sub_penjamin as sp_filter', 'sp_filter.id', '=', 'reg.sub_penjamin_id')
                ->where('sp_filter.nama_sub_penjamin', 'like', "%{$penjamin}%");
        }

        // Filter Spesifik Pemeriksaan
        if ($pemeriksaan = $request->input('pemeriksaan')) {
            $query->where('mp.id', $pemeriksaan);
        }

        // Hitung Total Data Keseluruhan
        $totalQuery = DB::table('medical_transaksi_detail as td')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id');

        if ($tglAwal && $tglAkhir) {
            $totalQuery->whereBetween('reg.tanggal_registrasi', [$tglAwal . ' 00:00:00', $tglAkhir . ' 23:59:59']);
        }
        $totalData = $totalQuery->count();

        // Global Search DataTables
        $searchValue = $request->input('search_custom') ?? $request->input('search.value');
        if ($searchValue) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('reg.no_registrasi', 'like', "%{$searchValue}%")
                    ->orWhere('p.nama', 'like', "%{$searchValue}%")
                    ->orWhere('p.pid', 'like', "%{$searchValue}%")
                    ->orWhere('td.no_pemeriksaan', 'like', "%{$searchValue}%")
                    ->orWhere('mp.nama_layanan', 'like', "%{$searchValue}%")
                    ->orWhere('doc_pengirim.nama_lengkap', 'like', "%{$searchValue}%");
            });
        }

        $totalFiltered = $query->count();

        // Pagination & Ordering
        $start  = $request->input('start', 0);
        $length = $request->input('length', 10);

        $rawQuery = $query->select([
            'reg.id as registrasi_id',
            'reg.no_registrasi',
            'reg.tanggal_registrasi',
            'doc_pengirim.nama_lengkap as nama_dokter_pengirim',
            'p.pid as d_reg_order_rm',
            'p.title',
            'p.nama as nama_pasien',
            'td.id as detail_id',
            'td.no_pemeriksaan as d_reg_order_lab_code',
            'mp.id as master_pemeriksaan_id',
            'mp.nama_layanan',
            'mp.is_paket',
            'td.status_pemeriksaan'
        ])
            ->orderBy('reg.tanggal_registrasi', 'DESC')
            ->offset($start)
            ->limit($length)
            ->get();

        // Grouping data berdasarkan no_registrasi di tingkat koleksi
        $groupedData = $rawQuery->groupBy('no_registrasi')->map(function ($rows) {
            $first = $rows->first();

            $rujukanFinal = $first->nama_dokter_pengirim ?? '-';

            // Kumpulkan ID master pemeriksaan yang sudah menjadi bagian dari paket di transaksi ini
            $pemeriksaanDalamPaketIds = [];
            foreach ($rows as $row) {
                if ($row->is_paket == 1 || $row->is_paket == true) {
                    $komponenIds = DB::table('medical_paket_detail as pd')
                        ->join('medical_master_pemeriksaan as sub_mp', 'pd.pemeriksaan_id', '=', 'sub_mp.id')
                        ->leftJoin('medical_tipe_layanan as sub_tl', 'sub_mp.tipe_layanan_id', '=', 'sub_tl.id')
                        ->where('pd.paket_id', $row->master_pemeriksaan_id)
                        ->where('sub_tl.prefix', 'LIKE', '%LAB%')
                        ->pluck('pd.pemeriksaan_id')
                        ->toArray();

                    $pemeriksaanDalamPaketIds = array_merge($pemeriksaanDalamPaketIds, $komponenIds);
                }
            }

            $itemsPemeriksaan = [];
            foreach ($rows as $row) {
                // Jika pemeriksaan satuan ini ternyata sudah ada di dalam paket yang diambil, lewati (jangan munculkan lagi)
                if (($row->is_paket != 1 && $row->is_paket != true) && in_array($row->master_pemeriksaan_id, $pemeriksaanDalamPaketIds)) {
                    continue;
                }

                $subPaketItems = [];
                if ($row->is_paket == 1 || $row->is_paket == true) {
                    $subPaketItems = DB::table('medical_paket_detail as pd')
                        ->join('medical_master_pemeriksaan as sub_mp', 'pd.pemeriksaan_id', '=', 'sub_mp.id')
                        ->leftJoin('medical_tipe_layanan as sub_tl', 'sub_mp.tipe_layanan_id', '=', 'sub_tl.id')
                        ->where('pd.paket_id', $row->master_pemeriksaan_id)
                        ->where('sub_tl.prefix', 'LIKE', '%LAB%')
                        ->select('sub_mp.nama_layanan', 'sub_mp.kode_layanan')
                        ->get();
                }

                $itemsPemeriksaan[] = [
                    'detail_id' => $row->detail_id,
                    'no_pemeriksaan' => $row->d_reg_order_lab_code,
                    'nama_layanan' => $row->nama_layanan,
                    'is_paket' => $row->is_paket,
                    'status_pemeriksaan' => $row->status_pemeriksaan,
                    'sub_paket' => $subPaketItems
                ];
            }

            return (object)[
                'registrasi_id' => $first->registrasi_id,
                'no_registrasi' => $first->no_registrasi,
                'tanggal_registrasi' => $first->tanggal_registrasi,
                'd_reg_order_lab_rujukan' => $rujukanFinal,
                'd_reg_order_rm' => $first->d_reg_order_rm,
                'title' => $first->title,
                'nama_pasien' => $first->nama_pasien,
                'items' => $itemsPemeriksaan
            ];
        })->filter(function ($group) {
            // Pastikan registrasi yang ditampilkan tidak kosong itemnya setelah difilter
            return count($group->items) > 0;
        })->values();

        // Format Output untuk DataTables JSON
        $formattedData = [];
        $no = $start + 1;

        foreach ($groupedData as $datas) {
            $noRegHtml = '<div class="d-flex flex-column">
                        <span class="code-block text-primary">' . e($datas->no_registrasi) . '</span>
                        <span class="text-muted fs--2 mt-1">Reg. Kunjungan</span>
                      </div>';

            $pasienHtml = '<div class="fw-bold text-dark">' . e($datas->title) . ' ' . e($datas->nama_pasien) . '</div>
                       <span class="text-muted fs--2">PID: ' . e($datas->d_reg_order_rm) . '</span>';

            $tglHtml = '<div class="text-nowrap text-secondary">
                        <i class="far fa-clock me-1 opacity-50"></i>' . date('d/m/Y H:i', strtotime($datas->tanggal_registrasi)) . '
                    </div>';

            $rujukanHtml = '<span class="text-dark fw-medium">' . e($datas->d_reg_order_lab_rujukan ?? '-') . '</span>';

            $pemeriksaanHtml = '<div class="d-flex flex-column gap-3">';
            foreach ($datas->items as $item) {
                $paketBadge = ($item['is_paket'] == 1 || $item['is_paket'] == true)
                    ? '<span class="badge bg-warning text-dark ms-1" style="font-size: 0.65rem;">PAKET</span>'
                    : '';

                $subPaketHtml = '';
                if (($item['is_paket'] == 1 || $item['is_paket'] == true) && !empty($item['sub_paket']) && count($item['sub_paket']) > 0) {
                    $subPaketHtml .= '<div class="ms-3 border-start ps-2 my-1">
                                    <span class="text-xs fw-bold text-muted d-block mb-1" style="font-size: 0.7rem;">Isi Paket Pemeriksaan:</span>';
                    foreach ($item['sub_paket'] as $sub) {
                        $subPaketHtml .= '<span class="text-dark fs--2 d-block mb-1">
                                            <i class="fas fa-angle-right text-primary me-1"></i> ' . e($sub->nama_layanan) . ' <span class="text-muted">(' . e($sub->kode_layanan) . ')</span>
                                         </span>';
                    }
                    $subPaketHtml .= '</div>';
                }

                $pemeriksaanHtml .= '<div class="border-bottom pb-2 mb-1">
                                    <div>
                                        <span class="list-pemeriksaan-tag">
                                            <i class="fas fa-flask me-1 text-primary fs--2"></i>' . e($item['nama_layanan']) . $paketBadge . '
                                        </span>
                                        <div class="code-block text-danger fs--2 mt-1">
                                            <i class="fas fa-barcode me-1"></i>' . e($item['no_pemeriksaan']) . '
                                        </div>
                                    </div>
                                    ' . $subPaketHtml . '
                                 </div>';
            }
            $pemeriksaanHtml .= '</div>';

            $status = $datas->items[0]['status_pemeriksaan'] ?? 'MENUNGGU';
            if ($status == 'MENUNGGU') {
                $statusHtml = '<span class="badge badge-soft-danger px-2 py-1 rounded-pill"><i class="fas fa-exclamation-circle me-1"></i>Belum</span>';
            } elseif ($status == 'PROSES') {
                $statusHtml = '<span class="badge badge-soft-warning px-2 py-1 rounded-pill"><i class="fas fa-spinner fa-spin me-1"></i>Proses</span>';
            } elseif ($status == 'SELESAI') {
                $statusHtml = '<span class="badge badge-soft-primary px-2 py-1 rounded-pill"><i class="fas fa-award me-1"></i>Selesai</span>';
            } else {
                $statusHtml = '<span class="badge badge-soft-info px-2 py-1 rounded-pill">' . e($status) . '</span>';
            }

            $firstNoPemeriksaan = $datas->items[0]['no_pemeriksaan'] ?? '';
            $actionHtml = '<div class="dropdown font-sans-serif position-static">
                        <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal" type="button" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
                            <span class="fas fa-ellipsis-h fs--1"></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end border py-2">
                            <a class="dropdown-item text-warning fw-medium button-proses-handling-lab" href="#" data-bs-toggle="modal" data-bs-target="#modal-lab" data-code="' . e($firstNoPemeriksaan) . '">
                                <i class="fas fa-dna me-2"></i>Proses Handling Pasien
                            </a>
                        </div>
                       </div>';

            $formattedData[] = [
                'no'            => $no++,
                'no_registrasi' => $noRegHtml,
                'nama_pasien'   => $pasienHtml,
                'tanggal_reg'   => $tglHtml,
                'rujukan'       => $rujukanHtml,
                'pemeriksaan'   => $pemeriksaanHtml,
                'status'        => '<div class="text-center">' . $statusHtml . '</div>',
                'action'        => '<div class="text-center">' . $actionHtml . '</div>'
            ];
        }

        return response()->json([
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $formattedData
        ]);
    }
    public function data_registrasi_lab_old($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('d_reg_order_lab')
                ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
                ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
                ->join('master_doctor', 'master_doctor.master_doctor_code', '=', 'd_reg_order_lab.d_reg_order_lab_rujukan')
                ->orderBy('id_d_reg_order_lab', 'DESC')->get();
            // dd($data);
            return view('application.laboratorium.data-registrasi-lab', ['data' => $data, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function data_registrasi_lab_handling(Request $request)
    {
        $data = DB::table('d_reg_order_lab')
            ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
            ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order_lab.d_reg_order_lab_code', $request->code)
            ->first();
        return view('application.laboratorium.data-registrasi.form-handling', ['data' => $data, 'code' => $request->code]);
    }
    public function data_registrasi_lab_handling_proses(Request $request)
    {
        DB::table('d_reg_order_lab')->where('d_reg_order_lab_code', $request->code)->update([
            'd_reg_order_lab_status' => 1,
            'updated_at' => now()
        ]);
        return 213;
    }
    // SPECIMEN COLLECTION
    public function data_specimen_collection_lab($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $today = Carbon::today()->toDateString();

            $data = $this->querySpecimenCollectionLab([
                'tgl_awal'      => $today,
                'tgl_akhir'     => $today,
                'no_registrasi' => null,
            ]);

            return view('application.laboratorium.data-specimen-collection', [
                'data'          => $data,
                'akses'         => $akses,
                'code'          => $id,
                'default_today' => Carbon::today()->format('d/m/Y'),
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function data_specimen_collection_lab_search(Request $request)
    {
        $noReg = trim((string)$request->input('no_registrasi', ''));
        $rangeRaw = trim((string)$request->input('range_tanggal', ''));

        $tglAwal = null;
        $tglAkhir = null;

        if ($rangeRaw !== '') {
            $parts = preg_split('/\s+to\s+|\s*-\s*/i', $rangeRaw);
            $tglAwal = $this->parseTanggalSpecimen($parts[0] ?? null);
            $tglAkhir = $this->parseTanggalSpecimen($parts[1] ?? ($parts[0] ?? null));

            if ($tglAwal && $tglAkhir && $tglAwal > $tglAkhir) {
                [$tglAwal, $tglAkhir] = [$tglAkhir, $tglAwal];
            }
        }

        // Jika keduanya kosong, kembalikan data hari ini saja
        if ($noReg === '' && !$tglAwal && !$tglAkhir) {
            $today = Carbon::today()->toDateString();
            $tglAwal = $today;
            $tglAkhir = $today;
        }

        $data = $this->querySpecimenCollectionLab([
            'tgl_awal'      => $tglAwal,
            'tgl_akhir'     => $tglAkhir,
            'no_registrasi' => $noReg,
        ]);

        $html = view('application.laboratorium.speciment-collection.specimen-collection-list', [
            'data' => $data,
        ])->render();

        return response()->json([
            'status' => true,
            'total'  => $data->count(),
            'html'   => $html,
        ]);
    }
    private function querySpecimenCollectionLab(array $filters)
    {
        $query = DB::table('medical_transaksi_detail as td')
            ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
            ->where(function ($q) {
                $q->where('tl.prefix', 'LIKE', '%LAB%')
                    ->orWhere('td.no_pemeriksaan', 'LIKE', 'LAB%');
            })
            ->where('td.status_pemeriksaan', 'MENUNGGU')
            ->select([
                'td.id as id_d_reg_order_lab',
                'td.no_pemeriksaan as d_reg_order_lab_code',
                'reg.no_registrasi as d_reg_order_code',
                'reg.tanggal_registrasi as d_reg_order_date',
                'p.pid as d_reg_order_rm',
                'p.title',
                'p.nama as master_patient_name',
                'td.status_pemeriksaan as d_reg_order_lab_status'
            ]);

        if (!empty($filters['no_registrasi'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('reg.no_registrasi', 'like', '\%' . $filters['no_registrasi'] . '%')
                    ->orWhere('td.no_pemeriksaan', 'like', '%' . $filters['no_registrasi'] . '%');
            });
        }

        if (!empty($filters['tgl_awal']) && !empty($filters['tgl_akhir'])) {
            $query->whereBetween(DB::raw('DATE(reg.tanggal_registrasi)'), [$filters['tgl_awal'], $filters['tgl_akhir']]);
        } elseif (!empty($filters['tgl_awal'])) {
            $query->whereDate('reg.tanggal_registrasi', $filters['tgl_awal']);
        }

        return $query->orderBy('td.id', 'DESC')->get();
    }
    private function parseTanggalSpecimen(?string $raw): ?string
    {
        if (!$raw) {
            return null;
        }

        $raw = trim($raw);
        foreach (['d/m/y', 'd/m/Y', 'Y-m-d'] as $fmt) {
            try {
                $dt = Carbon::createFromFormat($fmt, $raw);
                if ($dt !== false) {
                    return $dt->toDateString();
                }
            } catch (\Throwable $e) {
                // lanjut ke format berikutnya
            }
        }

        try {
            return Carbon::parse($raw)->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
    }
    public function data_specimen_collection_lab_cari_data(Request $request)
    {
        $keyword = trim($request->code); // Nomor Registrasi yang di-scan (misal: REG-20261026-0001)

        // 1. Cari data registrasi dan pasien berdasarkan nomor registrasi
        $data = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->where('reg.no_registrasi', $keyword)
            ->select([
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                'reg.tanggal_registrasi',
                'p.id as master_patient_id',
                'p.pid as master_patient_code',
                'p.title',
                'p.nama as master_patient_name',
                'p.no_id as master_patient_nik',
                'p.jk as master_patient_jk',
                'p.tgl_lahir as master_patient_tgl_lahir',
                'p.tempat_lahir as master_patient_tempat_lahir',
                'p.foto as master_patient_profile',
                'reg.status_kunjungan'
            ])
            ->first();

        if (!$data) {
            return 'false'; // Data registrasi tidak ditemukan
        }

        // 2. Ambil seluruh item pemeriksaan laboratorium berdasarkan registrasi (mendukung paket & item satuan)
        $pemeriksaanRaw = DB::table('medical_transaksi_detail as td')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
            ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
            ->where('reg.no_registrasi', $data->no_registrasi)
            ->where(function ($q) {
                $q->where('tl.prefix', 'LIKE', '%LAB%')
                    ->orWhere('td.no_pemeriksaan', 'LIKE', 'LAB%')
                    ->orWhere('mp.is_paket', 1);
            })
            ->select([
                'mp.id as id_t_pemeriksaan_list',
                'mp.kode_layanan as t_pemeriksaan_list_code',
                'mp.nama_layanan as t_pemeriksaan_list_name',
                'mp.is_paket',
                'td.no_pemeriksaan as order_lab_list_code'
            ])
            ->get();

        $finalPemeriksaan = collect();

        // 3. Looping untuk membongkar isi paket dan MENGABAIKAN/TIDAK MEMUNCULKAN baris paket utamanya
        foreach ($pemeriksaanRaw as $pem) {
            if ($pem->is_paket == 1 || $pem->is_paket == true) {
                // Jika item adalah paket, ambil hanya sub-pemeriksaan di dalamnya yang masuk kategori LAB
                $subItems = DB::table('medical_paket_detail as pd')
                    ->join('medical_master_pemeriksaan as sub_mp', 'pd.pemeriksaan_id', '=', 'sub_mp.id')
                    ->leftJoin('medical_tipe_layanan as sub_tl', 'sub_mp.tipe_layanan_id', '=', 'sub_tl.id')
                    ->where('pd.paket_id', $pem->id_t_pemeriksaan_list)
                    ->where('sub_tl.prefix', 'LIKE', '%LAB%') // Hanya ambil sub-item yang ber-prefix LAB
                    ->select([
                        'sub_mp.id as id_t_pemeriksaan_list',
                        'sub_mp.kode_layanan as t_pemeriksaan_list_code',
                        'sub_mp.nama_layanan as t_pemeriksaan_list_name',
                        DB::raw("'" . $pem->order_lab_list_code . "' as order_lab_list_code")
                    ])
                    ->get();

                foreach ($subItems as $sub) {
                    // Hindari duplikat jika sub-item sudah pernah masuk ke collection
                    if (!$finalPemeriksaan->contains('id_t_pemeriksaan_list', $sub->id_t_pemeriksaan_list)) {
                        $finalPemeriksaan->push($sub);
                    }
                }
            } else {
                // Jika bukan paket (pemeriksaan satuan reguler), masukkan langsung
                if (!$finalPemeriksaan->contains('id_t_pemeriksaan_list', $pem->id_t_pemeriksaan_list)) {
                    $finalPemeriksaan->push($pem);
                }
            }
        }

        // Return ke view detail spesimen
        return view('application.laboratorium.speciment-collection.detail-speciment', [
            'data' => $data,
            'pemeriksaan' => $finalPemeriksaan,
            'code' => $keyword
        ]);
    }
    public function data_specimen_collection_lab_proses(Request $request)
    {
        try {
            DB::beginTransaction();

            // Menyesuaikan penangkapan parameter dari request JS
            $pemeriksaanId = $request->code ?? $request->pemeriksaan_id;
            $specimenId    = $request->specimen ?? $request->specimen_id;
            $orderLab      = $request->reg ?? $request->order_lab;

            // 1. Cari transaksi_detail_id berdasarkan no_pemeriksaan (order_lab)
            $transaksiDetail = DB::table('medical_transaksi_detail')
                ->where('no_pemeriksaan', $orderLab)
                ->first();

            $transaksiDetailId = $transaksiDetail ? $transaksiDetail->id : 0;

            // 2. Generate Nomor Barcode Spesimen Unik
            $noBarcode = 'SPL-' . $orderLab . '-' . $specimenId;

            // 3. Pastikan spesimen belum pernah diproses (mencegah error Duplicate Insert)
            $cekCollection = DB::table('medical_specimen_collection')
                ->where('transaksi_detail_id', $transaksiDetailId)
                ->where('specimen_data_id', $specimenId)
                ->first();

            if (!$cekCollection) {
                // Insert ke tabel medical_specimen_collection
                $collectionId = DB::table('medical_specimen_collection')->insertGetId([
                    'transaksi_detail_id' => $transaksiDetailId,
                    'specimen_data_id'    => $specimenId,
                    'no_barcodespesimen'  => $noBarcode,
                    'status_koleksi'      => 'DIPROSES',
                    'waktu_koleksi'       => now(),
                    'petugas_koleksi_id'  => auth()->user()->id ?? 'System',
                    'kondisi_sampel'      => 'Baik',
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]);

                // Insert ke tabel log (medical_specimen_log)
                DB::table('medical_specimen_log')->insert([
                    'specimen_collection_id' => $collectionId,
                    'status_log'             => 'DIKOLEKSI',
                    'keterangan'             => 'Waktu pengambilan sampel dimulai',
                    'user_pencatat'          => auth()->user()->name ?? 'System',
                    'waktu_log'              => now(),
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ]);

                // Update status transaksi utama menjadi PROSES jika masih MENUNGGU
                if ($transaksiDetail && $transaksiDetail->status_pemeriksaan == 'MENUNGGU') {
                    DB::table('medical_transaksi_detail')
                        ->where('id', $transaksiDetail->id)
                        ->update([
                            'status_pemeriksaan' => 'PROSES',
                            'updated_at'         => now()
                        ]);
                }
            }

            DB::commit();

            // 4. Ambil data nama spesimen dan tabung untuk ditampilkan di UI
            $specimenData = DB::table('medical_specimen_data')->where('id', $specimenId)->first();
            $specimenName = $specimenData->s_specimen_data_name ?? 'Spesimen';
            $wadahTabung  = $specimenData->wadah_tabung ?? 'Tabung';

            // 5. Kembalikan HTML langsung (Instan Swap UI ke Tombol Print Barcode)
            return '
            <div class="d-inline-flex flex-column align-items-center">
                <button class="btn btn-success btn-sm shadow-sm px-3 py-1 d-flex align-items-center justify-content-center gap-1 btn-print-barcode-satuan"
                    data-barcode="' . $noBarcode . '"
                    title="Klik untuk Cetak Barcode Sampel ke Printer Zebra">
                    <i class="fas fa-barcode"></i> Print (' . $noBarcode . ')
                </button>
                <small class="text-muted fw-semibold mt-1 fs--2">
                    ' . $specimenName . ' (' . $wadahTabung . ')
                </small>
            </div>';
        } catch (\Exception $e) {
            DB::rollBack();
            // Kembalikan pesan error dalam bentuk HTML agar JS tidak hang
            return '<div class="text-danger fs--2 fw-bold"><i class="fas fa-exclamation-triangle"></i> Gagal: ' . $e->getMessage() . '</div>';
        }
    }
    public function data_specimen_collection_lab_old($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('d_reg_order_lab')
                ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
                ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
                ->where('d_reg_order_lab_status', 1)
                ->get();
            return view('application.laboratorium.data-specimen-collection', ['data' => $data, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function data_specimen_collection_lab_cari_data_old(Request $request)
    {
        $data = DB::table('d_reg_order_lab')
            ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
            ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order_lab.d_reg_order_lab_code', $request->code)->first();
        $pemeriksaan = DB::table('d_reg_order_lab_list')
            ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_lab_list.p_sales_data_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->where('d_reg_order_lab_code', $request->code)->get();
        if ($data) {
            if ($data->d_reg_order_lab_status == 0) {
                return 'not';
            } elseif (($data->d_reg_order_lab_status == 1)) {
                return view('application.laboratorium.speciment-collection.detail-speciment', ['data' => $data, 'pemeriksaan' => $pemeriksaan, 'code' => $request->code]);
            } elseif (($data->d_reg_order_lab_status >= 2)) {
                return 'done';
            }
        } else {
            return 'false';
        }
    }
    public function data_specimen_collection_lab_detail(Request $request)
    {
        return 123;
    }
    public function data_specimen_collection_lab_print_barcode(Request $request)
    {
        // Parameter query dari frontend
        $detailId   = $request->query('code');     // transaksi_detail_id / no_pemeriksaan
        $registrasiId = $request->query('reg');    // registrasi_id / no_registrasi
        $specimenId = $request->query('specimen'); // ID atau jenis spesimen

        // 1. Ambil data Registrasi, Pasien, & Detail Pemeriksaan dari Database Baru
        $data = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'p.id', '=', 'reg.pasien_id')
            ->leftJoin('medical_transaksi as t', 't.registrasi_id', '=', 'reg.id')
            ->leftJoin('medical_transaksi_detail as td', 'td.transaksi_id', '=', 't.id')
            ->leftJoin('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
            ->where(function ($q) use ($registrasiId, $detailId) {
                if ($registrasiId) {
                    $q->where('reg.id', $registrasiId)
                        ->orWhere('reg.no_registrasi', $registrasiId);
                }
                if ($detailId) {
                    $q->orWhere('td.id', $detailId)
                        ->orWhere('td.no_pemeriksaan', $detailId);
                }
            })
            ->select(
                'reg.no_registrasi',
                'reg.tanggal_registrasi',
                'p.pid',
                'p.nama as nama_pasien',
                'p.title',
                'p.jk',
                'p.tgl_lahir',
                'p.umur',
                'td.no_pemeriksaan',
                'mp.nama_layanan'
            )
            ->first();

        // Fallback jika data tidak ditemukan
        if (!$data) {
            return response('
                <div class="alert alert-danger text-center m-0 p-2" style="font-size: 12px;">
                    <i class="fas fa-exclamation-triangle me-1"></i> Data registrasi / spesimen tidak ditemukan.
                </div>
            ', 404);
        }

        // 2. Tentukan Kode yang dijadikan Barcode (Prioritas: No. Pemeriksaan / No. Registrasi)
        $barcodeCode = $data->no_pemeriksaan;

        // 3. Generate Barcode 1D (C128)
        $dns1d = new \Milon\Barcode\DNS1D();
        // Parameter barcode: (code, type, width, height)
        $barcodeHtml = $dns1d->getBarcodeHTML($barcodeCode, 'C128', 1.2, 33);

        // Format Tampilan Data Pasien
        $namaLengkap = strtoupper(($data->title ? $data->title . ' ' : '') . $data->nama_pasien);
        $jenisKelamin = $data->jk == 'L' ? 'L' : ($data->jk == 'P' ? 'P' : '-');
        $tglLahir = $data->tgl_lahir ? date('d/m/Y', strtotime($data->tgl_lahir)) : '-';
        $umur = $data->umur ? $data->umur . ' Thn' : '';

        // 4. Susun HTML Preview Stiker Barcode Laboratorium
        $html = '
        <div style="width: 100%; max-width: 250px; margin: 0 auto; font-family: Arial, Helvetica, sans-serif; color: #000; padding: 4px; box-sizing: border-box; text-align: left;">
            <!-- Header Nama & PID -->
            <div style="font-size: 11px; font-weight: bold; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.2;">
                ' . e($namaLengkap) . '
            </div>

            <div style="font-size: 9.5px; margin-top: 2px; display: flex; justify-content: space-between;">
                <span>PID: <b>' . e($data->pid) . '</b> (' . $jenisKelamin . ')</span>
                <span>' . e($tglLahir) . '</span>
            </div>

            <!-- Area Gambar Barcode -->
            <div style="display: flex; justify-content: center; align-items: center; margin: 4px 0; padding: 2px 0;">
                ' . $barcodeHtml . '
            </div>

            <!-- Text Kode Barcode & Nama Pemeriksaan -->
            <div style="font-size: 10px; font-weight: bold; text-align: center; letter-spacing: 0.5px; line-height: 1.1;">
                ' . e($barcodeCode) . '
            </div>

            <div style="font-size: 8.5px; text-align: center; color: #333; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                ' . e($data->nama_layanan ?? 'Spesimen Lab') . '
            </div>
        </div>
        ';

        return response($html, 200)->header('Content-Type', 'text/html');
    }
    public function data_specimen_collection_lab_print_barcode_proses(Request $request)
    {
        try {
            $code     = $request->input('code');     // id_t_pemeriksaan_list / kode pemeriksaan
            $specimen = $request->input('specimen'); // t_pem_specimen_code / kode spesimen
            $reg      = $request->input('reg');      // order_lab_list_code / no reg yang di-barcode

            // 1. Ambil nama spesimen dari database agar tampilan cetakan lebih informatif
            $specimenData = DB::table('t_pem_specimen as tps')
                ->join('s_specimen_data as ssd', 'ssd.s_specimen_data_code', '=', 'tps.s_specimen_data_code')
                ->where('tps.t_pem_specimen_code', '=', $specimen)
                ->select('ssd.s_specimen_data_name')
                ->first();

            $specimenName = $specimenData->s_specimen_data_name ?? 'Spesimen';

            // 2. Susun Kode ZPL untuk Printer Zebra (Label 5x3 cm @ 203 DPI)
            $zplCode = "^XA";
            $zplCode .= "^CI28"; // Support UTF-8

            // Pengaturan Ukuran Label (400x240 dots)
            $width = 400;
            $zplCode .= "^PW" . $width;
            $zplCode .= "^LL240";
            $zplCode .= "^LS0";

            // Teks Header 1: No. Registrasi / Kode Pemeriksaan
            $zplCode .= "^FO0,20^FB400,1,0,C^A0N,22,22^FDREG: " . $reg . "^FS";

            // Teks Header 2: Nama Spesimen
            $zplCode .= "^FO0,50^FB400,1,0,C^A0N,20,20^FDSAMPEL: " . $specimenName . "^FS";

            // Perhitungan Lebar & Posisi Presisi Barcode (Code 128)
            // Nilai barcode yang dicetak menggunakan $specimen (atau $reg sesuai kebutuhan)
            $barcodeValue = $specimen;
            $skuLength    = strlen($barcodeValue);

            // Modul lebar 2 (BY2) -> estimasi ~11 dots per karakter + quiet zone
            $barcodeWidth = ($skuLength * 11 * 2) + 40;
            $barcodeX     = floor(($width - $barcodeWidth) / 2);

            // Batas aman margin kiri jika teks barcode sangat panjang
            if ($barcodeX < 15) {
                $barcodeX = 15;
            }

            // Cetak Barcode Code128 (^BCN, tinggi 60 dots, print text interpretation below = Y)
            $zplCode .= "^FO" . $barcodeX . ",90^BY2^BCN,60,Y,N,N^FD" . $barcodeValue . "^FS";

            $zplCode .= "^XZ";

            // 3. Eksekusi pengiriman perintah ZPL ke Printer Zebra
            $printResult = $this->printerService->sendToPrinter($zplCode);

            // Periksa status pengiriman printer
            if ($printResult) {
                return response()->json([
                    'success' => true,
                    'message' => 'Label barcode spesimen berhasil dikirim ke printer Zebra.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal terhubung atau mengirim perintah ke printer Zebra.'
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
    public function data_specimen_collection_lab_proses_old(Request $request)
    {
        DB::table('s_specimen_log')->insert([
            's_specimen_log_code' => $request->reg . '' . Str::upper(Str::random(2)),
            't_pem_specimen_code' => $request->specimen,
            'order_lab_list_code' => $request->reg,
            's_specimen_log_time' => now(),
            's_specimen_log_end_time' => 0,
            's_specimen_log_user' => Auth::user()->userid,
            's_specimen_log_status' => 0,
            'created_at' => now(),
        ]);
        $specimenData = DB::table('t_pem_specimen')
            ->join('s_specimen_data', 's_specimen_data.s_specimen_data_code', '=', 't_pem_specimen.s_specimen_data_code')
            ->where('t_pem_specimen_code', $request->specimen)
            ->first();
        $specimenName = $specimenData->s_specimen_data_name ?? 'Spesimen';
        $codeId     = $request->code;
        $specimenId = $request->specimen;
        $regId      = $request->reg;
        $logTime    = now()->format('H:i');
        return '
        <div class="d-inline-flex flex-column align-items-center">
            <button class="btn btn-warning btn-sm shadow-sm px-3 py-1 d-flex align-items-center justify-content-center gap-1"
                id="button-simpan-specimen' . $codeId . $specimenId . '"
                data-code="' . $codeId . '"
                data-specimen="' . $specimenId . '"
                data-reg="' . $regId . '"
                title="Klik untuk Menyelesaikan Proses Spesimen">
                <i class="fas fa-clock me-1"></i> Proses (' . $logTime . ')
            </button>
            <small class="text-muted fw-semibold mt-1 fs--2">
                ' . $specimenName . '
            </small>
        </div>';
    }
    public function data_specimen_collection_lab_proses_simpan(Request $request)
    {
        DB::table('s_specimen_log')
            ->where('t_pem_specimen_code', $request->specimen)
            ->where('order_lab_list_code', $request->reg)
            ->update([
                's_specimen_log_end_time' => now(),
                's_specimen_log_status'   => 1,
            ]);

        // Ambil data pendukung untuk identifier tombol (jika diperlukan)
        $codeId     = $request->code;
        $specimenId = $request->specimen;
        $regId      = $request->reg;
        // 2. Ambil nama spesimen dari database
        $specimenData = DB::table('t_pem_specimen')
            ->join('s_specimen_data', 's_specimen_data.s_specimen_data_code', '=', 't_pem_specimen.s_specimen_data_code')
            ->where('t_pem_specimen_code', $request->specimen)
            ->first();

        $specimenName = $specimenData->s_specimen_data_name ?? 'Spesimen';
        // Mengembalikan tampilan tombol Selesai + Tombol Print Barcode + Event Handler JS
        return '
        <div class="d-inline-flex flex-column align-items-center">
            <button class="btn btn-success btn-sm shadow-sm px-3 py-1 d-flex align-items-center justify-content-center gap-1"
                id="button-print-barcode-ajax-' . $codeId . '"
                data-code="' . $codeId . '"
                data-specimen="' . $specimenId . '"
                data-reg="' . $regId . '"
                title="Klik untuk Cetak Barcode Sampel">
                <i class="fas fa-barcode"></i> Print Barcode
            </button>
            <small class="text-muted fw-semibold mt-1 fs--2">
                ' . $specimenName . '
            </small>
        </div>

        <script>
            $(document).off("click", "#button-print-barcode-ajax-' . $codeId . '").on("click", "#button-print-barcode-ajax-' . $codeId . '", function(e) {
                e.preventDefault();
                var code = $(this).data("code");
                var specimen = $(this).data("specimen");
                var reg = $(this).data("reg");

                var url = "' . url('data-specimen-collection-lab/print-barcode') . '?code=" + code + "&specimen=" + specimen + "&reg=" + reg;
                window.open(url, "_blank", "width=400,height=500");
            });
        </script>
        ';
    }
    public function data_specimen_collection_lab_proses_simpan_fix(Request $request)
    {
        DB::table('d_reg_order_lab')->where('d_reg_order_lab_code', $request->code)->update([
            'd_reg_order_lab_status' => 2,
            'updated_at' => now(),
        ]);
        return 123;
    }
    // PROSE RESULT
    public function menu_lab_proses_result($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $today = Carbon::today()->toDateString();

            $groupedData = $this->queryProsesResultLab([
                'tgl_awal'      => $today,
                'tgl_akhir'     => $today,
                'no_registrasi' => null,
            ]);

            return view('application.laboratorium.proses-result', [
                'data'          => $groupedData,
                'akses'         => $akses,
                'code'          => $id,
                'default_today' => Carbon::today()->format('d/m/Y'),
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function menu_lab_proses_result_search(Request $request)
    {
        $noReg = trim((string) $request->input('no_registrasi', ''));
        $rangeRaw = trim((string) $request->input('range_tanggal', ''));

        $tglAwal = null;
        $tglAkhir = null;

        if ($rangeRaw !== '') {
            $parts = preg_split('/\s+to\s+|\s*-\s*/i', $rangeRaw);
            $tglAwal = $this->parseTanggalProsesResult($parts[0] ?? null);
            $tglAkhir = $this->parseTanggalProsesResult($parts[1] ?? ($parts[0] ?? null));

            if ($tglAwal && $tglAkhir && $tglAwal > $tglAkhir) {
                [$tglAwal, $tglAkhir] = [$tglAkhir, $tglAwal];
            }
        }

        // Jika keduanya kosong, kembalikan antrean hari ini saja
        if ($noReg === '' && !$tglAwal && !$tglAkhir) {
            $today = Carbon::today()->toDateString();
            $tglAwal = $today;
            $tglAkhir = $today;
        }

        $groupedData = $this->queryProsesResultLab([
            'tgl_awal'      => $tglAwal,
            'tgl_akhir'     => $tglAkhir,
            'no_registrasi' => $noReg,
        ]);

        $html = view('application.laboratorium.proses-result.proses-result-list', [
            'data' => $groupedData,
        ])->render();

        return response()->json([
            'status' => true,
            'total'  => $groupedData->count(),
            'html'   => $html,
        ]);
    }
    private function queryProsesResultLab(array $filters)
    {
        $query = DB::table('medical_transaksi_detail as td')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
            ->whereIn('td.status_pemeriksaan', ['MENUNGGU', 'PROSES'])
            ->select([
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                'reg.tanggal_registrasi as d_reg_order_lab_date',
                'p.nama as master_patient_name',
                'p.pid as master_patient_rm',
                'td.id as detail_id',
                'td.no_pemeriksaan as d_reg_order_lab_code',
                'mp.nama_layanan'
            ]);

        if (!empty($filters['no_registrasi'])) {
            $query->where('reg.no_registrasi', 'like', '%' . $filters['no_registrasi'] . '%');
        }

        if (!empty($filters['tgl_awal']) && !empty($filters['tgl_akhir'])) {
            $query->whereBetween(DB::raw('DATE(reg.tanggal_registrasi)'), [$filters['tgl_awal'], $filters['tgl_akhir']]);
        } elseif (!empty($filters['tgl_awal'])) {
            $query->whereDate('reg.tanggal_registrasi', $filters['tgl_awal']);
        }

        $rawQuery = $query->orderBy('reg.tanggal_registrasi', 'ASC')->get();

        return $rawQuery->groupBy('no_registrasi')->map(function ($rows) {
            $first = $rows->first();
            return (object)[
                'registrasi_id'        => $first->registrasi_id,
                'no_registrasi'        => $first->no_registrasi,
                'd_reg_order_lab_date' => $first->d_reg_order_lab_date,
                'master_patient_name'  => $first->master_patient_name,
                'master_patient_rm'    => $first->master_patient_rm,
                'total_pemeriksaan'    => $rows->count(),
                'items'                => $rows
            ];
        })->values();
    }
    private function parseTanggalProsesResult(?string $raw): ?string
    {
        if (!$raw) {
            return null;
        }

        $raw = trim($raw);
        foreach (['d/m/y', 'd/m/Y', 'Y-m-d'] as $fmt) {
            try {
                $dt = Carbon::createFromFormat($fmt, $raw);
                if ($dt !== false) {
                    return $dt->toDateString();
                }
            } catch (\Throwable $e) {
                // lanjut ke format berikutnya
            }
        }

        try {
            return Carbon::parse($raw)->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
    }
    public function menu_lab_proses_result_detail(Request $request)
    {
        $registrasiId = $request->code;

        // 1. Ambil data registrasi & pasien sesuai kolom medical_patient
        $data = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->where(function ($q) use ($registrasiId) {
                $q->where('reg.id', $registrasiId)
                    ->orWhere('reg.no_registrasi', $registrasiId);
            })
            ->select(
                'reg.*',
                'p.nama as master_patient_name',
                'p.awalan as master_patient_awalan',
                'p.akhiran as master_patient_akhiran',
                'p.pid as master_patient_code',
                'p.no_id as master_patient_nik',
                'p.jk as master_patient_jk',
                'p.tgl_lahir as master_patient_tgl_lahir',
                'p.tempat_lahir as master_patient_tempat_lahir',
                'p.foto as master_patient_foto'
            )
            ->first();

        $finalPemeriksaan = [];
        $parametersByPemeriksaan = [];
        $existingResults = [];

        if ($data) {
            // Ambil daftar transaksi detail pemeriksaan lab
            $pemeriksaanRaw = DB::table('medical_transaksi_detail as td')
                ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
                ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
                ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
                ->whereNull('td.deleted_at')
                ->whereNull('t.deleted_at')
                ->where('t.registrasi_id', $data->id)
                ->where(function ($q) {
                    $q->where('tl.prefix', 'LIKE', '%LAB%')
                        ->orWhere('td.no_pemeriksaan', 'LIKE', 'LAB%')
                        ->orWhere('mp.is_paket', 1);
                })
                ->select(
                    'td.id as detail_id',
                    'td.no_pemeriksaan as order_lab_list_code',
                    'mp.id as t_pemeriksaan_list_code',
                    'mp.nama_layanan as t_pemeriksaan_list_name',
                    'mp.is_paket'
                )
                ->get();

            $collectedKeys = [];

            // Bongkar isi paket jika item berupa paket (is_paket = 1)
            foreach ($pemeriksaanRaw as $pem) {
                if ($pem->is_paket == 1 || $pem->is_paket == true) {
                    $subItems = DB::table('medical_paket_detail as pd')
                        ->join('medical_master_pemeriksaan as sub_mp', 'pd.pemeriksaan_id', '=', 'sub_mp.id')
                        ->leftJoin('medical_tipe_layanan as sub_tl', 'sub_mp.tipe_layanan_id', '=', 'sub_tl.id')
                        ->where('pd.paket_id', $pem->t_pemeriksaan_list_code)
                        ->where('sub_tl.prefix', 'LIKE', '%LAB%')
                        ->select([
                            'sub_mp.id as t_pemeriksaan_list_code',
                            'sub_mp.nama_layanan as t_pemeriksaan_list_name',
                            DB::raw((int) $pem->detail_id . ' as detail_id'),
                            DB::raw("'" . addslashes((string) $pem->order_lab_list_code) . "' as order_lab_list_code"),
                        ])
                        ->get();

                    foreach ($subItems as $sub) {
                        $uniqueKey = $sub->detail_id . '_' . $sub->t_pemeriksaan_list_code;
                        if (!in_array($uniqueKey, $collectedKeys, true)) {
                            $collectedKeys[] = $uniqueKey;
                            $finalPemeriksaan[] = $sub;
                        }
                    }
                } else {
                    $uniqueKey = $pem->detail_id . '_' . $pem->t_pemeriksaan_list_code;
                    if (!in_array($uniqueKey, $collectedKeys, true)) {
                        $collectedKeys[] = $uniqueKey;
                        $finalPemeriksaan[] = $pem;
                    }
                }
            }

            // Ambil parameter dari medical_master_parameter per master_pemeriksaan_id
            $collectedIds = collect($finalPemeriksaan)
                ->pluck('t_pemeriksaan_list_code')
                ->filter()
                ->unique()
                ->values()
                ->all();

            if (!empty($collectedIds)) {
                $allParams = DB::table('medical_master_parameter')
                    ->whereIn('master_pemeriksaan_id', $collectedIds)
                    ->orderBy('urutan')
                    ->orderBy('id')
                    ->get();

                foreach ($collectedIds as $mpId) {
                    $groupRows = $allParams->where('master_pemeriksaan_id', $mpId);
                    $roots = $groupRows->whereNull('parent_id')->values();
                    $childrenByParent = $groupRows->whereNotNull('parent_id')->groupBy('parent_id');

                    $orderedList = collect();
                    foreach ($roots as $root) {
                        $orderedList->push((object) [
                            'param'    => $root,
                            'is_child' => false,
                        ]);

                        foreach ($childrenByParent->get($root->id, collect()) as $child) {
                            $orderedList->push((object) [
                                'param'    => $child,
                                'is_child' => true,
                            ]);
                        }
                    }

                    $usedIds = $orderedList->pluck('param.id')->all();
                    foreach ($groupRows->whereNotIn('id', $usedIds) as $orphan) {
                        $orderedList->push((object) [
                            'param'    => $orphan,
                            'is_child' => !empty($orphan->parent_id),
                        ]);
                    }

                    $parametersByPemeriksaan[$mpId] = $orderedList;
                }
            }

            // Ambil nilai hasil dari medical_transaksi_hasil berdasarkan detail_id & parameter_id
            $detailIds = collect($finalPemeriksaan)
                ->pluck('detail_id')
                ->filter()
                ->map(fn($v) => (int) $v)
                ->unique()
                ->values()
                ->all();

            if (!empty($detailIds)) {
                $rowsHasil = DB::table('medical_transaksi_hasil')
                    ->whereIn('detail_id', $detailIds)
                    ->get();

                foreach ($rowsHasil as $r) {
                    $existingResults[(int) $r->detail_id][(int) $r->parameter_id] = $r;
                }
            }
        }

        return view('application.laboratorium.proses-result.proses-result-detail', [
            'data'                    => $data,
            'pemeriksaan'             => $finalPemeriksaan,
            'parametersByPemeriksaan' => $parametersByPemeriksaan,
            'existingResults'         => $existingResults,
            'code'                    => $data->no_registrasi ?? $registrasiId,
        ]);
    }

    public function menu_lab_proses_result_old($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('d_reg_order_lab')
                ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
                ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
                ->where('d_reg_order_lab_status', 2)
                ->get();
            return view('application.laboratorium.proses-result', ['data' => $data, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function menu_lab_proses_result_detail_old(Request $request)
    {
        $data = DB::table('d_reg_order_lab')
            ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
            ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order_lab.d_reg_order_lab_code', $request->code)
            ->first();

        $pemeriksaan = DB::table('d_reg_order_lab_list')
            ->select(
                'd_reg_order_lab_list.order_lab_list_code', // Menambahkan select spesifik untuk order_lab_list_code
                'd_reg_order_lab_list.*',
                'p_sales_data.*',
                't_pemeriksaan_list.*'
            )
            ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_lab_list.p_sales_data_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->where('d_reg_order_lab_list.d_reg_order_lab_code', $request->code)
            ->get();

        return view('application.laboratorium.proses-result.detail-proses-result', [
            'data'        => $data,
            'pemeriksaan' => $pemeriksaan,
            'code'        => $request->code
        ]);
    }
    public function menu_lab_proses_result_detail_sinkronisasi(Request $request)
    {
        $detailIds = array_values(array_unique(array_map('intval', (array) $request->input('detail_ids', []))));
        if (empty($detailIds)) {
            return response()->json([
                'status'  => 'warning',
                'message' => 'Detail pemeriksaan tidak ditemukan.',
            ]);
        }

        $rows = DB::table('medical_transaksi_hasil')
            ->whereIn('detail_id', $detailIds)
            ->whereNotNull('hasil')
            ->where('hasil', '!=', '')
            ->get();

        $resultMap = [];
        foreach ($rows as $row) {
            $key = $row->detail_id . '_' . $row->parameter_id;
            $resultMap[$key] = [
                'hasil' => $row->hasil,
                'flag'  => $row->flag ?: 'N',
            ];
        }

        return response()->json([
            'status'  => !empty($resultMap) ? 'success' : 'warning',
            'data'    => $resultMap,
            'message' => !empty($resultMap)
                ? 'Data hasil dari alat berhasil dimuat (' . count($resultMap) . ' parameter).'
                : 'Belum ada hasil dari instrumen alat.',
        ]);
    }

    public function menu_lab_proses_result_detail_proses_save(Request $request)
    {
        $hasilInput = (array) $request->input('hasil', []);
        $flagInput = (array) $request->input('flag', []);
        $catatanInput = (array) $request->input('catatan', []);
        $now = now();
        $savedKeys = [];
        $touchedDetailIds = [];

        DB::beginTransaction();
        try {
            foreach ($hasilInput as $detailId => $paramValues) {
                $detailIdInt = (int) $detailId;
                if (!is_array($paramValues)) {
                    continue;
                }

                foreach ($paramValues as $parameterId => $nilai) {
                    $paramIdInt = (int) $parameterId;
                    $nilaiTrim = trim((string) $nilai);
                    $flagRaw = strtoupper(trim((string) ($flagInput[$detailIdInt][$paramIdInt] ?? '')));
                    $flagVal = ($flagRaw === '' || $flagRaw === '*' || $flagRaw === 'N') ? null : $flagRaw;
                    $catatanVal = $catatanInput[$detailIdInt][$paramIdInt] ?? null;

                    $existing = DB::table('medical_transaksi_hasil')
                        ->where('detail_id', $detailIdInt)
                        ->where('parameter_id', $paramIdInt)
                        ->first();

                    if ($nilaiTrim === '' && !$existing) {
                        continue;
                    }

                    if ($existing) {
                        DB::table('medical_transaksi_hasil')
                            ->where('id', $existing->id)
                            ->update([
                                'hasil'      => $nilaiTrim !== '' ? $nilaiTrim : null,
                                'flag'       => $flagVal,
                                'catatan'    => $catatanVal,
                                'updated_at' => $now,
                            ]);
                    } else {
                        DB::table('medical_transaksi_hasil')->insert([
                            'detail_id'    => $detailIdInt,
                            'parameter_id' => $paramIdInt,
                            'hasil'        => $nilaiTrim,
                            'flag'         => $flagVal,
                            'catatan'      => $catatanVal,
                            'created_at'   => $now,
                            'updated_at'   => $now,
                        ]);
                    }

                    if ($nilaiTrim !== '') {
                        $savedKeys[] = $detailIdInt . '_' . $paramIdInt;
                        $touchedDetailIds[$detailIdInt] = true;
                    }
                }
            }

            if (!empty($touchedDetailIds)) {
                DB::table('medical_transaksi_detail')
                    ->whereIn('id', array_keys($touchedDetailIds))
                    ->update([
                        'status_pemeriksaan' => 'SELESAI',
                        'updated_at'         => $now,
                    ]);
            }

            DB::commit();

            return response()->json([
                'status'      => 'success',
                'saved_codes' => $savedKeys,
                'message'     => 'Data hasil laboratorium berhasil disimpan.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan hasil: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function menu_lab_proses_result_simpan_sinkronisasi(Request $request)
    {
        $dRegOrderLabCode = $request->input('code'); // Kode Header (d_reg_order_lab_code)
        $hasilData        = $request->input('hasil', []);  // Array [t_pem_list_val_code => value]
        $flagData         = $request->input('flag', []);   // Array [t_pem_list_val_code => flag]
        $metodeData       = $request->input('metode', []); // Array [t_pem_list_val_code => metode]

        $savedCodes = [];

        DB::beginTransaction();
        try {
            foreach ($hasilData as $valCode => $value) {
                // 1. Abaikan jika nilai hasil kosong
                if ($value === null || $value === '') {
                    continue;
                }

                // 2. Ambil data master parameter & proteksi jika Parent Header (opt = 'Y')
                $masterVal = DB::table('t_pemeriksaan_list_val')
                    ->where('t_pem_list_val_code', $valCode)
                    ->first();

                if ($masterVal && $masterVal->t_pem_list_val_opt === 'Y') {
                    continue;
                }

                // 3. Cari order_lab_list_code berdasarkan d_reg_order_lab_code dan t_pemeriksaan_list_code induknya
                $labList = DB::table('d_reg_order_lab_list')
                    ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_lab_list.p_sales_data_code')
                    ->where('d_reg_order_lab_list.d_reg_order_lab_code', $dRegOrderLabCode)
                    ->where('p_sales_data.t_pemeriksaan_list_code', $masterVal->t_pemeriksaan_list_code)
                    ->select('d_reg_order_lab_list.order_lab_list_code')
                    ->first();

                // Jika relasi daftar order lab tidak ditemukan, lewati
                if (!$labList) {
                    continue;
                }

                $orderLabListCode = $labList->order_lab_list_code;
                $flag   = $flagData[$valCode] ?? '*';
                $metode = $metodeData[$valCode] ?? ($masterVal->t_pem_list_val_metode ?? '-');

                // 4. Cek apakah record di h_reg_lab sudah ada berdasarkan order_lab_list_code
                $existing = DB::table('h_reg_lab')
                    ->where('order_lab_list_code', $orderLabListCode)
                    ->where('t_pem_list_val_code', $valCode)
                    ->first();

                if ($existing) {
                    // Update record
                    DB::table('h_reg_lab')
                        ->where('order_lab_list_code', $orderLabListCode)
                        ->where('t_pem_list_val_code', $valCode)
                        ->update([
                            'h_reg_lab_flag'   => $flag,
                            'h_reg_lab_value'  => $value,
                            'h_reg_lab_metode' => $metode,
                            'updated_at'       => now(),
                        ]);
                } else {
                    // Insert record baru
                    DB::table('h_reg_lab')->insert([
                        'h_reg_lab_code'      => 'LAB-' . strtoupper(Str::random(10)),
                        'order_lab_list_code' => $orderLabListCode,
                        't_pem_list_val_code' => $valCode,
                        'h_reg_lab_flag'      => $flag,
                        'h_reg_lab_value'     => $value,
                        'h_reg_lab_metode'    => $metode,
                        'created_at'          => now(),
                        'updated_at'          => now(),
                    ]);
                }

                $savedCodes[] = $valCode;
            }

            DB::commit();

            return response()->json([
                'status'      => 'success',
                'message'     => 'Data hasil pemeriksaan berhasil disimpan!',
                'saved_codes' => $savedCodes
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }
    public function menu_lab_proses_result_detail_proses_save_old(Request $request)
    {
        $data = DB::table('d_reg_order_lab_list')
            ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_lab_list.p_sales_data_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->join('t_pemeriksaan_list_val', 't_pemeriksaan_list_val.t_pemeriksaan_list_code', '=', 't_pemeriksaan_list.t_pemeriksaan_list_code')
            ->where('d_reg_order_lab_list.d_reg_order_lab_code', $request->code)->get();
        foreach ($data as $value) {
            $cek = DB::table('h_reg_lab')->where('d_reg_order_lab_code', $request->code)->where('t_pem_list_val_code', $value->t_pem_list_val_code)->first();
            if ($cek) {
                DB::table('h_reg_lab')
                    ->where('d_reg_order_lab_code', $request->code)
                    ->where('t_pem_list_val_code', $value->t_pem_list_val_code)->update([
                        'h_reg_lab_value' => $request[$value->t_pem_list_val_code],
                        'h_reg_lab_metode' => $request['opt' . $value->t_pem_list_val_code],
                        'created_at' => now()
                    ]);
            } else {
                DB::table('h_reg_lab')->insert([
                    'h_reg_lab_code' => str::uuid(),
                    'd_reg_order_lab_code' => $request->code,
                    't_pem_list_val_code' => $value->t_pem_list_val_code,
                    'h_reg_lab_value' => $request[$value->t_pem_list_val_code],
                    'h_reg_lab_metode' => $request['opt' . $value->t_pem_list_val_code],
                    'created_at' => now()
                ]);
            }
        }
        $datax = DB::table('d_reg_order_lab')
            ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
            ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order_lab.d_reg_order_lab_code', $request->code)->first();
        $pemeriksaan = DB::table('d_reg_order_lab_list')
            ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_lab_list.p_sales_data_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->where('d_reg_order_lab_code', $request->code)->get();
        return view('application.laboratorium.proses-result.detail-proses-result', ['data' => $datax, 'pemeriksaan' => $pemeriksaan, 'code' => $request->code]);
    }
    // VERIFIKASI LAB
    public function verifikasi_laboratorium($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $rawQuery = DB::table('medical_transaksi_detail as td')
                ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
                ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
                ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
                ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
                ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
                ->leftJoin('medical_master_doctor as doc_pengirim', 'doc_pengirim.id', '=', 'reg.doctor_id')
                ->where('td.status_pemeriksaan', 'SELESAI')
                ->where(function ($q) {
                    $q->where('tl.prefix', 'LIKE', '%LAB%')
                        ->orWhere('td.no_pemeriksaan', 'LIKE', 'LAB%')
                        ->orWhere('mp.is_paket', 1);
                })
                ->select([
                    'reg.id as registrasi_id',
                    'reg.no_registrasi',
                    'reg.tanggal_registrasi as d_reg_order_date',
                    'doc_pengirim.nama_lengkap as master_doctor_name',
                    'p.nama as master_patient_name',
                    'p.pid as master_patient_rm',
                    'td.id as detail_id',
                    'td.no_pemeriksaan as d_reg_order_lab_code',
                    'td.status_pemeriksaan',
                    'mp.id as master_pemeriksaan_id',
                    'mp.nama_layanan',
                    'mp.is_paket'
                ])
                ->orderBy('reg.tanggal_registrasi', 'DESC')
                ->get();

            $groupedData = $rawQuery->groupBy('no_registrasi')->map(function ($rows) {
                $first = $rows->first();
                $itemsPemeriksaan = [];
                $collectedIds = [];

                foreach ($rows as $row) {
                    if ($row->is_paket == 1 || $row->is_paket == true) {
                        $subItems = DB::table('medical_paket_detail as pd')
                            ->join('medical_master_pemeriksaan as sub_mp', 'pd.pemeriksaan_id', '=', 'sub_mp.id')
                            ->leftJoin('medical_tipe_layanan as sub_tl', 'sub_mp.tipe_layanan_id', '=', 'sub_tl.id')
                            ->where('pd.paket_id', $row->master_pemeriksaan_id)
                            ->where('sub_tl.prefix', 'LIKE', '%LAB%')
                            ->select('sub_mp.id', 'sub_mp.nama_layanan')
                            ->get();

                        foreach ($subItems as $sub) {
                            if (!in_array($sub->id, $collectedIds)) {
                                $collectedIds[] = $sub->id;
                                $itemsPemeriksaan[] = (object)[
                                    'nama_layanan' => $sub->nama_layanan
                                ];
                            }
                        }
                    } else {
                        if (!in_array($row->master_pemeriksaan_id, $collectedIds)) {
                            $collectedIds[] = $row->master_pemeriksaan_id;
                            $itemsPemeriksaan[] = (object)[
                                'nama_layanan' => $row->nama_layanan
                            ];
                        }
                    }
                }

                return (object)[
                    'registrasi_id'       => $first->registrasi_id,
                    'no_registrasi'       => $first->no_registrasi,
                    'd_reg_order_date'    => $first->d_reg_order_date,
                    'master_doctor_name'  => $first->master_doctor_name ?? '-',
                    'master_patient_name' => $first->master_patient_name,
                    'master_patient_rm'   => $first->master_patient_rm,
                    'items'               => $itemsPemeriksaan,
                    'status'              => $first->status_pemeriksaan
                ];
            })->values();

            return view('application.laboratorium.verifikasi-hasil-lab', [
                'data'  => $groupedData,
                'akses' => $akses,
                'code'  => $id
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function verifikasi_laboratorium_detail(Request $request)
    {
        $registrasiId = $request->code;
        $noReg = $request->reg;

        $data = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->where('reg.id', $registrasiId)
            ->select(
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                'p.nama as master_patient_name',
                'p.pid as master_patient_code',
                'p.jk as master_patient_jk',
                'p.tgl_lahir as master_patient_tgl_lahir',
                'p.tempat_lahir as master_patient_tempat_lahir'
            )
            ->first();

        $finalPemeriksaan = [];

        if ($data) {
            $tdSelect = [
                'td.id as detail_id',
                'td.no_pemeriksaan as order_lab_list_code',
                'mp.id as t_pemeriksaan_list_code',
                'mp.nama_layanan as t_pemeriksaan_list_name',
                'mp.is_paket',
            ];

            if (Schema::hasColumn('medical_transaksi_detail', 'icd9_code')) {
                $tdSelect[] = 'td.icd9_code';
            }
            if (Schema::hasColumn('medical_transaksi_detail', 'icd9_display')) {
                $tdSelect[] = 'td.icd9_display';
            }

            $pemeriksaanRaw = DB::table('medical_transaksi_detail as td')
                ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
                ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
                ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
                ->where('t.registrasi_id', $registrasiId)
                ->where(function ($q) {
                    $q->where('tl.prefix', 'LIKE', '%LAB%')
                        ->orWhere('td.no_pemeriksaan', 'LIKE', 'LAB%')
                        ->orWhere('mp.is_paket', 1);
                })
                ->select($tdSelect)
                ->get();

            $collectedIds = [];

            foreach ($pemeriksaanRaw as $pem) {
                $parentIcd9Code = $pem->icd9_code ?? null;
                $parentIcd9Disp = $pem->icd9_display ?? null;

                if ($pem->is_paket == 1 || $pem->is_paket == true) {
                    $subItems = DB::table('medical_paket_detail as pd')
                        ->join('medical_master_pemeriksaan as sub_mp', 'pd.pemeriksaan_id', '=', 'sub_mp.id')
                        ->leftJoin('medical_tipe_layanan as sub_tl', 'sub_mp.tipe_layanan_id', '=', 'sub_tl.id')
                        ->where('pd.paket_id', $pem->t_pemeriksaan_list_code)
                        ->where('sub_tl.prefix', 'LIKE', '%LAB%')
                        ->select([
                            'sub_mp.id as t_pemeriksaan_list_code',
                            'sub_mp.nama_layanan as t_pemeriksaan_list_name',
                            DB::raw("'" . $pem->detail_id . "' as detail_id"),
                            DB::raw("'" . $pem->order_lab_list_code . "' as order_lab_list_code"),
                            DB::raw("'" . addslashes((string) $parentIcd9Code) . "' as icd9_code"),
                            DB::raw("'" . addslashes((string) $parentIcd9Disp) . "' as icd9_display"),
                        ])
                        ->get();

                    foreach ($subItems as $sub) {
                        if ($sub->icd9_code === '') {
                            $sub->icd9_code = null;
                        }
                        if ($sub->icd9_display === '') {
                            $sub->icd9_display = null;
                        }
                        if (!in_array($sub->t_pemeriksaan_list_code, $collectedIds)) {
                            $collectedIds[] = $sub->t_pemeriksaan_list_code;
                            $finalPemeriksaan[] = $sub;
                        }
                    }
                } else {
                    if (!in_array($pem->t_pemeriksaan_list_code, $collectedIds)) {
                        $collectedIds[] = $pem->t_pemeriksaan_list_code;
                        $finalPemeriksaan[] = $pem;
                    }
                }
            }
        }

        $icd9Preset = collect();
        if (Schema::hasTable('medical_master_icd9')) {
            $icd9Preset = DB::table('medical_master_icd9')
                ->where('is_active', 1)
                ->where(function ($q) {
                    $q->whereNull('category')
                        ->orWhere('category', '')
                        ->orWhere('category', 'LIKE', '%LAB%');
                })
                ->orderBy('code', 'ASC')
                ->select('code', 'display', 'display_id', 'category')
                ->get();
        }

        if ($icd9Preset->isEmpty()) {
            $icd9Preset = collect([
                (object)['code' => '90.59', 'display' => 'Other microscopic examination of blood', 'display_id' => null],
                (object)['code' => '90.39', 'display' => 'Other microscopic examination of specimen from lower gastrointestinal tract and of stool', 'display_id' => null],
                (object)['code' => '91.39', 'display' => 'Other microscopic examination of specimen from urinary tract', 'display_id' => null],
            ]);
        }

        return view('application.laboratorium.verifikasi-hasil.verifikasi-hasil-detail', [
            'code'        => $registrasiId,
            'reg'         => $noReg,
            'pemeriksaan' => $finalPemeriksaan,
            'data'        => $data,
            'icd9Preset'  => $icd9Preset,
        ]);
    }
    public function simpan_hasil_dan_satusehat_lab(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'reg'  => 'required',
        ]);

        $registrasiId  = $request->code;
        $noReg         = trim((string) $request->reg);
        $hasilInput    = $request->input('hasil', []);
        $satusehatMeta = $request->input('satusehat', []);

        DB::beginTransaction();
        try {
            foreach ($hasilInput as $detailId => $params) {
                if (!is_array($params)) {
                    continue;
                }

                foreach ($params as $paramId => $row) {
                    $nilaiHasil = isset($row['nilai']) ? trim((string) $row['nilai']) : '';
                    $flag       = isset($row['flag']) ? strtoupper(trim((string) $row['flag'])) : '';
                    $catatan    = isset($row['catatan']) ? trim((string) $row['catatan']) : '';
                    $loincCode  = isset($row['loinc_code']) ? trim((string) $row['loinc_code']) : '';
                    $loincDisp  = isset($row['loinc_display']) ? trim((string) $row['loinc_display']) : '';

                    $existing = DB::table('medical_transaksi_hasil')
                        ->where('detail_id', $detailId)
                        ->where('parameter_id', $paramId)
                        ->first();

                    $payload = [
                        'hasil'      => $nilaiHasil,
                        'flag'       => $flag !== '' ? $flag : null,
                        'catatan'    => $catatan !== '' ? $catatan : null,
                        'updated_at' => now(),
                    ];

                    if (Schema::hasColumn('medical_transaksi_hasil', 'loinc_code')) {
                        $payload['loinc_code'] = $loincCode !== '' ? $loincCode : null;
                    }
                    if (Schema::hasColumn('medical_transaksi_hasil', 'loinc_display')) {
                        $payload['loinc_display'] = $loincDisp !== '' ? $loincDisp : null;
                    }

                    if ($existing) {
                        DB::table('medical_transaksi_hasil')
                            ->where('id', $existing->id)
                            ->update($payload);
                    } else {
                        $payload['detail_id']    = $detailId;
                        $payload['parameter_id'] = $paramId;
                        $payload['created_at']   = now();
                        DB::table('medical_transaksi_hasil')->insert($payload);
                    }
                }
            }

            if (!empty($satusehatMeta) && is_array($satusehatMeta) && Schema::hasTable('medical_transaksi_detail')) {
                foreach ($satusehatMeta as $detailId => $meta) {
                    $icd9Code = trim((string) ($meta['icd9_code'] ?? ''));
                    $icd9Disp = trim((string) ($meta['icd9_display'] ?? ''));

                    $updateDetail = [];
                    if (Schema::hasColumn('medical_transaksi_detail', 'icd9_code')) {
                        $updateDetail['icd9_code'] = $icd9Code !== '' ? $icd9Code : null;
                    }
                    if (Schema::hasColumn('medical_transaksi_detail', 'icd9_display')) {
                        $updateDetail['icd9_display'] = $icd9Disp !== '' ? $icd9Disp : null;
                    }
                    if (Schema::hasColumn('medical_transaksi_detail', 'satusehat_status')) {
                        $updateDetail['satusehat_status'] = 'READY';
                    }
                    if (!empty($updateDetail)) {
                        if (Schema::hasColumn('medical_transaksi_detail', 'updated_at')) {
                            $updateDetail['updated_at'] = now();
                        }
                        DB::table('medical_transaksi_detail')
                            ->where('id', $detailId)
                            ->update($updateDetail);
                    }
                }
            }

            if (Schema::hasTable('ss_clinical_resource')) {
                $enc = Schema::hasTable('ss_encounter')
                    ? DB::table('ss_encounter')->where('no_registrasi', $noReg)->first()
                    : null;

                $faskesCode = '';
                if (!empty($enc->ss_faskes_code)) {
                    $faskesCode = (string) $enc->ss_faskes_code;
                } elseif (Schema::hasColumn('ss_clinical_resource', 'ss_faskes_code')) {
                    $sampleFaskes = DB::table('ss_clinical_resource')
                        ->whereNotNull('ss_faskes_code')
                        ->where('ss_faskes_code', '!=', '')
                        ->value('ss_faskes_code');
                    $faskesCode = (string) ($sampleFaskes ?? config('services.satusehat.org_id', env('SATUSEHAT_ORG_ID', '')));
                }

                $upsertResource = function (
                    string $resourceType,
                    string $internalRefId,
                    array $payloadData,
                    ?string $codeSystem = null,
                    ?string $codeValue = null,
                    ?string $codeDisplay = null
                ) use ($faskesCode, $noReg, $registrasiId, $enc) {
                    $encodedPayload = json_encode($payloadData, JSON_UNESCAPED_SLASHES);

                    $lookup = DB::table('ss_clinical_resource')
                        ->where('no_registrasi', $noReg)
                        ->where('resource_type', $resourceType);

                    if (Schema::hasColumn('ss_clinical_resource', 'internal_ref_id')) {
                        $lookup->where('internal_ref_id', $internalRefId);
                    }

                    $existingSs = $lookup->first();
                    $alreadySuccess = $existingSs && strtolower((string) ($existingSs->sync_status ?? '')) === 'success';
                    $nextStatus     = $alreadySuccess ? 'success' : 'READY';

                    $candidateValues = [
                        'ss_faskes_code'   => $faskesCode,
                        'no_registrasi'    => $noReg,
                        'internal_ref_id'  => $internalRefId,
                        'resource_type'    => $resourceType,
                        'module'           => 'laboratorium',
                        'registrasi_id'    => $registrasiId,
                        'ihs_patient_id'   => $enc->ihs_patient_id ?? null,
                        'ihs_encounter_id' => $enc->ihs_encounter_id ?? null,
                        'code_system'      => $codeSystem,
                        'code_value'       => $codeValue,
                        'code_display'     => $codeDisplay,
                        'payload_json'     => $encodedPayload,
                        'fhir_payload'     => $encodedPayload,
                        'payload_request'  => $encodedPayload,
                        'sync_status'      => $nextStatus,
                        'status'           => $nextStatus,
                        'updated_at'       => now(),
                    ];

                    $writeValues = [];
                    foreach ($candidateValues as $col => $val) {
                        if (Schema::hasColumn('ss_clinical_resource', $col)) {
                            $writeValues[$col] = $val;
                        }
                    }

                    if ($existingSs) {
                        $pkCol = Schema::hasColumn('ss_clinical_resource', 'id_ss_resource') ? 'id_ss_resource' : 'id';
                        DB::table('ss_clinical_resource')
                            ->where($pkCol, $existingSs->{$pkCol})
                            ->update($writeValues);
                    } else {
                        if (Schema::hasColumn('ss_clinical_resource', 'created_at')) {
                            $writeValues['created_at'] = now();
                        }
                        DB::table('ss_clinical_resource')->insert($writeValues);
                    }
                };

                // 1. Procedure (ICD-9-CM)
                if (!empty($satusehatMeta) && is_array($satusehatMeta)) {
                    foreach ($satusehatMeta as $detailId => $meta) {
                        $icd9Code = trim((string) ($meta['icd9_code'] ?? ''));
                        $icd9Disp = trim((string) ($meta['icd9_display'] ?? ''));

                        if ($icd9Code !== '' || $icd9Disp !== '') {
                            $upsertResource(
                                'Procedure',
                                'LAB-' . $noReg . '-Detail-' . $detailId . '-Procedure',
                                [
                                    'registrasi_id' => $registrasiId,
                                    'no_registrasi' => $noReg,
                                    'detail_id'     => $detailId,
                                    'icd9_code'     => $icd9Code,
                                    'icd9_display'  => $icd9Disp,
                                ],
                                'http://hl7.org/fhir/sid/icd-9-cm',
                                $icd9Code !== '' ? $icd9Code : null,
                                $icd9Disp !== '' ? $icd9Disp : null
                            );
                        }
                    }
                }

                // 2. Observation (LOINC & nilai hasil)
                foreach ($hasilInput as $detailId => $params) {
                    if (!is_array($params)) {
                        continue;
                    }
                    foreach ($params as $paramId => $row) {
                        $nilaiHasil = isset($row['nilai']) ? trim((string) $row['nilai']) : '';
                        $loincCode  = isset($row['loinc_code']) ? trim((string) $row['loinc_code']) : '';
                        $loincDisp  = isset($row['loinc_display']) ? trim((string) $row['loinc_display']) : '';

                        if ($loincDisp === '' && Schema::hasTable('medical_master_parameter')) {
                            $paramRow = DB::table('medical_master_parameter')->where('id', $paramId)->first();
                            if ($paramRow) {
                                $loincDisp = trim((string) ($paramRow->loinc_display ?? $paramRow->nama_parameter ?? ''));
                                if ($loincCode === '' && !empty($paramRow->loinc_code)) {
                                    $loincCode = trim((string) $paramRow->loinc_code);
                                }
                            }
                        }

                        if ($nilaiHasil !== '' || $loincCode !== '') {
                            $obsDisplay = $loincDisp !== ''
                                ? ($nilaiHasil !== '' ? "{$loincDisp}: {$nilaiHasil}" : $loincDisp)
                                : ($nilaiHasil !== '' ? "Hasil Lab: {$nilaiHasil}" : null);

                            $upsertResource(
                                'Observation',
                                'LAB-' . $noReg . '-Detail-' . $detailId . '-Param-' . $paramId . '-Obs',
                                [
                                    'registrasi_id' => $registrasiId,
                                    'no_registrasi' => $noReg,
                                    'detail_id'     => $detailId,
                                    'parameter_id'  => $paramId,
                                    'hasil'         => $nilaiHasil,
                                    'flag'          => isset($row['flag']) ? strtoupper(trim((string) $row['flag'])) : null,
                                    'loinc_code'    => $loincCode,
                                    'loinc_display' => $loincDisp,
                                    'catatan'       => isset($row['catatan']) ? trim((string) $row['catatan']) : null,
                                ],
                                'http://loinc.org',
                                $loincCode !== '' ? $loincCode : null,
                                $obsDisplay
                            );
                        }
                    }
                }

                // 3. DiagnosticReport
                $firstMeta = is_array($satusehatMeta) ? reset($satusehatMeta) : null;
                $firstIcd9Code = is_array($firstMeta) ? trim((string) ($firstMeta['icd9_code'] ?? '')) : '';
                $firstIcd9Disp = is_array($firstMeta) ? trim((string) ($firstMeta['icd9_display'] ?? '')) : '';

                $upsertResource(
                    'DiagnosticReport',
                    'LAB-' . $noReg . '-DiagnosticReport',
                    [
                        'registrasi_id' => $registrasiId,
                        'no_registrasi' => $noReg,
                        'satusehat'     => $satusehatMeta,
                        'hasil'         => $hasilInput,
                    ],
                    $firstIcd9Code !== '' ? 'http://hl7.org/fhir/sid/icd-9-cm' : 'http://loinc.org',
                    $firstIcd9Code !== '' ? $firstIcd9Code : '11502-2',
                    $firstIcd9Disp !== '' ? $firstIcd9Disp : "Laporan Hasil Laboratorium ({$noReg})"
                );
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Hasil laboratorium & data tindakan SATUSEHAT berhasil disimpan.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function verifikasi_laboratorium_old($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('d_reg_order_lab')
                ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
                ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
                ->join('master_doctor', 'master_doctor.master_doctor_code', '=', 'd_reg_order_lab.d_reg_order_lab_rujukan')
                ->where('d_reg_order_lab_status', 2)
                ->get();
            return view('application.laboratorium.verifikasi-hasil-lab', ['data' => $data, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function verifikasi_laboratorium_detail_old(Request $request)
    {
        $data = DB::table('d_reg_order_lab')
            ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
            ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order_lab.d_reg_order_lab_code', $request->reg)->first();
        $pemeriksaan = DB::table('d_reg_order_lab_list')
            ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_lab_list.p_sales_data_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->where('d_reg_order_lab_code', $request->reg)->get();
        return view('application.laboratorium.verifikasi-hasil.verifikasi-hasil-detail', [
            'code' => $request->code,
            'reg' => $request->reg,
            'pemeriksaan' => $pemeriksaan,
            'data' => $data,
        ]);
    }
    public function verifikasi_laboratorium_verifikasi_data(Request $request)
    {
        $registrasiId = $request->code;
        $noReg        = $request->reg;

        $data = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->leftJoin('medical_master_doctor as doc_pengirim', 'doc_pengirim.id', '=', 'reg.doctor_id')
            ->where('reg.id', $registrasiId)
            ->select(
                'reg.no_registrasi',
                'reg.tanggal_registrasi',
                'doc_pengirim.nama_lengkap as dokter',
                'p.nama as nama_pasien',
                'p.pid as rm_pasien',
                'p.jk as jk_pasien',
                'p.alamat as alamat_pasien',
                'p.tgl_lahir as tgl_lahir_pasien'
            )
            ->first();

        $pemeriksaanRaw = DB::table('medical_transaksi_detail as td')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
            ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
            ->where('t.registrasi_id', $registrasiId)
            ->where(function ($q) {
                $q->where('tl.prefix', 'LIKE', '%LAB%')
                    ->orWhere('td.no_pemeriksaan', 'LIKE', 'LAB%')
                    ->orWhere('mp.is_paket', 1);
            })
            ->select(
                'td.id as detail_id',
                'td.no_pemeriksaan',
                'mp.id as master_pemeriksaan_id',
                'mp.nama_layanan',
                'mp.is_paket'
            )
            ->get();

        $pemeriksaan = [];
        $collectedIds = [];

        foreach ($pemeriksaanRaw as $pem) {
            if ($pem->is_paket == 1 || $pem->is_paket == true) {
                $subItems = DB::table('medical_paket_detail as pd')
                    ->join('medical_master_pemeriksaan as sub_mp', 'pd.pemeriksaan_id', '=', 'sub_mp.id')
                    ->leftJoin('medical_tipe_layanan as sub_tl', 'sub_mp.tipe_layanan_id', '=', 'sub_tl.id')
                    ->where('pd.paket_id', $pem->master_pemeriksaan_id)
                    ->where('sub_tl.prefix', 'LIKE', '%LAB%')
                    ->select([
                        'sub_mp.id as master_pemeriksaan_id',
                        'sub_mp.nama_layanan',
                        DB::raw("'" . $pem->detail_id . "' as detail_id"),
                        DB::raw("'" . $pem->no_pemeriksaan . "' as no_pemeriksaan")
                    ])
                    ->get();

                foreach ($subItems as $sub) {
                    if (!in_array($sub->master_pemeriksaan_id, $collectedIds)) {
                        $collectedIds[] = $sub->master_pemeriksaan_id;
                        $pemeriksaan[] = $sub;
                    }
                }
            } else {
                if (!in_array($pem->master_pemeriksaan_id, $collectedIds)) {
                    $collectedIds[] = $pem->master_pemeriksaan_id;
                    $pemeriksaan[] = $pem;
                }
            }
        }

        $image = base64_encode(file_get_contents(public_path('img/logo.png')));

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('application.laboratorium.verifikasi-hasil.report.report-hasil-lab', [
            'code'        => $registrasiId,
            'reg'         => $noReg,
            'data'        => $data,
            'pemeriksaan' => $pemeriksaan,
        ], compact('image'))->setPaper('A4', 'portrait')->setOptions(['defaultFont' => 'Helvetica']);

        $pdf->output();

        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_script('
        $pdf->image("img/cover.png", 12, 12, 575, 823);
    ');

        $passwordPdf = date('dmY', strtotime($data->tgl_lahir_pasien));
        $pdf->get_canvas()->get_cpdf()->setEncryption("admin", $passwordPdf);

        $file = base64_encode($pdf->stream());
        $base64Pdf = 'data:application/pdf;base64,' . $file;
        list($type, $pdfData) = explode(';', $base64Pdf);
        list(, $pdfData) = explode(',', $pdfData);
        $pdfBinaryData = base64_decode($pdfData);

        $folderPath = storage_path('app/public/hasil/lab/');
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0755, true);
        }

        $tempPdfPath = $folderPath . $noReg . '.pdf';
        file_put_contents($tempPdfPath, $pdfBinaryData);

        DB::table('medical_transaksi_detail')
            ->join('medical_transaksi as t', 'medical_transaksi_detail.transaksi_id', '=', 't.id')
            ->where('t.registrasi_id', $registrasiId)
            ->update([
                'medical_transaksi_detail.status_pemeriksaan' => 'TERVERIFIKASI',
                'medical_transaksi_detail.updated_at'         => now(),
            ]);

        return 'berhasil';
    }
    public function verifikasi_laboratorium_verifikasi_data_old(Request $request)
    {
        $pemeriksaan = DB::table('d_reg_order_lab_list')
            ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_lab_list.p_sales_data_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->where('d_reg_order_lab_code', $request->reg)->get();
        $image = base64_encode(file_get_contents(public_path('img/logo.png')));
        $data = DB::table('d_reg_order')->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order.d_reg_order_code', $request->code)->first();
        $reg = DB::table('d_reg_order_lab')->where('d_reg_order_lab_code', $request->reg)->first();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('application.laboratorium.verifikasi-hasil.report.report-hasil-lab', [
            'code' => $request->code,
            'data' => $data,
            'reg' => $reg,
            'pemeriksaan' => $pemeriksaan,
        ], compact('image'))->setPaper('A4', 'potrait')->setOptions(['defaultFont' => 'Helvetica']);
        $pdf->output();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_script('
            // $pdf->set_opacity(.9);
            $pdf->image("img/cover.png", 12, 12, 575, 823);
            ');
        $pdf->get_canvas()->get_cpdf()->setEncryption("admin", date('dmY', strtotime($data->master_patient_tgl_lahir)));
        $file = base64_encode($pdf->stream());
        $base64Pdf = 'data:application/pdf;base64,' . $file; // Your Base64 encoded PDF string
        list($type, $data) = explode(';', $base64Pdf);
        list(, $data) = explode(',', $data);
        $pdfBinaryData = base64_decode($data);
        $tempPdfPath = storage_path('app/public/hasil/lab/' . $request->reg . '.pdf');
        file_put_contents($tempPdfPath, $pdfBinaryData);
        DB::table('d_reg_order_lab')->where('d_reg_order_lab_code', $request->reg)->update([
            'd_reg_order_lab_status' => 3,
            'updated_at' => now(),
        ]);
        return 'berhasil';
    }
    public function verifikasi_laboratorium_preview_report(Request $request)
    {
        $pemeriksaan = DB::table('d_reg_order_lab_list')
            ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_lab_list.p_sales_data_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->where('d_reg_order_lab_code', $request->reg)->get();
        $image = base64_encode(file_get_contents(public_path('img/logo.png')));
        $data = DB::table('d_reg_order')->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order.d_reg_order_code', $request->code)->first();
        $reg = DB::table('d_reg_order_lab')->where('d_reg_order_lab_code', $request->reg)->first();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('application.laboratorium.verifikasi-hasil.report.report-hasil-lab', [
            'code' => $request->code,
            'data' => $data,
            'reg' => $reg,
            'pemeriksaan' => $pemeriksaan,
        ], compact('image'))->setPaper('A4', 'potrait')->setOptions(['defaultFont' => 'Helvetica']);
        $pdf->output();
        $dompdf = $pdf->getDomPDF();
        $font = $dompdf->getFontMetrics()->get_font("helvetica", "bold");
        $font1 = $dompdf->getFontMetrics()->get_font("helvetica", "normal");
        $dompdf->get_canvas()->page_text(300, 820, "{PAGE_NUM} / {PAGE_COUNT}", $font, 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(34, 820, "Print by. Admin", $font1, 10, array(0, 0, 0));
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_script('
            // $pdf->set_opacity(.9);
            $pdf->image("img/cover.png", 12, 12, 575, 823);
            ');
        return base64_encode($pdf->stream());
    }
    // DOKUMENTASI HASIL
    public function dokumentasi_hasil_laboratorium($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $today = Carbon::today()->toDateString();

            $groupedData = $this->queryDokumentasiLab([
                'tgl_awal'      => $today,
                'tgl_akhir'     => $today,
                'no_registrasi' => null,
            ]);

            return view('application.laboratorium.dokumentasi-hasil-lab', [
                'data'          => $groupedData,
                'akses'         => $akses,
                'code'          => $id,
                'default_today' => Carbon::today()->format('d/m/Y'),
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function dokumentasi_hasil_laboratorium_search(Request $request)
    {
        $noReg = trim((string) $request->input('no_registrasi', ''));
        $rangeRaw = trim((string) $request->input('range_tanggal', ''));

        $tglAwal = null;
        $tglAkhir = null;

        if ($rangeRaw !== '') {
            // Mendukung format "dd/mm/yy to dd/mm/yy", "dd/mm/yyyy - dd/mm/yyyy", atau satu tanggal
            $parts = preg_split('/\s+to\s+|\s*-\s*/i', $rangeRaw);
            $tglAwal = $this->parseTanggalInput($parts[0] ?? null);
            $tglAkhir = $this->parseTanggalInput($parts[1] ?? ($parts[0] ?? null));

            if ($tglAwal && $tglAkhir && $tglAwal > $tglAkhir) {
                [$tglAwal, $tglAkhir] = [$tglAkhir, $tglAwal];
            }
        }

        // Jika user tidak mengisi no_registrasi maupun range tanggal, kembalikan data hari ini
        if ($noReg === '' && !$tglAwal && !$tglAkhir) {
            $today = Carbon::today()->toDateString();
            $tglAwal = $today;
            $tglAkhir = $today;
        }

        $groupedData = $this->queryDokumentasiLab([
            'tgl_awal'      => $tglAwal,
            'tgl_akhir'     => $tglAkhir,
            'no_registrasi' => $noReg,
        ]);

        $html = view('application.laboratorium.dokumentasi-hasil.dokumentasi-hasil-list', [
            'data' => $groupedData,
        ])->render();

        return response()->json([
            'status' => true,
            'total'  => $groupedData->count(),
            'html'   => $html,
        ]);
    }

    private function queryDokumentasiLab(array $filters)
    {
        $query = DB::table('medical_transaksi_detail as td')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->whereIn('td.status_pemeriksaan', ['TERVERIFIKASI', 'SELESAI'])
            ->select([
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                'reg.tanggal_registrasi as d_reg_order_lab_date',
                'p.nama as master_patient_name',
                'p.pid as master_patient_rm',
                'td.id as detail_id',
                'td.no_pemeriksaan as d_reg_order_lab_code',
                'td.status_pemeriksaan'
            ]);

        if (!empty($filters['no_registrasi'])) {
            $query->where('reg.no_registrasi', 'like', '%' . $filters['no_registrasi'] . '%');
        }

        if (!empty($filters['tgl_awal']) && !empty($filters['tgl_akhir'])) {
            $query->whereBetween(DB::raw('DATE(reg.tanggal_registrasi)'), [$filters['tgl_awal'], $filters['tgl_akhir']]);
        } elseif (!empty($filters['tgl_awal'])) {
            $query->whereDate('reg.tanggal_registrasi', $filters['tgl_awal']);
        }

        $rawQuery = $query->orderBy('reg.tanggal_registrasi', 'DESC')->get();

        return $rawQuery->groupBy('no_registrasi')->map(function ($rows) {
            $first = $rows->first();
            return (object)[
                'registrasi_id'        => $first->registrasi_id,
                'no_registrasi'        => $first->no_registrasi,
                'd_reg_order_lab_date' => $first->d_reg_order_lab_date,
                'master_patient_name'  => $first->master_patient_name,
                'master_patient_rm'    => $first->master_patient_rm,
                'd_reg_order_lab_code' => $first->d_reg_order_lab_code,
                'total_pemeriksaan'    => $rows->count(),
                'items'                => $rows
            ];
        })->values();
    }

    private function parseTanggalInput(?string $raw): ?string
    {
        if (!$raw) {
            return null;
        }

        $raw = trim($raw);
        foreach (['d/m/y', 'd/m/Y', 'Y-m-d'] as $fmt) {
            try {
                $dt = Carbon::createFromFormat($fmt, $raw);
                if ($dt !== false) {
                    return $dt->toDateString();
                }
            } catch (\Throwable $e) {
                // lanjut ke format berikutnya
            }
        }

        try {
            return Carbon::parse($raw)->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
    }
    public function dokumentasi_hasil_laboratorium_detail(Request $request)
    {
        $registrasiId = $request->code; // Ini adalah registrasi_id

        // Ambil data registrasi, pasien, dan detail transaksi lab
        $data = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->join('medical_transaksi as t', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_transaksi_detail as td', 'td.transaksi_id', '=', 't.id')
            ->where('reg.id', $registrasiId)
            ->select(
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                'p.nama as master_patient_name',
                'p.pid as master_patient_code',
                'td.status_pemeriksaan'
            )
            ->first();

        return view('application.laboratorium.dokumentasi-hasil.form-dokumentasi-hasil', [
            'data' => $data,
            'code' => $data->no_registrasi ?? $registrasiId
        ]);
    }
    public function dokumentasi_hasil_laboratorium_old($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('d_reg_order_lab')
                ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
                ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
                ->where('d_reg_order_lab_status', '>', 2)
                ->get();
            return view('application.laboratorium.dokumentasi-hasil-lab', ['data' => $data, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function dokumentasi_hasil_laboratorium_detail_old(Request $request)
    {
        $data = DB::table('d_reg_order_lab')->where('d_reg_order_lab_code', $request->code)->first();
        return view('application.laboratorium.dokumentasi-hasil.form-dokumentasi-hasil', ['data' => $data, 'code' => $request->code]);
    }
    public function dokumentasi_hasil_laboratorium_detail_kirim_hasil(Request $request)
    {
        $user = DB::table('d_reg_order_lab')
            ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_lab.d_reg_order_code')
            ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order_lab.d_reg_order_lab_code', $request->code)->first();
        $nomorhp = $user->master_patient_no_hp;
        //Terlebih dahulu kita trim dl
        $nomorhp = trim($nomorhp);
        //bersihkan dari karakter yang tidak perlu
        $nomorhp = strip_tags($nomorhp);
        // Berishkan dari spasi
        $nomorhp = str_replace(" ", "", $nomorhp);
        // Berishkan dari -
        $nomorhp = str_replace("-", "", $nomorhp);
        // bersihkan dari bentuk seperti  (022) 66677788
        $nomorhp = str_replace("(", "", $nomorhp);
        // bersihkan dari format yang ada titik seperti 0811.222.333.4
        $nomorhp = str_replace(".", "", $nomorhp);

        if (!preg_match('/[^+0-9]/', trim($nomorhp))) {
            // cek apakah no hp karakter 1-3 adalah +62
            if (substr(trim($nomorhp), 0, 3) == '+62') {
                $nomorhp = trim($nomorhp);
            }
            // cek apakah no hp karakter 1 adalah 0
            elseif (substr($nomorhp, 0, 1) == '0') {
                $nomorhp = '+62' . substr($nomorhp, 1);
            }
        }
        // $tempPdfPath = storage_path('app/public/hasil/rpt.pdf');
        $name = storage_path('app/public/hasil/lab/' . $request->code . '.pdf');

        $img = file_get_contents($name);
        // a route is created, (it must already be created in its repository(pdf)).
        // $rute    = "pdf/" . $name;
        $pass = date('dmY', strtotime($user->master_patient_tgl_lahir));
        // decode base64
        $pdf_b64 = base64_encode($img);
        $cek = DB::table('v_log_whatsapp')->where('d_reg_order_list_code', $request->code)->first();
        // you record the file in existing folder
        if ($cek) {
            DB::table('v_log_whatsapp')->where('d_reg_order_list_code', $request->code)->update([
                'v_log_whatsapp_number' => $nomorhp,
                'v_log_whatsapp_name' => $user->master_patient_name,
                'v_log_whatsapp_filename' => $request->code . date('his'),
                'v_log_whatsapp_text' => "Halo, " . $user->master_patient_name . "\nHasil Lab Dengan Password Tanggal Lahir : Ex. 01011991",
                'v_log_whatsapp_file' => $pdf_b64,
                'v_log_whatsapp_picture' => '0',
                'v_log_whatsapp_status' => 0,
                'v_log_whatsapp_date' => now(),
                'v_log_whatsapp_pass' => $pass,
            ]);
        } else {
            DB::table('v_log_whatsapp')->insert([
                'v_log_whatsapp_code' => str::uuid() . mt_rand(1000, 9999),
                'd_reg_order_list_code' => $request->code,
                'v_log_whatsapp_number' => $nomorhp,
                'v_log_whatsapp_name' => $user->master_patient_name,
                'v_log_whatsapp_filename' => $request->code . date('his'),
                'v_log_whatsapp_text' => "Halo, " . $user->master_patient_name . "\nHasil Lab Dengan Password Tanggal Lahir : Ex. 01011991",
                'v_log_whatsapp_file' => $pdf_b64,
                'v_log_whatsapp_picture' => '0',
                'v_log_whatsapp_status' => 0,
                'v_log_whatsapp_date' => now(),
                'v_log_whatsapp_pass' => $pass,
                'created_at' => now(),
            ]);
        }
        DB::table('d_reg_order_lab')->where('d_reg_order_lab_code', $request->code)->update([
            'd_reg_order_lab_status' => 4,
            'updated_at' => now(),
        ]);
        return $pdf_b64;
    }
    public function dokumentasi_hasil_laboratorium_detail_batal_kirim_hasil(Request $request)
    {
        return 123;
    }
    // PENGIRIMAN HASIL
    public function pengiriman_hasil_laboratorium($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('d_reg_order_lab')->join('v_log_whatsapp', 'v_log_whatsapp.d_reg_order_list_code', '=', 'd_reg_order_lab.d_reg_order_lab_code')->get();
            return view('application.laboratorium.pengiriman-hasil-lab', ['akses' => $akses, 'data' => $data, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function pengiriman_hasil_laboratorium_add(Request $request)
    {
        return view('application.laboratorium.pengiriman-hasil.form-add-whatsapp');
    }
    public function pengiriman_hasil_laboratorium_save(Request $request)
    {
        $image = base64_encode(file_get_contents(public_path('img/logo.png')));
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('application.laboratorium.pengiriman-hasil.format-pdf', compact('image'))->setPaper('A5', 'potrait')->setOptions(['defaultFont' => 'Helvetica']);
        $pdf->output();
        $file = base64_encode($pdf->stream());
        $base64Pdf = 'data:application/pdf;base64,' . $file; // Your Base64 encoded PDF string
        list($type, $data) = explode(';', $base64Pdf);
        list(, $data) = explode(',', $data);
        $pdfBinaryData = base64_decode($data);
        $tempPdfPath = storage_path('app/temp_pdf_' . str::uuid() . '.pdf');
        file_put_contents($tempPdfPath, $pdfBinaryData);


        // $pdf = new Pdf($tempPdfPath);
        // $outputImagePath = storage_path('app/converted_image_' . str::uuid() . '.jpg');
        // $pdf->saveImage($outputImagePath);
        try {
            $pdf = new Pdf($tempPdfPath);
            $outputImagePath = storage_path('app/converted_image_' . str::uuid() . '.jpg');
            $pdf->saveImage($outputImagePath);
            $qrcode = base64_encode(file_get_contents($outputImagePath));
            DB::table('v_log_whatsapp')->insert([
                'v_log_whatsapp_code' => str::uuid() . mt_rand(1000, 9999),
                'd_reg_order_list_code' => '123132213',
                'v_log_whatsapp_number' => '+6281933770710',
                'v_log_whatsapp_name' => 'Agus Raharjo',
                'v_log_whatsapp_text' => 'Halo',
                'v_log_whatsapp_file' => $file,
                'v_log_whatsapp_picture' => $qrcode,
                'v_log_whatsapp_status' => 0,
                'v_log_whatsapp_date' => now(),
                'created_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Handle any errors during conversion
            echo 'Error converting PDF: ' . $e->getMessage();
        } finally {
            // Clean up the temporary PDF file
            if (file_exists($tempPdfPath)) {
                unlink($tempPdfPath);
            }
            if (file_exists($outputImagePath)) {
                unlink($outputImagePath);
            }
        }
        // $pdf = new Pdf($tempPdfPath);
        // $pdf->saveImage(storage_path('app/public/test.jpg'));

        // Now $outputImagePath contains the path to your converted JPG image
        // You can then serve this image or store its path in your database.



        // $qrcode = base64_encode(QrCode::format('png')
        //     ->size(500)
        //     // ->merge('/storage/app/public/logo.png')
        //     ->errorCorrection('H')
        //     ->eyeColor(2, 100, 100, 255, 0, 0, 0)
        //     ->style('round')
        //     ->margin(2)
        //     ->generate(str::uuid()));

        return redirect()->back()->withSuccess('Great! Berhasil Menambahkan Data Pengiriman Whatsapp');
    }
    public function pengiriman_hasil_laboratorium_template()
    {
        $image = base64_encode(file_get_contents(public_path('img/logo.png')));
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('application.laboratorium.verifikasi-hasil.report.report-hasil-lab', compact('image'))->setPaper('A4', 'potrait')->setOptions(['defaultFont' => 'Helvetica']);
        $pdf->output();
        return $pdf->stream();
    }
    // PENGIRIMAN HASIL
    public function pendaftaran_lab_registrasi($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('d_reg_order_lab')->join('v_log_whatsapp', 'v_log_whatsapp.d_reg_order_list_code', '=', 'd_reg_order_lab.d_reg_order_lab_code')->get();
            return view('app-medical.laboratorium.pendaftara-lab', ['akses' => $akses, 'data' => $data, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    // INTERFACE DATA RESULT
    public function interfave_lab_data_result($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            // Mengambil daftar alat untuk dropdown filter di frontend
            $alatList = DB::table('medical_master_alat')
                ->where('status', 'aktif')
                ->select('instrument_id', 'kode_alat', 'nama_alat')
                ->get();
            return view('app-medical.laboratorium.interface-lab-data-result', ['akses' => $akses, 'alatList' => $alatList, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function interfave_lab_data_result_get_data(Request $request)
    {
        // 1. Base Query dengan JOIN ke tabel medical_master_alat
        $query = DB::table('medical_interface_result as mir')
            ->leftJoin('medical_master_alat as mma', 'mir.instrument_id', '=', 'mma.instrument_id')
            ->select([
                'mir.id',
                'mir.nolab',
                'mir.tanggal',
                'mir.flag_qc',
                'mir.flag_query',
                'mir.instrument_id',
                'mma.kode_alat',
                'mma.nama_alat',
                'mma.lokasi_ruangan'
            ]);

        $totalData = DB::table('medical_interface_result')->count();

        // 2. Filter No. Lab
        if ($request->filled('nolab')) {
            $query->where('mir.nolab', 'like', '%' . trim($request->nolab) . '%');
        }

        // 3. Filter Tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('mir.tanggal', $request->tanggal);
        }

        // 4. Filter Berdasarkan Alat / Instrument ID
        if ($request->filled('instrument_id')) {
            $query->where('mir.instrument_id', $request->instrument_id);
        }

        // 5. Global Search DataTables
        $searchValue = $request->input('search.value');
        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('mir.nolab', 'like', "%{$searchValue}%")
                    ->orWhere('mma.kode_alat', 'like', "%{$searchValue}%")
                    ->orWhere('mma.nama_alat', 'like', "%{$searchValue}%");
            });
        }

        $totalFiltered = $query->count();

        // 6. Pagination & Ordering
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);

        $data = $query->orderBy('mir.tanggal', 'desc')
            ->offset($start)
            ->limit($length)
            ->get();

        // 7. Format Data Response
        $formattedData = $data->map(function ($row) {
            return [
                'id' => $row->id,
                'nolab' => $row->nolab,
                'nama_instrument' => $row->nama_alat
                    ? "<strong>{$row->nama_alat}</strong> <br><small class='text-muted'>[{$row->kode_alat}] - {$row->lokasi_ruangan}</small>"
                    : "<span class='text-muted'>ID: " . ($row->instrument_id ?? '-') . "</span>",
                'tanggal' => $row->tanggal ? date('d-m-Y H:i:s', strtotime($row->tanggal)) : '-',
                'flag_qc' => $row->flag_qc === 'Y'
                    ? '<span class="badge bg-warning text-dark">QC</span>'
                    : '<span class="badge bg-secondary">N</span>',
                'flag_query' => $row->flag_query === 'Y'
                    ? '<span class="badge bg-danger">Query</span>'
                    : '<span class="badge bg-secondary">N</span>',
                'action' => '
                    <select class="form-select form-select-sm action-select" data-id="' . $row->id . '">
                        <option value="" selected disabled>-- Pilih Aksi --</option>
                        <option value="toggle-detail">👁️ Detail Hasil</option>
                        <option value="raw-payload">📜 Raw Payload</option>
                    </select>
                '
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => intval($totalData),
            'recordsFiltered' => intval($totalFiltered),
            'data' => $formattedData
        ]);
    }
    public function interfave_lab_data_result_show_data_detail($id)
    {
        $result = DB::table('medical_interface_result as mir')
            ->leftJoin('medical_master_alat as mma', 'mir.instrument_id', '=', 'mma.instrument_id')
            ->where('mir.id', $id)
            ->select('mir.*', 'mma.nama_alat', 'mma.kode_alat')
            ->first();

        if (!$result) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        // Decode JSON results ke Array
        $parsedResults = json_decode($result->results, true) ?? [];

        return response()->json([
            'status' => 'success',
            'info' => [
                'nolab' => $result->nolab,
                'nama_alat' => $result->nama_alat ?? 'Unknown Instrument',
                'kode_alat' => $result->kode_alat ?? '-',
                'tanggal' => $result->tanggal ? date('d-m-Y H:i:s', strtotime($result->tanggal)) : '-',
                'flag_qc' => $result->flag_qc,
                'flag_query' => $result->flag_query,
            ],
            'results' => $parsedResults
        ]);
    }
    public function interfave_lab_data_result_show_data_raw($id)
    {
        $result = DB::table('medical_interface_result')->where('id', $id)->first();

        if (!$result) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'nolab' => $result->nolab,
            'raw_payload' => $result->raw_payload ?? 'Tidak ada data raw payload.'
        ]);
    }
    // RUNNING INTERFACE DATA RESULT
    public function interfave_lab_ruunning_instrument($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $instruments = DB::table('medical_master_alat as a')
                ->leftJoin('medical_alat_pemeriksaan_parameter as map', function ($join) {
                    $join->on('a.instrument_id', '=', 'map.instrument_id')
                        ->where('map.status', '=', 'aktif');
                })
                ->select(
                    'a.instrument_id',
                    'a.kode_alat',
                    'a.nama_alat',
                    'a.tipe_koneksi',
                    'a.ip_address',
                    'a.port',
                    'a.lokasi_ruangan',
                    'a.status',
                    'a.keterangan',
                    DB::raw('COUNT(map.id) as total_parameter_aktif')
                )
                ->groupBy(
                    'a.instrument_id',
                    'a.kode_alat',
                    'a.nama_alat',
                    'a.tipe_koneksi',
                    'a.ip_address',
                    'a.port',
                    'a.lokasi_ruangan',
                    'a.status',
                    'a.keterangan'
                )
                ->orderBy('a.nama_alat')
                ->get();

            // Daftar kode no_pemeriksaan lab aktif dari medical_transaksi_detail -> medical_transaksi -> medical_registrasi
            $activeLabOrders = DB::table('medical_transaksi_detail as td')
                ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
                ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
                ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
                ->leftJoin('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
                ->whereNull('td.deleted_at')
                ->whereNull('t.deleted_at')
                ->whereNull('reg.deleted_at')
                ->whereNotNull('td.no_pemeriksaan')
                ->where('td.no_pemeriksaan', '!=', '')
                ->where(function ($q) {
                    $q->where('td.no_pemeriksaan', 'LIKE', 'LAB%')
                        ->orWhere('td.sumber_tagihan', 'LIKE', '%LAB%');
                })
                ->whereIn('td.status_pemeriksaan', ['MENUNGGU', 'PROSES'])
                ->select(
                    'td.id as transaksi_detail_id',
                    'td.no_pemeriksaan as kode_lab',
                    'td.status_pemeriksaan',
                    'td.is_cito',
                    'td.master_pemeriksaan_id',
                    'mp.nama_layanan',
                    'reg.id as registrasi_id',
                    'reg.no_registrasi',
                    'reg.jenis_layanan',
                    'p.nama as nama_pasien',
                    'p.pid as no_rm'
                )
                ->orderByDesc('td.is_cito')
                ->orderBy('td.id')
                ->get();

            $activeIds = session('running_instrument_ids');
            if ($activeIds === null) {
                $activeIds = $instruments
                    ->where('status', 'aktif')
                    ->take(2)
                    ->pluck('instrument_id')
                    ->map(fn($v) => (int) $v)
                    ->all();
                session(['running_instrument_ids' => $activeIds]);
            }

            return view('app-medical.laboratorium.running-interface', [
                'akses'           => $akses,
                'code'            => $id,
                'instruments'     => $instruments,
                'activeLabOrders' => $activeLabOrders,
                'activeIds'       => array_map('intval', (array) $activeIds),
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function running_interface_toggle_alat(Request $request)
    {
        $request->validate([
            'instrument_id' => 'required|integer|exists:medical_master_alat,instrument_id',
            'is_on'         => 'required|boolean',
        ]);

        $instrumentId = (int) $request->instrument_id;
        $isOn = (bool) $request->is_on;

        $activeIds = array_map('intval', (array) session('running_instrument_ids', []));

        if ($isOn) {
            if (!in_array($instrumentId, $activeIds, true)) {
                $activeIds[] = $instrumentId;
            }
        } else {
            $activeIds = array_values(array_filter($activeIds, fn($id) => $id !== $instrumentId));
        }

        session(['running_instrument_ids' => $activeIds]);

        return response()->json([
            'status'     => 'success',
            'is_on'      => $isOn,
            'active_ids' => $activeIds,
            'message'    => $isOn ? 'Instrumen diaktifkan (ON).' : 'Instrumen dimatikan (OFF).',
        ]);
    }
    public function running_interface_poll(Request $request)
    {
        $request->validate([
            'instrument_ids'   => 'nullable|array',
            'instrument_ids.*' => 'integer',
            'kode_lab'         => 'nullable|string|max:100',
            'last_id'          => 'nullable|integer|min:0',
        ]);

        $instrumentIds = array_values(array_unique(array_map('intval', (array) $request->input('instrument_ids', []))));
        $selectedKodeLab = trim((string) $request->input('kode_lab', ''));
        $lastId = (int) $request->input('last_id', 0);

        if (empty($instrumentIds)) {
            return response()->json([
                'status'  => 'success',
                'items'   => [],
                'last_id' => $lastId,
            ]);
        }

        // 1. Ambil daftar order lab dari medical_transaksi_detail -> medical_transaksi -> medical_registrasi
        $labOrderQuery = DB::table('medical_transaksi_detail as td')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->leftJoin('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
            ->whereNull('td.deleted_at')
            ->whereNull('t.deleted_at')
            ->whereNull('reg.deleted_at')
            ->where('reg.status_kunjungan', '!=', 'BATAL')
            ->whereNotNull('td.no_pemeriksaan')
            ->where('td.no_pemeriksaan', '!=', '');

        if ($selectedKodeLab !== '') {
            $labOrderQuery->where('td.no_pemeriksaan', $selectedKodeLab);
        }

        $labOrders = $labOrderQuery->select(
            'td.id as detail_id',
            'td.no_pemeriksaan as kode_lab',
            'td.status_pemeriksaan',
            'td.master_pemeriksaan_id',
            'td.nama_item',
            'mp.nama_layanan',
            'reg.no_registrasi',
            'p.nama as nama_pasien',
            'p.pid as no_rm'
        )->get();

        $kodeLabList = $labOrders->pluck('kode_lab')->filter()->unique()->values()->all();
        $orderMapByKodeLab = $labOrders->groupBy('kode_lab');

        if (empty($kodeLabList)) {
            return response()->json([
                'status'  => 'success',
                'items'   => [],
                'last_id' => $lastId,
            ]);
        }

        // 2. Ambil data instrumen & mapping parameter aktif untuk alat yang ON
        $alats = DB::table('medical_master_alat')
            ->whereIn('instrument_id', $instrumentIds)
            ->get()
            ->keyBy('instrument_id');

        $mappings = DB::table('medical_alat_pemeriksaan_parameter as map')
            ->join('medical_master_alat as a', 'map.instrument_id', '=', 'a.instrument_id')
            ->join('medical_master_pemeriksaan as mp', 'map.master_pemeriksaan_id', '=', 'mp.id')
            ->join('medical_master_parameter as param', 'map.master_parameter_id', '=', 'param.id')
            ->whereIn('map.instrument_id', $instrumentIds)
            ->where('map.status', 'aktif')
            ->where('map.is_auto_sync', 1)
            ->select(
                'map.instrument_id',
                'map.master_pemeriksaan_id',
                'map.master_parameter_id',
                'a.kode_alat',
                'a.nama_alat',
                'map.kode_parameter_alat',
                'map.faktor_kali',
                'mp.nama_layanan',
                'param.nama_parameter',
                'param.label as label_parameter',
                'param.satuan',
                'param.nilai_normal'
            )
            ->get();

        // 3. Ambil data hasil terbaru dari medical_interface_result
        $interfaceRows = DB::table('medical_interface_result')
            ->where('id', '>', $lastId)
            ->whereIn('instrument_id', $instrumentIds)
            ->whereIn('nolab', $kodeLabList)
            ->orderBy('id')
            ->limit(50)
            ->get();

        $items = [];
        $maxId = $lastId;
        $now = now();

        foreach ($interfaceRows as $row) {
            $rowId = (int) ($row->id ?? 0);
            if ($rowId > $maxId) {
                $maxId = $rowId;
            }

            $kodeLab = (string) ($row->nolab ?? '');
            $rowInstrumentId = (int) ($row->instrument_id ?? 0);
            $alatInfo = isset($alats[$rowInstrumentId]) ? $alats[$rowInstrumentId] : null;

            $orderGroup = $orderMapByKodeLab->get($kodeLab);
            if (!$orderGroup || $orderGroup->isEmpty()) {
                continue;
            }

            $waktuStr = !empty($row->tanggal)
                ? date('H:i:s', strtotime((string) $row->tanggal))
                : (!empty($row->created_at) ? date('H:i:s', strtotime((string) $row->created_at)) : date('H:i:s'));

            $decodedResults = is_array($row->results)
                ? $row->results
                : (is_string($row->results) ? json_decode($row->results, true) : []);

            if (!is_array($decodedResults)) {
                $decodedResults = [];
            }

            $entries = [];
            if (array_is_list($decodedResults)) {
                foreach ($decodedResults as $entry) {
                    if (!is_array($entry)) {
                        continue;
                    }
                    $pxCode = trim((string) ($entry['PX'] ?? ($entry['px'] ?? ($entry['kode_parameter'] ?? ($entry['parameter'] ?? ($entry['code'] ?? ''))))));
                    if ($pxCode === '') {
                        continue;
                    }
                    $entries[] = [
                        'kode_param' => $pxCode,
                        'nilai'      => $entry['Result'] ?? ($entry['result'] ?? ($entry['value'] ?? ($entry['nilai'] ?? ''))),
                        'flag'       => (string) ($entry['Flag'] ?? ($entry['flag'] ?? '')),
                    ];
                }
            } else {
                foreach ($decodedResults as $pxKey => $pxVal) {
                    $pxCode = trim((string) $pxKey);
                    if ($pxCode === '') {
                        continue;
                    }
                    if (is_array($pxVal)) {
                        $entries[] = [
                            'kode_param' => $pxCode,
                            'nilai'      => $pxVal['Result'] ?? ($pxVal['result'] ?? ($pxVal['value'] ?? ($pxVal['nilai'] ?? ''))),
                            'flag'       => (string) ($pxVal['Flag'] ?? ($pxVal['flag'] ?? '')),
                        ];
                    } else {
                        $entries[] = [
                            'kode_param' => $pxCode,
                            'nilai'      => $pxVal,
                            'flag'       => '',
                        ];
                    }
                }
            }

            foreach ($entries as $entry) {
                $kodeParamAlat = $entry['kode_param'];

                // Cari mapping parameter pada alat yang sedang aktif
                $candidateMaps = $mappings->filter(function ($m) use ($rowInstrumentId, $kodeParamAlat) {
                    return (int) $m->instrument_id === $rowInstrumentId
                        && (string) $m->kode_parameter_alat === $kodeParamAlat;
                });

                if ($candidateMaps->isEmpty()) {
                    continue;
                }

                // Cocokkan dengan detail transaksi lab pada kode_lab tersebut
                foreach ($candidateMaps as $matchedMap) {
                    $targetOrder = $orderGroup->first(function ($ord) use ($matchedMap) {
                        return (int) ($ord->master_pemeriksaan_id ?? 0) === (int) $matchedMap->master_pemeriksaan_id;
                    }) ?? $orderGroup->first();

                    if (!$targetOrder || empty($targetOrder->detail_id)) {
                        continue;
                    }

                    $detailId = (int) $targetOrder->detail_id;
                    $parameterId = (int) $matchedMap->master_parameter_id;

                    $rawVal = $entry['nilai'];
                    $formattedVal = $rawVal;
                    $faktorKali = (float) ($matchedMap->faktor_kali ?? 1);

                    if (is_numeric($rawVal) && abs($faktorKali - 1.0) > 0.00001) {
                        $formattedVal = (string) ((float) $rawVal * $faktorKali);
                    }

                    $nilaiSimpan = (string) $formattedVal;
                    $flagRaw = strtoupper(trim((string) $entry['flag']));
                    $flagSimpan = ($flagRaw === '' || $flagRaw === '*' || $flagRaw === 'N') ? null : $flagRaw;

                    // Simpan / update otomatis ke medical_transaksi_hasil
                    $existingHasil = DB::table('medical_transaksi_hasil')
                        ->where('detail_id', $detailId)
                        ->where('parameter_id', $parameterId)
                        ->first();

                    if ($existingHasil) {
                        DB::table('medical_transaksi_hasil')
                            ->where('id', $existingHasil->id)
                            ->update([
                                'hasil'      => $nilaiSimpan,
                                'flag'       => $flagSimpan,
                                'updated_at' => $now,
                            ]);
                    } else {
                        DB::table('medical_transaksi_hasil')->insert([
                            'detail_id'    => $detailId,
                            'parameter_id' => $parameterId,
                            'hasil'        => $nilaiSimpan,
                            'flag'         => $flagSimpan,
                            'catatan'      => null,
                            'created_at'   => $now,
                            'updated_at'   => $now,
                        ]);
                    }

                    // Perbarui status pemeriksaan pada medical_transaksi_detail menjadi PROSES jika masih MENUNGGU
                    if (($targetOrder->status_pemeriksaan ?? '') === 'MENUNGGU') {
                        DB::table('medical_transaksi_detail')
                            ->where('id', $detailId)
                            ->update([
                                'status_pemeriksaan' => 'PROSES',
                                'updated_at'         => $now,
                            ]);
                        $targetOrder->status_pemeriksaan = 'PROSES';
                    }

                    $items[] = [
                        'id'              => $rowId,
                        'detail_id'       => $detailId,
                        'parameter_id'    => $parameterId,
                        'waktu'           => $waktuStr,
                        'instrument_id'   => $rowInstrumentId,
                        'kode_alat'       => (string) ($alatInfo->kode_alat ?? ($matchedMap->kode_alat ?? '-')),
                        'nama_alat'       => (string) ($alatInfo->nama_alat ?? ($matchedMap->nama_alat ?? 'Instrumen Lab')),
                        'kode_lab'        => $kodeLab,
                        'no_registrasi'   => (string) ($targetOrder->no_registrasi ?? '-'),
                        'nama_pasien'     => (string) ($targetOrder->nama_pasien ?? '-'),
                        'no_rm'           => (string) ($targetOrder->no_rm ?? '-'),
                        'pemeriksaan'     => (string) (($matchedMap->nama_layanan ?? '') ?: ($targetOrder->nama_layanan ?? ($targetOrder->nama_item ?? '-'))),
                        'kode_parameter'  => $kodeParamAlat,
                        'label_parameter' => (string) (($matchedMap->label_parameter ?? '') ?: ($matchedMap->nama_parameter ?? $kodeParamAlat)),
                        'nilai'           => $nilaiSimpan,
                        'satuan'          => (string) ($matchedMap->satuan ?? ''),
                        'flag'            => $flagSimpan ?? 'N',
                        'rujukan'         => (string) ($matchedMap->nilai_normal ?? '-'),
                    ];
                }
            }
        }

        return response()->json([
            'status'  => 'success',
            'items'   => $items,
            'last_id' => $maxId,
        ]);
    }
    // INTERFACE DATA RESULT
    public function master_lab_parameter_pemeriksaan($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $pemeriksaanList = DB::table('medical_master_pemeriksaan')
                ->join('medical_tipe_layanan', 'medical_tipe_layanan.id', '=', 'medical_master_pemeriksaan.tipe_layanan_id')
                ->where('medical_master_pemeriksaan.is_paket', 0)
                ->select(
                    'medical_master_pemeriksaan.id',
                    'medical_master_pemeriksaan.kode_layanan',
                    'medical_master_pemeriksaan.nama_layanan',
                    'medical_tipe_layanan.nama_tipe'
                )
                ->orderBy('medical_master_pemeriksaan.nama_layanan', 'asc')
                ->get();

            return view('app-medical.laboratorium.master-parameter-pemeriksaan', [
                'akses' => $akses,
                'code' => $id,
                'pemeriksaanList' => $pemeriksaanList,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function get_parameters_by_pemeriksaan(Request $request)
    {
        $masterId = $request->query('master_pemeriksaan_id');

        $parameters = DB::table('medical_master_parameter')
            ->where('master_pemeriksaan_id', $masterId)
            ->orderBy('urutan', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $groupParameters = $parameters->where('is_group', 1)->values();

        return response()->json([
            'parameters' => $parameters,
            'groupParameters' => $groupParameters,
        ]);
    }
    public function save_parameter(Request $request)
    {
        $validated = $request->validate([
            'parameter_id' => 'nullable|integer|exists:medical_master_parameter,id',
            'master_pemeriksaan_id' => 'required|integer|exists:medical_master_pemeriksaan,id',
            'nama_parameter' => 'required|string|max:150',
            'label' => 'nullable|string|max:150',
            'parent_id' => 'nullable|integer|exists:medical_master_parameter,id',
            'nilai_normal' => 'nullable|string|max:150',
            'satuan' => 'nullable|string|max:50',
            'metode' => 'nullable|string|max:100',
            'urutan' => 'nullable|integer',
        ]);

        $isGroup = $request->boolean('is_group') ? 1 : 0;
        $label = !empty(trim($validated['label'] ?? ''))
            ? trim($validated['label'])
            : trim($validated['nama_parameter']);

        $data = [
            'master_pemeriksaan_id' => $validated['master_pemeriksaan_id'],
            'parent_id' => $validated['parent_id'] ?? null,
            'nama_parameter' => trim($validated['nama_parameter']),
            'label' => $label,
            'is_group' => $isGroup,
            'nilai_normal' => $validated['nilai_normal'] ?? null,
            'satuan' => $validated['satuan'] ?? null,
            'metode' => $validated['metode'] ?? null,
            'urutan' => $validated['urutan'] ?? 0,
            'updated_at' => now(),
        ];

        if (!empty($validated['parameter_id'])) {
            DB::table('medical_master_parameter')
                ->where('id', $validated['parameter_id'])
                ->update($data);
            $message = 'Parameter pemeriksaan berhasil diperbarui.';
        } else {
            $data['created_at'] = now();
            DB::table('medical_master_parameter')->insert($data);
            $message = 'Parameter pemeriksaan berhasil ditambahkan.';
        }

        return response()->json([
            'status' => 'success',
            'message' => $message,
        ]);
    }
    public function delete_parameter(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:medical_master_parameter,id',
        ]);

        DB::table('medical_master_parameter')->where('id', $request->id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Parameter berhasil dihapus.',
        ]);
    }
    // MASTER QUALITY CONTROL
    public function master_lab_quality_control($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            // 1. Bahan kontrol: batasi atau ambil yang aktif/terbaru saja (misal 25 data)
            $materials = DB::table('medical_lab_qc_materials as m')
                ->leftJoin('medical_master_alat as a', 'm.instrument_id', '=', 'a.instrument_id')
                ->select(
                    'm.*',
                    'a.kode_alat',
                    'a.lokasi_ruangan',
                    DB::raw("COALESCE(a.nama_alat, m.nama_alat) as nama_alat_tampil")
                )
                ->orderBy('m.id', 'desc')
                ->limit(25)
                ->get();

            // 2. Parameter QC: ambil batch awal saja, sisanya dimuat via /lab-qc/ajax/parameters
            $parameters = DB::table('medical_lab_qc_parameters as p')
                ->leftJoin('medical_lab_qc_materials as m', 'p.qc_material_id', '=', 'm.id')
                ->leftJoin('medical_master_pemeriksaan as mp', 'p.master_pemeriksaan_id', '=', 'mp.id')
                ->select(
                    'p.*',
                    'm.nama_material',
                    'm.lot_number',
                    'm.kode_material',
                    'mp.kode_layanan',
                    'mp.nama_layanan'
                )
                ->orderBy('p.urutan', 'asc')
                ->orderBy('p.id', 'desc')
                ->limit(30)
                ->get();

            // 3. Log QC harian: cukup ambil 50 log terbaru saat initial load, sisanya via /lab-qc/ajax/logs
            $logs = DB::table('medical_lab_qc_logs as l')
                ->leftJoin('medical_lab_qc_materials as m', 'l.qc_material_id', '=', 'm.id')
                ->leftJoin('medical_lab_qc_parameters as p', 'l.qc_parameter_id', '=', 'p.id')
                ->select(
                    'l.*',
                    'm.nama_material',
                    'm.lot_number',
                    'p.nama_parameter',
                    'p.label',
                    'p.satuan',
                    'p.target_mean',
                    'p.target_sd'
                )
                ->orderBy('l.tanggal_qc', 'desc')
                ->orderBy('l.jam_qc', 'desc')
                ->orderBy('l.id', 'desc')
                ->limit(50)
                ->get();

            // Hitung ringkasan status langsung di SQL (tanpa tarik semua baris log ke PHP)
            $qcSummary = DB::table('medical_lab_qc_logs')
                ->selectRaw("
                COUNT(*) as total_log,
                SUM(CASE WHEN status_qc = 'IN_CONTROL' THEN 1 ELSE 0 END) as in_control,
                SUM(CASE WHEN status_qc = 'WARNING_2SD' THEN 1 ELSE 0 END) as warning_2sd,
                SUM(CASE WHEN status_qc = 'OUT_OF_CONTROL' THEN 1 ELSE 0 END) as out_of_control
            ")
                ->first();

            $totalParametersCount = DB::table('medical_lab_qc_parameters')->count();
            $totalMaterialsCount  = DB::table('medical_lab_qc_materials')->count();

            $alatList = DB::table('medical_master_alat')
                ->where('status', 'aktif')
                ->orderBy('nama_alat', 'asc')
                ->get();

            $pemeriksaanLabList = DB::table('medical_master_pemeriksaan as mp')
                ->join('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
                ->where('mp.is_paket', 0)
                ->where('mp.is_active', 1)
                ->where(function ($q) {
                    $q->where('tl.prefix', 'LAB')
                        ->orWhere('tl.nama_tipe', 'like', '%Laboratorium%');
                })
                ->select('mp.id', 'mp.kode_layanan', 'mp.nama_layanan', 'tl.nama_tipe')
                ->orderBy('mp.nama_layanan', 'asc')
                ->get();

            // Master parameter: batasi atau muat sesuai kebutuhan agar tidak berat
            $masterParameterList = DB::table('medical_master_parameter as mparam')
                ->leftJoin('medical_master_pemeriksaan as mp', 'mparam.master_pemeriksaan_id', '=', 'mp.id')
                ->where('mparam.is_group', 0)
                ->select(
                    'mparam.id',
                    'mparam.master_pemeriksaan_id',
                    'mparam.nama_parameter',
                    'mparam.label',
                    'mparam.satuan',
                    'mparam.metode',
                    'mparam.urutan',
                    'mp.nama_layanan'
                )
                ->orderBy('mparam.urutan', 'asc')
                ->orderBy('mparam.id', 'asc')
                ->limit(200)
                ->get();

            return view('app-medical.laboratorium.master-qc-lab', [
                'akses'                => $akses,
                'code'                 => $id,
                'materials'            => $materials,
                'parameters'           => $parameters,
                'logs'                 => $logs,
                'qcSummary'            => $qcSummary,
                'totalParametersCount' => $totalParametersCount,
                'totalMaterialsCount'  => $totalMaterialsCount,
                'alatList'             => $alatList,
                'pemeriksaanLabList'   => $pemeriksaanLabList,
                'masterParameterList'  => $masterParameterList,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function storeMaterial(Request $request)
    {
        $validated = $request->validate([
            'material_id'     => 'nullable|integer|exists:medical_lab_qc_materials,id',
            'kode_material'   => 'required|string|max:50',
            'nama_material'   => 'required|string|max:150',
            'lot_number'      => 'required|string|max:100',
            'instrument_id'   => 'nullable|integer|exists:medical_master_alat,instrument_id',
            'nama_alat'       => 'nullable|string|max:150',
            'tanggal_expired' => 'nullable|date',
            'status'          => 'required|in:AKTIF,NONAKTIF,EXPIRED',
        ]);

        $existsKode = DB::table('medical_lab_qc_materials')
            ->where('kode_material', $validated['kode_material'])
            ->when(!empty($validated['material_id']), function ($q) use ($validated) {
                $q->where('id', '!=', $validated['material_id']);
            })
            ->exists();

        if ($existsKode) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode bahan QC sudah digunakan.',
            ], 422);
        }

        $namaAlat = $validated['nama_alat'];
        if (!empty($validated['instrument_id'])) {
            $alat = DB::table('medical_master_alat')
                ->where('instrument_id', $validated['instrument_id'])
                ->first();
            if ($alat) {
                $namaAlat = $alat->nama_alat;
            }
        }

        $payload = [
            'kode_material'   => $validated['kode_material'],
            'nama_material'   => $validated['nama_material'],
            'lot_number'      => $validated['lot_number'],
            'instrument_id'   => $validated['instrument_id'] ?? null,
            'nama_alat'       => $namaAlat,
            'tanggal_expired' => $validated['tanggal_expired'],
            'status'          => $validated['status'],
            'updated_at'      => now(),
        ];

        if (!empty($validated['material_id'])) {
            DB::table('medical_lab_qc_materials')
                ->where('id', $validated['material_id'])
                ->update($payload);
            $message = 'Bahan kontrol QC berhasil diperbarui.';
        } else {
            $payload['created_at'] = now();
            DB::table('medical_lab_qc_materials')->insert($payload);
            $message = 'Bahan kontrol QC berhasil ditambahkan.';
        }

        return response()->json([
            'status'  => 'success',
            'message' => $message,
        ]);
    }

    public function deleteMaterial(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:medical_lab_qc_materials,id',
        ]);

        DB::table('medical_lab_qc_materials')->where('id', $request->id)->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Bahan kontrol QC berhasil dihapus.',
        ]);
    }

    public function storeParameter(Request $request)
    {
        $validated = $request->validate([
            'parameter_id'          => 'nullable|integer|exists:medical_lab_qc_parameters,id',
            'qc_material_id'        => 'required|integer|exists:medical_lab_qc_materials,id',
            'master_pemeriksaan_id' => 'required|integer|exists:medical_master_pemeriksaan,id',
            'master_parameter_id'   => 'nullable|integer|exists:medical_master_parameter,id',
            'nama_parameter'        => 'nullable|string|max:150',
            'label'                 => 'nullable|string|max:150',
            'satuan'                => 'nullable|string|max:50',
            'metode'                => 'nullable|string|max:100',
            'target_mean'           => 'required|numeric',
            'target_sd'             => 'required|numeric|gt:0',
            'batas_bawah'           => 'nullable|numeric',
            'batas_atas'            => 'nullable|numeric',
            'urutan'                => 'nullable|integer',
        ]);

        $masterParam = null;
        if (!empty($validated['master_parameter_id'])) {
            $masterParam = DB::table('medical_master_parameter')
                ->where('id', $validated['master_parameter_id'])
                ->first();
        }

        $namaParameter = $masterParam->nama_parameter ?? ($validated['nama_parameter'] ?? null);
        if (empty($namaParameter)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Parameter pemeriksaan wajib dipilih atau diisi.',
            ], 422);
        }

        $label = $masterParam
            ? ($masterParam->label ?: $masterParam->nama_parameter)
            : (!empty($validated['label']) ? $validated['label'] : $namaParameter);

        $satuan = $masterParam->satuan ?? ($validated['satuan'] ?? null);
        $metode = $masterParam->metode ?? ($validated['metode'] ?? null);
        $urutan = $masterParam->urutan ?? ($validated['urutan'] ?? 0);

        $mean = (float) $validated['target_mean'];
        $sd   = (float) $validated['target_sd'];
        $low  = $validated['batas_bawah'] !== null && $validated['batas_bawah'] !== ''
            ? (float) $validated['batas_bawah']
            : round($mean - (3 * $sd), 4);
        $high = $validated['batas_atas'] !== null && $validated['batas_atas'] !== ''
            ? (float) $validated['batas_atas']
            : round($mean + (3 * $sd), 4);

        $payload = [
            'qc_material_id'        => $validated['qc_material_id'],
            'master_pemeriksaan_id' => $validated['master_pemeriksaan_id'],
            'master_parameter_id'   => $validated['master_parameter_id'] ?? null,
            'nama_parameter'        => $namaParameter,
            'label'                 => $label,
            'satuan'                => $satuan,
            'metode'                => $metode,
            'target_mean'           => $mean,
            'target_sd'             => $sd,
            'batas_bawah'           => $low,
            'batas_atas'            => $high,
            'urutan'                => $urutan,
            'updated_at'            => now(),
        ];

        if (!empty($validated['parameter_id'])) {
            DB::table('medical_lab_qc_parameters')
                ->where('id', $validated['parameter_id'])
                ->update($payload);
            $message = 'Parameter QC berhasil diperbarui.';
        } else {
            $payload['created_at'] = now();
            DB::table('medical_lab_qc_parameters')->insert($payload);
            $message = 'Parameter QC berhasil ditambahkan.';
        }

        return response()->json([
            'status'  => 'success',
            'message' => $message,
        ]);
    }

    public function deleteParameter(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:medical_lab_qc_parameters,id',
        ]);

        DB::table('medical_lab_qc_parameters')->where('id', $request->id)->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Parameter QC berhasil dihapus.',
        ]);
    }

    public function storeLog(Request $request)
    {
        $validated = $request->validate([
            'qc_material_id'   => 'required|integer|exists:medical_lab_qc_materials,id',
            'qc_parameter_id'  => 'required|integer|exists:medical_lab_qc_parameters,id',
            'tanggal_qc'       => 'required|date',
            'jam_qc'           => 'required',
            'nilai_hasil'      => 'required|numeric',
            'catatan_tindakan' => 'nullable|string',
        ]);

        $param = DB::table('medical_lab_qc_parameters')
            ->where('id', $validated['qc_parameter_id'])
            ->where('qc_material_id', $validated['qc_material_id'])
            ->first();

        if (!$param) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Parameter QC tidak sesuai dengan bahan kontrol yang dipilih.',
            ], 422);
        }

        // Cek log pada bahan kontrol, parameter, dan tanggal QC yang sama
        $existingLog = DB::table('medical_lab_qc_logs')
            ->where('qc_material_id', $validated['qc_material_id'])
            ->where('qc_parameter_id', $validated['qc_parameter_id'])
            ->where('tanggal_qc', $validated['tanggal_qc'])
            ->orderBy('id', 'desc')
            ->first();

        // Jika sudah DISETUJUI -> tidak perlu diisi lagi
        if ($existingLog && $existingLog->status_review === 'DISETUJUI') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Hasil QC untuk parameter dan bahan kontrol ini pada tanggal tersebut sudah DISETUJUI sehingga tidak perlu diisi lagi.',
            ], 422);
        }

        $nilai = (float) $validated['nilai_hasil'];
        $mean  = (float) $param->target_mean;
        $sd    = (float) $param->target_sd;

        $zScore = $sd > 0 ? round(($nilai - $mean) / $sd, 3) : 0;
        $absZ   = abs($zScore);

        $prevQuery = DB::table('medical_lab_qc_logs')
            ->where('qc_parameter_id', $param->id)
            ->where('qc_material_id', $validated['qc_material_id'])
            ->where('tanggal_qc', '<=', $validated['tanggal_qc']);

        // Jika sedang meng-update log MENUNGGU, exclude id tersebut agar tidak double hitung diri sendiri
        if ($existingLog && $existingLog->status_review === 'MENUNGGU') {
            $prevQuery->where('id', '!=', $existingLog->id);
        }

        $prevLogs = $prevQuery
            ->orderBy('tanggal_qc', 'desc')
            ->orderBy('id', 'desc')
            ->limit(9)
            ->pluck('z_score')
            ->map(fn($v) => (float) $v)
            ->toArray();

        $recentZ = array_merge([$zScore], $prevLogs);

        $statusQc = 'IN_CONTROL';
        $ruleTriggered = 'OK (Within ±2 SD)';

        // Aturan Westgard sederhana: 1_3s, 2_2s, R_4s, 10_x
        if ($absZ >= 3.0) {
            $statusQc = 'OUT_OF_CONTROL';
            $ruleTriggered = 'Westgard 1-3s';
        } elseif (count($recentZ) >= 2 && abs($recentZ[0]) >= 2.0 && abs($recentZ[1]) >= 2.0 && (($recentZ[0] > 0 && $recentZ[1] > 0) || ($recentZ[0] < 0 && $recentZ[1] < 0))) {
            $statusQc = 'OUT_OF_CONTROL';
            $ruleTriggered = 'Westgard 2-2s';
        } elseif (count($recentZ) >= 2 && (max($recentZ[0], $recentZ[1]) - min($recentZ[0], $recentZ[1])) >= 4.0) {
            $statusQc = 'OUT_OF_CONTROL';
            $ruleTriggered = 'Westgard R-4s';
        } elseif (count($recentZ) >= 10) {
            $ten = array_slice($recentZ, 0, 10);
            $allPos = count(array_filter($ten, fn($v) => $v > 0)) === 10;
            $allNeg = count(array_filter($ten, fn($v) => $v < 0)) === 10;
            if ($allPos || $allNeg) {
                $statusQc = 'OUT_OF_CONTROL';
                $ruleTriggered = 'Westgard 10-x';
            }
        } elseif ($absZ >= 2.0) {
            $statusQc = 'WARNING_2SD';
            $ruleTriggered = 'Warning 1-2s';
        }

        $petugas = Auth::user()->name ?? Auth::user()->nama ?? 'Analis Lab';

        // Jika sudah ada dan statusnya masih MENUNGGU -> langsung update data tersebut
        if ($existingLog && $existingLog->status_review === 'MENUNGGU') {
            DB::table('medical_lab_qc_logs')
                ->where('id', $existingLog->id)
                ->update([
                    'jam_qc'           => $validated['jam_qc'],
                    'nilai_hasil'      => $nilai,
                    'z_score'          => $zScore,
                    'status_qc'        => $statusQc,
                    'rule_triggered'   => $ruleTriggered,
                    'catatan_tindakan' => $validated['catatan_tindakan'],
                    'petugas_qc'       => $petugas,
                    'status_review'    => 'MENUNGGU',
                    'updated_at'       => now(),
                ]);

            return response()->json([
                'status'         => 'success',
                'action'         => 'updated',
                'message'        => 'Data hasil QC yang masih menunggu validasi berhasil diperbarui.',
                'z_score'        => $zScore,
                'status_qc'      => $statusQc,
                'rule_triggered' => $ruleTriggered,
            ]);
        }

        // Jika belum ada atau sebelumnya DITOLAK -> insert log baru
        DB::table('medical_lab_qc_logs')->insert([
            'qc_material_id'   => $validated['qc_material_id'],
            'qc_parameter_id'  => $validated['qc_parameter_id'],
            'tanggal_qc'       => $validated['tanggal_qc'],
            'jam_qc'           => $validated['jam_qc'],
            'nilai_hasil'      => $nilai,
            'z_score'          => $zScore,
            'status_qc'        => $statusQc,
            'rule_triggered'   => $ruleTriggered,
            'catatan_tindakan' => $validated['catatan_tindakan'],
            'petugas_qc'       => $petugas,
            'status_review'    => 'MENUNGGU',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return response()->json([
            'status'         => 'success',
            'action'         => 'inserted',
            'message'        => $existingLog && $existingLog->status_review === 'DITOLAK'
                ? 'Hasil QC baru berhasil disimpan menggantikan pengajuan yang ditolak.'
                : 'Hasil QC harian berhasil dicatat.',
            'z_score'        => $zScore,
            'status_qc'      => $statusQc,
            'rule_triggered' => $ruleTriggered,
        ]);
    }

    public function reviewLog(Request $request)
    {
        $validated = $request->validate([
            'id'            => 'required|integer|exists:medical_lab_qc_logs,id',
            'status_review' => 'required|in:DISETUJUI,DITOLAK',
        ]);

        $reviewer = Auth::user()->name ?? Auth::user()->nama ?? 'Supervisor Lab';

        DB::table('medical_lab_qc_logs')
            ->where('id', $validated['id'])
            ->update([
                'status_review' => $validated['status_review'],
                'verified_by'   => $reviewer,
                'verified_at'   => now(),
                'updated_at'    => now(),
            ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Status review log QC berhasil diperbarui.',
        ]);
    }
    // 1. Endpoint untuk menerima JSON hasil dari alat / bridge LIS
    public function receiveIncomingQc(Request $request)
    {
        $validated = $request->validate([
            'instrumentID' => 'nullable|integer',
            'instrument_id' => 'nullable|integer',
            'nolab'        => 'nullable|string|max:100',
            'tanggal'      => 'nullable|string',
            'result'       => 'required|array|min:1',
        ]);

        $instrumentId = $validated['instrumentID'] ?? $validated['instrument_id'] ?? null;
        $tanggalAlat  = !empty($validated['tanggal']) ? date('Y-m-d H:i:s', strtotime($validated['tanggal'])) : now();

        $id = DB::table('medical_lab_qc_incoming')->insertGetId([
            'instrument_id' => $instrumentId,
            'nolab'         => $validated['nolab'] ?? null,
            'tanggal_alat'  => $tanggalAlat,
            'payload_json'  => json_encode($request->all()),
            'status'        => 'PENDING',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return response()->json([
            'status'      => 'success',
            'message'     => 'Data hasil QC dari alat berhasil diterima.',
            'incoming_id' => $id,
        ]);
    }

    // 2. Dipanggil oleh modal saat polling menunggu data dari alat
    public function pollIncomingQc(Request $request)
    {
        $instrumentId = $request->query('instrument_id');

        $query = DB::table('medical_lab_qc_incoming as inc')
            ->leftJoin('medical_master_alat as a', 'inc.instrument_id', '=', 'a.instrument_id')
            ->where('inc.status', 'PENDING')
            ->select('inc.*', 'a.nama_alat', 'a.kode_alat');

        if (!empty($instrumentId)) {
            $query->where('inc.instrument_id', $instrumentId);
        }

        $incoming = $query->orderBy('inc.id', 'desc')->first();

        if (!$incoming) {
            return response()->json([
                'found' => false,
            ]);
        }

        $decoded = json_decode($incoming->payload_json, true);

        return response()->json([
            'found'        => true,
            'incoming_id'  => $incoming->id,
            'instrument_id' => $incoming->instrument_id,
            'nama_alat'    => $incoming->nama_alat ?? 'Analyzer',
            'nolab'        => $incoming->nolab,
            'tanggal_alat' => $incoming->tanggal_alat,
            'total_item'   => count($decoded['result'] ?? []),
        ]);
    }

    // 3. Proses data incoming -> cocokkan parameter QC -> hitung Z-Score/Westgard -> simpan ke logs
    public function processIncomingQc(Request $request)
    {
        $validated = $request->validate([
            'incoming_id'    => 'required|integer|exists:medical_lab_qc_incoming,id',
            'qc_material_id' => 'required|integer|exists:medical_lab_qc_materials,id',
            'catatan'        => 'nullable|string',
        ]);

        $incoming = DB::table('medical_lab_qc_incoming')
            ->where('id', $validated['incoming_id'])
            ->first();

        if (!$incoming) {
            return response()->json(['status' => 'error', 'message' => 'Data incoming tidak ditemukan.'], 404);
        }

        $decoded = json_decode($incoming->payload_json, true);
        $items   = $decoded['result'] ?? [];

        // Ambil parameter QC aktif untuk material terpilih
        $qcParams = DB::table('medical_lab_qc_parameters')
            ->where('qc_material_id', $validated['qc_material_id'])
            ->where('is_active', 1)
            ->get();

        // Map berdasarkan nama_parameter (misal "HGB" atau "Hemoglobin (HGB)" mengandung "HGB")
        $savedCount = 0;
        $matchedList = [];
        $petugas = Auth::user()->name ?? Auth::user()->nama ?? 'Analis Lab';

        foreach ($items as $row) {
            $pxCode = strtoupper(trim($row['px'] ?? ''));
            $rawVal = $row['result'] ?? null;

            // Lewati parameter non-numerik (seperti scattergram PNG atau flag interpretasi)
            if ($pxCode === '' || $rawVal === null || !is_numeric($rawVal)) {
                continue;
            }

            $matchedParam = $qcParams->first(function ($p) use ($pxCode) {
                $paramName = strtoupper($p->nama_parameter);
                return $paramName === $pxCode
                    || str_contains($paramName, "({$pxCode})")
                    || str_starts_with($paramName, $pxCode . ' ');
            });

            if (!$matchedParam) {
                continue;
            }

            $nilai = (float) $rawVal;
            $mean  = (float) $matchedParam->target_mean;
            $sd    = (float) $matchedParam->target_sd;
            $zScore = $sd > 0 ? round(($nilai - $mean) / $sd, 3) : 0;
            $absZ   = abs($zScore);

            $prevLogs = DB::table('medical_lab_qc_logs')
                ->where('qc_parameter_id', $matchedParam->id)
                ->orderBy('tanggal_qc', 'desc')
                ->orderBy('id', 'desc')
                ->limit(9)
                ->pluck('z_score')
                ->map(fn($v) => (float) $v)
                ->toArray();

            $recentZ = array_merge([$zScore], $prevLogs);

            $statusQc = 'IN_CONTROL';
            $ruleTriggered = 'OK (Within ±2 SD)';

            if ($absZ >= 3.0) {
                $statusQc = 'OUT_OF_CONTROL';
                $ruleTriggered = 'Westgard 1-3s';
            } elseif (count($recentZ) >= 2 && abs($recentZ[0]) >= 2.0 && abs($recentZ[1]) >= 2.0 && (($recentZ[0] > 0 && $recentZ[1] > 0) || ($recentZ[0] < 0 && $recentZ[1] < 0))) {
                $statusQc = 'OUT_OF_CONTROL';
                $ruleTriggered = 'Westgard 2-2s';
            } elseif (count($recentZ) >= 2 && (max($recentZ[0], $recentZ[1]) - min($recentZ[0], $recentZ[1])) >= 4.0) {
                $statusQc = 'OUT_OF_CONTROL';
                $ruleTriggered = 'Westgard R-4s';
            } elseif (count($recentZ) >= 10) {
                $ten = array_slice($recentZ, 0, 10);
                $allPos = count(array_filter($ten, fn($v) => $v > 0)) === 10;
                $allNeg = count(array_filter($ten, fn($v) => $v < 0)) === 10;
                if ($allPos || $allNeg) {
                    $statusQc = 'OUT_OF_CONTROL';
                    $ruleTriggered = 'Westgard 10-x';
                }
            } elseif ($absZ >= 2.0) {
                $statusQc = 'WARNING_2SD';
                $ruleTriggered = 'Warning 1-2s';
            }

            $dtString = !empty($row['date']) ? strtotime($row['date']) : strtotime($incoming->tanggal_alat ?? now());
            $tglQc = date('Y-m-d', $dtString);
            $jamQc = date('H:i:s', $dtString);

            DB::table('medical_lab_qc_logs')->insert([
                'qc_material_id'   => $validated['qc_material_id'],
                'qc_parameter_id'  => $matchedParam->id,
                'tanggal_qc'       => $tglQc,
                'jam_qc'           => $jamQc,
                'nilai_hasil'      => $nilai,
                'z_score'          => $zScore,
                'status_qc'        => $statusQc,
                'rule_triggered'   => $ruleTriggered,
                'catatan_tindakan' => $validated['catatan'] ?? ('Auto-QC Alat (' . ($incoming->nolab ?? '-') . ')'),
                'petugas_qc'       => $petugas,
                'status_review'    => 'MENUNGGU',
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            $savedCount++;
            $matchedList[] = "{$pxCode}: {$nilai} ({$statusQc})";
        }

        DB::table('medical_lab_qc_incoming')
            ->where('id', $incoming->id)
            ->update([
                'status'       => 'PROCESSED',
                'processed_at' => now(),
                'updated_at'   => now(),
            ]);

        return response()->json([
            'status'      => 'success',
            'saved_count' => $savedCount,
            'message'     => $savedCount > 0
                ? "{$savedCount} hasil parameter QC berhasil diproses dan disimpan."
                : "Data diterima, namun tidak ada kode parameter (`px`) yang cocok dengan parameter QC pada bahan kontrol ini.",
            'details'     => $matchedList,
        ]);
    }
    public function getLogsAjax(Request $request)
    {
        $query = DB::table('medical_lab_qc_logs as l')
            ->join('medical_lab_qc_materials as m', 'm.id', '=', 'l.qc_material_id')
            ->join('medical_lab_qc_parameters as p', 'p.id', '=', 'l.qc_parameter_id')
            ->select(
                'l.*',
                'm.nama_material',
                'm.lot_number',
                'm.instrument_id',
                'p.nama_parameter',
                'p.label',
                'p.satuan',
                'p.target_mean',
                'p.target_sd'
            )
            ->orderByDesc('l.tanggal_qc')
            ->orderByDesc('l.jam_qc')
            ->orderByDesc('l.id');

        if ($request->filled('instrument_id')) {
            $query->where('m.instrument_id', $request->instrument_id);
        }
        if ($request->filled('qc_material_id')) {
            $query->where('l.qc_material_id', $request->qc_material_id);
        }
        if ($request->filled('date_from')) {
            $query->where('l.tanggal_qc', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('l.tanggal_qc', '<=', $request->date_to);
        }

        $logs = $query->get();

        return response()->json([
            'status' => true,
            'data' => $logs,
            'summary' => [
                'total' => $logs->count(),
                'in_control' => $logs->where('status_qc', 'IN_CONTROL')->count(),
                'warning_2sd' => $logs->where('status_qc', 'WARNING_2SD')->count(),
                'out_of_control' => $logs->where('status_qc', 'OUT_OF_CONTROL')->count(),
            ],
        ]);
    }

    public function getReportAjax(Request $request)
    {
        $query = DB::table('medical_lab_qc_logs as l')
            ->join('medical_lab_qc_materials as m', 'm.id', '=', 'l.qc_material_id')
            ->join('medical_lab_qc_parameters as p', 'p.id', '=', 'l.qc_parameter_id')
            ->select(
                'l.*',
                'm.nama_material',
                'm.lot_number',
                'm.instrument_id',
                'p.nama_parameter',
                'p.label',
                'p.satuan',
                'p.target_mean',
                'p.target_sd'
            )
            ->orderBy('l.tanggal_qc')
            ->orderBy('l.jam_qc')
            ->orderBy('l.id');

        if ($request->filled('qc_material_id')) {
            $query->where('l.qc_material_id', $request->qc_material_id);
        }
        if ($request->filled('qc_parameter_id')) {
            $query->where('l.qc_parameter_id', $request->qc_parameter_id);
        }
        if ($request->filled('date_from')) {
            $query->where('l.tanggal_qc', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('l.tanggal_qc', '<=', $request->date_to);
        }
        if ($request->filled('status_review')) {
            $query->where('l.status_review', $request->status_review);
        }

        return response()->json([
            'status' => true,
            'data' => $query->get(),
        ]);
    }

    public function getParametersAjax(Request $request)
    {
        $query = DB::table('medical_lab_qc_parameters as p')
            ->join('medical_lab_qc_materials as m', 'm.id', '=', 'p.qc_material_id')
            ->leftJoin('medical_master_pemeriksaan as mp', 'mp.id', '=', 'p.master_pemeriksaan_id')
            ->select(
                'p.*',
                'm.nama_material',
                'm.lot_number',
                'mp.kode_layanan',
                'mp.nama_layanan',
                'mp.jenis_sampel'
            );

        if ($request->filled('qc_material_id')) {
            $query->where('p.qc_material_id', $request->qc_material_id);
        }
        if ($request->filled('qc_parameter_id')) {
            $query->where('p.id', $request->qc_parameter_id);
        }

        $rows = $query
            ->orderBy('p.qc_material_id')
            ->orderBy('p.urutan')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $rows,
        ]);
    }
    public function master_lab_setting_instrument($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $alatList = DB::table('medical_master_alat')
                ->orderBy('nama_alat')
                ->get();

            $pemeriksaanList = DB::table('medical_master_pemeriksaan as mp')
                ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
                ->where('mp.is_paket', 0)
                ->select(
                    'mp.id',
                    'mp.kode_layanan',
                    'mp.nama_layanan',
                    'tl.nama_tipe'
                )
                ->orderBy('mp.nama_layanan')
                ->get();

            $mappings = DB::table('medical_alat_pemeriksaan_parameter as map')
                ->join('medical_master_alat as a', 'map.instrument_id', '=', 'a.instrument_id')
                ->join('medical_master_pemeriksaan as mp', 'map.master_pemeriksaan_id', '=', 'mp.id')
                ->join('medical_master_parameter as param', 'map.master_parameter_id', '=', 'param.id')
                ->select(
                    'map.*',
                    'a.kode_alat',
                    'a.nama_alat',
                    'a.tipe_koneksi',
                    'a.lokasi_ruangan',
                    'mp.kode_layanan',
                    'mp.nama_layanan',
                    'param.nama_parameter',
                    'param.label as label_parameter',
                    'param.satuan',
                    'param.nilai_normal'
                )
                ->orderBy('a.nama_alat')
                ->orderBy('mp.nama_layanan')
                ->orderBy('param.urutan')
                ->get();

            return view('app-medical.laboratorium.setting-intrument', [
                'akses'           => $akses,
                'code'            => $id,
                'alatList'        => $alatList,
                'pemeriksaanList' => $pemeriksaanList,
                'mappings'        => $mappings,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function master_alat_pemeriksaan_parameters($pemeriksaanId)
    {
        $parameters = DB::table('medical_master_parameter')
            ->where('master_pemeriksaan_id', $pemeriksaanId)
            ->where('is_group', false)
            ->orderBy('urutan')
            ->orderBy('id')
            ->select(
                'id',
                'nama_parameter',
                'label',
                'satuan',
                'nilai_normal',
                'metode'
            )
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $parameters,
        ]);
    }

    public function master_alat_pemeriksaan_save(Request $request)
    {
        $request->validate([
            'instrument_id'          => 'required|integer|exists:medical_master_alat,instrument_id',
            'master_pemeriksaan_id'  => 'required|integer|exists:medical_master_pemeriksaan,id',
            'items'                  => 'required|array|min:1',
            'items.*.master_parameter_id' => 'required|integer|exists:medical_master_parameter,id',
            'items.*.kode_parameter_alat' => 'required|string|max:60',
            'items.*.faktor_kali'         => 'nullable|numeric|min:0.0001',
            'items.*.is_auto_sync'        => 'nullable|boolean',
            'items.*.status'              => 'required|in:aktif,nonaktif',
        ]);

        try {
            DB::beginTransaction();

            $instrumentId = (int) $request->instrument_id;
            $pemeriksaanId = (int) $request->master_pemeriksaan_id;
            $now = now();

            foreach ($request->items as $item) {
                $paramId = (int) $item['master_parameter_id'];
                $kodeAlatParam = trim((string) $item['kode_parameter_alat']);
                $faktorKali = isset($item['faktor_kali']) && $item['faktor_kali'] !== '' ? (float) $item['faktor_kali'] : 1.0000;
                $isAutoSync = !empty($item['is_auto_sync']) ? 1 : 0;
                $status = $item['status'];
                $catatan = $item['catatan'] ?? null;

                $existing = DB::table('medical_alat_pemeriksaan_parameter')
                    ->where('instrument_id', $instrumentId)
                    ->where('master_pemeriksaan_id', $pemeriksaanId)
                    ->where('master_parameter_id', $paramId)
                    ->first();

                if ($existing) {
                    DB::table('medical_alat_pemeriksaan_parameter')
                        ->where('id', $existing->id)
                        ->update([
                            'kode_parameter_alat' => $kodeAlatParam,
                            'faktor_kali'         => $faktorKali,
                            'is_auto_sync'        => $isAutoSync,
                            'status'              => $status,
                            'catatan'             => $catatan,
                            'updated_at'          => $now,
                        ]);
                } else {
                    DB::table('medical_alat_pemeriksaan_parameter')->insert([
                        'instrument_id'         => $instrumentId,
                        'master_pemeriksaan_id' => $pemeriksaanId,
                        'master_parameter_id'   => $paramId,
                        'kode_parameter_alat'   => $kodeAlatParam,
                        'faktor_kali'           => $faktorKali,
                        'is_auto_sync'          => $isAutoSync,
                        'status'                => $status,
                        'catatan'               => $catatan,
                        'created_at'            => $now,
                        'updated_at'            => $now,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Pengaturan parameter alat ke pemeriksaan berhasil disimpan.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan pengaturan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function master_alat_pemeriksaan_delete($id)
    {
        $deleted = DB::table('medical_alat_pemeriksaan_parameter')->where('id', $id)->delete();

        if (!$deleted) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data mapping tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Mapping parameter alat berhasil dihapus.',
        ]);
    }
}
