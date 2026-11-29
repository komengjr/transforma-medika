<?php

namespace App\Http\Controllers\Medic;

use App\Http\Controllers\Controller;
use App\Imports\ItemsImport;
use App\Imports\ProductImport;
use App\Models\InterfaceAlatArchitectCi4100;
use App\Models\InterfaceAlatXn500;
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
use Yajra\DataTables\Facades\DataTables;

class MasterMedController extends Controller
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
    public function master_data_patient($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            return view('app-medical.master-data-patient', [
                'akses' => $akses,
                'code' => $id,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function master_medical_patient_get_data(Request $request)
    {
        $draw   = intval($request->input('draw', 1));
        $start  = intval($request->input('start', 0));
        $length = intval($request->input('length', 10));
        $search = trim((string)$request->input('search.value', ''));

        $baseQuery = DB::table('medical_patient');
        $recordsTotal = (clone $baseQuery)->count();

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('pid', 'like', "\%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('no_id', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%")
                    ->orWhere('tempat_lahir', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $baseQuery)->count();

        $columnsMap = [
            0 => 'id',
            1 => 'pid',
            2 => 'nama',
            3 => 'no_id',
            4 => 'jk',
            5 => 'tgl_lahir',
            6 => 'umur',
            7 => 'no_hp',
            8 => 'id',
        ];

        $orderColIndex = intval($request->input('order.0.column', 0));
        $orderDir = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $orderColumn = $columnsMap[$orderColIndex] ?? 'id';

        $rows = $baseQuery
            ->orderBy($orderColumn, $orderDir)
            ->orderBy('id', 'desc')
            ->skip($start)
            ->take($length)
            ->get();

        $defaultAvatar = asset('img/pasien.png');
        $data = [];
        $no = $start + 1;

        foreach ($rows as $row) {
            $fotoVal = $row->foto ?? '';
            if (empty($fotoVal)) {
                $fotoSrc = $defaultAvatar;
            } elseif (Str::startsWith($fotoVal, ['data:image', 'http://', 'https://'])) {
                $fotoSrc = $fotoVal;
            } elseif (strlen($fotoVal) > 300) {
                $fotoSrc = 'data:image/jpeg;base64,' . $fotoVal;
            } else {
                $fotoSrc = Storage::url($fotoVal);
            }

            $namaLengkap = trim(
                ($row->awalan ? $row->awalan . ' ' : '') .
                    ($row->nama ?? '') .
                    ($row->akhiran ? ' ' . $row->akhiran : '') .
                    ($row->title ? ', ' . $row->title : '')
            );

            $jkHtml = strtoupper($row->jk ?? '') === 'L'
                ? '<span class="ent-badge" style="background: rgba(2, 132, 199, 0.14); border: 1px solid rgba(2, 132, 199, 0.35); color: #0369a1;"><i class="fas fa-mars me-1"></i> Laki - Laki</span>'
                : '<span class="ent-badge" style="background: rgba(225, 29, 72, 0.12); border: 1px solid rgba(225, 29, 72, 0.3); color: #be123c;"><i class="fas fa-venus me-1"></i> Perempuan</span>';

            $noIdHtml = '<div class="font-mono-code">' . e($row->no_id ?? '-') . '</div>';
            if (!empty($row->tipe_id)) {
                $noIdHtml .= '<span class="badge bg-light text-secondary border fs--2">' . e($row->tipe_id) . '</span>';
            }

            $namaHtml = '<div class="fw-bold">' . e($namaLengkap) . '</div>';
            if (!empty($row->email)) {
                $namaHtml .= '<div class="text-secondary fs--2">' . e($row->email) . '</div>';
            }

            $ttlHtml = '<div>' . e($row->tempat_lahir ?? '-') . '</div>'
                . '<div class="text-secondary fs--2 font-mono-code">' . e($row->tgl_lahir ?? '-') . '</div>';

            $umurHtml = $row->umur !== null ? e($row->umur) . ' th' : '-';

            $aksiHtml = '
            <div class="btn-group" role="group">
                <button class="btn btn-sm ent-btn ent-btn-primary dropdown-toggle px-2.5 py-1.5"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-ellipsis-v me-1"></i>Menu
                </button>
                <div class="dropdown-menu dropdown-menu-end ent-dropdown-menu">
                    <button type="button" class="dropdown-item button-update-patient"
                        data-bs-toggle="modal" data-bs-target="#modal-pegawai-xl"
                        data-code="' . e($row->pid) . '" data-id="' . e($row->id) . '">
                        <i class="fas fa-user-edit text-primary"></i>
                        <span>Update Pasien</span>
                    </button>
                    <div class="dropdown-divider"></div>
                    <button type="button" class="dropdown-item button-history-patient"
                        data-bs-toggle="modal" data-bs-target="#modal-cabang"
                        data-code="' . e($row->pid) . '" data-id="' . e($row->id) . '">
                        <i class="fas fa-folder-open text-secondary"></i>
                        <span>History Pasien</span>
                    </button>
                </div>
            </div>';

            $data[] = [
                'DT_RowIndex'   => $no++,
                'foto'          => '<img class="patient-avatar-img" src="' . e($fotoSrc) . '" alt="' . e($namaLengkap) . '" onerror="this.src=\'' . $defaultAvatar . '\';">',
                'pid'           => '<strong class="font-mono-code text-primary">' . e($row->pid) . '</strong>',
                'nama'          => $namaHtml,
                'no_id'         => $noIdHtml,
                'jk'            => $jkHtml,
                'ttl'           => $ttlHtml,
                'umur'          => $umurHtml,
                'no_hp'         => '<span class="font-mono-code">' . e($row->no_hp ?? '-') . '</span>',
                'action'        => $aksiHtml,
            ];
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }
    public function master_data_patient_add(Request $request)
    {
        $code = $request->input('code');

        return view('app-medical.master-patient.modal-add-patient', [
            'code' => $code,
        ]);
    }

    public function master_data_patient_save(Request $request)
    {
        $request->validate([
            'pid'          => 'required|string|max:50|unique:medical_patient,pid',
            'nama'         => 'required|string|max:255',
            'jk'           => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tgl_lahir'    => 'required|date',
            'no_hp'        => 'required|string|max:50',
            'alamat'       => 'required|string',
        ]);

        DB::table('medical_patient')->insert([
            'pid'          => $request->input('pid'),
            'awalan'       => $request->input('awalan'),
            'nama'         => $request->input('nama'),
            'akhiran'      => $request->input('akhiran'),
            'jk'           => $request->input('jk'),
            'title'        => $request->input('title') ?? '-',
            'tempat_lahir' => $request->input('tempat_lahir'),
            'tgl_lahir'    => $request->input('tgl_lahir'),
            'umur'         => $request->input('umur'),
            'agama'        => $request->input('agama'),
            'no_hp'        => $request->input('no_hp'),
            'email'        => $request->input('email'),
            'pekerjaan'    => $request->input('pekerjaan'),
            'nip'          => $request->input('nip'),
            'tipe_id'      => $request->input('tipe_id'),
            'no_id'        => $request->input('no_id'),
            'catatan'      => $request->input('catatan'),
            'provinsi'     => $request->input('provinsi'),
            'kota'         => $request->input('kota'),
            'kecamatan'    => $request->input('kecamatan'),
            'kelurahan'    => $request->input('kelurahan'),
            'alamat'       => $request->input('alamat'),
            'foto'         => $request->input('foto'),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data pasien baru berhasil disimpan.',
        ]);
    }
    public function master_medical_patient_edit(Request $request)
    {
        $pid = $request->input('code');
        $patient = DB::table('medical_patient')->where('pid', $pid)->first();

        if (!$patient) {
            return response('<div class="alert alert-danger m-4">Data pasien tidak ditemukan.</div>', 404);
        }

        return view('app-medical.master-patient.modal-edit-patient', [
            'patient' => $patient,
        ]);
    }

    public function master_medical_patient_update(Request $request)
    {
        $request->validate([
            'pid'          => 'required|string',
            'nama'         => 'required|string|max:255',
            'jk'           => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tgl_lahir'    => 'required|date',
            'no_hp'        => 'required|string|max:50',
            'alamat'       => 'required|string',
        ]);

        $updated = DB::table('medical_patient')
            ->where('pid', $request->input('pid'))
            ->update([
                'awalan'       => $request->input('awalan'),
                'nama'         => $request->input('nama'),
                'akhiran'      => $request->input('akhiran'),
                'jk'           => $request->input('jk'),
                'title'        => $request->input('title') ?? '-',
                'tempat_lahir' => $request->input('tempat_lahir'),
                'tgl_lahir'    => $request->input('tgl_lahir'),
                'umur'         => $request->input('umur'),
                'agama'        => $request->input('agama'),
                'no_hp'        => $request->input('no_hp'),
                'email'        => $request->input('email'),
                'pekerjaan'    => $request->input('pekerjaan'),
                'nip'          => $request->input('nip'),
                'tipe_id'      => $request->input('tipe_id'),
                'no_id'        => $request->input('no_id'),
                'catatan'      => $request->input('catatan'),
                'provinsi'     => $request->input('provinsi'),
                'kota'         => $request->input('kota'),
                'kecamatan'    => $request->input('kecamatan'),
                'kelurahan'    => $request->input('kelurahan'),
                'alamat'       => $request->input('alamat'),
                'updated_at'   => now(),
            ]);

        return response()->json([
            'success' => true,
            'updated' => $updated,
            'message' => 'Data pasien berhasil diperbarui.',
        ]);
    }
    public function master_medical_patient_history(Request $request)
    {
        $pid = $request->input('code');

        $patient = DB::table('medical_patient')
            ->where('pid', $pid)
            ->first();

        if (!$patient) {
            return response('<div class="alert alert-danger m-4">Data pasien tidak ditemukan.</div>', 404);
        }

        $query = DB::table('medical_registrasi as r')
            ->where('r.pasien_id', $patient->id);

        if (Schema::hasColumn('medical_registrasi', 'deleted_at')) {
            $query->whereNull('r.deleted_at');
        }

        $selects = [
            'r.id as registrasi_id',
            'r.no_registrasi',
            'r.jenis_layanan',
            'r.tanggal_registrasi',
            'r.status_kunjungan',
            'r.keluhan_medis',
        ];

        if (Schema::hasColumn('medical_registrasi', 'is_cito')) {
            $selects[] = 'r.is_cito';
        } else {
            $selects[] = DB::raw("0 as is_cito");
        }

        if (Schema::hasColumn('medical_registrasi', 'nomor_asuransi')) {
            $selects[] = 'r.nomor_asuransi';
        } else {
            $selects[] = DB::raw("NULL as nomor_asuransi");
        }

        if (Schema::hasTable('medical_master_poli') && Schema::hasColumn('medical_registrasi', 'poli_id')) {
            $query->leftJoin('medical_master_poli as p', 'r.poli_id', '=', 'p.id');
            $poliCol = Schema::hasColumn('medical_master_poli', 'nama_poli') ? 'p.nama_poli' : 'p.nama';
            $selects[] = DB::raw("{$poliCol} as nama_poli");
        } else {
            $selects[] = DB::raw("NULL as nama_poli");
        }

        if (Schema::hasTable('medical_master_doctor') && Schema::hasColumn('medical_registrasi', 'doctor_poli_id')) {
            $query->leftJoin('medical_master_doctor as dp', 'r.doctor_poli_id', '=', 'dp.id');
            $docCol = Schema::hasColumn('medical_master_doctor', 'nama_lengkap')
                ? 'dp.nama_lengkap'
                : (Schema::hasColumn('medical_master_doctor', 'nama_doctor') ? 'dp.nama_doctor' : 'dp.nama');

            if (Schema::hasTable('medical_master_spesialis') && Schema::hasColumn('medical_master_doctor', 'kode_spesialis')) {
                $query->leftJoin('medical_master_spesialis as sp_doc', 'dp.kode_spesialis', '=', 'sp_doc.kode_spesialis');
                $selects[] = DB::raw("{$docCol} as dokter_pemeriksa");
                $selects[] = 'sp_doc.nama_spesialis';
            } else {
                $selects[] = DB::raw("{$docCol} as dokter_pemeriksa");
                $selects[] = DB::raw("NULL as nama_spesialis");
            }
        } else {
            $selects[] = DB::raw("NULL as dokter_pemeriksa");
            $selects[] = DB::raw("NULL as nama_spesialis");
        }

        if (Schema::hasTable('medical_sub_penjamin') && Schema::hasColumn('medical_registrasi', 'sub_penjamin_id')) {
            $query->leftJoin('medical_sub_penjamin as sp', 'r.sub_penjamin_id', '=', 'sp.id');
            $penjaminCol = Schema::hasColumn('medical_sub_penjamin', 'nama_sub_penjamin') ? 'sp.nama_sub_penjamin' : 'sp.nama';
            $selects[] = DB::raw("{$penjaminCol} as nama_sub_penjamin");
        } else {
            $selects[] = DB::raw("NULL as nama_sub_penjamin");
        }

        if (Schema::hasTable('medical_transaksi')) {
            $query->leftJoin('medical_transaksi as t', function ($join) {
                $join->on('r.id', '=', 't.registrasi_id');
                if (Schema::hasColumn('medical_transaksi', 'deleted_at')) {
                    $join->whereNull('t.deleted_at');
                }
            });

            $selects[] = 't.id as transaksi_id';

            foreach (
                [
                    'total_tagihan'        => '0 as total_tagihan',
                    'tanggungan_pasien'      => '0 as tanggungan_pasien',
                    'tanggungan_perusahaan'  => '0 as tanggungan_perusahaan',
                    'total_bayar'          => '0 as total_bayar',
                    'sisa_tagihan'         => '0 as sisa_tagihan',
                    'metode_bayar'         => 'NULL as metode_bayar',
                    'no_referensi'         => 'NULL as no_referensi',
                    'status_pembayaran'    => 'NULL as status_pembayaran',
                ] as $col => $fallback
            ) {
                if (Schema::hasColumn('medical_transaksi', $col)) {
                    $selects[] = "t.{$col}";
                } else {
                    $selects[] = DB::raw($fallback);
                }
            }
        } else {
            $selects = array_merge($selects, [
                DB::raw("NULL as transaksi_id"),
                DB::raw("0 as total_tagihan"),
                DB::raw("0 as tanggungan_pasien"),
                DB::raw("0 as tanggungan_perusahaan"),
                DB::raw("0 as total_bayar"),
                DB::raw("0 as sisa_tagihan"),
                DB::raw("NULL as metode_bayar"),
                DB::raw("NULL as no_referensi"),
                DB::raw("NULL as status_pembayaran"),
            ]);
        }

        $histories = $query
            ->select($selects)
            ->orderByDesc('r.tanggal_registrasi')
            ->orderByDesc('r.id')
            ->get();

        $transaksiIds = $histories->pluck('transaksi_id')->filter()->values();

        $detailsByTransaksi = collect();
        if ($transaksiIds->isNotEmpty() && Schema::hasTable('medical_transaksi_detail')) {
            $detailQuery = DB::table('medical_transaksi_detail')
                ->whereIn('transaksi_id', $transaksiIds);

            if (Schema::hasColumn('medical_transaksi_detail', 'deleted_at')) {
                $detailQuery->whereNull('deleted_at');
            }

            $detailsByTransaksi = $detailQuery
                ->orderBy('id')
                ->get()
                ->groupBy('transaksi_id');
        }

        return view('app-medical.master-patient.modal-history-patient', [
            'patient'            => $patient,
            'histories'          => $histories,
            'detailsByTransaksi' => $detailsByTransaksi,
        ]);
    }
    private const PLATINUM_MIN_KUNJUNGAN = 5;
    private const PLATINUM_MIN_TAGIHAN   = 5000000;

    public function master_member_patient($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $totalPasien = DB::table('medical_patient')->count();

            $statsSub = DB::table('medical_patient as mp')
                ->leftJoin('medical_registrasi as r', function ($join) {
                    $join->on('mp.id', '=', 'r.pasien_id');
                    if (Schema::hasColumn('medical_registrasi', 'deleted_at')) {
                        $join->whereNull('r.deleted_at');
                    }
                })
                ->leftJoin('medical_transaksi as t', function ($join) {
                    $join->on('r.id', '=', 't.registrasi_id');
                    if (Schema::hasColumn('medical_transaksi', 'deleted_at')) {
                        $join->whereNull('t.deleted_at');
                    }
                })
                ->select(
                    'mp.id',
                    DB::raw('COUNT(DISTINCT r.id) as total_kunjungan'),
                    DB::raw('COALESCE(SUM(t.total_tagihan), 0) as total_transaksi')
                )
                ->groupBy('mp.id');

            $rows = DB::query()->fromSub($statsSub, 's')->get();
            $platinumCount = 0;
            $silverCount = 0;

            foreach ($rows as $row) {
                if ($row->total_kunjungan >= self::PLATINUM_MIN_KUNJUNGAN || $row->total_transaksi >= self::PLATINUM_MIN_TAGIHAN) {
                    $platinumCount++;
                } else {
                    $silverCount++;
                }
            }

            return view('app-medical.master-member-patient', [
                'akses'                 => $akses,
                'code'                  => $id,
                'totalPasien'           => $totalPasien,
                'platinumCount'         => $platinumCount,
                'silverCount'           => $silverCount,
                'platinumMinKunjungan'  => self::PLATINUM_MIN_KUNJUNGAN,
                'platinumMinTagihan'    => self::PLATINUM_MIN_TAGIHAN,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function master_member_patient_get_data(Request $request)
    {
        $draw       = intval($request->input('draw', 1));
        $start      = intval($request->input('start', 0));
        $length     = intval($request->input('length', 10));
        $search     = trim((string)$request->input('search.value', ''));
        $tierFilter = strtoupper(trim((string)$request->input('tier', 'ALL')));

        $query = DB::table('medical_patient as mp')
            ->leftJoin('medical_registrasi as r', function ($join) {
                $join->on('mp.id', '=', 'r.pasien_id');
                if (Schema::hasColumn('medical_registrasi', 'deleted_at')) {
                    $join->whereNull('r.deleted_at');
                }
            })
            ->leftJoin('medical_transaksi as t', function ($join) {
                $join->on('r.id', '=', 't.registrasi_id');
                if (Schema::hasColumn('medical_transaksi', 'deleted_at')) {
                    $join->whereNull('t.deleted_at');
                }
            })
            ->select(
                'mp.id',
                'mp.pid',
                'mp.awalan',
                'mp.nama',
                'mp.akhiran',
                'mp.jk',
                'mp.title',
                'mp.tempat_lahir',
                'mp.tgl_lahir',
                'mp.no_hp',
                'mp.no_id',
                'mp.foto',
                DB::raw('COUNT(DISTINCT r.id) as total_kunjungan'),
                DB::raw('COALESCE(SUM(t.total_tagihan), 0) as total_transaksi'),
                DB::raw('MAX(r.tanggal_registrasi) as kunjungan_terakhir')
            )
            ->groupBy(
                'mp.id',
                'mp.pid',
                'mp.awalan',
                'mp.nama',
                'mp.akhiran',
                'mp.jk',
                'mp.title',
                'mp.tempat_lahir',
                'mp.tgl_lahir',
                'mp.no_hp',
                'mp.no_id',
                'mp.foto'
            );

        $recordsTotal = DB::table('medical_patient')->count();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('mp.pid', 'like', "\%{$search}%")
                    ->orWhere('mp.nama', 'like', "%{$search}%")
                    ->orWhere('mp.no_id', 'like', "%{$search}%")
                    ->orWhere('mp.no_hp', 'like', "%{$search}%");
            });
        }

        $minKunjungan = self::PLATINUM_MIN_KUNJUNGAN;
        $minTagihan   = self::PLATINUM_MIN_TAGIHAN;

        if ($tierFilter === 'PLATINUM') {
            $query->havingRaw('(COUNT(DISTINCT r.id) >= ? OR COALESCE(SUM(t.total_tagihan), 0) >= ?)', [$minKunjungan, $minTagihan]);
        } elseif ($tierFilter === 'SILVER') {
            $query->havingRaw('(COUNT(DISTINCT r.id) < ? AND COALESCE(SUM(t.total_tagihan), 0) < ?)', [$minKunjungan, $minTagihan]);
        }

        $filteredSub = DB::query()->fromSub(clone $query, 'filtered_patients');
        $recordsFiltered = $filteredSub->count();

        $rows = $query
            ->orderByDesc(DB::raw('COALESCE(SUM(t.total_tagihan), 0)'))
            ->orderByDesc(DB::raw('COUNT(DISTINCT r.id)'))
            ->orderByDesc('mp.id')
            ->skip($start)
            ->take($length)
            ->get();

        $defaultAvatar = asset('img/pasien.png');
        $data = [];
        $no = $start + 1;

        foreach ($rows as $row) {
            $isPlatinum = ((int) $row->total_kunjungan >= $minKunjungan) || ((float) $row->total_transaksi >= $minTagihan);
            $tierLabel  = $isPlatinum ? 'PLATINUM' : 'SILVER';

            $fotoVal = $row->foto ?? '';
            if (empty($fotoVal)) {
                $fotoSrc = $defaultAvatar;
            } elseif (Str::startsWith($fotoVal, ['data:image', 'http://', 'https://'])) {
                $fotoSrc = $fotoVal;
            } elseif (strlen($fotoVal) > 300) {
                $fotoSrc = 'data:image/jpeg;base64,' . $fotoVal;
            } else {
                $fotoSrc = Storage::url($fotoVal);
            }

            $namaLengkap = trim(
                ($row->awalan ? $row->awalan . ' ' : '') .
                    ($row->nama ?? '') .
                    ($row->akhiran ? ' ' . $row->akhiran : '') .
                    ($row->title ? ', ' . $row->title : '')
            );

            $tierBadge = $isPlatinum
                ? '<span class="ent-badge tier-platinum"><i class="fas fa-crown me-1"></i> PLATINUM</span>'
                : '<span class="ent-badge tier-silver"><i class="fas fa-medal me-1"></i> SILVER</span>';

            $jkBadge = strtoupper($row->jk ?? '') === 'L'
                ? '<span class="ent-badge" style="background: rgba(2, 132, 199, 0.14); border: 1px solid rgba(2, 132, 199, 0.35); color: #0369a1;"><i class="fas fa-mars me-1"></i> Laki - Laki</span>'
                : '<span class="ent-badge" style="background: rgba(225, 29, 72, 0.12); border: 1px solid rgba(225, 29, 72, 0.3); color: #be123c;"><i class="fas fa-venus me-1"></i> Perempuan</span>';

            $aksiHtml = '
            <div class="btn-group" role="group">
                <button class="btn btn-sm ent-btn ent-btn-primary dropdown-toggle px-2.5 py-1.5"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-ellipsis-v me-1"></i>Menu
                </button>
                <div class="dropdown-menu dropdown-menu-end ent-dropdown-menu">
                    <button type="button" class="dropdown-item button-history-patient"
                        data-bs-toggle="modal" data-bs-target="#modal-cabang"
                        data-code="' . e($row->pid) . '">
                        <i class="fas fa-history text-primary"></i>
                        <span>Riwayat Kunjungan &amp; Transaksi</span>
                    </button>
                </div>
            </div>';

            $data[] = [
                'DT_RowIndex'    => $no++,
                'foto'           => '<img class="patient-avatar-img" src="' . e($fotoSrc) . '" alt="' . e($namaLengkap) . '" onerror="this.src=\'' . $defaultAvatar . '\';">',
                'pid'            => '<strong class="font-mono-code text-primary">' . e($row->pid) . '</strong>',
                'nama'           => '<div class="fw-bold">' . e($namaLengkap) . '</div><div class="text-secondary fs--2 font-mono-code">NIK/ID: ' . e($row->no_id ?? '-') . '</div>',
                'tier'           => $tierBadge,
                'kunjungan'      => '<span class="font-mono-code fw-bold">' . (int) $row->total_kunjungan . 'x</span>',
                'total_belanja'  => '<span class="font-mono-code fw-bold">Rp ' . number_format((float) $row->total_transaksi, 0, ',', '.') . '</span>',
                'jk'             => $jkBadge,
                'no_hp'          => '<span class="font-mono-code">' . e($row->no_hp ?? '-') . '</span>',
                'action'         => $aksiHtml,
                'tier_raw'       => $tierLabel,
            ];
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }
    // MASTER INTERFACE
    public function master_medical_interface_architec($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('master_patient')->orderBy('id_master_patient', 'DESC')->get();
            return view('app-medical.interface.master-interface-architec', ['akses' => $akses, 'code' => $id, 'data' => $data]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function master_medical_interface_architec_get_data(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $searchValue = $request->input('search.value');

        // Total data tanpa filter
        $totalRecords = InterfaceAlatArchitectCi4100::count();

        // Query Dasar
        $query = InterfaceAlatArchitectCi4100::query();

        // Filtering / Searching
        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('nolab', 'like', "%{$searchValue}%")
                    ->orWhere('instrument_id', 'like', "%{$searchValue}%")
                    ->orWhere('flag_qc', 'like', "%{$searchValue}%")
                    ->orWhere('flag_query', 'like', "%{$searchValue}%");
            });
        }

        $totalFiltered = $query->count();

        // Sorting / Ordering
        $columns = ['id', 'nolab', 'tanggal', 'instrument_id', 'flag_qc', 'flag_query'];
        $orderColumnIndex = $request->input('order.0.column', 2); // Default order kolom tanggal
        $orderDir = $request->input('order.0.dir', 'desc');
        $orderColumn = $columns[$orderColumnIndex] ?? 'tanggal';

        // Fetching Data dengan Pagination
        $data = $query->orderBy($orderColumn, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        // Format Data untuk Response JSON DataTables
        $formattedData = [];
        foreach ($data as $index => $row) {
            $resultsStr = htmlspecialchars(json_encode($row->results ?? []), ENT_QUOTES, 'UTF-8');
            $rawStr = htmlspecialchars(json_encode($row->raw_payload ?? []), ENT_QUOTES, 'UTF-8');

            $formattedData[] = [
                'DT_RowIndex'   => $start + $index + 1,
                'nolab'         => $row->nolab,
                'tanggal'       => $row->tanggal ? date('Y-m-d H:i:s', strtotime($row->tanggal)) : '-',
                'instrument_id' => $row->instrument_id,
                'flag_qc'       => $row->flag_qc,
                'flag_query'    => $row->flag_query,
                'action'        => '<button class="btn btn-xs btn-outline-info" onclick="showDetail(\'' . $row->nolab . '\', ' . $resultsStr . ', ' . $rawStr . ')"><i class="bi bi-eye"></i> Detail</button>',
            ];
        }

        // Return format standar DataTables
        return response()->json([
            'draw'            => intval($draw),
            'recordsTotal'    => intval($totalRecords),
            'recordsFiltered' => intval($totalFiltered),
            'data'            => $formattedData,
        ]);
    }
    // MASTER INTERFACE XN 500
    public function master_medical_interface_xn_500($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $data = DB::table('master_patient')->orderBy('id_master_patient', 'DESC')->get();
            return view('app-medical.interface.master-interface-xn-500', ['akses' => $akses, 'code' => $id, 'data' => $data]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function master_medical_interface_xn_500_get_data(Request $request)
    {
        $draw = $request->input('draw');
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $searchValue = $request->input('search.value');

        // Total records
        $totalRecords = InterfaceAlatXn500::count();
        $query = InterfaceAlatXn500::query();

        // Global Search
        if (!empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('nolab', 'like', "%{$searchValue}%")
                    ->orWhere('instrument_id', 'like', "%{$searchValue}%")
                    ->orWhere('flag_qc', 'like', "%{$searchValue}%")
                    ->orWhere('flag_query', 'like', "%{$searchValue}%");
            });
        }

        $totalFiltered = $query->count();

        // Sorting
        $columns = ['id', 'nolab', 'tanggal', 'instrument_id', 'flag_qc', 'flag_query'];
        $orderColumnIndex = $request->input('order.0.column', 2);
        $orderDir = $request->input('order.0.dir', 'desc');
        $orderColumn = $columns[$orderColumnIndex] ?? 'tanggal';

        $data = $query->orderBy($orderColumn, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        $formattedData = [];
        foreach ($data as $index => $row) {
            $resultsStr = htmlspecialchars(json_encode($row->results ?? []), ENT_QUOTES, 'UTF-8');
            $rawStr = htmlspecialchars(json_encode($row->raw_payload ?? []), ENT_QUOTES, 'UTF-8');

            $formattedData[] = [
                'DT_RowIndex'   => $start + $index + 1,
                'nolab'         => $row->nolab,
                'tanggal'       => $row->tanggal ? $row->tanggal->format('Y-m-d H:i:s') : '-',
                'instrument_id' => $row->instrument_id ?? 500,
                'flag_qc'       => $row->flag_qc,
                'flag_query'    => $row->flag_query,
                'action'        => '<button class="btn btn-xs btn-outline-primary" onclick="showDetail(\'' . $row->nolab . '\', ' . $resultsStr . ', ' . $rawStr . ')"><i class="bi bi-eye"></i> Detail</button>',
            ];
        }

        return response()->json([
            'draw'            => intval($draw),
            'recordsTotal'    => intval($totalRecords),
            'recordsFiltered' => intval($totalFiltered),
            'data'            => $formattedData,
        ]);
    }
    // MASTER UPDATE TAT
    public function master_medical_update_tat($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            return view('app-medical.update-tat.update', ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
}
