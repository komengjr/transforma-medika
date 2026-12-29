<?php

namespace App\Http\Controllers\Hrm;

use App\Exports\GajiPegawaiExport;
use App\Exports\JadwalKehadiranExport;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpParser\Node\Stmt\TryCatch;
use Pion\Laravel\ChunkUpload\Handler\HandlerFactory;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;

class HrmController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function calculateAttendanceScore($pegawaiCode, $periode)
    {
        if (empty($pegawaiCode) || empty($periode)) {
            return 0;
        }

        // Ekstrak Tahun dan Bulan dari Format 'YYYY-MM'
        $parts = explode('-', $periode);
        if (count($parts) < 2) {
            return 0;
        }

        $year  = (int) $parts[0];
        $month = (int) $parts[1];

        // Total kehadiran yang sah
        $totalHadir = DB::table('hrm_absensi')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->whereYear('hrm_absensi_date', $year)
            ->whereMonth('hrm_absensi_date', $month)
            ->whereIn('hrm_absensi_status', ['hadir', 'terlambat', 'dinas_luar'])
            ->count();

        // Total record presensi tercatat
        $totalHariKerja = DB::table('hrm_absensi')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->whereYear('hrm_absensi_date', $year)
            ->whereMonth('hrm_absensi_date', $month)
            ->count();

        if ($totalHariKerja === 0) {
            return 0;
        }

        return round(($totalHadir / $totalHariKerja) * 100, 2);
    }
    private function calculateSystemScore($pegawaiCode, $periode, $formula = null)
    {
        if (empty($pegawaiCode) || empty($periode)) {
            return 0;
        }

        $parts = explode('-', $periode);
        if (count($parts) < 2) {
            return 0;
        }

        $year  = (int) $parts[0];
        $month = (int) $parts[1];

        // Buat rentang tanggal awal dan akhir bulan (Safety Range)
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth()->toDateTimeString();
        $endDate   = Carbon::createFromDate($year, $month, 1)->endOfMonth()->toDateTimeString();

        switch (strtoupper($formula)) {
            case 'SALES_ACHIEVEMENT':
                return DB::table('hrm_tasks')
                    ->where(function ($query) use ($pegawaiCode) {
                        // Cek ketersediaan nama kolom penugasan
                        $query->where('assigned_pegawai_code', $pegawaiCode);
                    })
                    ->where(function ($query) {
                        // Menangani variasi status 'completed' (case-insensitive)
                        $query->whereRaw('LOWER(status) = ?', ['completed'])
                            ->orWhereRaw('LOWER(status) = ?', ['done']);
                    })
                    ->where(function ($query) use ($startDate, $endDate, $year, $month) {
                        // Prioritas 1: completed_at (menggunakan range tanggal)
                        $query->whereBetween('completed_at', [$startDate, $endDate])
                            // Fallback jika completed_at null, cek updated_at
                            ->orWhere(function ($q) use ($startDate, $endDate) {
                                $q->whereNull('completed_at')
                                    ->whereBetween('updated_at', [$startDate, $endDate]);
                            })
                            // Fallback jika menggunakan created_at
                            ->orWhere(function ($q) use ($year, $month) {
                                $q->whereNull('completed_at')
                                    ->whereYear('created_at', $year)
                                    ->whereMonth('created_at', $month);
                            });
                    })
                    ->count();
            case 'PUNCTUALITY_SCORE':
                $terlambat = DB::table('hrm_absensi')
                    ->where('hrm_m_pegawai_code', $pegawaiCode)
                    ->whereBetween('hrm_absensi_date', [$startDate, $endDate])
                    ->whereRaw('LOWER(hrm_absensi_status) = ?', ['terlambat'])
                    ->count();
                return max(0, 100 - ($terlambat * 5));

            default:
                return 0;
        }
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
    public function personal_data($akses, $id, Request $request)
    {
        if ($this->url_akses($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $user  = Auth::user();
        $bulan = max(1, min(12, (int) $request->input('bulan', date('m'))));
        $tahun = (int) $request->input('tahun', date('Y'));

        // 1. Data Pegawai
        $pegawai = null;
        if (Schema::hasTable('hrm_master_pegawai')) {
            $hasDeptCol = $this->personalHasColumn('hrm_master_pegawai', 'hrm_departemen_code')
                && Schema::hasTable('hrm_departemen');

            $query = DB::table('hrm_master_pegawai as p')
                ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code');

            if ($hasDeptCol) {
                $query->leftJoin('hrm_departemen as d', 'p.hrm_departemen_code', '=', 'd.hrm_departemen_code');
            }

            $selects = [
                'p.*',
                'pos.hrm_master_position_name',
            ];
            if ($hasDeptCol) {
                $selects[] = 'd.hrm_departemen_name';
            }

            $pegawaiCode = $request->input('pegawai_code')
                ?: ($user->hrm_m_pegawai_code ?? $user->pegawai_code ?? $user->access_code ?? null);

            if (!empty($pegawaiCode)) {
                $pegawai = (clone $query)->select($selects)->where('p.hrm_m_pegawai_code', $pegawaiCode)->first();
            }
            if (!$pegawai && !empty($user->email ?? null) && $this->personalHasColumn('hrm_master_pegawai', 'hrm_m_pegawai_email')) {
                $pegawai = (clone $query)->select($selects)->where('p.hrm_m_pegawai_email', $user->email)->first();
            }
            if (!$pegawai && !empty($user->userid ?? null) && $this->personalHasColumn('hrm_master_pegawai', 'userid')) {
                $pegawai = (clone $query)->select($selects)->where('p.userid', $user->userid)->first();
            }
        }

        $pegawaiCode = $pegawai->hrm_m_pegawai_code ?? ($user->access_code ?? 'EMP-2025-001');
        $fotoUrl     = $this->resolvePersonalFotoUrl($pegawai->hrm_m_pegawai_img ?? null) ?? asset('asset/img/team/4.jpg');

        // 2. Rekap Kehadiran
        $rekapAbsensi = [
            'hadir'      => 0,
            'terlambat'  => 0,
            'dinas_luar' => 0,
            'izin'       => 0,
            'sakit'      => 0,
            'cuti'       => 0,
            'alpa'       => 0,
            'jam_lembur' => 0.0,
            'total_hari' => 0,
            'persen'     => 0,
        ];

        if (Schema::hasTable('hrm_absensi')) {
            $rowsAbs = DB::table('hrm_absensi')
                ->where('hrm_m_pegawai_code', $pegawaiCode)
                ->whereMonth('hrm_absensi_date', $bulan)
                ->whereYear('hrm_absensi_date', $tahun)
                ->get();

            foreach ($rowsAbs as $abs) {
                $st = strtolower((string) ($abs->hrm_absensi_status ?? ''));
                if (array_key_exists($st, $rekapAbsensi)) {
                    $rekapAbsensi[$st]++;
                }
                $rekapAbsensi['jam_lembur'] += (float) ($abs->hrm_absensi_overtime_hours ?? 0);
            }

            $rekapAbsensi['total_hari'] = $rowsAbs->count();
            $efektif = $rekapAbsensi['hadir'] + $rekapAbsensi['terlambat'] + $rekapAbsensi['dinas_luar'];
            $rekapAbsensi['persen'] = $rekapAbsensi['total_hari'] > 0
                ? round(($efektif / $rekapAbsensi['total_hari']) * 100, 1)
                : 0;
            $rekapAbsensi['jam_lembur'] = round($rekapAbsensi['jam_lembur'], 2);
        }

        // 3. Sisa Cuti Tahunan
        $jatahCutiTahunan = 12;
        $cutiTerpakai = 0;
        if (Schema::hasTable('hrm_pengajuan_cuti_izin')) {
            $cutiTerpakai = (float) DB::table('hrm_pengajuan_cuti_izin')
                ->where('hrm_m_pegawai_code', $pegawaiCode)
                ->where('jenis_pengajuan', 'cuti')
                ->where('status', 'approved')
                ->whereYear('tanggal_mulai', $tahun)
                ->sum('jumlah_hari');
        }
        $sisaCuti = max(0, $jatahCutiTahunan - $cutiTerpakai);

        // 4. Master KPI Departemen
        $kpiList = collect();
        $skorKpi = 0.0;
        if (Schema::hasTable('hrm_kpi_master')) {
            $kpiQuery = DB::table('hrm_kpi_master');
            if (!empty($pegawai->hrm_departemen_code ?? null) && $this->personalHasColumn('hrm_kpi_master', 'hrm_departemen_code')) {
                $kpiQuery->where('hrm_departemen_code', $pegawai->hrm_departemen_code);
            }
            $kpiList = $kpiQuery->limit(5)->get();
            if ($kpiList->isNotEmpty()) {
                $skorKpi = round(min(100, (float) $kpiList->sum('hrm_kpi_master_bobot')), 1);
            }
        }

        // 5. Riwayat Pengalaman Kerja & Pendidikan
        $pengalamanList = Schema::hasTable('hrm_pegawai_pengalaman')
            ? DB::table('hrm_pegawai_pengalaman')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->orderByDesc('is_current')
            ->orderByDesc('id_hrm_pegawai_pengalaman')
            ->get()
            : collect();

        $pendidikanList = Schema::hasTable('hrm_pegawai_pendidikan')
            ? DB::table('hrm_pegawai_pendidikan')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->orderByDesc('id_hrm_pegawai_pendidikan')
            ->get()
            : collect();

        // 6. Log Aktivitas Terbaru
        $aktivitas = collect();
        if (Schema::hasTable('hrm_pengajuan_cuti_izin')) {
            $cutiLogs = DB::table('hrm_pengajuan_cuti_izin')
                ->where('hrm_m_pegawai_code', $pegawaiCode)
                ->orderByDesc('created_at')
                ->limit(4)
                ->get()
                ->map(function ($r) {
                    return [
                        'tanggal' => Carbon::parse($r->tanggal_mulai)->format('d M'),
                        'sort_at' => $r->created_at ?? $r->tanggal_mulai,
                        'icon'    => 'fas fa-plane',
                        'color'   => '#d97706',
                        'bg'      => 'rgba(245, 158, 11, 0.12)',
                        'teks'    => 'Pengajuan ' . strtoupper($r->jenis_pengajuan) . ' (' . $r->jumlah_hari . ' hari) — status ' . $r->status . '.',
                    ];
                });
            $aktivitas = $aktivitas->merge($cutiLogs);
        }

        if (Schema::hasTable('hrm_pengajuan_lembur')) {
            $lemburLogs = DB::table('hrm_pengajuan_lembur')
                ->where('hrm_m_pegawai_code', $pegawaiCode)
                ->orderByDesc('created_at')
                ->limit(4)
                ->get()
                ->map(function ($r) {
                    return [
                        'tanggal' => Carbon::parse($r->hrm_lembur_date)->format('d M'),
                        'sort_at' => $r->created_at ?? $r->hrm_lembur_date,
                        'icon'    => 'fas fa-clock',
                        'color'   => '#6366f1',
                        'bg'      => 'rgba(79, 70, 229, 0.12)',
                        'teks'    => 'Lembur ' . $r->hrm_lembur_total_hours . ' jam (' . $r->hrm_lembur_date . ') — status ' . $r->hrm_lembur_status . '.',
                    ];
                });
            $aktivitas = $aktivitas->merge($lemburLogs);
        }

        $aktivitas = $aktivitas->sortByDesc('sort_at')->take(6)->values();

        return view('app-hrm.dashboard.personal-data', [
            'akses'            => $akses,
            'code'             => $id,
            'pegawai'          => $pegawai,
            'pegawaiCode'      => $pegawaiCode,
            'fotoUrl'          => $fotoUrl,
            'bulan'            => sprintf('%02d', $bulan),
            'tahun'            => $tahun,
            'rekapAbsensi'     => $rekapAbsensi,
            'jatahCutiTahunan' => $jatahCutiTahunan,
            'cutiTerpakai'     => $cutiTerpakai,
            'sisaCuti'         => $sisaCuti,
            'kpiList'          => $kpiList,
            'skorKpi'          => $skorKpi,
            'pengalamanList'   => $pengalamanList,
            'pendidikanList'   => $pendidikanList,
            'aktivitas'        => $aktivitas,
        ]);
    }

    public function personal_data_update_desc(Request $request)
    {
        // Jika dipanggil sebagai POST simpan data (AJAX)
        if ($request->isMethod('post') && $request->has('simpan_profil')) {
            $validated = $request->validate([
                'pegawai_code' => 'required|string|max:50',
                'deskripsi'    => 'nullable|string|max:2000',
                'no_hp'        => 'nullable|string|max:30',
                'alamat'       => 'nullable|string|max:500',
            ]);

            if (Schema::hasTable('hrm_master_pegawai')) {
                $update = ['updated_at' => now()];
                if ($this->personalHasColumn('hrm_master_pegawai', 'hrm_m_pegawai_desc')) {
                    $update['hrm_m_pegawai_desc'] = $validated['deskripsi'] ?? null;
                }
                if ($this->personalHasColumn('hrm_master_pegawai', 'hrm_m_pegawai_phone')) {
                    $update['hrm_m_pegawai_phone'] = $validated['no_hp'] ?? null;
                }
                if ($this->personalHasColumn('hrm_master_pegawai', 'hrm_m_pegawai_address')) {
                    $update['hrm_m_pegawai_address'] = $validated['alamat'] ?? null;
                }

                DB::table('hrm_master_pegawai')
                    ->where('hrm_m_pegawai_code', $validated['pegawai_code'])
                    ->update($update);
            }

            return response()->json([
                'success' => true,
                'message' => 'Deskripsi & profil pegawai berhasil diperbarui.',
            ]);
        }

        // Default: tampilkan view form modal yang sudah ada
        $code = $request->input('code') ?: (Auth::user()->access_code ?? '');
        $pegawai = Schema::hasTable('hrm_master_pegawai')
            ? DB::table('hrm_master_pegawai')->where('hrm_m_pegawai_code', $code)->first()
            : null;

        return view('app-hrm.dashboard.form.form-update-desc', [
            'code'    => $code,
            'pegawai' => $pegawai,
        ]);
    }
    public function updateProfil(Request $request, $akses, $id)
    {
        $pegawaiId = $request->input('id_hrm_m_pegawai');

        $pegawai = DB::table('hrm_master_pegawai')
            ->where('id_hrm_m_pegawai', $pegawaiId)
            ->first();

        if (!$pegawai) {
            return response()->json([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'hrm_m_pegawai_code'     => [
                'required',
                'string',
                'max:255',
                Rule::unique('hrm_master_pegawai', 'hrm_m_pegawai_code')->ignore($pegawaiId, 'id_hrm_m_pegawai'),
            ],
            'hrm_m_pegawai_nip'      => [
                'required',
                'string',
                'max:255',
                Rule::unique('hrm_master_pegawai', 'hrm_m_pegawai_nip')->ignore($pegawaiId, 'id_hrm_m_pegawai'),
            ],
            'hrm_m_pegawai_nik'      => [
                'required',
                'string',
                'max:255',
                Rule::unique('hrm_master_pegawai', 'hrm_m_pegawai_nik')->ignore($pegawaiId, 'id_hrm_m_pegawai'),
            ],
            'hrm_m_pegawai_name'     => 'required|string|max:255',
            'hrm_master_pegawai_dob' => 'required|date',
            'hrm_master_pegawai_dop' => 'required|string|max:255',
            'hrm_m_pegawai_agama'    => 'required|string|max:100',
            'hrm_m_pegawai_sex'      => 'required|string|max:20',
            'hrm_m_pegawai_hp'       => 'required|string|max:30',
            'hrm_m_pegawai_email'    => 'required|email|max:255',
            'hrm_m_position_code'    => 'required|string|max:255',
            'hrm_departemen_code'    => 'nullable|string|max:50',
            'hrm_m_position_loc'     => 'required|string|max:255',
            'hrm_m_jam_kerja_code'   => 'nullable|string|max:50',
            'hrm_m_pegawai_address'  => 'required|string',
            'hrm_m_pegawai_status'   => 'required|string|max:30',
            'hrm_m_pegawai_img'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'hrm_m_pegawai_code.unique' => 'Kode pegawai sudah digunakan oleh pegawai lain.',
            'hrm_m_pegawai_nip.unique'  => 'NIP sudah terdaftar pada pegawai lain.',
            'hrm_m_pegawai_nik.unique'  => 'NIK sudah terdaftar pada pegawai lain.',
            'hrm_m_pegawai_img.max'     => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $imgPath = $pegawai->hrm_m_pegawai_img;

        if ($request->hasFile('hrm_m_pegawai_img')) {
            if (!empty($imgPath) && Storage::disk('public')->exists($imgPath)) {
                Storage::disk('public')->delete($imgPath);
            }
            $imgPath = $request->file('hrm_m_pegawai_img')->store('pegawai/foto', 'public');
        }

        DB::table('hrm_master_pegawai')
            ->where('id_hrm_m_pegawai', $pegawaiId)
            ->update([
                'hrm_m_pegawai_code'     => $request->hrm_m_pegawai_code,
                'hrm_m_pegawai_nip'      => $request->hrm_m_pegawai_nip,
                'hrm_m_pegawai_nik'      => $request->hrm_m_pegawai_nik,
                'hrm_m_pegawai_name'     => $request->hrm_m_pegawai_name,
                'hrm_master_pegawai_dob' => $request->hrm_master_pegawai_dob,
                'hrm_master_pegawai_dop' => $request->hrm_master_pegawai_dop,
                'hrm_m_pegawai_agama'    => $request->hrm_m_pegawai_agama,
                'hrm_m_pegawai_sex'      => $request->hrm_m_pegawai_sex,
                'hrm_m_pegawai_hp'       => $request->hrm_m_pegawai_hp,
                'hrm_m_pegawai_email'    => $request->hrm_m_pegawai_email,
                'hrm_m_position_code'    => $request->hrm_m_position_code,
                'hrm_departemen_code'    => $request->hrm_departemen_code,
                'hrm_m_position_loc'     => $request->hrm_m_position_loc,
                'hrm_m_jam_kerja_code'   => $request->hrm_m_jam_kerja_code,
                'hrm_m_pegawai_address'  => $request->hrm_m_pegawai_address,
                'hrm_m_pegawai_img'      => $imgPath,
                'hrm_m_pegawai_status'   => $request->hrm_m_pegawai_status,
                'updated_at'             => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Data profil pegawai berhasil diperbarui.',
        ]);
    }
    public function personal_pengalaman_store(Request $request)
    {
        if (!Schema::hasTable('hrm_pegawai_pengalaman')) {
            return response()->json(['success' => false, 'message' => 'Tabel hrm_pegawai_pengalaman belum tersedia.'], 500);
        }

        $validated = $request->validate([
            'pegawai_code'  => 'required|string|max:50',
            'posisi'        => 'required|string|max:150',
            'perusahaan'    => 'required|string|max:150',
            'lokasi'        => 'nullable|string|max:120',
            'tahun_mulai'   => 'required|string|max:10',
            'tahun_selesai' => 'nullable|string|max:20',
            'is_current'    => 'nullable|boolean',
            'deskripsi'     => 'nullable|string|max:1000',
        ]);

        $isCurrent = !empty($validated['is_current']) ? 1 : 0;

        $newId = DB::table('hrm_pegawai_pengalaman')->insertGetId([
            'hrm_m_pegawai_code' => $validated['pegawai_code'],
            'posisi'             => $validated['posisi'],
            'perusahaan'         => $validated['perusahaan'],
            'lokasi'             => $validated['lokasi'] ?? null,
            'tahun_mulai'        => $validated['tahun_mulai'],
            'tahun_selesai'      => $isCurrent ? 'Sekarang' : ($validated['tahun_selesai'] ?? null),
            'is_current'         => $isCurrent,
            'deskripsi'          => $validated['deskripsi'] ?? null,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Pengalaman kerja berhasil ditambahkan.', 'id' => $newId]);
    }

    public function personal_pengalaman_delete(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        DB::table('hrm_pegawai_pengalaman')
            ->where('id_hrm_pegawai_pengalaman', $request->id)
            ->delete();

        return response()->json(['success' => true, 'message' => 'Pengalaman kerja berhasil dihapus.']);
    }

    public function personal_pendidikan_store(Request $request)
    {
        if (!Schema::hasTable('hrm_pegawai_pendidikan')) {
            return response()->json(['success' => false, 'message' => 'Tabel hrm_pegawai_pendidikan belum tersedia.'], 500);
        }

        $validated = $request->validate([
            'pegawai_code'    => 'required|string|max:50',
            'institusi'       => 'required|string|max:150',
            'jenjang_jurusan' => 'required|string|max:150',
            'tahun_mulai'     => 'required|string|max:10',
            'tahun_selesai'   => 'nullable|string|max:20',
            'nilai_ipk'       => 'nullable|string|max:20',
            'keterangan'      => 'nullable|string|max:1000',
        ]);

        $newId = DB::table('hrm_pegawai_pendidikan')->insertGetId([
            'hrm_m_pegawai_code' => $validated['pegawai_code'],
            'institusi'          => $validated['institusi'],
            'jenjang_jurusan'    => $validated['jenjang_jurusan'],
            'tahun_mulai'        => $validated['tahun_mulai'],
            'tahun_selesai'      => $validated['tahun_selesai'] ?? null,
            'nilai_ipk'          => $validated['nilai_ipk'] ?? null,
            'keterangan'         => $validated['keterangan'] ?? null,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Riwayat pendidikan berhasil ditambahkan.', 'id' => $newId]);
    }

    public function personal_pendidikan_delete(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        DB::table('hrm_pegawai_pendidikan')
            ->where('id_hrm_pegawai_pendidikan', $request->id)
            ->delete();

        return response()->json(['success' => true, 'message' => 'Riwayat pendidikan berhasil dihapus.']);
    }

    private function personalHasColumn($table, $column)
    {
        static $cache = [];
        $key = $table . '.' . $column;
        if (!array_key_exists($key, $cache)) {
            $cache[$key] = Schema::hasTable($table) && Schema::hasColumn($table, $column);
        }
        return $cache[$key];
    }

    private function resolvePersonalFotoUrl($rawImg)
    {
        $raw = trim((string) ($rawImg ?? ''));
        if ($raw === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $raw)) {
            return $raw;
        }

        $clean = ltrim(str_replace('\\', '/', $raw), '/');
        if (strpos($clean, 'public/storage/') === 0) {
            $rel = substr($clean, strlen('public/storage/'));
        } elseif (strpos($clean, 'storage/') === 0) {
            $rel = substr($clean, strlen('storage/'));
        } elseif (strpos($clean, 'pegawai/') === 0) {
            $rel = $clean;
        } else {
            $rel = 'pegawai/profile/PA/' . basename($clean);
        }

        $segments = array_map('rawurlencode', explode('/', $rel));
        return asset('storage/' . implode('/', $segments));
    }
    public function hrm_data_kehadiran_rekap($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $staffs = DB::table('hrm_master_pegawai')
                ->select(
                    'id_hrm_m_pegawai as id',
                    'hrm_m_pegawai_code as code',
                    'hrm_m_pegawai_name as name'
                )
                ->orderBy('hrm_m_pegawai_name', 'asc')
                ->get();

            return view('app-hrm.data-kehadiran.abesnsi', [
                'akses'  => $akses,
                'code'   => $id,
                'staffs' => $staffs,
            ]);
        }

        return Redirect::to('dashboard/home');
    }

    public function data_kehadiran_search(Request $request)
    {
        $daftar_hari = [
            'Sun' => 'Minggu',
            'Mon' => 'Senin',
            'Tue' => 'Selasa',
            'Wed' => 'Rabu',
            'Thu' => 'Kamis',
            'Fri' => 'Jumat',
            'Sat' => 'Sabtu',
        ];

        $bulanList = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        $bulanInt = max(1, min(12, (int) ($request->bulan ?: date('m'))));
        $bulan    = sprintf('\%02d', $bulanInt);
        $tahun    = (int) ($request->tahun ?: date('Y'));
        $nama     = $request->nama;

        // 1. Ambil Data Pegawai + Jabatan & Departemen (jika ada)
        $pegawai = null;
        if (!empty($nama)) {
            $queryPegawai = DB::table('hrm_master_pegawai as p')
                ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code');

            if (Schema::hasColumn('hrm_master_pegawai', 'hrm_departemen_code')) {
                $queryPegawai->leftJoin('hrm_departemen as d', 'p.hrm_departemen_code', '=', 'd.hrm_departemen_code');
            }

            $selectPegawai = [
                'p.*',
                'pos.hrm_master_position_name',
            ];
            if (Schema::hasColumn('hrm_master_pegawai', 'hrm_departemen_code')) {
                $selectPegawai[] = 'd.hrm_departemen_name';
            }

            $pegawai = $queryPegawai->select($selectPegawai)
                ->where('p.id_hrm_m_pegawai', $nama)
                ->first();
        }

        // Normalisasi Foto Pegawai
        $fotoPegawaiUrl = null;
        if ($pegawai && !empty($pegawai->hrm_m_pegawai_img)) {
            $rawImg = trim((string)$pegawai->hrm_m_pegawai_img);
            if (preg_match('#^https?://#i', $rawImg)) {
                $fotoPegawaiUrl = $rawImg;
            } else {
                $clean = ltrim(str_replace('\\', '/', $rawImg), '/');
                if (str_starts_with($clean, 'public/storage/')) {
                    $rel = substr($clean, strlen('public/storage/'));
                } elseif (str_starts_with($clean, 'storage/')) {
                    $rel = substr($clean, strlen('storage/'));
                } elseif (str_starts_with($clean, 'pegawai/')) {
                    $rel = $clean;
                } else {
                    $rel = 'pegawai/profile/PA/' . basename($clean);
                }
                $encoded = collect(explode('/', $rel))->map(fn($s) => rawurlencode($s))->implode('/');
                $fotoPegawaiUrl = asset('storage/' . $encoded);
            }
        }

        // 2. Master Jam Kerja
        $master_jam_kerja = DB::table('hrm_master_jam_kerja')->get()->keyBy('hrm_m_jam_kerja_code');
        $default_shift_code = $pegawai->hrm_m_jam_kerja_code ?? 'JK-REGULAR';
        $default_jam_kerja  = $master_jam_kerja[$default_shift_code] ?? $master_jam_kerja->first();

        $pegawai_code = $pegawai ? ($pegawai->hrm_m_pegawai_code ?? $pegawai->id_hrm_m_pegawai) : null;

        // 3. Jadwal Shift Khusus
        $jadwal_khusus = collect();
        if ($pegawai_code) {
            $jadwal_khusus = DB::table('hrm_jadwal_shift')
                ->where('hrm_m_pegawai_code', $pegawai_code)
                ->whereMonth('hrm_jadwal_date', $bulanInt)
                ->whereYear('hrm_jadwal_date', $tahun)
                ->get()
                ->keyBy(fn($row) => substr((string)$row->hrm_jadwal_date, 0, 10));
        }

        // 4. Data Absensi
        $query_absensi = DB::table('hrm_absensi')
            ->whereMonth('hrm_absensi_date', $bulanInt)
            ->whereYear('hrm_absensi_date', $tahun);

        if ($pegawai_code) {
            $query_absensi->where('hrm_m_pegawai_code', $pegawai_code);
        }

        $absensi = $query_absensi->get()
            ->keyBy(fn($row) => substr((string)$row->hrm_absensi_date, 0, 10));

        // 5. Data Lembur Approved
        $data_lembur = collect();
        if ($pegawai_code) {
            $data_lembur = DB::table('hrm_pengajuan_lembur')
                ->where('hrm_m_pegawai_code', $pegawai_code)
                ->whereMonth('hrm_lembur_date', $bulanInt)
                ->whereYear('hrm_lembur_date', $tahun)
                ->where('hrm_lembur_status', 'approved')
                ->get()
                ->keyBy(fn($row) => substr((string)$row->hrm_lembur_date, 0, 10));
        }

        // 6. Build Data Harian & Ringkasan KPI
        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulanInt, $tahun);

        $tgl = [];
        $hari = [];
        $jam_kerja = [];
        $date_keys = [];
        $late_minutes_calculated = [];
        $overtime_calculated = [];

        $summary = [
            'hadir'           => 0,
            'terlambat_hari'  => 0,
            'menit_terlambat' => 0,
            'jam_lembur'      => 0.0,
            'izin_sakit_cuti' => 0,
            'alpa'            => 0,
        ];

        for ($i = 1; $i <= $jumlah_hari; $i++) {
            $date_string = sprintf('%04d-%02d-%02d', $tahun, $bulanInt, $i);
            $date_keys[$i] = $date_string;
            $ts = strtotime($date_string);

            $tgl[$i] = date('d - M - Y', $ts);
            $hari_nama = $daftar_hari[date('D', $ts)];
            $hari[$i] = $hari_nama;

            $is_shift_khusus = isset($jadwal_khusus[$date_string]);
            if ($is_shift_khusus) {
                $shift_code_hari_ini = $jadwal_khusus[$date_string]->hrm_m_jam_kerja_code;
                $shift_hari_ini      = $master_jam_kerja[$shift_code_hari_ini] ?? $default_jam_kerja;
            } else {
                $shift_hari_ini = $default_jam_kerja;
            }

            $days_off = !empty($shift_hari_ini->hrm_m_jam_kerja_days_off)
                ? (json_decode($shift_hari_ini->hrm_m_jam_kerja_days_off, true) ?: ['Minggu'])
                : ['Minggu'];

            if (in_array($hari_nama, $days_off, true)) {
                $jam_kerja[$i] = '<span class="ent-badge fs--2" style="background: rgba(225, 29, 72, 0.14); color: #e11d48; border: 1px solid rgba(225, 29, 72, 0.25);">Libur</span>';
            } else {
                $jam_masuk  = date('H:i', strtotime($shift_hari_ini->hrm_m_jam_kerja_in ?? '08:00:00'));
                $jam_keluar = date('H:i', strtotime($shift_hari_ini->hrm_m_jam_kerja_out ?? '17:00:00'));
                $html_jam   = '<span class="fw-semibold">' . $jam_masuk . ' - ' . $jam_keluar . '</span>';

                if ($is_shift_khusus) {
                    $ket = $jadwal_khusus[$date_string]->hrm_jadwal_keterangan ?? 'Shift Khusus';
                    $html_jam .= ' <br><span class="ent-badge fs--2 mt-1" style="background: rgba(245, 158, 11, 0.15); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.28);" data-bs-toggle="tooltip" title="' . e($ket) . '"><i class="fas fa-exchange-alt"></i>' . e($shift_hari_ini->hrm_m_jam_kerja_name ?? 'Shift') . '</span>';
                }
                $jam_kerja[$i] = $html_jam;
            }

            $record = $absensi[$date_string] ?? null;
            $terlambat_menit = 0;

            if ($record && !empty($record->hrm_absensi_in) && !in_array($hari_nama, $days_off, true)) {
                $dt_masuk_real  = Carbon::parse($date_string . ' ' . date('H:i:s', strtotime($record->hrm_absensi_in)));
                $dt_masuk_shift = Carbon::parse($date_string . ' ' . date('H:i:s', strtotime($shift_hari_ini->hrm_m_jam_kerja_in ?? '08:00:00')));

                if ($dt_masuk_real->gt($dt_masuk_shift)) {
                    $terlambat_menit = $dt_masuk_shift->diffInMinutes($dt_masuk_real);
                }
            }

            $lembur_info = $data_lembur[$date_string] ?? null;
            $lembur_jam  = $lembur_info ? (float) $lembur_info->hrm_lembur_total_hours : 0.0;

            $late_minutes_calculated[$i] = $terlambat_menit;
            $overtime_calculated[$i]     = $lembur_jam;
            $summary['jam_lembur']        += $lembur_jam;

            if ($record) {
                $status = strtolower((string) ($record->hrm_absensi_status ?? ''));
                if (in_array($status, ['hadir', 'terlambat', 'dinas_luar'], true)) {
                    $summary['hadir']++;
                }
                if ($terlambat_menit > 0 || $status === 'terlambat') {
                    $summary['terlambat_hari']++;
                    $summary['menit_terlambat'] += $terlambat_menit;
                }
                if (in_array($status, ['izin', 'sakit', 'cuti'], true)) {
                    $summary['izin_sakit_cuti']++;
                }
                if ($status === 'alpa') {
                    $summary['alpa']++;
                }
            }
        }

        return view('app-hrm.data-kehadiran.absensi.data-absensi', [
            'data'                    => $jumlah_hari,
            'tgl'                     => $tgl,
            'hari'                    => $hari,
            'jam_kerja'               => $jam_kerja,
            'date_keys'               => $date_keys,
            'bulan'                   => $bulan,
            'nama_bulan'              => $bulanList[$bulan] ?? date('F', mktime(0, 0, 0, $bulanInt, 1)),
            'tahun'                   => $tahun,
            'pegawai'                 => $pegawai,
            'foto_pegawai_url'        => $fotoPegawaiUrl,
            'jam_kerja_setting'       => $default_jam_kerja,
            'absensi'                 => $absensi,
            'data_lembur'             => $data_lembur,
            'late_minutes_calculated' => $late_minutes_calculated,
            'overtime_calculated'     => $overtime_calculated,
            'summary'                 => $summary,
        ]);
    }
    // CUTI dan IZIM
    public function hrm_data_kehadiran_cuti_izin($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $pegawaiList = DB::table('hrm_master_pegawai')
            ->select(
                'id_hrm_m_pegawai as id',
                'hrm_m_pegawai_code as code',
                'hrm_m_pegawai_name as name',
                'hrm_m_pegawai_img as img'
            )
            ->orderBy('hrm_m_pegawai_name', 'asc')
            ->get();

        $tahunAktif      = (int) date('Y');
        $kuotaTahunan    = 12;
        $hasTableCuti    = Schema::hasTable('hrm_pengajuan_cuti_izin');

        $summary = [
            'total_pengajuan' => 0,
            'pending'         => 0,
            'approved'        => 0,
            'rejected'        => 0,
            'kuota_tahunan'   => $kuotaTahunan,
        ];

        if ($hasTableCuti) {
            $base = DB::table('hrm_pengajuan_cuti_izin')->whereYear('tanggal_mulai', $tahunAktif);
            $summary['total_pengajuan'] = (clone $base)->count();
            $summary['pending']         = (clone $base)->where('status', 'pending')->count();
            $summary['approved']        = (clone $base)->where('status', 'approved')->count();
            $summary['rejected']        = (clone $base)->where('status', 'rejected')->count();
        }

        return view('app-hrm.data-kehadiran.cuti-dan-izin', [
            'akses'       => $akses,
            'code'        => $id,
            'pegawaiList' => $pegawaiList,
            'summary'     => $summary,
        ]);
    }
    public function hrm_cuti_izin_data($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        if (!Schema::hasTable('hrm_pengajuan_cuti_izin')) {
            return response()->json([
                'success' => true,
                'data'    => [],
                'stats'   => ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0],
            ]);
        }

        $hasDeptCol = Schema::hasColumn('hrm_master_pegawai', 'hrm_departemen_code');

        $query = DB::table('hrm_pengajuan_cuti_izin as c')
            ->leftJoin('hrm_master_pegawai as p', 'c.hrm_m_pegawai_code', '=', 'p.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code');

        if ($hasDeptCol) {
            $query->leftJoin('hrm_departemen as d', 'p.hrm_departemen_code', '=', 'd.hrm_departemen_code');
        }

        if ($request->filled('pegawai_code')) {
            $query->where('c.hrm_m_pegawai_code', $request->pegawai_code);
        }
        if ($request->filled('jenis')) {
            $query->where('c.jenis_pengajuan', $request->jenis);
        }
        if ($request->filled('status')) {
            $query->where('c.status', $request->status);
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('c.tanggal_mulai', (int) $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('c.tanggal_mulai', (int) $request->tahun);
        }

        $selects = [
            'c.*',
            'p.hrm_m_pegawai_name',
            'p.hrm_m_pegawai_img',
            'p.hrm_m_pegawai_nip',
            'pos.hrm_master_position_name',
        ];
        if ($hasDeptCol) {
            $selects[] = 'd.hrm_departemen_name';
        }

        $tahunKuota   = (int) ($request->tahun ?: date('Y'));
        $kuotaDefault = 12;

        $terpakaiPerPegawai = DB::table('hrm_pengajuan_cuti_izin')
            ->select('hrm_m_pegawai_code', DB::raw('COALESCE(SUM(jumlah_hari), 0) as total_hari'))
            ->where('jenis_pengajuan', 'cuti')
            ->where('status', 'approved')
            ->whereYear('tanggal_mulai', $tahunKuota)
            ->groupBy('hrm_m_pegawai_code')
            ->pluck('total_hari', 'hrm_m_pegawai_code');

        $rows = $query->select($selects)
            ->orderByRaw("CASE WHEN c.status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('c.created_at')
            ->get()
            ->map(function ($item) use ($terpakaiPerPegawai, $kuotaDefault) {
                $fotoUrl = $this->resolvePegawaiFotoUrl($item->hrm_m_pegawai_img ?? null);

                $lampiranUrl = !empty($item->lampiran_path)
                    ? asset('storage/' . ltrim(str_replace('\\', '/', $item->lampiran_path), '/'))
                    : null;

                $terpakai   = (float) ($terpakaiPerPegawai[$item->hrm_m_pegawai_code] ?? 0);
                $sisaKuota  = max(0, $kuotaDefault - $terpakai);

                return [
                    'id'               => $item->id,
                    'kode_pengajuan'   => $item->kode_pengajuan ?? ('CTI-' . str_pad((string) $item->id, 5, '0', STR_PAD_LEFT)),
                    'pegawai_code'     => $item->hrm_m_pegawai_code,
                    'pegawai_name'     => $item->hrm_m_pegawai_name ?? '-',
                    'pegawai_nip'      => $item->hrm_m_pegawai_nip ?? '-',
                    'jabatan'          => $item->hrm_master_position_name ?? '-',
                    'divisi'           => $item->hrm_departemen_name ?? '-',
                    'foto_url'         => $fotoUrl,
                    'jenis'            => $item->jenis_pengajuan,
                    'kategori_cuti'    => $item->kategori_cuti ?? '-',
                    'tanggal_mulai'    => $item->tanggal_mulai,
                    'tanggal_selesai'  => $item->tanggal_selesai,
                    'jumlah_hari'      => (float) $item->jumlah_hari,
                    'alasan'           => $item->alasan ?? '-',
                    'lampiran_url'     => $lampiranUrl,
                    'status'           => $item->status,
                    'catatan_approver' => $item->catatan_approver ?? null,
                    'approved_by'      => $item->approved_by ?? null,
                    'approved_at'      => $item->approved_at ?? null,
                    'sisa_kuota'       => $sisaKuota,
                    'created_at'       => $item->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $rows->values(),
            'stats'   => [
                'total'    => $rows->count(),
                'pending'  => $rows->where('status', 'pending')->count(),
                'approved' => $rows->where('status', 'approved')->count(),
                'rejected' => $rows->where('status', 'rejected')->count(),
            ],
        ]);
    }
    public function hrm_cuti_izin_store($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'hrm_m_pegawai_code' => 'required|string|max:50',
            'jenis_pengajuan'    => 'required|in:cuti,izin,sakit,dinas_luar',
            'kategori_cuti'      => 'nullable|string|max:80',
            'tanggal_mulai'      => 'required|date',
            'tanggal_selesai'    => 'required|date|after_or_equal:tanggal_mulai',
            'alasan'             => 'required|string|min:5|max:1000',
            'lampiran'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:3072',
        ]);

        $pegawai = DB::table('hrm_master_pegawai')
            ->where('hrm_m_pegawai_code', $validated['hrm_m_pegawai_code'])
            ->first();

        if (!$pegawai) {
            return response()->json(['success' => false, 'message' => 'Data pegawai tidak ditemukan.'], 422);
        }

        $start = Carbon::parse($validated['tanggal_mulai'])->startOfDay();
        $end   = Carbon::parse($validated['tanggal_selesai'])->startOfDay();

        $jumlahHari = 0;
        foreach (CarbonPeriod::create($start, $end) as $dt) {
            if (!$dt->isSunday()) {
                $jumlahHari++;
            }
        }
        if ($jumlahHari <= 0) {
            $jumlahHari = 1;
        }

        $overlap = DB::table('hrm_pengajuan_cuti_izin')
            ->where('hrm_m_pegawai_code', $validated['hrm_m_pegawai_code'])
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('tanggal_mulai', [$validated['tanggal_mulai'], $validated['tanggal_selesai']])
                    ->orWhereBetween('tanggal_selesai', [$validated['tanggal_mulai'], $validated['tanggal_selesai']])
                    ->orWhere(function ($q2) use ($validated) {
                        $q2->where('tanggal_mulai', '<=', $validated['tanggal_mulai'])
                            ->where('tanggal_selesai', '>=', $validated['tanggal_selesai']);
                    });
            })
            ->exists();

        if ($overlap) {
            return response()->json([
                'success' => false,
                'message' => 'Terdapat pengajuan cuti/izin yang bentrok pada rentang tanggal tersebut.',
            ], 422);
        }

        $kategori = $validated['kategori_cuti'] ?? (
            $validated['jenis_pengajuan'] === 'cuti'
            ? 'Tahunan'
            : ucfirst(str_replace('_', ' ', $validated['jenis_pengajuan']))
        );

        if ($validated['jenis_pengajuan'] === 'cuti' && $kategori === 'Tahunan') {
            $terpakai = (float) DB::table('hrm_pengajuan_cuti_izin')
                ->where('hrm_m_pegawai_code', $validated['hrm_m_pegawai_code'])
                ->where('jenis_pengajuan', 'cuti')
                ->where('kategori_cuti', 'Tahunan')
                ->where('status', 'approved')
                ->whereYear('tanggal_mulai', $start->year)
                ->sum('jumlah_hari');

            if (($terpakai + $jumlahHari) > 12) {
                return response()->json([
                    'success' => false,
                    'message' => "Sisa kuota cuti tahunan tidak mencukupi. Terpakai: {$terpakai} hari, diajukan: {$jumlahHari} hari (batas 12 hari).",
                ], 422);
            }
        }

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store('pegawai/cuti-izin', 'public');
        }

        $kode = 'CTI-' . $start->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $idInserted = DB::table('hrm_pengajuan_cuti_izin')->insertGetId([
            'kode_pengajuan'     => $kode,
            'hrm_m_pegawai_code' => $validated['hrm_m_pegawai_code'],
            'jenis_pengajuan'    => $validated['jenis_pengajuan'],
            'kategori_cuti'      => $kategori,
            'tanggal_mulai'      => $validated['tanggal_mulai'],
            'tanggal_selesai'    => $validated['tanggal_selesai'],
            'jumlah_hari'        => $jumlahHari,
            'alasan'             => $validated['alasan'],
            'lampiran_path'      => $lampiranPath,
            'status'             => 'pending',
            'created_by'         => Auth::user()->userid ?? Auth::id() ?? 'system',
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Pengajuan {$kode} berhasil dikirim dan menunggu persetujuan.",
            'id'      => $idInserted,
        ]);
    }
    public function hrm_cuti_izin_detail($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response('<div class="p-4 text-danger">Akses ditolak.</div>', 403);
        }

        $pengajuanId = $request->input('id');
        $row = DB::table('hrm_pengajuan_cuti_izin as c')
            ->leftJoin('hrm_master_pegawai as p', 'c.hrm_m_pegawai_code', '=', 'p.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code')
            ->select('c.*', 'p.hrm_m_pegawai_name', 'p.hrm_m_pegawai_img', 'p.hrm_m_pegawai_nip', 'pos.hrm_master_position_name')
            ->where('c.id', $pengajuanId)
            ->first();

        if (!$row) {
            return response('<div class="p-4 text-danger">Data pengajuan tidak ditemukan.</div>', 404);
        }

        return view('app-hrm.data-kehadiran.partials.modal-cuti-izin', [
            'row'      => $row,
            'foto_url' => $this->resolvePegawaiFotoUrl($row->hrm_m_pegawai_img ?? null),
        ]);
    }
    public function hrm_cuti_izin_approve($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'id'               => 'required|integer|exists:hrm_pengajuan_cuti_izin,id',
            'action'           => 'required|in:approve,reject',
            'catatan_approver' => 'nullable|string|max:500',
        ]);

        $row = DB::table('hrm_pengajuan_cuti_izin')->where('id', $validated['id'])->first();
        if (!$row || $row->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Pengajuan sudah diproses atau tidak valid.'], 422);
        }

        $newStatus = $validated['action'] === 'approve' ? 'approved' : 'rejected';
        $approver  = Auth::user()->name ?? Auth::user()->userid ?? 'Admin HRM';

        DB::transaction(function () use ($row, $newStatus, $approver, $validated) {
            DB::table('hrm_pengajuan_cuti_izin')
                ->where('id', $row->id)
                ->update([
                    'status'           => $newStatus,
                    'catatan_approver' => $validated['catatan_approver'] ?? null,
                    'approved_by'      => $approver,
                    'approved_at'      => now(),
                    'updated_at'       => now(),
                ]);

            if ($newStatus === 'approved' && Schema::hasTable('hrm_absensi')) {
                $statusAbsensi = 'izin';
                switch ($row->jenis_pengajuan) {
                    case 'cuti':
                        $statusAbsensi = 'cuti';
                        break;
                    case 'sakit':
                        $statusAbsensi = 'sakit';
                        break;
                    case 'dinas_luar':
                        $statusAbsensi = 'dinas_luar';
                        break;
                    default:
                        $statusAbsensi = 'izin';
                        break;
                }

                foreach (CarbonPeriod::create($row->tanggal_mulai, $row->tanggal_selesai) as $dt) {
                    if ($dt->isSunday()) {
                        continue;
                    }

                    $tgl = $dt->format('Y-m-d');
                    $existing = DB::table('hrm_absensi')
                        ->where('hrm_m_pegawai_code', $row->hrm_m_pegawai_code)
                        ->whereDate('hrm_absensi_date', $tgl)
                        ->first();

                    $catatan = 'Sinkronisasi ' . ($row->kode_pengajuan ?? 'Cuti/Izin') . ' (' . $statusAbsensi . ')';

                    if ($existing) {
                        DB::table('hrm_absensi')
                            ->where('id_hrm_absensi', $existing->id_hrm_absensi)
                            ->update([
                                'hrm_absensi_status' => $statusAbsensi,
                                'hrm_absensi_notes'  => $existing->hrm_absensi_notes ?: $catatan,
                                'updated_at'         => now(),
                            ]);
                    } else {
                        $absensiCode = 'ABS-' . $dt->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

                        DB::table('hrm_absensi')->insert([
                            'hrm_absensi_code'   => $absensiCode,
                            'hrm_m_pegawai_code' => $row->hrm_m_pegawai_code,
                            'hrm_absensi_date'   => $tgl,
                            'hrm_absensi_status' => $statusAbsensi,
                            'hrm_absensi_notes'  => $catatan,
                            'created_at'         => now(),
                            'updated_at'         => now(),
                        ]);
                    }
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => $newStatus === 'approved'
                ? 'Pengajuan berhasil disetujui & disinkronkan ke absensi.'
                : 'Pengajuan telah ditolak.',
        ]);
    }
    public function hrm_cuti_izin_cancel($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $pengajuanId = $request->input('id');
        $row = DB::table('hrm_pengajuan_cuti_izin')->where('id', $pengajuanId)->first();
        if (!$row) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        DB::table('hrm_pengajuan_cuti_izin')
            ->where('id', $pengajuanId)
            ->update([
                'status'     => 'cancelled',
                'updated_at' => now(),
            ]);

        return response()->json(['success' => true, 'message' => 'Pengajuan dibatalkan.']);
    }
    private function resolvePegawaiFotoUrl($rawImg)
    {
        $raw = trim((string) ($rawImg ?? ''));
        if ($raw === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $raw)) {
            return $raw;
        }

        $clean = ltrim(str_replace('\\', '/', $raw), '/');
        if (strpos($clean, 'public/storage/') === 0) {
            $rel = substr($clean, strlen('public/storage/'));
        } elseif (strpos($clean, 'storage/') === 0) {
            $rel = substr($clean, strlen('storage/'));
        } elseif (strpos($clean, 'pegawai/') === 0) {
            $rel = $clean;
        } else {
            $rel = 'pegawai/profile/PA/' . basename($clean);
        }

        $segments = array_map('rawurlencode', explode('/', $rel));
        return asset('storage/' . implode('/', $segments));
    }
    // DATA LEMBUR
    public function hrm_data_kehadiran_lembur($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $pegawaiCols = ['id_hrm_m_pegawai', 'hrm_m_pegawai_code', 'hrm_m_pegawai_name'];
        if ($this->lemburHasColumn('hrm_master_pegawai', 'hrm_m_pegawai_img')) {
            $pegawaiCols[] = 'hrm_m_pegawai_img';
        }

        $list_pegawai = DB::table('hrm_master_pegawai')
            ->select($pegawaiCols)
            ->orderBy('hrm_m_pegawai_name', 'asc')
            ->get();

        $bulanInput   = $request->input('bulan', date('m'));
        $bulan        = is_numeric($bulanInput) ? sprintf('%02d', max(1, min(12, (int) $bulanInput))) : date('m');
        $tahunInput   = $request->input('tahun', date('Y'));
        $tahun        = is_numeric($tahunInput) ? (int) $tahunInput : (int) date('Y');
        $pegawai_code = $request->input('pegawai_code'); // Kosong = Semua Pegawai

        $summary = [
            'total_pengajuan'    => 0,
            'pending'            => 0,
            'approved'           => 0,
            'rejected'           => 0,
            'total_jam_approved' => 0.0,
        ];

        if (Schema::hasTable('hrm_pengajuan_lembur')) {
            $base = DB::table('hrm_pengajuan_lembur')
                ->whereMonth('hrm_lembur_date', (int) $bulan)
                ->whereYear('hrm_lembur_date', $tahun);

            if (!empty($pegawai_code)) {
                $base->where('hrm_m_pegawai_code', $pegawai_code);
            }

            $summary['total_pengajuan']    = (clone $base)->count();
            $summary['pending']            = (clone $base)->where('hrm_lembur_status', 'pending')->count();
            $summary['approved']           = (clone $base)->where('hrm_lembur_status', 'approved')->count();
            $summary['rejected']           = (clone $base)->where('hrm_lembur_status', 'rejected')->count();
            $summary['total_jam_approved'] = (float) (clone $base)
                ->where('hrm_lembur_status', 'approved')
                ->sum('hrm_lembur_total_hours');
        }

        return view('app-hrm.data-kehadiran.data-lembur', [
            'akses'              => $akses,
            'code'               => $id,
            'list_pegawai'       => $list_pegawai,
            'total_jam_approved' => $summary['total_jam_approved'],
            'summary'            => $summary,
            'bulan'              => $bulan,
            'tahun'              => $tahun,
            'pegawai_code'       => $pegawai_code,
        ]);
    }
    public function hrm_lembur_data($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        if (!Schema::hasTable('hrm_pengajuan_lembur')) {
            return response()->json([
                'success' => true,
                'data'    => [],
                'stats'   => ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0, 'jam_approved' => 0],
            ]);
        }

        $pkCol      = $this->resolveLemburPkColumn();
        $hasDeptCol = $this->lemburHasColumn('hrm_master_pegawai', 'hrm_departemen_code')
            && Schema::hasTable('hrm_departemen');

        $query = DB::table('hrm_pengajuan_lembur as l')
            ->leftJoin('hrm_master_pegawai as p', 'l.hrm_m_pegawai_code', '=', 'p.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code');

        if ($hasDeptCol) {
            $query->leftJoin('hrm_departemen as d', 'p.hrm_departemen_code', '=', 'd.hrm_departemen_code');
        }

        if ($request->filled('pegawai_code')) {
            $query->where('l.hrm_m_pegawai_code', $request->pegawai_code);
        }
        if ($request->filled('status')) {
            $query->where('l.hrm_lembur_status', $request->status);
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('l.hrm_lembur_date', (int) $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('l.hrm_lembur_date', (int) $request->tahun);
        }

        $selects = [
            'l.*',
            'p.hrm_m_pegawai_name',
            'p.hrm_m_pegawai_img',
            'p.hrm_m_pegawai_nip',
            'pos.hrm_master_position_name',
        ];
        if ($hasDeptCol) {
            $selects[] = 'd.hrm_departemen_name';
        }

        $rows = $query->select($selects)
            ->orderByRaw("CASE WHEN l.hrm_lembur_status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('l.hrm_lembur_date')
            ->orderByDesc('l.' . $pkCol)
            ->get()
            ->map(function ($item) use ($pkCol) {
                $pk      = $item->{$pkCol} ?? ($item->id ?? null);
                $fotoUrl = $this->resolveLemburFotoUrl($item->hrm_m_pegawai_img ?? null);

                $lampiranUrl = !empty($item->hrm_lembur_lampiran)
                    ? asset('storage/' . ltrim(str_replace('\\', '/', $item->hrm_lembur_lampiran), '/'))
                    : null;

                return [
                    'id'               => $pk,
                    'kode_lembur'      => $item->hrm_lembur_code ?? ('LBR-' . str_pad((string) $pk, 5, '0', STR_PAD_LEFT)),
                    'pegawai_code'     => $item->hrm_m_pegawai_code,
                    'pegawai_name'     => $item->hrm_m_pegawai_name ?? '-',
                    'pegawai_nip'      => $item->hrm_m_pegawai_nip ?? '-',
                    'jabatan'          => $item->hrm_master_position_name ?? '-',
                    'divisi'           => $item->hrm_departemen_name ?? '-',
                    'foto_url'         => $fotoUrl,
                    'tanggal'          => $item->hrm_lembur_date,
                    'jam_mulai'        => substr((string) $item->hrm_lembur_start, 0, 5),
                    'jam_selesai'      => substr((string) $item->hrm_lembur_end, 0, 5),
                    'total_jam'        => (float) $item->hrm_lembur_total_hours,
                    'jenis_hari'       => $item->hrm_lembur_day_type ?? 'hari_kerja',
                    'keterangan'       => $item->hrm_lembur_keterangan ?? '-',
                    'lampiran_url'     => $lampiranUrl,
                    'status'           => $item->hrm_lembur_status ?? 'pending',
                    'catatan_approver' => $item->hrm_lembur_notes ?? null,
                    'approved_by'      => $item->hrm_lembur_approved_by ?? null,
                    'approved_at'      => $item->hrm_lembur_approved_at ?? null,
                ];
            });

        $approvedRows = $rows->where('status', 'approved');

        return response()->json([
            'success' => true,
            'data'    => $rows->values(),
            'stats'   => [
                'total'        => $rows->count(),
                'pending'      => $rows->where('status', 'pending')->count(),
                'approved'     => $approvedRows->count(),
                'rejected'     => $rows->where('status', 'rejected')->count(),
                'jam_approved' => round((float) $approvedRows->sum('total_jam'), 2),
            ],
        ]);
    }
    public function hrm_lembur_store($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        if (!Schema::hasTable('hrm_pengajuan_lembur')) {
            return response()->json(['success' => false, 'message' => 'Tabel hrm_pengajuan_lembur belum tersedia.'], 500);
        }

        $request->merge([
            'hrm_lembur_start' => substr((string) $request->input('hrm_lembur_start'), 0, 5),
            'hrm_lembur_end'   => substr((string) $request->input('hrm_lembur_end'), 0, 5),
        ]);

        $validated = $request->validate([
            'hrm_m_pegawai_code'    => 'required|string|max:50',
            'hrm_lembur_date'       => 'required|date',
            'hrm_lembur_start'      => 'required|date_format:H:i',
            'hrm_lembur_end'        => 'required|date_format:H:i',
            'hrm_lembur_day_type'   => 'nullable|in:hari_kerja,akhir_pekan,libur_nasional',
            'hrm_lembur_keterangan' => 'required|string|min:5|max:1000',
            'lampiran'              => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:3072',
        ]);

        $pegawai = DB::table('hrm_master_pegawai')
            ->where('hrm_m_pegawai_code', $validated['hrm_m_pegawai_code'])
            ->first();

        if (!$pegawai) {
            return response()->json(['success' => false, 'message' => 'Pegawai tidak ditemukan.'], 422);
        }

        $startDt = Carbon::createFromFormat('Y-m-d H:i', $validated['hrm_lembur_date'] . ' ' . $validated['hrm_lembur_start']);
        $endDt   = Carbon::createFromFormat('Y-m-d H:i', $validated['hrm_lembur_date'] . ' ' . $validated['hrm_lembur_end']);

        if ($endDt->lte($startDt)) {
            $endDt->addDay();
        }

        $menit = $startDt->diffInMinutes($endDt);
        if ($menit < 30) {
            return response()->json(['success' => false, 'message' => 'Durasi lembur minimal 30 menit.'], 422);
        }

        $totalJam = round($menit / 60, 2);

        $overlap = DB::table('hrm_pengajuan_lembur')
            ->where('hrm_m_pegawai_code', $validated['hrm_m_pegawai_code'])
            ->where('hrm_lembur_date', $validated['hrm_lembur_date'])
            ->whereIn('hrm_lembur_status', ['pending', 'approved'])
            ->exists();

        if ($overlap) {
            return response()->json([
                'success' => false,
                'message' => 'Sudah ada pengajuan lembur aktif/disetujui pada tanggal tersebut.',
            ], 422);
        }

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store('pegawai/lembur', 'public');
        }

        $kode = 'LBR-' . $startDt->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $payload = [
            'hrm_m_pegawai_code'     => $validated['hrm_m_pegawai_code'],
            'hrm_lembur_date'        => $validated['hrm_lembur_date'],
            'hrm_lembur_start'       => $validated['hrm_lembur_start'] . ':00',
            'hrm_lembur_end'         => $validated['hrm_lembur_end'] . ':00',
            'hrm_lembur_total_hours' => $totalJam,
            'hrm_lembur_keterangan'  => $validated['hrm_lembur_keterangan'],
            'hrm_lembur_status'      => 'pending',
            'created_at'             => now(),
            'updated_at'             => now(),
        ];

        if ($this->lemburHasColumn('hrm_pengajuan_lembur', 'hrm_lembur_code')) {
            $payload['hrm_lembur_code'] = $kode;
        }
        if ($this->lemburHasColumn('hrm_pengajuan_lembur', 'hrm_lembur_day_type')) {
            $payload['hrm_lembur_day_type'] = $validated['hrm_lembur_day_type'] ?? ($startDt->isSunday() ? 'akhir_pekan' : 'hari_kerja');
        }
        if ($this->lemburHasColumn('hrm_pengajuan_lembur', 'hrm_lembur_lampiran')) {
            $payload['hrm_lembur_lampiran'] = $lampiranPath;
        }

        $newId = DB::table('hrm_pengajuan_lembur')->insertGetId($payload);

        return response()->json([
            'success' => true,
            'message' => "Pengajuan lembur {$kode} ({$totalJam} jam) berhasil dikirim.",
            'id'      => $newId,
        ]);
    }
    public function hrm_lembur_detail($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response('<div class="p-4 text-danger">Akses ditolak.</div>', 403);
        }

        $lemburId = $request->input('id');
        $pkCol    = $this->resolveLemburPkColumn();

        $row = DB::table('hrm_pengajuan_lembur as l')
            ->leftJoin('hrm_master_pegawai as p', 'l.hrm_m_pegawai_code', '=', 'p.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code')
            ->select('l.*', 'p.hrm_m_pegawai_name', 'p.hrm_m_pegawai_img', 'p.hrm_m_pegawai_nip', 'pos.hrm_master_position_name')
            ->where('l.' . $pkCol, $lemburId)
            ->first();

        if (!$row) {
            return response('<div class="p-4 text-danger">Data lembur tidak ditemukan.</div>', 404);
        }

        return view('app-hrm.data-kehadiran.partials.modal-lembur-detail', [
            'row'      => $row,
            'foto_url' => $this->resolveLemburFotoUrl($row->hrm_m_pegawai_img ?? null),
        ]);
    }
    public function hrm_lembur_approve($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $pkCol = $this->resolveLemburPkColumn();

        $validated = $request->validate([
            'id'               => 'required|integer',
            'action'           => 'required|in:approve,reject',
            'catatan_approver' => 'nullable|string|max:500',
        ]);

        $row = DB::table('hrm_pengajuan_lembur')->where($pkCol, $validated['id'])->first();
        if (!$row || $row->hrm_lembur_status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Pengajuan sudah diproses atau tidak valid.'], 422);
        }

        $newStatus = $validated['action'] === 'approve' ? 'approved' : 'rejected';
        $approver  = Auth::user()->name ?? Auth::user()->userid ?? 'Admin HRM';

        DB::transaction(function () use ($row, $pkCol, $newStatus, $approver, $validated) {
            $update = [
                'hrm_lembur_status' => $newStatus,
                'updated_at'        => now(),
            ];

            if ($this->lemburHasColumn('hrm_pengajuan_lembur', 'hrm_lembur_notes')) {
                $update['hrm_lembur_notes'] = $validated['catatan_approver'] ?? null;
            }
            if ($this->lemburHasColumn('hrm_pengajuan_lembur', 'hrm_lembur_approved_by')) {
                $update['hrm_lembur_approved_by'] = $approver;
            }
            if ($this->lemburHasColumn('hrm_pengajuan_lembur', 'hrm_lembur_approved_at')) {
                $update['hrm_lembur_approved_at'] = now();
            }

            DB::table('hrm_pengajuan_lembur')->where($pkCol, $row->{$pkCol})->update($update);

            if (
                $newStatus === 'approved'
                && Schema::hasTable('hrm_absensi')
                && $this->lemburHasColumn('hrm_absensi', 'hrm_absensi_overtime_hours')
            ) {
                $totalLemburApproved = (float) DB::table('hrm_pengajuan_lembur')
                    ->where('hrm_m_pegawai_code', $row->hrm_m_pegawai_code)
                    ->where('hrm_lembur_date', $row->hrm_lembur_date)
                    ->where('hrm_lembur_status', 'approved')
                    ->sum('hrm_lembur_total_hours');

                $absensiQuery = DB::table('hrm_absensi')
                    ->where('hrm_m_pegawai_code', $row->hrm_m_pegawai_code)
                    ->whereDate('hrm_absensi_date', $row->hrm_lembur_date);

                if ($absensiQuery->exists()) {
                    $absensiQuery->update([
                        'hrm_absensi_overtime_hours' => $totalLemburApproved,
                        'updated_at'                   => now(),
                    ]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => $newStatus === 'approved' ? 'Lembur disetujui & disinkronkan ke absensi.' : 'Lembur ditolak.',
        ]);
    }
    public function hrm_lembur_cancel($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $pkCol    = $this->resolveLemburPkColumn();
        $lemburId = $request->input('id');

        $row = DB::table('hrm_pengajuan_lembur')->where($pkCol, $lemburId)->first();
        if (!$row) {
            return response()->json(['success' => false, 'message' => 'Data lembur tidak ditemukan.'], 404);
        }

        if ($row->hrm_lembur_status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan lembur berstatus pending yang dapat dibatalkan.',
            ], 422);
        }

        DB::table('hrm_pengajuan_lembur')
            ->where($pkCol, $row->{$pkCol})
            ->update([
                'hrm_lembur_status' => 'cancelled',
                'updated_at'        => now(),
            ]);

        return response()->json(['success' => true, 'message' => 'Pengajuan lembur dibatalkan.']);
    }
    private function resolveLemburPkColumn(): string
    {
        static $cachedPk = null;
        if ($cachedPk !== null) {
            return $cachedPk;
        }

        foreach (['id_hrm_pengajuan_lembur', 'id_hrm_lembur', 'id'] as $col) {
            if ($this->lemburHasColumn('hrm_pengajuan_lembur', $col)) {
                return $cachedPk = $col;
            }
        }

        return $cachedPk = 'id';
    }
    private function lemburHasColumn(string $table, string $column): bool
    {
        static $cache = [];
        $key = $table . '.' . $column;

        if (!array_key_exists($key, $cache)) {
            $cache[$key] = Schema::hasTable($table) && Schema::hasColumn($table, $column);
        }

        return $cache[$key];
    }
    private function resolveLemburFotoUrl($rawImg)
    {
        $raw = trim((string) ($rawImg ?? ''));
        if ($raw === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $raw)) {
            return $raw;
        }

        $clean = ltrim(str_replace('\\', '/', $raw), '/');
        if (strpos($clean, 'public/storage/') === 0) {
            $rel = substr($clean, strlen('public/storage/'));
        } elseif (strpos($clean, 'storage/') === 0) {
            $rel = substr($clean, strlen('storage/'));
        } elseif (strpos($clean, 'pegawai/') === 0) {
            $rel = $clean;
        } else {
            $rel = 'pegawai/profile/PA/' . basename($clean);
        }

        $segments = array_map('rawurlencode', explode('/', $rel));
        return asset('storage/' . implode('/', $segments));
    }
    // DATA ADJUSTMEN ABSENSI
    public function hrm_adjustment_absesnsi($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $pegawaiCols = ['id_hrm_m_pegawai', 'hrm_m_pegawai_code', 'hrm_m_pegawai_name'];
        if ($this->adjHasColumn('hrm_master_pegawai', 'hrm_m_pegawai_img')) {
            $pegawaiCols[] = 'hrm_m_pegawai_img';
        }

        $list_pegawai = DB::table('hrm_master_pegawai')
            ->select($pegawaiCols)
            ->orderBy('hrm_m_pegawai_name', 'asc')
            ->get();

        $bulan = (int) date('m');
        $tahun = (int) date('Y');

        $summary = [
            'total'    => 0,
            'pending'  => 0,
            'approved' => 0,
            'rejected' => 0,
        ];

        if (Schema::hasTable('hrm_adjustment_absensi')) {
            $base = DB::table('hrm_adjustment_absensi')
                ->whereMonth('tanggal_absensi', $bulan)
                ->whereYear('tanggal_absensi', $tahun);

            $summary['total']    = (clone $base)->count();
            $summary['pending']  = (clone $base)->where('status', 'pending')->count();
            $summary['approved'] = (clone $base)->where('status', 'approved')->count();
            $summary['rejected'] = (clone $base)->where('status', 'rejected')->count();
        }

        return view('app-hrm.data-kehadiran.adjustment-absensi', [
            'akses'        => $akses,
            'code'         => $id,
            'list_pegawai' => $list_pegawai,
            'summary'      => $summary,
        ]);
    }
    public function hrm_adjustment_absensi_data($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        if (!Schema::hasTable('hrm_adjustment_absensi')) {
            return response()->json([
                'success' => true,
                'data'    => [],
                'stats'   => ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0],
            ]);
        }

        $hasDeptCol = $this->adjHasColumn('hrm_master_pegawai', 'hrm_departemen_code')
            && Schema::hasTable('hrm_departemen');

        $query = DB::table('hrm_adjustment_absensi as a')
            ->leftJoin('hrm_master_pegawai as p', 'a.hrm_m_pegawai_code', '=', 'p.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code');

        if ($hasDeptCol) {
            $query->leftJoin('hrm_departemen as d', 'p.hrm_departemen_code', '=', 'd.hrm_departemen_code');
        }

        if ($request->filled('pegawai_code')) {
            $query->where('a.hrm_m_pegawai_code', $request->pegawai_code);
        }
        if ($request->filled('tipe')) {
            $query->where('a.tipe_adjustment', $request->tipe);
        }
        if ($request->filled('status')) {
            $query->where('a.status', $request->status);
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('a.tanggal_absensi', (int) $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->whereYear('a.tanggal_absensi', (int) $request->tahun);
        }

        $selects = [
            'a.*',
            'p.hrm_m_pegawai_name',
            'p.hrm_m_pegawai_img',
            'p.hrm_m_pegawai_nip',
            'pos.hrm_master_position_name',
        ];
        if ($hasDeptCol) {
            $selects[] = 'd.hrm_departemen_name';
        }

        $rows = $query->select($selects)
            ->orderByRaw("CASE WHEN a.status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('a.tanggal_absensi')
            ->orderByDesc('a.id_hrm_adjustment_absensi')
            ->get()
            ->map(function ($item) {
                $pk = $item->id_hrm_adjustment_absensi ?? ($item->id ?? null);
                $fotoUrl = $this->resolveAdjFotoUrl($item->hrm_m_pegawai_img ?? null);

                $lampiranUrl = !empty($item->lampiran_path)
                    ? asset('storage/' . ltrim(str_replace('\\', '/', $item->lampiran_path), '/'))
                    : null;

                return [
                    'id'               => $pk,
                    'kode_adjustment'  => $item->hrm_adjustment_code ?? ('ADJ-' . $pk),
                    'absensi_code'     => $item->hrm_absensi_code ?? '-',
                    'pegawai_code'     => $item->hrm_m_pegawai_code,
                    'pegawai_name'     => $item->hrm_m_pegawai_name ?? '-',
                    'pegawai_nip'      => $item->hrm_m_pegawai_nip ?? '-',
                    'jabatan'          => $item->hrm_master_position_name ?? '-',
                    'divisi'           => $item->hrm_departemen_name ?? '-',
                    'foto_url'         => $fotoUrl,
                    'tanggal_absensi'  => $item->tanggal_absensi,
                    'tipe_adjustment'  => $item->tipe_adjustment,
                    'old_in'           => $item->old_in ? substr((string) $item->old_in, 11, 5) : '-',
                    'old_out'          => $item->old_out ? substr((string) $item->old_out, 11, 5) : '-',
                    'old_status'       => $item->old_status ?? 'belum ada',
                    'new_in'           => $item->new_in ? substr((string) $item->new_in, 11, 5) : '-',
                    'new_out'          => $item->new_out ? substr((string) $item->new_out, 11, 5) : '-',
                    'new_status'       => $item->new_status,
                    'work_hours'       => (float) ($item->work_hours ?? 0),
                    'late_minutes'     => (int) ($item->late_minutes ?? 0),
                    'overtime_hours'   => (float) ($item->overtime_hours ?? 0),
                    'alasan'           => $item->alasan ?? '-',
                    'lampiran_url'     => $lampiranUrl,
                    'status'           => $item->status,
                    'catatan_approver' => $item->catatan_approver ?? null,
                    'approved_by'      => $item->approved_by ?? null,
                    'approved_at'      => $item->approved_at ?? null,
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $rows->values(),
            'stats'   => [
                'total'    => $rows->count(),
                'pending'  => $rows->where('status', 'pending')->count(),
                'approved' => $rows->where('status', 'approved')->count(),
                'rejected' => $rows->where('status', 'rejected')->count(),
            ],
        ]);
    }
    public function hrm_adjustment_absensi_store($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        if (!Schema::hasTable('hrm_adjustment_absensi')) {
            return response()->json([
                'success' => false,
                'message' => 'Tabel hrm_adjustment_absensi belum tersedia. Jalankan SQL/migrasi terlebih dahulu.',
            ], 500);
        }

        $validated = $request->validate([
            'hrm_m_pegawai_code' => 'required|string|max:50',
            'tanggal_absensi'    => 'required|date',
            'tipe_adjustment'    => 'required|in:input_manual,koreksi_jam,ubah_status,lupa_absen_in,lupa_absen_out',
            'shift_code'         => 'nullable|string|max:50',
            'jam_in'             => 'nullable|date_format:H:i',
            'jam_out'            => 'nullable|date_format:H:i',
            'new_status'         => 'required|in:hadir,terlambat,dinas_luar,izin,sakit,cuti,alpa',
            'late_minutes'       => 'nullable|integer|min:0|max:1440',
            'early_leave_minutes' => 'nullable|integer|min:0|max:1440',
            'overtime_hours'     => 'nullable|numeric|min:0|max:24',
            'alasan'             => 'required|string|min:5|max:1000',
            'lampiran'           => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:3072',
        ]);

        $pegawai = DB::table('hrm_master_pegawai')
            ->where('hrm_m_pegawai_code', $validated['hrm_m_pegawai_code'])
            ->first();

        if (!$pegawai) {
            return response()->json(['success' => false, 'message' => 'Data pegawai tidak ditemukan.'], 422);
        }

        // Cegah pengajuan pending ganda untuk pegawai & tanggal yang sama
        $dupPending = DB::table('hrm_adjustment_absensi')
            ->where('hrm_m_pegawai_code', $validated['hrm_m_pegawai_code'])
            ->whereDate('tanggal_absensi', $validated['tanggal_absensi'])
            ->where('status', 'pending')
            ->exists();

        if ($dupPending) {
            return response()->json([
                'success' => false,
                'message' => 'Masih ada pengajuan adjustment berstatus pending pada tanggal tersebut.',
            ], 422);
        }

        // Ambil snapshot data absensi eksisting jika ada
        $existingAbsensi = null;
        if (Schema::hasTable('hrm_absensi')) {
            $existingAbsensi = DB::table('hrm_absensi')
                ->where('hrm_m_pegawai_code', $validated['hrm_m_pegawai_code'])
                ->whereDate('hrm_absensi_date', $validated['tanggal_absensi'])
                ->first();
        }

        $tgl = $validated['tanggal_absensi'];
        $newIn = !empty($validated['jam_in']) ? ($tgl . ' ' . $validated['jam_in'] . ':00') : null;
        $newOut = null;

        if (!empty($validated['jam_out'])) {
            $inCarbon  = Carbon::parse($newIn ?: ($tgl . ' 08:00:00'));
            $outCarbon = Carbon::createFromFormat('Y-m-d H:i', $tgl . ' ' . $validated['jam_out']);
            if ($outCarbon->lte($inCarbon)) {
                $outCarbon->addDay();
            }
            $newOut = $outCarbon->format('Y-m-d H:i:s');
        }

        // Kalkulasi jam kerja otomatis jika jam_in dan jam_out tersedia
        $workHours = 0.00;
        if ($newIn && $newOut) {
            $menitKerja = Carbon::parse($newIn)->diffInMinutes(Carbon::parse($newOut));
            // Potongan istirahat 60 menit jika durasi >= 5 jam (opsional sesuai kebijakan)
            if ($menitKerja >= 300) {
                $menitKerja -= 60;
            }
            $workHours = round(max(0, $menitKerja) / 60, 2);
        }

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store('pegawai/adjustment-absensi', 'public');
        }

        $kodeAdj = 'ADJ-' . Carbon::parse($tgl)->format('Ymd') . '-' . strtoupper(Str::random(4));

        $newId = DB::table('hrm_adjustment_absensi')->insertGetId([
            'hrm_adjustment_code' => $kodeAdj,
            'hrm_absensi_code'    => $existingAbsensi ? $existingAbsensi->hrm_absensi_code : null,
            'hrm_m_pegawai_code'  => $validated['hrm_m_pegawai_code'],
            'tanggal_absensi'     => $tgl,
            'tipe_adjustment'     => $validated['tipe_adjustment'],
            'shift_code'          => $validated['shift_code'] ?? ($existingAbsensi->hrm_absensi_shift_code ?? null),
            'old_in'              => $existingAbsensi->hrm_absensi_in ?? null,
            'old_out'             => $existingAbsensi->hrm_absensi_out ?? null,
            'old_status'          => $existingAbsensi->hrm_absensi_status ?? null,
            'new_in'              => $newIn,
            'new_out'             => $newOut,
            'new_status'          => $validated['new_status'],
            'late_minutes'        => (int) ($validated['late_minutes'] ?? 0),
            'early_leave_minutes' => (int) ($validated['early_leave_minutes'] ?? 0),
            'overtime_hours'      => round((float) ($validated['overtime_hours'] ?? 0), 2),
            'work_hours'          => $workHours,
            'alasan'              => $validated['alasan'],
            'lampiran_path'       => $lampiranPath,
            'status'              => 'pending',
            'created_by'          => Auth::user()->userid ?? Auth::id() ?? 'system',
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Pengajuan adjustment {$kodeAdj} berhasil disimpan dan menunggu persetujuan.",
            'id'      => $newId,
        ]);
    }
    public function hrm_adjustment_absensi_detail($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response('<div class="p-4 text-danger">Akses ditolak.</div>', 403);
        }

        $adjId = $request->input('id');
        $row = DB::table('hrm_adjustment_absensi as a')
            ->leftJoin('hrm_master_pegawai as p', 'a.hrm_m_pegawai_code', '=', 'p.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code')
            ->select('a.*', 'p.hrm_m_pegawai_name', 'p.hrm_m_pegawai_img', 'p.hrm_m_pegawai_nip', 'pos.hrm_master_position_name')
            ->where('a.id_hrm_adjustment_absensi', $adjId)
            ->first();

        if (!$row) {
            return response('<div class="p-4 text-danger">Data adjustment tidak ditemukan.</div>', 404);
        }

        return view('app-hrm.data-kehadiran.partials.modal-adjustment-detail', [
            'row'      => $row,
            'foto_url' => $this->resolveAdjFotoUrl($row->hrm_m_pegawai_img ?? null),
        ]);
    }
    public function hrm_adjustment_absensi_approve($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'id'               => 'required|integer',
            'action'           => 'required|in:approve,reject',
            'catatan_approver' => 'nullable|string|max:500',
        ]);

        $row = DB::table('hrm_adjustment_absensi')
            ->where('id_hrm_adjustment_absensi', $validated['id'])
            ->first();

        if (!$row || $row->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Pengajuan sudah diproses atau tidak valid.'], 422);
        }

        $newStatus = $validated['action'] === 'approve' ? 'approved' : 'rejected';
        $approver  = Auth::user()->name ?? Auth::user()->userid ?? 'Admin HRM';
        $absensiCodeFinal = $row->hrm_absensi_code;

        DB::transaction(function () use ($row, $newStatus, $approver, $validated, &$absensiCodeFinal) {
            if ($newStatus === 'approved' && Schema::hasTable('hrm_absensi')) {
                $existing = DB::table('hrm_absensi')
                    ->where('hrm_m_pegawai_code', $row->hrm_m_pegawai_code)
                    ->whereDate('hrm_absensi_date', $row->tanggal_absensi)
                    ->first();

                $noteText = 'Adjustment ' . $row->hrm_adjustment_code . ': ' . $row->alasan;

                if ($existing) {
                    $absensiCodeFinal = $existing->hrm_absensi_code;
                    $updateAbs = [
                        'hrm_absensi_status'              => $row->new_status,
                        'hrm_absensi_late_minutes'        => (int) $row->late_minutes,
                        'hrm_absensi_early_leave_minutes' => (int) $row->early_leave_minutes,
                        'hrm_absensi_overtime_hours'      => (float) $row->overtime_hours,
                        'hrm_absensi_work_hours'          => (float) $row->work_hours,
                        'hrm_absensi_notes'               => $existing->hrm_absensi_notes ? ($existing->hrm_absensi_notes . ' | ' . $noteText) : $noteText,
                        'updated_at'                      => now(),
                    ];

                    if (!empty($row->shift_code)) {
                        $updateAbs['hrm_absensi_shift_code'] = $row->shift_code;
                    }
                    if (!empty($row->new_in)) {
                        $updateAbs['hrm_absensi_in'] = $row->new_in;
                    }
                    if (!empty($row->new_out)) {
                        $updateAbs['hrm_absensi_out'] = $row->new_out;
                    }

                    DB::table('hrm_absensi')
                        ->where('id_hrm_absensi', $existing->id_hrm_absensi)
                        ->update($updateAbs);
                } else {
                    $absensiCodeFinal = 'ABS-' . Carbon::parse($row->tanggal_absensi)->format('Ymd') . '-' . strtoupper(Str::random(6));

                    DB::table('hrm_absensi')->insert([
                        'hrm_absensi_code'                => $absensiCodeFinal,
                        'hrm_m_pegawai_code'              => $row->hrm_m_pegawai_code,
                        'hrm_absensi_date'                => $row->tanggal_absensi,
                        'hrm_absensi_in'                  => $row->new_in,
                        'hrm_absensi_out'                 => $row->new_out,
                        'hrm_absensi_shift_code'          => $row->shift_code,
                        'hrm_absensi_late_minutes'        => (int) $row->late_minutes,
                        'hrm_absensi_early_leave_minutes' => (int) $row->early_leave_minutes,
                        'hrm_absensi_overtime_hours'      => (float) $row->overtime_hours,
                        'hrm_absensi_work_hours'          => (float) $row->work_hours,
                        'hrm_absensi_status'              => $row->new_status,
                        'hrm_absensi_notes'               => $noteText,
                        'created_at'                      => now(),
                        'updated_at'                      => now(),
                    ]);
                }
            }

            DB::table('hrm_adjustment_absensi')
                ->where('id_hrm_adjustment_absensi', $row->id_hrm_adjustment_absensi)
                ->update([
                    'hrm_absensi_code' => $absensiCodeFinal,
                    'status'           => $newStatus,
                    'catatan_approver' => $validated['catatan_approver'] ?? null,
                    'approved_by'      => $approver,
                    'approved_at'      => now(),
                    'updated_at'       => now(),
                ]);
        });

        return response()->json([
            'success' => true,
            'message' => $newStatus === 'approved'
                ? 'Adjustment disetujui & berhasil diterapkan ke tabel hrm_absensi.'
                : 'Adjustment telah ditolak.',
        ]);
    }
    public function hrm_adjustment_absensi_cancel($akses, $id, Request $request)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $adjId = $request->input('id');
        $row = DB::table('hrm_adjustment_absensi')
            ->where('id_hrm_adjustment_absensi', $adjId)
            ->first();

        if (!$row) {
            return response()->json(['success' => false, 'message' => 'Data adjustment tidak ditemukan.'], 404);
        }

        if ($row->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan berstatus pending yang dapat dibatalkan.',
            ], 422);
        }

        DB::table('hrm_adjustment_absensi')
            ->where('id_hrm_adjustment_absensi', $adjId)
            ->update([
                'status'     => 'cancelled',
                'updated_at' => now(),
            ]);

        return response()->json(['success' => true, 'message' => 'Pengajuan adjustment dibatalkan.']);
    }
    private function adjHasColumn($table, $column)
    {
        static $cache = array();
        $key = $table . '.' . $column;
        if (!array_key_exists($key, $cache)) {
            $cache[$key] = Schema::hasTable($table) && Schema::hasColumn($table, $column);
        }
        return $cache[$key];
    }
    private function resolveAdjFotoUrl($rawImg)
    {
        $raw = trim((string) ($rawImg ?? ''));
        if ($raw === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $raw)) {
            return $raw;
        }

        $clean = ltrim(str_replace('\\', '/', $raw), '/');
        if (strpos($clean, 'public/storage/') === 0) {
            $rel = substr($clean, strlen('public/storage/'));
        } elseif (strpos($clean, 'storage/') === 0) {
            $rel = substr($clean, strlen('storage/'));
        } elseif (strpos($clean, 'pegawai/') === 0) {
            $rel = $clean;
        } else {
            $rel = 'pegawai/profile/PA/' . basename($clean);
        }

        $segments = array_map('rawurlencode', explode('/', $rel));
        return asset('storage/' . implode('/', $segments));
    }
    // REQUEST JADWAL KARYAWAN
    private array $fallbackShiftOptions = [
        'P'   => 'Pagi (07:00 - 14:00)',
        'S'   => 'Siang (14:00 - 21:00)',
        'M'   => 'Malam (21:00 - 07:00)',
        'LR'  => 'Lembur (09:00 - 17:00)',
        'OC'  => 'On Call (17:00 - 07:00)',
        'OFF' => 'Libur / Off',
        'CT'  => 'Cuti Tahunan',
    ];

    private array $fallbackShiftTimes = [
        'P'   => ['start' => '07:00:00', 'end' => '14:00:00', 'is_off' => 0],
        'S'   => ['start' => '14:00:00', 'end' => '21:00:00', 'is_off' => 0],
        'M'   => ['start' => '21:00:00', 'end' => '07:00:00', 'is_off' => 0],
        'LR'  => ['start' => '09:00:00', 'end' => '17:00:00', 'is_off' => 0],
        'OC'  => ['start' => '17:00:00', 'end' => '07:00:00', 'is_off' => 0],
        'OFF' => ['start' => null,       'end' => null,       'is_off' => 1],
        'CT'  => ['start' => null,       'end' => null,       'is_off' => 1],
    ];
    protected function getShiftRowsFromDb()
    {
        if (!Schema::hasTable('hrm_shift_codes')) {
            return collect();
        }

        return DB::table('hrm_shift_codes')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('shift_code')
            ->get();
    }
    protected function getShiftOptionsFromDb(): array
    {
        $rows = $this->getShiftRowsFromDb();
        if ($rows->isEmpty()) {
            return $this->fallbackShiftOptions;
        }

        $options = [];
        foreach ($rows as $row) {
            $code  = strtoupper(trim((string) $row->shift_code));
            $label = (string) $row->shift_name;
            if (!empty($row->start_time) && !empty($row->end_time)) {
                $label .= ' (' . substr($row->start_time, 0, 5) . ' - ' . substr($row->end_time, 0, 5) . ')';
            }
            $options[$code] = $label;
        }

        return $options;
    }
    protected function getShiftStylesFromDb(): array
    {
        $rows = $this->getShiftRowsFromDb();
        if ($rows->isEmpty()) {
            return [
                'OFF' => ['color_bg' => '#e11d48', 'color_text' => '#ffffff', 'is_off' => 1, 'label' => 'Libur / Off'],
                'L'   => ['color_bg' => '#e11d48', 'color_text' => '#ffffff', 'is_off' => 1, 'label' => 'Libur'],
                'CT'  => ['color_bg' => '#0284c7', 'color_text' => '#ffffff', 'is_off' => 1, 'label' => 'Cuti'],
                'I'   => ['color_bg' => '#7c3aed', 'color_text' => '#ffffff', 'is_off' => 1, 'label' => 'Izin'],
                'M'   => ['color_bg' => '#86efac', 'color_text' => '#052e16', 'is_off' => 0, 'label' => 'Malam'],
                'LR'  => ['color_bg' => '#fed7aa', 'color_text' => '#431407', 'is_off' => 0, 'label' => 'Lembur'],
                'OC'  => ['color_bg' => '#fef08a', 'color_text' => '#422006', 'is_off' => 0, 'label' => 'On Call'],
            ];
        }

        $styles = [];
        foreach ($rows as $row) {
            $code = strtoupper(trim((string) $row->shift_code));
            $jam  = (!empty($row->start_time) && !empty($row->end_time))
                ? ' (' . substr($row->start_time, 0, 5) . '-' . substr($row->end_time, 0, 5) . ')'
                : '';

            $styles[$code] = [
                'color_bg'       => $row->color_bg ?: '#ffffff',
                'color_text'     => $row->color_text ?: '#0f172a',
                'is_off'         => (int) $row->is_off,
                'cross_midnight' => (int) $row->cross_midnight,
                'start_time'     => $row->start_time,
                'end_time'       => $row->end_time,
                'label'          => $row->shift_name . $jam,
            ];
        }

        return $styles;
    }
    protected function resolveShiftMeta(string $shiftCode): array
    {
        $code = strtoupper(trim($shiftCode));

        if (Schema::hasTable('hrm_shift_codes')) {
            $row = DB::table('hrm_shift_codes')
                ->where('shift_code', $code)
                ->where('is_active', 1)
                ->first(['start_time', 'end_time', 'is_off']);

            if ($row) {
                $isOff = (int) $row->is_off === 1 ? 1 : 0;
                return [
                    'start'  => $isOff ? null : $row->start_time,
                    'end'    => $isOff ? null : $row->end_time,
                    'is_off' => $isOff,
                ];
            }
        }

        return $this->fallbackShiftTimes[$code] ?? ['start' => null, 'end' => null, 'is_off' => 0];
    }
    protected function isOffShiftCode(string $shiftCode): bool
    {
        $code = strtoupper(trim($shiftCode));
        if (Schema::hasTable('hrm_shift_codes')) {
            $row = DB::table('hrm_shift_codes')
                ->where('shift_code', $code)
                ->first(['is_off']);
            if ($row) {
                return (int) $row->is_off === 1;
            }
        }

        return in_array($code, ['OFF', 'L', 'CT', 'I'], true);
    }
    public function setting_jadwal_request(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $now          = Carbon::now();
        $currentMonth = $now->format('Y-m');
        $nextMonth    = $now->copy()->addMonth()->format('Y-m');

        $allowedPeriods = [];
        $cursor         = $now->copy()->addMonth()->startOfMonth();
        $endOfYear      = $now->copy()->endOfYear()->startOfMonth();

        if ($cursor->gt($endOfYear)) {
            $allowedPeriods[] = $cursor->format('Y-m');
        } else {
            while ($cursor->lte($endOfYear)) {
                $allowedPeriods[] = $cursor->format('Y-m');
                $cursor->addMonth();
            }
        }

        $requestedPeriod = (string) $request->get('period', $allowedPeriods[0]);
        $period          = in_array($requestedPeriod, $allowedPeriods, true)
            ? $requestedPeriod
            : $allowedPeriods[0];

        $statusFilter = (string) $request->get('status', '');
        $deptFilter   = (string) $request->get('departemen', '');

        $departemens = DB::table('hrm_departemen')
            ->select('hrm_departemen_code', 'hrm_departemen_name', 'hrm_departemen_lokasi')
            ->orderBy('hrm_departemen_name')
            ->get();

        $pegawaiQuery = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_departemen as d', 'd.hrm_departemen_code', '=', 'p.hrm_departemen_code')
            ->select(
                'p.id_hrm_m_pegawai',
                'p.hrm_m_pegawai_code',
                'p.hrm_m_pegawai_nip',
                'p.hrm_m_pegawai_name',
                'p.hrm_departemen_code',
                'p.hrm_m_jam_kerja_code',
                'p.hrm_m_pegawai_status',
                'd.hrm_departemen_name'
            )
            ->where(function ($q) {
                $q->whereNull('p.hrm_m_pegawai_status')
                    ->orWhereRaw('LOWER(p.hrm_m_pegawai_status) IN (?, ?)', ['aktif', 'active']);
            });

        if ($deptFilter !== '') {
            $pegawaiQuery->where('p.hrm_departemen_code', $deptFilter);
        }

        $employees = $pegawaiQuery->orderBy('p.hrm_m_pegawai_name')->get();

        $reqQuery = DB::table('hrm_schedule_requests as r')
            ->leftJoin('hrm_master_pegawai as p', 'p.hrm_m_pegawai_code', '=', 'r.hrm_m_pegawai_code')
            ->leftJoin('hrm_departemen as d', 'd.hrm_departemen_code', '=', 'p.hrm_departemen_code')
            ->select(
                'r.*',
                'p.hrm_m_pegawai_name as employee_name',
                'p.hrm_m_pegawai_nip as employee_nip',
                'p.hrm_departemen_code',
                'd.hrm_departemen_name as employee_divisi'
            )
            ->where('r.target_period', $period);

        if ($deptFilter !== '') {
            $reqQuery->where('p.hrm_departemen_code', $deptFilter);
        }

        if (in_array($statusFilter, ['draft', 'submitted', 'approved', 'rejected', 'cancelled'], true)) {
            $reqQuery->where('r.status', $statusFilter);
        }

        $requests = $reqQuery->orderByDesc('r.work_date')->orderBy('p.hrm_m_pegawai_name')->get();

        $periodCarbon = Carbon::createFromFormat('Y-m', $period);
        $startDate    = $periodCarbon->copy()->startOfMonth();
        $endDate      = $periodCarbon->copy()->endOfMonth();
        $daysInMonth  = $periodCarbon->daysInMonth;

        $periodDates = [];
        foreach (CarbonPeriod::create($startDate, $endDate) as $d) {
            $periodDates[] = $d->format('Y-m-d');
        }

        $existingSchedules = DB::table('hrm_schedules')
            ->where('schedule_period', $period)
            ->when($deptFilter !== '', function ($q) use ($deptFilter) {
                $q->where('hrm_departemen_code', $deptFilter);
            })
            ->get()
            ->groupBy('hrm_m_pegawai_code');

        $requestsByPegawai = $requests->groupBy('hrm_m_pegawai_code');

        $matrixRows = $employees->map(function ($emp) use ($existingSchedules, $requestsByPegawai, $period, $daysInMonth) {
            $code     = (string) $emp->hrm_m_pegawai_code;
            $schedMap = [];

            foreach (($existingSchedules->get($code) ?? collect()) as $sc) {
                $day = (int) Carbon::parse($sc->schedule_date)->format('j');
                $schedMap[$day] = [
                    'code'   => strtoupper((string) $sc->shift_code),
                    'source' => 'schedule',
                    'status' => 'applied',
                    'notes'  => $sc->notes,
                ];
            }

            foreach (($requestsByPegawai->get($code) ?? collect()) as $req) {
                if ($req->status === 'cancelled' || $req->status === 'rejected') {
                    continue;
                }
                $day = (int) Carbon::parse($req->work_date)->format('j');
                if ((int) $req->applied_to_schedule === 0) {
                    $schedMap[$day] = [
                        'code'   => strtoupper((string) $req->shift_code),
                        'source' => 'request',
                        'status' => $req->status,
                        'notes'  => $req->reason,
                    ];
                }
            }

            $rekap = ['P' => 0, 'S' => 0, 'M' => 0, 'LR' => 0, 'OC' => 0];
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $cellCode = $schedMap[$d]['code'] ?? '';
                if ($cellCode === '') {
                    continue;
                }
                foreach (array_keys($rekap) as $key) {
                    if (strpos($cellCode, $key) !== false) {
                        $rekap[$key]++;
                    }
                }
            }

            return (object) [
                'id'          => $emp->id_hrm_m_pegawai,
                'employee_id' => $emp->id_hrm_m_pegawai,
                'code'        => $code,
                'name'        => $emp->hrm_m_pegawai_name,
                'dept'        => $emp->hrm_departemen_name ?? '-',
                'days'        => $schedMap,
                'rekap'       => $rekap,
                'period'      => $period,
            ];
        });

        $summary = [
            'total'     => $requests->count(),
            'submitted' => $requests->where('status', 'submitted')->count(),
            'approved'  => $requests->where('status', 'approved')->count(),
            'rejected'  => $requests->where('status', 'rejected')->count(),
            'applied'   => $requests->where('applied_to_schedule', 1)->count(),
        ];

        $shiftOptions = $this->getShiftOptionsFromDb();
        $shiftStyles  = $this->getShiftStylesFromDb();

        return view('app-hrm.data-kehadiran.setting-jadwal.request-jadwal', [
            'akses'               => $akses,
            'code'                => $id,
            'period'              => $period,
            'currentMonth'        => $currentMonth,
            'nextMonth'           => $nextMonth,
            'allowedPeriods'      => $allowedPeriods,
            'statusFilter'        => $statusFilter,
            'deptFilter'          => $deptFilter,
            'departemens'         => $departemens,
            'employees'           => $employees,
            'requests'            => $requests,
            'periodDates'         => $periodDates,
            'daysInMonth'         => $daysInMonth,
            'matrixRows'          => $matrixRows,
            'shiftOptions'        => $shiftOptions,
            'shiftStyles'         => $shiftStyles,
            'isSubmissionAllowed' => true,
            'summary'             => $summary,
        ]);
    }
    public function setting_jadwal_request_save_setting(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $validated = $request->validate([
            'target_period'          => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'cutoff_at'              => ['required', 'date'],
            'max_off_days'           => ['required', 'integer', 'min:0', 'max:20'],
            'allow_overtime_request' => ['nullable', 'boolean'],
            'is_open'                => ['nullable', 'boolean'],
            'notes'                  => ['nullable', 'string', 'max:255'],
        ]);

        $userId = Auth::id();
        $cutoffFormatted = Carbon::parse($validated['cutoff_at'])->format('Y-m-d H:i:s');

        $existing = DB::table('hrm_schedule_request_settings')
            ->where('target_period', $validated['target_period'])
            ->first();

        DB::table('hrm_schedule_request_settings')->updateOrInsert(
            ['target_period' => $validated['target_period']],
            [
                'cutoff_at'              => $cutoffFormatted,
                'max_off_days'           => (int) $validated['max_off_days'],
                'allow_overtime_request' => !empty($validated['allow_overtime_request']) ? 1 : 0,
                'is_open'                => !empty($validated['is_open']) ? 1 : 0,
                'notes'                  => $validated['notes'] ?? null,
                'updated_by'             => $userId,
                'updated_at'             => now(),
                'created_at'             => $existing ? $existing->created_at : now(),
            ]
        );

        return redirect()
            ->route('setting_jadwal_request', ['akses' => $akses, 'id' => $id, 'period' => $validated['target_period']])
            ->with('success', 'Pengaturan periode request jadwal ' . $validated['target_period'] . ' berhasil disimpan.');
    }
    public function setting_jadwal_request_submit(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $validated = $request->validate([
            'hrm_m_pegawai_code' => ['required', 'string', 'max:50', 'exists:hrm_master_pegawai,hrm_m_pegawai_code'],
            'target_period'      => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'work_date'          => ['required', 'date'],
            'shift_code'         => ['required', 'string', 'max:20'],
            'reason'             => ['nullable', 'string', 'max:255'],
            'action_mode'        => ['nullable', 'in:draft,submitted'],
        ]);

        $period      = $this->normalizePeriod($validated['target_period']);
        $workDate    = Carbon::parse($validated['work_date']);
        $pegawaiCode = trim($validated['hrm_m_pegawai_code']);
        $shiftCode   = strtoupper(trim($validated['shift_code']));

        if ($workDate->format('Y-m') !== $period) {
            return back()->withInput()->withErrors([
                'work_date' => 'Tanggal harus berada dalam periode ' . $period . '.',
            ]);
        }

        // Validasi kode shift ke tabel master hrm_shift_codes jika tersedia
        $shiftMaster = null;
        if (Schema::hasTable('hrm_shift_codes')) {
            $shiftMaster = DB::table('hrm_shift_codes')
                ->where('shift_code', $shiftCode)
                ->first();

            if (!$shiftMaster) {
                return back()->withInput()->withErrors([
                    'shift_code' => 'Kode shift ' . $shiftCode . ' tidak terdaftar di master jam shift.',
                ]);
            }

            if ((int) $shiftMaster->is_active !== 1) {
                return back()->withInput()->withErrors([
                    'shift_code' => 'Kode shift ' . $shiftCode . ' sedang nonaktif.',
                ]);
            }
        }

        if (Schema::hasTable('hrm_schedule_request_settings')) {
            $setting = DB::table('hrm_schedule_request_settings')
                ->where('target_period', $period)
                ->first();

            if ($setting) {
                $isOpen       = (int) $setting->is_open === 1;
                $beforeCutoff = empty($setting->cutoff_at)
                    || Carbon::now()->lessThanOrEqualTo(Carbon::parse($setting->cutoff_at));

                if (!$isOpen || !$beforeCutoff) {
                    return back()->withInput()->withErrors([
                        'target_period' => 'Periode request ' . $period . ' sudah ditutup atau melewati batas cutoff.',
                    ]);
                }

                // Cek batas hari OFF/Libur berdasarkan is_off di hrm_shift_codes (fallback ke OFF/L/CT/I)
                $isOffShift = $shiftMaster
                    ? ((int) $shiftMaster->is_off === 1)
                    : in_array($shiftCode, ['OFF', 'L', 'CT', 'I'], true);

                if ($isOffShift) {
                    $existingCodes = DB::table('hrm_schedule_requests')
                        ->where('hrm_m_pegawai_code', $pegawaiCode)
                        ->where('target_period', $period)
                        ->where('work_date', '!=', $workDate->format('Y-m-d'))
                        ->whereIn('status', ['draft', 'submitted', 'approved'])
                        ->pluck('shift_code');

                    $offMap = Schema::hasTable('hrm_shift_codes')
                        ? DB::table('hrm_shift_codes')->pluck('is_off', 'shift_code')->map(function ($v) {
                            return (int) $v === 1;
                        })->all()
                        : [];

                    $offCount = $existingCodes->filter(function ($code) use ($offMap) {
                        $c = strtoupper(trim((string) $code));
                        if (array_key_exists($c, $offMap)) {
                            return $offMap[$c];
                        }
                        return in_array($c, ['OFF', 'L', 'CT', 'I'], true);
                    })->count();

                    if (($offCount + 1) > (int) $setting->max_off_days) {
                        return back()->withInput()->withErrors([
                            'shift_code' => 'Batas maksimal hari OFF/Libur (' . $setting->max_off_days . ' hari) untuk periode ' . $period . ' terlampaui.',
                        ]);
                    }
                }
            }
        }

        $pegawai = DB::table('hrm_master_pegawai')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->first(['id_hrm_m_pegawai', 'hrm_m_pegawai_code']);

        $existing = DB::table('hrm_schedule_requests')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->where('work_date', $workDate->format('Y-m-d'))
            ->first();

        $status = $validated['action_mode'] ?? 'submitted';

        DB::table('hrm_schedule_requests')->updateOrInsert(
            [
                'hrm_m_pegawai_code' => $pegawaiCode,
                'work_date'          => $workDate->format('Y-m-d'),
            ],
            [
                'employee_id'         => $pegawai ? $pegawai->id_hrm_m_pegawai : null,
                'target_period'       => $period,
                'shift_code'          => $shiftCode,
                'reason'              => $validated['reason'] ?? null,
                'status'              => $status,
                'applied_to_schedule' => 0,
                'updated_at'          => now(),
                'created_at'          => $existing ? $existing->created_at : now(),
            ]
        );

        return redirect()
            ->route('setting_jadwal_request', ['akses' => $akses, 'id' => $id, 'period' => $period])
            ->with('success', 'Request jadwal berhasil disimpan.');
    }
    public function setting_jadwal_request_apply(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $period = $this->normalizePeriod($request->input('target_period', Carbon::now()->addMonth()->format('Y-m')));
        $user   = Auth::user();
        $actor  = $user ? ($user->fullname ?? $user->name ?? (string) Auth::id()) : 'system';

        $approvedRows = DB::table('hrm_schedule_requests as r')
            ->leftJoin('hrm_master_pegawai as p', 'p.hrm_m_pegawai_code', '=', 'r.hrm_m_pegawai_code')
            ->select('r.*', 'p.id_hrm_m_pegawai', 'p.hrm_departemen_code')
            ->where('r.target_period', $period)
            ->where('r.status', 'approved')
            ->where('r.applied_to_schedule', 0)
            ->get();

        if ($approvedRows->isEmpty()) {
            return back()->with('success', 'Tidak ada request approved baru untuk diterapkan ke jadwal ' . $period . '.');
        }

        // Ambil semua definisi jam shift sekali saja agar tidak query berulang di dalam loop
        $shiftLookup = [];
        if (Schema::hasTable('hrm_shift_codes')) {
            $shiftRows = DB::table('hrm_shift_codes')
                ->get(['shift_code', 'start_time', 'end_time', 'is_off', 'is_active']);

            foreach ($shiftRows as $sRow) {
                $code = strtoupper(trim((string) $sRow->shift_code));
                $isOff = (int) $sRow->is_off === 1 ? 1 : 0;
                $shiftLookup[$code] = [
                    'start'  => $isOff ? null : $sRow->start_time,
                    'end'    => $isOff ? null : $sRow->end_time,
                    'is_off' => $isOff,
                ];
            }
        }

        $appliedCount     = 0;
        $skippedCutiCount = 0;

        DB::transaction(function () use ($approvedRows, $shiftLookup, $actor, &$appliedCount, &$skippedCutiCount) {
            foreach ($approvedRows as $row) {
                $pegawaiCode = (string) $row->hrm_m_pegawai_code;
                $shiftCode   = strtoupper(trim((string) $row->shift_code));

                $hasApprovedLeave = Schema::hasTable('hrm_pengajuan_cuti_izin')
                    ? DB::table('hrm_pengajuan_cuti_izin')
                    ->where('hrm_m_pegawai_code', $pegawaiCode)
                    ->where('status', 'approved')
                    ->whereDate('tanggal_mulai', '<=', $row->work_date)
                    ->whereDate('tanggal_selesai', '>=', $row->work_date)
                    ->exists()
                    : false;

                if ($hasApprovedLeave) {
                    $skippedCutiCount++;
                    continue;
                }

                if (isset($shiftLookup[$shiftCode])) {
                    $shiftMeta = $shiftLookup[$shiftCode];
                } elseif (method_exists($this, 'resolveShiftMeta')) {
                    $shiftMeta = $this->resolveShiftMeta($shiftCode);
                } else {
                    $shiftMeta = $this->fallbackShiftTimes[$shiftCode] ?? ['start' => null, 'end' => null, 'is_off' => 0];
                }

                $existingSchedule = DB::table('hrm_schedules')
                    ->where('hrm_m_pegawai_code', $pegawaiCode)
                    ->where('schedule_date', $row->work_date)
                    ->first(['created_at', 'created_by']);

                $createdAt = $existingSchedule && $existingSchedule->created_at ? $existingSchedule->created_at : now();
                $createdBy = $existingSchedule && $existingSchedule->created_by ? $existingSchedule->created_by : $actor;

                DB::table('hrm_schedules')->updateOrInsert(
                    [
                        'hrm_m_pegawai_code' => $pegawaiCode,
                        'schedule_date'      => $row->work_date,
                    ],
                    [
                        'id_hrm_m_pegawai'    => $row->id_hrm_m_pegawai ?? $row->employee_id,
                        'hrm_departemen_code' => $row->hrm_departemen_code,
                        'schedule_period'     => $row->target_period,
                        'shift_code'          => $shiftCode,
                        'start_time'          => $shiftMeta['start'],
                        'end_time'            => $shiftMeta['end'],
                        'is_off'              => $shiftMeta['is_off'],
                        'source'              => 'request_jadwal',
                        'request_id'          => $row->id,
                        'notes'               => $row->reason,
                        'created_by'          => $createdBy,
                        'updated_by'          => $actor,
                        'created_at'          => $createdAt,
                        'updated_at'          => now(),
                    ]
                );

                DB::table('hrm_schedule_requests')
                    ->where('id', $row->id)
                    ->update([
                        'applied_to_schedule' => 1,
                        'updated_at'          => now(),
                    ]);

                $appliedCount++;
            }
        });

        $msg = $appliedCount . ' request jadwal berhasil diterapkan ke hrm_schedules (' . $period . ').';
        if ($skippedCutiCount > 0) {
            $msg .= ' (' . $skippedCutiCount . ' dilewati karena bentrok cuti/izin approved.)';
        }

        return redirect()
            ->route('setting_jadwal_request', ['akses' => $akses, 'id' => $id, 'period' => $period])
            ->with('success', $msg);
    }
    public function setting_jadwal_request_review(Request $request, $akses, $id, $requestId)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $validated = $request->validate([
            'decision'    => ['required', 'in:approved,rejected'],
            'review_note' => ['nullable', 'string', 'max:255'],
        ]);

        $row = DB::table('hrm_schedule_requests')->where('id', (int) $requestId)->first();
        if (!$row) {
            return back()->withErrors(['review' => 'Data request tidak ditemukan.']);
        }

        DB::table('hrm_schedule_requests')
            ->where('id', (int) $requestId)
            ->update([
                'status'      => $validated['decision'],
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'review_note' => $validated['review_note'] ?? null,
                'updated_at'  => now(),
            ]);

        return back()->with('success', 'Status request diperbarui menjadi ' . strtoupper($validated['decision']) . '.');
    }
    public function setting_jadwal_request_auto_fill(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $validated = $request->validate([
            'target_period'      => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'pattern'            => [
                'required',
                'in:default_pagi,rotasi_psm,block_2psm,block_2psm_off,all_pagi,all_siang,all_malam,random_psm,random_psm_off',
            ],
            'departemen'         => ['nullable', 'string', 'max:50'],
            'hrm_m_pegawai_code' => ['nullable', 'string', 'max:50'],
            'action_mode'        => ['nullable', 'in:draft,submitted,approved'],
        ]);

        $period            = $this->normalizePeriod($validated['target_period']);
        $pattern           = $validated['pattern'];
        $deptFilter        = trim((string) ($validated['departemen'] ?? ''));
        $singlePegawaiCode = trim((string) ($validated['hrm_m_pegawai_code'] ?? ''));
        $status            = $validated['action_mode'] ?? 'submitted';

        $now        = Carbon::now();
        $minAllowed = $now->copy()->addMonth()->startOfMonth();
        $maxAllowed = $now->copy()->endOfYear()->startOfMonth();
        if ($minAllowed->gt($maxAllowed)) {
            $maxAllowed = $minAllowed->copy();
        }
        $periodCarbon = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
        if ($periodCarbon->lt($minAllowed) || $periodCarbon->gt($maxAllowed)) {
            return back()->withErrors([
                'target_period' => 'Generate otomatis hanya berlaku untuk bulan ke depan (' . $minAllowed->format('Y-m') . ' s/d ' . $maxAllowed->format('Y-m') . ').',
            ]);
        }

        $pegawaiQuery = DB::table('hrm_master_pegawai')
            ->select('id_hrm_m_pegawai', 'hrm_m_pegawai_code', 'hrm_m_pegawai_name', 'hrm_departemen_code')
            ->where(function ($q) {
                $q->whereNull('hrm_m_pegawai_status')
                    ->orWhereRaw('LOWER(hrm_m_pegawai_status) IN (?, ?)', ['aktif', 'active']);
            });

        if ($singlePegawaiCode !== '') {
            $pegawaiQuery->where('hrm_m_pegawai_code', $singlePegawaiCode);
        } elseif ($deptFilter !== '') {
            $pegawaiQuery->where('hrm_departemen_code', $deptFilter);
        }

        $employees = $pegawaiQuery->orderBy('hrm_m_pegawai_name')->get();
        if ($employees->isEmpty()) {
            return back()->withErrors(['auto_fill' => 'Tidak ada pegawai aktif yang sesuai filter untuk di-generate.']);
        }

        // Ambil kode aktif dari hrm_shift_codes (dengan fallback aman jika kosong/belum ada)
        $activeCodes = [];
        if (Schema::hasTable('hrm_shift_codes')) {
            $activeCodes = DB::table('hrm_shift_codes')
                ->where('is_active', 1)
                ->pluck('shift_code')
                ->map(fn($c) => strtoupper(trim((string) $c)))
                ->flip()
                ->all();
        }

        $pickCode = function (string $preferred, array $fallbacks) use ($activeCodes): string {
            if (empty($activeCodes)) {
                return $preferred;
            }
            if (isset($activeCodes[$preferred])) {
                return $preferred;
            }
            foreach ($fallbacks as $fb) {
                if (isset($activeCodes[$fb])) {
                    return $fb;
                }
            }
            return $preferred;
        };

        $codeP    = $pickCode('P', ['P1']);
        $codeS    = $pickCode('S', ['S1', 'S16']);
        $codeM    = $pickCode('M', ['M1', 'LM']);
        $codeOff  = $pickCode('OFF', ['L']);
        $codeCuti = $pickCode('CT', ['OFF', 'L']);
        $codeIzin = $pickCode('I', ['CT', 'OFF', 'L']);

        $startDate = $periodCarbon->copy()->startOfMonth();
        $endDate   = $periodCarbon->copy()->endOfMonth();
        $dates     = [];
        foreach (CarbonPeriod::create($startDate, $endDate) as $d) {
            $dates[] = $d->copy();
        }

        $pegawaiCodes = $employees->pluck('hrm_m_pegawai_code')->filter()->values()->all();
        $pegawaiIds   = $employees->pluck('id_hrm_m_pegawai')->filter()->values()->all();

        $existingRequests = DB::table('hrm_schedule_requests')
            ->where('target_period', $period)
            ->whereIn('hrm_m_pegawai_code', $pegawaiCodes)
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->get(['hrm_m_pegawai_code', 'work_date'])
            ->groupBy('hrm_m_pegawai_code');

        $existingSchedules = collect();
        if (Schema::hasTable('hrm_schedules')) {
            if (Schema::hasColumn('hrm_schedules', 'hrm_m_pegawai_code')) {
                $existingSchedules = DB::table('hrm_schedules')
                    ->where('schedule_period', $period)
                    ->whereIn('hrm_m_pegawai_code', $pegawaiCodes)
                    ->get(['hrm_m_pegawai_code', 'schedule_date'])
                    ->groupBy('hrm_m_pegawai_code');
            } elseif (Schema::hasColumn('hrm_schedules', 'employee_id') && !empty($pegawaiIds)) {
                $idToCode = $employees->pluck('hrm_m_pegawai_code', 'id_hrm_m_pegawai');
                $rows     = DB::table('hrm_schedules')
                    ->where('schedule_period', $period)
                    ->whereIn('employee_id', $pegawaiIds)
                    ->get(['employee_id', 'schedule_date']);

                $mapped = [];
                foreach ($rows as $row) {
                    $pCode = $idToCode[$row->employee_id] ?? null;
                    if ($pCode) {
                        $mapped[$pCode][] = (object) [
                            'hrm_m_pegawai_code' => $pCode,
                            'schedule_date'      => $row->schedule_date,
                        ];
                    }
                }
                $existingSchedules = collect($mapped)->map(fn($items) => collect($items));
            }
        }

        $approvedLeaves = Schema::hasTable('hrm_pengajuan_cuti_izin')
            ? DB::table('hrm_pengajuan_cuti_izin')
            ->whereIn('hrm_m_pegawai_code', $pegawaiCodes)
            ->where('status', 'approved')
            ->whereDate('tanggal_mulai', '<=', $endDate->format('Y-m-d'))
            ->whereDate('tanggal_selesai', '>=', $startDate->format('Y-m-d'))
            ->get(['hrm_m_pegawai_code', 'jenis_pengajuan', 'tanggal_mulai', 'tanggal_selesai'])
            ->groupBy('hrm_m_pegawai_code')
            : collect();

        $rotationPool  = [$codeP, $codeS, $codeM, $codeOff];
        $block2Psm     = [$codeP, $codeP, $codeS, $codeS, $codeM, $codeM];
        $block2PsmOff  = [$codeP, $codeP, $codeS, $codeS, $codeM, $codeM, $codeOff];
        $randomWork    = [$codeP, $codeS, $codeM];
        $randomWithOff = [$codeP, $codeS, $codeM, $codeOff];
        $insertedCount = 0;

        DB::transaction(function () use (
            $employees,
            $dates,
            $period,
            $pattern,
            $status,
            $existingRequests,
            $existingSchedules,
            $approvedLeaves,
            $codeP,
            $codeS,
            $codeM,
            $codeOff,
            $codeCuti,
            $codeIzin,
            $rotationPool,
            $block2Psm,
            $block2PsmOff,
            $randomWork,
            $randomWithOff,
            &$insertedCount
        ) {
            $nowTs       = now();
            $batchInsert = [];

            foreach ($employees as $empIndex => $emp) {
                $pCode = (string) $emp->hrm_m_pegawai_code;
                if ($pCode === '') {
                    continue;
                }

                $lockedDates = [];
                foreach (($existingRequests->get($pCode) ?? collect()) as $r) {
                    $lockedDates[$r->work_date] = true;
                }
                foreach (($existingSchedules->get($pCode) ?? collect()) as $s) {
                    $lockedDates[$s->schedule_date] = true;
                }

                $empLeaves   = $approvedLeaves->get($pCode) ?? collect();
                $rotIdx      = $empIndex % count($rotationPool);
                $blockIdx    = ($empIndex * 2) % count($block2Psm);
                $blockOffIdx = ($empIndex * 2) % count($block2PsmOff);
                $staleDates  = [];

                foreach ($dates as $dateObj) {
                    $dateStr = $dateObj->format('Y-m-d');

                    if (isset($lockedDates[$dateStr])) {
                        continue;
                    }

                    $matchedLeave = $empLeaves->first(function ($lv) use ($dateStr) {
                        return $dateStr >= $lv->tanggal_mulai && $dateStr <= $lv->tanggal_selesai;
                    });

                    if ($matchedLeave) {
                        $shiftCode = $matchedLeave->jenis_pengajuan === 'sakit'
                            ? $codeS
                            : ($matchedLeave->jenis_pengajuan === 'izin' ? $codeIzin : $codeCuti);
                        $reason = 'Otomatis dari pengajuan ' . $matchedLeave->jenis_pengajuan . ' approved';
                    } else {
                        switch ($pattern) {
                            case 'all_pagi':
                                $shiftCode = $codeP;
                                break;
                            case 'all_siang':
                                $shiftCode = $codeS;
                                break;
                            case 'all_malam':
                                $shiftCode = $codeM;
                                break;
                            case 'block_2psm':
                                $shiftCode = $block2Psm[$blockIdx % count($block2Psm)];
                                $blockIdx++;
                                break;
                            case 'block_2psm_off':
                                $shiftCode = $block2PsmOff[$blockOffIdx % count($block2PsmOff)];
                                $blockOffIdx++;
                                break;
                            case 'rotasi_psm':
                                $shiftCode = $rotationPool[$rotIdx % count($rotationPool)];
                                $rotIdx++;
                                break;
                            case 'random_psm':
                                $shiftCode = $randomWork[array_rand($randomWork)];
                                break;
                            case 'random_psm_off':
                                $shiftCode = $randomWithOff[array_rand($randomWithOff)];
                                break;
                            case 'default_pagi':
                            default:
                                $shiftCode = $dateObj->isSunday() ? $codeOff : $codeP;
                                break;
                        }
                        $reason = 'Auto-fill jadwal (' . $pattern . ')';
                    }

                    $staleDates[] = $dateStr;

                    $batchInsert[] = [
                        'employee_id'         => $emp->id_hrm_m_pegawai,
                        'hrm_m_pegawai_code'  => $pCode,
                        'target_period'       => $period,
                        'work_date'           => $dateStr,
                        'shift_code'          => $shiftCode,
                        'reason'              => $reason,
                        'status'              => $status,
                        'applied_to_schedule' => 0,
                        'created_at'          => $nowTs,
                        'updated_at'          => $nowTs,
                    ];

                    $insertedCount++;

                    if (count($batchInsert) >= 300) {
                        DB::table('hrm_schedule_requests')->insert($batchInsert);
                        $batchInsert = [];
                    }
                }

                if (!empty($staleDates)) {
                    DB::table('hrm_schedule_requests')
                        ->where('hrm_m_pegawai_code', $pCode)
                        ->whereIn('work_date', $staleDates)
                        ->whereIn('status', ['rejected', 'cancelled'])
                        ->delete();
                }
            }

            if (!empty($batchInsert)) {
                DB::table('hrm_schedule_requests')->insert($batchInsert);
            }
        });

        return redirect()
            ->route('setting_jadwal_request', [
                'akses'      => $akses,
                'id'         => $id,
                'period'     => $period,
                'departemen' => $deptFilter,
            ])
            ->with('success', $insertedCount . ' slot jadwal kosong pada periode ' . $period . ' berhasil diisi otomatis (request manual tetap dipertahankan).');
    }
    public function setting_jadwal_request_quick_update(Request $request, $akses, $id)
    {
        if (method_exists($this, 'url_akses_sub') && $this->url_akses_sub($akses, $id) !== true) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $data = $request->validate([
            'target_period'      => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'employee_id'        => ['nullable', 'integer'],
            'hrm_m_pegawai_code' => ['required', 'string', 'max:50'],
            'work_date'          => ['required', 'date'],
            'shift_code'         => ['nullable', 'string', 'max:20'],
            'status'             => ['nullable', 'in:draft,submitted,approved,rejected,cancelled'],
            'reason'             => ['nullable', 'string', 'max:255'],
            'clear_slot'         => ['nullable', 'boolean'],
        ]);

        $period    = method_exists($this, 'normalizePeriod')
            ? $this->normalizePeriod($data['target_period'])
            : substr($data['target_period'], 0, 7);
        $pCode     = trim($data['hrm_m_pegawai_code']);
        $workDate  = $data['work_date'];
        $clearSlot = !empty($data['clear_slot']);

        if (Schema::hasTable('hrm_schedule_request_settings')) {
            $setting = DB::table('hrm_schedule_request_settings')
                ->where('target_period', $period)
                ->first();

            if ($setting && !(bool) $setting->is_open) {
                return response()->json([
                    'success' => false,
                    'message' => "Periode {$period} sedang ditutup.",
                ], 422);
            }
        }

        $shiftCode = strtoupper(trim((string) ($data['shift_code'] ?? 'P')));
        $shiftRow  = null;

        if (!$clearSlot && Schema::hasTable('hrm_shift_codes')) {
            $shiftRow = DB::table('hrm_shift_codes')
                ->where('shift_code', $shiftCode)
                ->first(['shift_code', 'color_bg', 'color_text', 'is_off', 'is_active']);

            if (!$shiftRow) {
                return response()->json([
                    'success' => false,
                    'message' => "Kode shift {$shiftCode} tidak terdaftar di master jam shift.",
                ], 422);
            }

            if ((int) $shiftRow->is_active !== 1) {
                return response()->json([
                    'success' => false,
                    'message' => "Kode shift {$shiftCode} sedang nonaktif.",
                ], 422);
            }
        }

        $userId    = auth()->id();
        $nowTs     = now();
        $requestId = null;

        DB::transaction(function () use (
            $data,
            $period,
            $pCode,
            $workDate,
            $clearSlot,
            $shiftCode,
            $userId,
            $nowTs,
            &$requestId
        ) {
            if (!Schema::hasTable('hrm_schedule_requests')) {
                return;
            }

            if ($clearSlot) {
                DB::table('hrm_schedule_requests')
                    ->where('hrm_m_pegawai_code', $pCode)
                    ->where('work_date', $workDate)
                    ->where('applied_to_schedule', 0)
                    ->delete();
                return;
            }

            $status = $data['status'] ?? 'submitted';
            $reason = trim((string) ($data['reason'] ?? '')) ?: 'Edit request dari matriks jadwal';

            $emp = Schema::hasTable('hrm_master_pegawai')
                ? DB::table('hrm_master_pegawai')
                ->where('hrm_m_pegawai_code', $pCode)
                ->first(['id_hrm_m_pegawai'])
                : null;

            $empId = $emp->id_hrm_m_pegawai ?? ($data['employee_id'] ?? null);

            $existingReq = DB::table('hrm_schedule_requests')
                ->where('hrm_m_pegawai_code', $pCode)
                ->where('work_date', $workDate)
                ->first(['id']);

            $payloadReq = [
                'employee_id'         => $empId,
                'target_period'       => $period,
                'shift_code'          => $shiftCode,
                'reason'              => $reason,
                'status'              => $status,
                'reviewed_by'         => $userId,
                'reviewed_at'         => $nowTs,
                'review_note'         => $reason,
                'applied_to_schedule' => 0,
                'updated_at'          => $nowTs,
            ];

            if ($existingReq) {
                DB::table('hrm_schedule_requests')
                    ->where('id', $existingReq->id)
                    ->update($payloadReq);
                $requestId = $existingReq->id;
            } else {
                $payloadReq['hrm_m_pegawai_code'] = $pCode;
                $payloadReq['work_date']          = $workDate;
                $payloadReq['created_at']         = $nowTs;
                $requestId = DB::table('hrm_schedule_requests')->insertGetId($payloadReq);
            }
        });

        return response()->json([
            'success'    => true,
            'request_id' => $requestId,
            'shift_code' => $clearSlot ? '' : $shiftCode,
            'status'     => $clearSlot ? '' : ($data['status'] ?? 'submitted'),
            'color_bg'   => $shiftRow->color_bg ?? null,
            'color_text' => $shiftRow->color_text ?? null,
            'is_off'     => isset($shiftRow->is_off) ? (int) $shiftRow->is_off : 0,
            'message'    => $clearSlot
                ? "Request {$pCode} tanggal {$workDate} dihapus (belum menyentuh hrm_schedules)."
                : "Request {$pCode} tanggal {$workDate} tersimpan di hrm_schedule_requests (belum di-lock ke hrm_schedules).",
        ]);
    }
    public function setting_jadwal_request_export_excel(Request $request, $akses, $id)
    {
        if (method_exists($this, 'url_akses_sub') && $this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $now        = Carbon::now();
        $minAllowed = $now->copy()->addMonth()->startOfMonth();
        $period     = (string) $request->get('period', $minAllowed->format('Y-m'));

        if (!preg_match('/^\d{4}-\d{2}$/', $period)) {
            $period = $minAllowed->format('Y-m');
        }

        $deptFilter   = trim((string) $request->get('departemen', ''));
        $periodCarbon = Carbon::createFromFormat('Y-m', $period);
        $daysInMonth  = $periodCarbon->daysInMonth;

        $bulanMap = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $bulanNama = $bulanMap[(int) $periodCarbon->format('n')] ?? $periodCarbon->format('F');
        $fileName  = 'Jadwal Kehadiran ' . $bulanNama . ' ' . $periodCarbon->format('Y') . '.xlsx';

        $pegawaiQuery = DB::table('hrm_master_pegawai')
            ->select(
                'id_hrm_m_pegawai',
                'hrm_m_pegawai_code',
                'hrm_m_pegawai_nip',
                'hrm_m_pegawai_name'
            )
            ->where(function ($q) {
                $q->whereNull('hrm_m_pegawai_status')
                    ->orWhereRaw('LOWER(hrm_m_pegawai_status) IN (?, ?)', ['aktif', 'active']);
            });

        if ($deptFilter !== '') {
            $pegawaiQuery->where('hrm_departemen_code', $deptFilter);
        }

        $employees    = $pegawaiQuery->orderBy('hrm_m_pegawai_name')->get();
        $pegawaiCodes = $employees->pluck('hrm_m_pegawai_code')->filter()->values()->all();

        $existingSchedules = collect();
        if (Schema::hasTable('hrm_schedules')) {
            $qSch = DB::table('hrm_schedules')->where('schedule_period', $period);
            if (!empty($pegawaiCodes) && Schema::hasColumn('hrm_schedules', 'hrm_m_pegawai_code')) {
                $qSch->whereIn('hrm_m_pegawai_code', $pegawaiCodes);
            }
            $existingSchedules = $qSch->get()->groupBy('hrm_m_pegawai_code');
        }

        $existingRequests = collect();
        if (Schema::hasTable('hrm_schedule_requests')) {
            $qReq = DB::table('hrm_schedule_requests')
                ->where('target_period', $period)
                ->whereNotIn('status', ['rejected', 'cancelled']);
            if (!empty($pegawaiCodes) && Schema::hasColumn('hrm_schedule_requests', 'hrm_m_pegawai_code')) {
                $qReq->whereIn('hrm_m_pegawai_code', $pegawaiCodes);
            }
            $existingRequests = $qReq->get()->groupBy('hrm_m_pegawai_code');
        }

        if (!class_exists(JadwalKehadiranExport::class) || !class_exists(Excel::class)) {
            return back()->withErrors([
                'export' => 'Class JadwalKehadiranExport atau Maatwebsite\\Excel\\Facades\\Excel belum terbaca. Jalankan composer dump-autoload.',
            ]);
        }

        return Excel::download(
            new JadwalKehadiranExport(
                $employees,
                $existingSchedules,
                $existingRequests,
                $period,
                $daysInMonth
            ),
            $fileName,
            \Maatwebsite\Excel\Excel::XLSX
        );
    }
    private function normalizePeriod($period): string
    {
        $str = (string) $period;
        if (preg_match('/^\d{4}-\d{2}$/', $str)) {
            return $str;
        }
        return Carbon::now()->addMonth()->format('Y-m');
    }
    // SETTING JADWAL JAM
    public function setting_jadwal_jam(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $shifts = collect();
        if (Schema::hasTable('hrm_shift_codes')) {
            $shifts = DB::table('hrm_shift_codes')
                ->orderBy('sort_order')
                ->orderBy('shift_code')
                ->get();
        }

        $categories = [
            'work'     => 'Shift Kerja',
            'overtime' => 'Lembur',
            'oncall'   => 'On Call',
            'leave'    => 'Cuti / Izin',
            'off'      => 'Libur / OFF',
        ];

        return view('app-hrm.data-kehadiran.setting-jadwal.setting-jam', [
            'akses'      => $akses,
            'code'       => $id,
            'shifts'     => $shifts,
            'categories' => $categories,
        ]);
    }
    public function setting_jadwal_jam_store(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        if (!Schema::hasTable('hrm_shift_codes')) {
            return back()->withErrors(['shift' => 'Tabel hrm_shift_codes belum tersedia.']);
        }

        $data = $request->validate([
            'shift_code'     => ['required', 'string', 'max:20', 'unique:hrm_shift_codes,shift_code'],
            'shift_name'     => ['required', 'string', 'max:100'],
            'category'       => ['required', 'in:work,overtime,oncall,leave,off'],
            'start_time'     => ['nullable', 'date_format:H:i'],
            'end_time'       => ['nullable', 'date_format:H:i'],
            'cross_midnight' => ['nullable', 'boolean'],
            'is_off'         => ['nullable', 'boolean'],
            'color_bg'       => ['nullable', 'string', 'max:20'],
            'color_text'     => ['nullable', 'string', 'max:20'],
            'sort_order'     => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active'      => ['nullable', 'boolean'],
            'notes'          => ['nullable', 'string', 'max:255'],
        ]);

        $user      = auth()->user();
        $actorName = (string) ($user->fullname ?? $user->name ?? auth()->id() ?? 'system');
        $nowTs     = now();
        $codeShift = strtoupper(trim($data['shift_code']));

        $startTime = !empty($data['start_time']) ? $data['start_time'] . ':00' : null;
        $endTime   = !empty($data['end_time']) ? $data['end_time'] . ':00' : null;

        $crossMidnight = !empty($data['cross_midnight']) ? 1 : 0;
        if ($startTime && $endTime && $endTime < $startTime) {
            $crossMidnight = 1;
        }

        $isOff = !empty($data['is_off']) || in_array($data['category'], ['off', 'leave'], true) ? 1 : 0;

        DB::table('hrm_shift_codes')->insert([
            'shift_code'     => $codeShift,
            'shift_name'     => trim($data['shift_name']),
            'category'       => $data['category'],
            'start_time'     => $startTime,
            'end_time'       => $endTime,
            'cross_midnight' => $crossMidnight,
            'is_off'         => $isOff,
            'color_bg'       => $data['color_bg'] ?: '#e2e8f0',
            'color_text'     => $data['color_text'] ?: '#0f172a',
            'sort_order'     => (int) ($data['sort_order'] ?? 0),
            'is_active'      => isset($data['is_active']) ? (int) (bool) $data['is_active'] : 1,
            'notes'          => $data['notes'] ?? null,
            'created_by'     => $actorName,
            'updated_by'     => $actorName,
            'created_at'     => $nowTs,
            'updated_at'     => $nowTs,
        ]);

        return redirect()
            ->route('setting_jadwal_jam', ['akses' => $akses, 'id' => $id])
            ->with('success', "Kode shift {$codeShift} berhasil ditambahkan.");
    }
    public function setting_jadwal_jam_update(Request $request, $akses, $id, $shiftId)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        $existing = DB::table('hrm_shift_codes')->where('id', $shiftId)->first();
        if (!$existing) {
            return back()->withErrors(['shift' => 'Data kode shift tidak ditemukan.']);
        }

        $data = $request->validate([
            'shift_code'     => ['required', 'string', 'max:20', 'unique:hrm_shift_codes,shift_code,' . $shiftId],
            'shift_name'     => ['required', 'string', 'max:100'],
            'category'       => ['required', 'in:work,overtime,oncall,leave,off'],
            'start_time'     => ['nullable', 'date_format:H:i'],
            'end_time'       => ['nullable', 'date_format:H:i'],
            'cross_midnight' => ['nullable', 'boolean'],
            'is_off'         => ['nullable', 'boolean'],
            'color_bg'       => ['nullable', 'string', 'max:20'],
            'color_text'     => ['nullable', 'string', 'max:20'],
            'sort_order'     => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active'      => ['nullable', 'boolean'],
            'notes'          => ['nullable', 'string', 'max:255'],
        ]);

        $user      = auth()->user();
        $actorName = (string) ($user->fullname ?? $user->name ?? auth()->id() ?? 'system');
        $codeShift = strtoupper(trim($data['shift_code']));

        $startTime = !empty($data['start_time']) ? $data['start_time'] . ':00' : null;
        $endTime   = !empty($data['end_time']) ? $data['end_time'] . ':00' : null;

        $crossMidnight = !empty($data['cross_midnight']) ? 1 : 0;
        if ($startTime && $endTime && $endTime < $startTime) {
            $crossMidnight = 1;
        }

        $isOff = !empty($data['is_off']) || in_array($data['category'], ['off', 'leave'], true) ? 1 : 0;

        DB::table('hrm_shift_codes')
            ->where('id', $shiftId)
            ->update([
                'shift_code'     => $codeShift,
                'shift_name'     => trim($data['shift_name']),
                'category'       => $data['category'],
                'start_time'     => $startTime,
                'end_time'       => $endTime,
                'cross_midnight' => $crossMidnight,
                'is_off'         => $isOff,
                'color_bg'       => $data['color_bg'] ?: '#e2e8f0',
                'color_text'     => $data['color_text'] ?: '#0f172a',
                'sort_order'     => (int) ($data['sort_order'] ?? 0),
                'is_active'      => isset($data['is_active']) ? (int) (bool) $data['is_active'] : 0,
                'notes'          => $data['notes'] ?? null,
                'updated_by'     => $actorName,
                'updated_at'     => now(),
            ]);

        return redirect()
            ->route('setting_jadwal_jam', ['akses' => $akses, 'id' => $id])
            ->with('success', "Kode shift {$codeShift} berhasil diperbarui.");
    }
    public function setting_jadwal_jam_destroy(Request $request, $akses, $id, $shiftId)
    {
        if ($this->url_akses_sub($akses, $id) !== true) {
            return Redirect::to('dashboard/home');
        }

        DB::table('hrm_shift_codes')->where('id', $shiftId)->delete();

        return redirect()
            ->route('setting_jadwal_jam', ['akses' => $akses, 'id' => $id])
            ->with('success', 'Kode shift berhasil dihapus.');
    }

    /**
     * Helper terpusat: ambil jam mulai/selesai dari tabel hrm_shift_codes
     * agar quick_update, apply, dan auto-fill selalu sinkron.
     */
    protected function resolveShiftTimes(string $shiftCode): array
    {
        $code = strtoupper(trim($shiftCode));

        if (Schema::hasTable('hrm_shift_codes')) {
            $row = DB::table('hrm_shift_codes')
                ->where('shift_code', $code)
                ->where('is_active', 1)
                ->first(['start_time', 'end_time', 'is_off']);

            if ($row) {
                if ((int) $row->is_off === 1) {
                    return [null, null];
                }
                return [$row->start_time, $row->end_time];
            }
        }

        // Fallback jika tabel kosong / belum ada kode
        switch ($code) {
            case 'P':
            case 'P1':
                return ['07:00:00', '14:00:00'];
            case 'S':
            case 'S1':
                return ['14:00:00', '21:00:00'];
            case 'S16':
                return ['16:00:00', '23:00:00'];
            case 'M':
            case 'M1':
            case 'LM':
                return ['21:00:00', '07:00:00'];
            case 'LR':
                return ['09:00:00', '17:00:00'];
            case 'OC':
                return ['17:00:00', '07:00:00'];
            case 'OFF':
            case 'L':
            case 'CT':
            case 'I':
                return [null, null];
            default:
                return ['07:00:00', '14:00:00'];
        }
    }
    // DATA GAJI
    public function payroll_data_gaji($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $departemens = DB::table('hrm_departemen')->get();
            return view('app-hrm.payroll.data-gaji', compact('departemens'), ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function payroll_data_gaji_get_data(Request $request)
    {
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));
        $periodeStr = sprintf('%04d-%02d', $tahun, $bulan);

        $query = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
            ->leftJoin('hrm_pegawai_pajak_bpjs as cfg', 'p.hrm_m_pegawai_code', '=', 'cfg.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_ptkp as ptkp', 'cfg.hrm_ptkp_code', '=', 'ptkp.hrm_ptkp_code')
            ->select(
                'p.hrm_m_pegawai_code',
                'p.hrm_m_pegawai_name',
                'p.hrm_m_pegawai_nip',
                'p.hrm_m_pegawai_nik',
                'p.hrm_m_position_code',
                'd.hrm_departemen_name',
                'd.hrm_departemen_lokasi',
                'cfg.hrm_ptkp_code',
                'ptkp.hrm_ter_kategori',
                'cfg.metode_pajak',
                'cfg.is_bpjs_kes_aktif',
                'cfg.mode_bpjs_tk',
                'cfg.gaji_pokok',
                'cfg.tunjangan_tetap',
                'cfg.dasar_upah_bpjs'
            );

        if ($request->filled('dept_code')) {
            $query->where('d.hrm_departemen_code', $request->dept_code);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('p.hrm_m_pegawai_name', 'like', "%{$search}%")
                    ->orWhere('p.hrm_m_pegawai_nip', 'like', "%{$search}%")
                    ->orWhere('p.hrm_m_pegawai_nik', 'like', "%{$search}%");
            });
        }

        $pegawaiList = $query->get();

        // Ambil data transaksi penggajian yang SUDAH LUNAS (PAID) pada Bulan & Tahun terpilih
        $gajiPaidList = DB::table('hrm_penggajian')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('status', 'PAID')
            ->pluck('hrm_m_pegawai_code')
            ->toArray();

        // Ambil rekap potongan bulanan jika sudah di-generate untuk periode ini
        $transaksiPotonganMap = DB::table('hrm_transaksi_potongan_bulanan')
            ->where('periode_payroll', $periodeStr)
            ->get()
            ->keyBy('hrm_m_pegawai_code');

        $bpjsConfig = DB::table('hrm_master_bpjs_config')
            ->where('is_active', true)
            ->first() ?? (object) [
                'bpjs_kes_karyawan_persen' => 1.00,
                'bpjs_kes_perusahaan_persen' => 4.00,
                'bpjs_kes_max_upah' => 12000000,
                'bpjs_jht_karyawan_persen' => 2.00,
                'bpjs_jht_perusahaan_persen' => 3.70,
                'bpjs_jp_karyawan_persen' => 1.00,
                'bpjs_jp_perusahaan_persen' => 2.00,
                'bpjs_jp_max_upah' => 10547400,
                'bpjs_jkk_perusahaan_persen' => 0.24,
                'bpjs_jkm_perusahaan_persen' => 0.30,
            ];

        $listTer = DB::table('hrm_master_ter_tarif')
            ->orderBy('hrm_ter_kategori')
            ->orderBy('bruto_min')
            ->get();

        $data = $pegawaiList->map(function ($p) use ($gajiPaidList, $transaksiPotonganMap, $bpjsConfig, $listTer) {
            $pegawaiKomponen = DB::table('hrm_pegawai_komponen as pk')
                ->join('hrm_komponen_gaji as k', 'pk.id_komponen', '=', 'k.id_komponen')
                ->where('pk.hrm_m_pegawai_code', $p->hrm_m_pegawai_code)
                ->where('k.is_active', true)
                ->select('k.tipe', 'pk.nominal')
                ->get();

            $totalPendapatan = 0.0;
            $totalPotonganKomponen = 0.0;
            $isConfigured = $pegawaiKomponen->isNotEmpty();

            if ($isConfigured) {
                foreach ($pegawaiKomponen as $pk) {
                    if ($pk->tipe === 'pendapatan') {
                        $totalPendapatan += floatval($pk->nominal);
                    } else {
                        $totalPotonganKomponen += floatval($pk->nominal);
                    }
                }
            } else {
                $defaultDept = DB::table('hrm_departemen_komponen as dk')
                    ->join('hrm_komponen_gaji as k', 'dk.id_komponen', '=', 'k.id_komponen')
                    ->where('dk.hrm_departemen_code', $p->hrm_m_position_code)
                    ->where('k.is_active', true)
                    ->select('k.tipe', 'dk.nominal_default')
                    ->get();

                foreach ($defaultDept as $dk) {
                    if ($dk->tipe === 'pendapatan') {
                        $totalPendapatan += floatval($dk->nominal_default);
                    } else {
                        $totalPotonganKomponen += floatval($dk->nominal_default);
                    }
                }
            }

            // Gabungkan potongan BPJS Kes, BPJS TK & PPh 21
            $trxPotongan = $transaksiPotonganMap->get($p->hrm_m_pegawai_code);
            if ($trxPotongan) {
                $potBpjsKes = (float) $trxPotongan->pot_bpjs_kes_karyawan;
                $potJht = (float) $trxPotongan->pot_bpjs_jht_karyawan;
                $potJp = (float) $trxPotongan->pot_bpjs_jp_karyawan;
                $potBpjsTk = $potJht + $potJp;
                $potPph21 = (float) $trxPotongan->pot_pph21_karyawan;
                $tarifTerPersen = (float) $trxPotongan->tarif_ter_persen;
                $totalPotonganBpjsPajak = (float) $trxPotongan->total_potongan_karyawan;
            } else {
                $brutoPajak = ((float) ($p->gaji_pokok ?? 0) + (float) ($p->tunjangan_tetap ?? 0)) > 0
                    ? ((float) ($p->gaji_pokok ?? 0) + (float) ($p->tunjangan_tetap ?? 0))
                    : $totalPendapatan;

                $dasarUpahBpjs = (float) ($p->dasar_upah_bpjs ?? 0) > 0
                    ? (float) $p->dasar_upah_bpjs
                    : $brutoPajak;

                $calc = $this->hitungKomponenPotongan($p, $dasarUpahBpjs, $brutoPajak, $bpjsConfig, $listTer);
                $potBpjsKes = $calc['pot_bpjs_kes'];
                $potJht = $calc['pot_jht'];
                $potJp = $calc['pot_jp'];
                $potBpjsTk = $calc['pot_bpjs_tk'];
                $potPph21 = $calc['pot_pph21_karyawan'];
                $tarifTerPersen = $calc['tarif_ter_persen'];
                $totalPotonganBpjsPajak = $calc['total_potongan'];
            }

            $p->total_pendapatan = $totalPendapatan;
            $p->total_potongan_komponen = $totalPotonganKomponen;
            $p->total_potongan_bpjs_pajak = $totalPotonganBpjsPajak;
            $p->total_potongan = $totalPotonganKomponen + $totalPotonganBpjsPajak;
            $p->potongan_detail = [
                'bpjs_kes' => $potBpjsKes,
                'bpjs_tk_jht' => $potJht,
                'bpjs_tk_jp' => $potJp,
                'bpjs_tk' => $potBpjsTk,
                'pph21' => $potPph21,
                'tarif_ter_persen' => $tarifTerPersen,
                'ptkp' => $p->hrm_ptkp_code ?? 'TK/0',
                'ter_kategori' => $p->hrm_ter_kategori ?? 'A',
                'metode_pajak' => $p->metode_pajak ?? 'GROSS',
                'sumber' => $trxPotongan ? 'TRANSAKSI_PERIODE' : 'SIMULASI_MASTER',
            ];
            $p->is_configured = $isConfigured;
            $p->is_paid = in_array($p->hrm_m_pegawai_code, $gajiPaidList);

            return $p;
        });

        $totalGajiEstimasi = $data->sum(function ($item) {
            return $item->total_pendapatan - $item->total_potongan;
        });

        return response()->json([
            'status' => true,
            'periode' => $periodeStr,
            'data' => $data,
            'stats' => [
                'totalPegawai' => $data->count(),
                'totalGajiEstimasi' => 'Rp ' . number_format($totalGajiEstimasi, 0, ',', '.'),
                'pendingGaji' => $data->where('is_paid', false)->count()
            ]
        ]);
    }

    public function payroll_data_gaji_get_detail(Request $request, $pegawaiCode)
    {
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));
        $periodeStr = sprintf('%04d-%02d', $tahun, $bulan);

        $pegawai = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
            ->where('p.hrm_m_pegawai_code', $pegawaiCode)
            ->select('p.*', 'd.hrm_departemen_name', 'd.hrm_departemen_lokasi')
            ->first();

        if (!$pegawai) {
            return response()->json(['status' => false, 'message' => 'Pegawai tidak ditemukan.'], 404);
        }

        $komponen = DB::table('hrm_komponen_gaji as k')
            ->leftJoin('hrm_departemen_komponen as dk', function ($join) use ($pegawai) {
                $join->on('k.id_komponen', '=', 'dk.id_komponen')
                    ->where('dk.hrm_departemen_code', '=', $pegawai->hrm_m_position_code);
            })
            ->leftJoin('hrm_pegawai_komponen as pk', function ($join) use ($pegawaiCode) {
                $join->on('k.id_komponen', '=', 'pk.id_komponen')
                    ->where('pk.hrm_m_pegawai_code', '=', $pegawaiCode);
            })
            ->where('k.is_active', true)
            ->select(
                'k.id_komponen',
                'k.kode_komponen',
                'k.nama_komponen',
                'k.tipe',
                DB::raw('COALESCE(pk.nominal, dk.nominal_default, 0) as nominal_default')
            )
            ->orderBy('k.id_komponen', 'asc')
            ->get();

        $gajiInfo = DB::table('hrm_m_gaji_pokok')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->first();

        $pajakBpjsCfg = DB::table('hrm_pegawai_pajak_bpjs as cfg')
            ->leftJoin('hrm_master_ptkp as ptkp', 'cfg.hrm_ptkp_code', '=', 'ptkp.hrm_ptkp_code')
            ->where('cfg.hrm_m_pegawai_code', $pegawaiCode)
            ->select('cfg.*', 'ptkp.hrm_ter_kategori')
            ->first();

        $trxPotongan = DB::table('hrm_transaksi_potongan_bulanan')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->where('periode_payroll', $periodeStr)
            ->first();

        $bpjsConfig = DB::table('hrm_master_bpjs_config')
            ->where('is_active', true)
            ->first() ?? (object) [
                'bpjs_kes_karyawan_persen' => 1.00,
                'bpjs_kes_perusahaan_persen' => 4.00,
                'bpjs_kes_max_upah' => 12000000,
                'bpjs_jht_karyawan_persen' => 2.00,
                'bpjs_jht_perusahaan_persen' => 3.70,
                'bpjs_jp_karyawan_persen' => 1.00,
                'bpjs_jp_perusahaan_persen' => 2.00,
                'bpjs_jp_max_upah' => 10547400,
                'bpjs_jkk_perusahaan_persen' => 0.24,
                'bpjs_jkm_perusahaan_persen' => 0.30,
            ];

        $listTer = DB::table('hrm_master_ter_tarif')
            ->orderBy('hrm_ter_kategori')
            ->orderBy('bruto_min')
            ->get();

        if ($trxPotongan) {
            $potonganBpjsPajak = [
                'bpjs_kes' => (float) $trxPotongan->pot_bpjs_kes_karyawan,
                'bpjs_tk_jht' => (float) $trxPotongan->pot_bpjs_jht_karyawan,
                'bpjs_tk_jp' => (float) $trxPotongan->pot_bpjs_jp_karyawan,
                'bpjs_tk' => (float) $trxPotongan->pot_bpjs_jht_karyawan + (float) $trxPotongan->pot_bpjs_jp_karyawan,
                'pph21' => (float) $trxPotongan->pot_pph21_karyawan,
                'tarif_ter_persen' => (float) $trxPotongan->tarif_ter_persen,
                'total_potongan' => (float) $trxPotongan->total_potongan_karyawan,
                'ptkp' => $trxPotongan->hrm_ptkp_code ?? 'TK/0',
                'ter_kategori' => $trxPotongan->hrm_ter_kategori ?? 'A',
                'metode_pajak' => $trxPotongan->metode_pajak ?? 'GROSS',
            ];
        } else {
            $totalPendapatanKomponen = $komponen->where('tipe', 'pendapatan')->sum('nominal_default');
            $brutoPajak = ((float) ($pajakBpjsCfg->gaji_pokok ?? 0) + (float) ($pajakBpjsCfg->tunjangan_tetap ?? 0)) > 0
                ? ((float) ($pajakBpjsCfg->gaji_pokok ?? 0) + (float) ($pajakBpjsCfg->tunjangan_tetap ?? 0))
                : (float) $totalPendapatanKomponen;

            $dasarUpahBpjs = (float) ($pajakBpjsCfg->dasar_upah_bpjs ?? 0) > 0
                ? (float) $pajakBpjsCfg->dasar_upah_bpjs
                : $brutoPajak;

            $calc = $this->hitungKomponenPotongan(
                $pajakBpjsCfg ?? (object) [],
                $dasarUpahBpjs,
                $brutoPajak,
                $bpjsConfig,
                $listTer
            );

            $potonganBpjsPajak = [
                'bpjs_kes' => $calc['pot_bpjs_kes'],
                'bpjs_tk_jht' => $calc['pot_jht'],
                'bpjs_tk_jp' => $calc['pot_jp'],
                'bpjs_tk' => $calc['pot_bpjs_tk'],
                'pph21' => $calc['pot_pph21_karyawan'],
                'tarif_ter_persen' => $calc['tarif_ter_persen'],
                'total_potongan' => $calc['total_potongan'],
                'ptkp' => $pajakBpjsCfg->hrm_ptkp_code ?? 'TK/0',
                'ter_kategori' => $pajakBpjsCfg->hrm_ter_kategori ?? 'A',
                'metode_pajak' => $pajakBpjsCfg->metode_pajak ?? 'GROSS',
            ];
        }

        return response()->json([
            'status' => true,
            'pegawai' => $pegawai,
            'komponen' => $komponen,
            'gaji' => $gajiInfo,
            'pajak_bpjs' => $pajakBpjsCfg,
            'potongan_bpjs_pajak' => $potonganBpjsPajak,
        ]);
    }
    public function payroll_data_gaji_store(Request $request)
    {
        $request->validate([
            'hrm_m_pegawai_code' => 'required|string',
            'komponen'           => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $pegawaiCode = $request->hrm_m_pegawai_code;
            $bulan       = $request->input('bulan', date('n'));
            $tahun       = $request->input('tahun', date('Y'));

            // 1. Save / Update Info Bank
            DB::table('hrm_m_gaji_pokok')->updateOrInsert(
                ['hrm_m_pegawai_code' => $pegawaiCode],
                [
                    'nama_bank'      => $request->nama_bank,
                    'nomor_rekening' => $request->nomor_rekening,
                    'updated_at'     => now(),
                    'created_at'     => now(),
                ]
            );

            // 2. Refresh Pivot Komponen Pegawai
            DB::table('hrm_pegawai_komponen')->where('hrm_m_pegawai_code', $pegawaiCode)->delete();

            $insertPivot     = [];
            $totalPendapatan = 0;
            $totalPotongan   = 0;

            foreach ($request->komponen as $kodeKomponen => $nominal) {
                $komponenMaster = DB::table('hrm_komponen_gaji')->where('kode_komponen', $kodeKomponen)->first();

                if ($komponenMaster) {
                    $nom = floatval($nominal) ?? 0;
                    $insertPivot[] = [
                        'hrm_m_pegawai_code' => $pegawaiCode,
                        'id_komponen'        => $komponenMaster->id_komponen,
                        'nominal'            => $nom,
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ];

                    if ($komponenMaster->tipe === 'pendapatan') {
                        $totalPendapatan += $nom;
                    } else {
                        $totalPotongan += $nom;
                    }
                }
            }

            if (!empty($insertPivot)) {
                DB::table('hrm_pegawai_komponen')->insert($insertPivot);
            }

            // 3. SIMPAN KE TABEL hrm_penggajian
            DB::table('hrm_penggajian')->updateOrInsert(
                [
                    'hrm_m_pegawai_code' => $pegawaiCode,
                    'bulan'              => $bulan,
                    'tahun'              => $tahun,
                ],
                [
                    'total_pendapatan' => $totalPendapatan,
                    'total_potongan'   => $totalPotongan,
                    'take_home_pay'    => $totalPendapatan - $totalPotongan,
                    'status'           => 'PAID',
                    'tanggal_bayar'  => now(),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Struktur gaji & status pembayaran berhasil disimpan!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan data gaji: ' . $e->getMessage()
            ], 500);
        }
    }
    public function payroll_data_gaji_export_excel(Request $request)
    {
        return Excel::download(
            new GajiPegawaiExport($request->dept_code, $request->search, $request->bulan, $request->tahun),
            'Master_Gaji_Pegawai_' . date('Ymd_His') . '.xlsx'
        );
    }
    public function payroll_data_gaji_print($pegawaiCode)
    {
        $pegawai = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
            ->where('p.hrm_m_pegawai_code', $pegawaiCode)
            ->select('p.*', 'd.hrm_departemen_name', 'd.hrm_departemen_lokasi', 'd.hrm_departemen_kepala')
            ->first();

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan');
        }

        $gaji = DB::table('hrm_m_gaji_pokok')->where('hrm_m_pegawai_code', $pegawaiCode)->first();

        $komponens = DB::table('hrm_komponen_gaji as k')
            ->leftJoin('hrm_pegawai_komponen as pk', function ($join) use ($pegawaiCode) {
                $join->on('k.id_komponen', '=', 'pk.id_komponen')
                    ->where('pk.hrm_m_pegawai_code', '=', $pegawaiCode);
            })
            ->where('k.is_active', true)
            ->select('k.nama_komponen', 'k.tipe', DB::raw('COALESCE(pk.nominal, 0) as nominal'))
            ->orderBy('k.id_komponen', 'asc')
            ->get();

        $pdf = Pdf::loadView('app-hrm.payroll.data-gaji.report.report-slip-gaji', compact('pegawai', 'gaji', 'komponens'))->setPaper('a5', 'landscape');
        return $pdf->stream('Slip_Gaji_' . $pegawai->hrm_m_pegawai_nip . '.pdf');
    }
    public function payroll_data_gaji_get_status(Request $request, $pegawaiCode)
    {
        $tahun = $request->input('tahun', date('Y')); // Default tahun berjalan (e.g. 2026)

        // 1. Ambil data transaksi yang SUDAH DIBAYAR di tahun tersebut
        $gajiLunas = DB::table('hrm_penggajian')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->where('tahun', $tahun)
            ->where('status', 'PAID')
            ->pluck('tanggal_bayar', 'bulan') // Produces [bulan => tanggal_bayar]
            ->toArray();

        // 2. Map 12 bulan untuk mengecek status masing-masing bulan
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $riwayatBulan = [];
        foreach ($namaBulan as $numBulan => $nama) {
            $isPaid = isset($gajiLunas[$numBulan]);

            $riwayatBulan[] = [
                'bulan_angka'   => $numBulan,
                'nama_bulan'    => $nama,
                'tahun'         => $tahun,
                'is_paid'       => $isPaid,
                'status'        => $isPaid ? 'LUNAS' : 'BELUM DIBAYAR',
                'tanggal_bayar' => $isPaid ? date('d-m-Y H:i', strtotime($gajiLunas[$numBulan])) : null
            ];
        }

        return response()->json([
            'status' => true,
            'pegawai_code' => $pegawaiCode,
            'tahun' => $tahun,
            'data' => $riwayatBulan
        ]);
    }
    public function payroll_data_gaji_preview_html($pegawaiCode)
    {
        $pegawai = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
            ->where('p.hrm_m_pegawai_code', $pegawaiCode)
            ->select('p.*', 'd.hrm_departemen_name', 'd.hrm_departemen_lokasi', 'd.hrm_departemen_kepala')
            ->first();

        if (!$pegawai) {
            return response('<div style="text-align:center; padding: 20px;">Data pegawai tidak ditemukan.</div>', 404);
        }

        $gaji = DB::table('hrm_m_gaji_pokok')->where('hrm_m_pegawai_code', $pegawaiCode)->first();

        $komponens = DB::table('hrm_komponen_gaji as k')
            ->leftJoin('hrm_pegawai_komponen as pk', function ($join) use ($pegawaiCode) {
                $join->on('k.id_komponen', '=', 'pk.id_komponen')
                    ->where('pk.hrm_m_pegawai_code', '=', $pegawaiCode);
            })
            ->where('k.is_active', true)
            ->select('k.nama_komponen', 'k.tipe', DB::raw('COALESCE(pk.nominal, 0) as nominal'))
            ->orderBy('k.id_komponen', 'asc')
            ->get();

        // Return view HTML langsung (bukan stream PDF)
        return view('app-hrm.payroll.data-gaji.report.report-slip-gaji', compact('pegawai', 'gaji', 'komponens'));
    }
    // DATA SLIP GAJI
    public function payroll_slip_gaji($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            return view('app-hrm.payroll.slip-gaji', ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function payroll_pajak_bpjs($akses, $id, Request $request = null)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $request = $request ?? request();
        $periode = $request->get('periode', now()->format('Y-m'));

        $bpjsConfig = DB::table('hrm_master_bpjs_config')
            ->where('is_active', true)
            ->first() ?? (object) [
                'hrm_bpjs_config_code' => 'DEFAULT_2026',
                'bpjs_kes_karyawan_persen' => 1.00,
                'bpjs_kes_perusahaan_persen' => 4.00,
                'bpjs_kes_max_upah' => 12000000,
                'bpjs_jht_karyawan_persen' => 2.00,
                'bpjs_jht_perusahaan_persen' => 3.70,
                'bpjs_jp_karyawan_persen' => 1.00,
                'bpjs_jp_perusahaan_persen' => 2.00,
                'bpjs_jp_max_upah' => 10547400,
                'bpjs_jkk_perusahaan_persen' => 0.24,
                'bpjs_jkm_perusahaan_persen' => 0.30,
            ];

        $listPtkp = DB::table('hrm_master_ptkp')->orderBy('id_hrm_master_ptkp')->get();
        $listDepartemen = DB::table('hrm_departemen')->orderBy('hrm_departemen_name')->get();
        $listJabatan = DB::table('hrm_jabatan')->orderBy('hrm_jabatan_name')->get();
        $listTer = DB::table('hrm_master_ter_tarif')
            ->orderBy('hrm_ter_kategori')
            ->orderBy('bruto_min')
            ->get();

        $pegawaiRows = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_pegawai_pajak_bpjs as cfg', 'p.hrm_m_pegawai_code', '=', 'cfg.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_ptkp as ptkp', 'cfg.hrm_ptkp_code', '=', 'ptkp.hrm_ptkp_code')
            ->leftJoin('hrm_departemen as dept', 'cfg.hrm_departemen_code', '=', 'dept.hrm_departemen_code')
            ->leftJoin('hrm_jabatan as jab', 'cfg.hrm_jabatan_code', '=', 'jab.hrm_jabatan_code')
            ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code')
            ->select([
                'p.id_hrm_m_pegawai',
                'p.hrm_m_pegawai_code',
                'p.hrm_m_pegawai_nip',
                'p.hrm_m_pegawai_nik',
                'p.hrm_m_pegawai_name',
                'p.hrm_m_position_code',
                'pos.hrm_master_position_name',
                DB::raw("COALESCE(dept.hrm_departemen_name, 'Umum') as nama_departemen"),
                DB::raw("COALESCE(cfg.hrm_departemen_code, '') as hrm_departemen_code"),
                DB::raw("COALESCE(jab.hrm_jabatan_name, pos.hrm_master_position_name, 'Staff') as nama_jabatan"),
                DB::raw("COALESCE(cfg.hrm_jabatan_code, '') as hrm_jabatan_code"),
                DB::raw("COALESCE(cfg.npwp_nomor, '-') as npwp_nomor"),
                DB::raw("COALESCE(cfg.is_npwp_valid, 1) as is_npwp_valid"),
                DB::raw("COALESCE(cfg.hrm_ptkp_code, 'TK/0') as hrm_ptkp_code"),
                DB::raw("COALESCE(ptkp.hrm_ter_kategori, 'A') as hrm_ter_kategori"),
                DB::raw("COALESCE(cfg.metode_pajak, 'GROSS') as metode_pajak"),
                DB::raw("COALESCE(cfg.no_bpjs_kesehatan, '-') as no_bpjs_kesehatan"),
                DB::raw("COALESCE(cfg.is_bpjs_kes_aktif, 1) as is_bpjs_kes_aktif"),
                DB::raw("COALESCE(cfg.no_bpjs_ketenagakerjaan, '-') as no_bpjs_ketenagakerjaan"),
                DB::raw("COALESCE(cfg.mode_bpjs_tk, 'FULL') as mode_bpjs_tk"),
                DB::raw("COALESCE(cfg.gaji_pokok, 0) as gaji_pokok"),
                DB::raw("COALESCE(cfg.tunjangan_tetap, 0) as tunjangan_tetap"),
                DB::raw("COALESCE(cfg.dasar_upah_bpjs, 0) as dasar_upah_bpjs"),
            ])
            ->orderBy('p.hrm_m_pegawai_name')
            ->get();

        $pegawaiFormatted = $pegawaiRows->map(function ($row) use ($bpjsConfig, $listTer) {
            $brutoPajak = (float) $row->gaji_pokok + (float) $row->tunjangan_tetap;
            $dasarUpahBpjs = (float) $row->dasar_upah_bpjs > 0 ? (float) $row->dasar_upah_bpjs : $brutoPajak;

            $calc = $this->hitungKomponenPotongan(
                $row,
                $dasarUpahBpjs,
                $brutoPajak,
                $bpjsConfig,
                $listTer
            );

            return [
                'id' => $row->id_hrm_m_pegawai,
                'code' => $row->hrm_m_pegawai_code,
                'nip' => $row->hrm_m_pegawai_nip,
                'nik' => $row->hrm_m_pegawai_nik,
                'nama' => $row->hrm_m_pegawai_name,
                'divisi' => $row->nama_departemen,
                'divisi_code' => $row->hrm_departemen_code,
                'jabatan' => $row->nama_jabatan,
                'jabatan_code' => $row->hrm_jabatan_code,
                'ptkp' => $row->hrm_ptkp_code,
                'ter_kategori' => $row->hrm_ter_kategori,
                'npwp' => $row->npwp_nomor,
                'hasNpwp' => (bool) $row->is_npwp_valid,
                'gajiPokok' => (float) $row->gaji_pokok,
                'tunjanganTetap' => (float) $row->tunjangan_tetap,
                'upahBpjs' => $dasarUpahBpjs,
                'brutoPajak' => $brutoPajak,
                'bpjsKesAktif' => (bool) $row->is_bpjs_kes_aktif,
                'bpjsTkMode' => strtolower($row->mode_bpjs_tk),
                'metodePajak' => $row->metode_pajak,
                'perhitungan' => $calc,
            ];
        })->values();

        return view('app-hrm.payroll.bpjs-dan-pajak', [
            'akses' => $akses,
            'code' => $id,
            'periode' => $periode,
            'bpjsConfig' => $bpjsConfig,
            'listPtkp' => $listPtkp,
            'listDepartemen' => $listDepartemen,
            'listJabatan' => $listJabatan,
            'listTer' => $listTer,
            'pegawaiData' => $pegawaiFormatted,
        ]);
    }
    private function hitungKomponenPotongan($pegawai, float $dasarUpahBpjs, float $brutoPajak, $bpjsConfig, $listTer): array
    {
        $isKesAktif = (bool) ($pegawai->is_bpjs_kes_aktif ?? true);
        $modeTk = strtoupper($pegawai->mode_bpjs_tk ?? 'FULL');
        $kategoriTer = strtoupper($pegawai->hrm_ter_kategori ?? 'A');
        $metodePajak = strtoupper($pegawai->metode_pajak ?? 'GROSS');

        $dasarKes = min($dasarUpahBpjs, (float) $bpjsConfig->bpjs_kes_max_upah);
        $potBpjsKes = $isKesAktif ? round($dasarKes * ((float) $bpjsConfig->bpjs_kes_karyawan_persen / 100)) : 0;
        $ptBpjsKes = $isKesAktif ? round($dasarKes * ((float) $bpjsConfig->bpjs_kes_perusahaan_persen / 100)) : 0;

        $potJht = 0;
        $potJp = 0;
        if (in_array($modeTk, ['FULL', 'JHT_ONLY'])) {
            $potJht = round($dasarUpahBpjs * ((float) $bpjsConfig->bpjs_jht_karyawan_persen / 100));
        }
        if ($modeTk === 'FULL') {
            $dasarJp = min($dasarUpahBpjs, (float) $bpjsConfig->bpjs_jp_max_upah);
            $potJp = round($dasarJp * ((float) $bpjsConfig->bpjs_jp_karyawan_persen / 100));
        }
        $potBpjsTk = $potJht + $potJp;

        $tarifRow = $listTer
            ->where('hrm_ter_kategori', $kategoriTer)
            ->filter(function ($item) use ($brutoPajak) {
                $minOk = $brutoPajak >= (float) $item->bruto_min;
                $maxOk = is_null($item->bruto_max) || $brutoPajak <= (float) $item->bruto_max;
                return $minOk && $maxOk;
            })
            ->first();

        $tarifPersen = $tarifRow ? (float) $tarifRow->tarif_persen : 0.0;
        $nilaiPph21 = round($brutoPajak * ($tarifPersen / 100));
        $potPph21Karyawan = ($metodePajak === 'GROSS') ? $nilaiPph21 : 0;

        $totalPotongan = $potBpjsKes + $potBpjsTk + $potPph21Karyawan;

        return [
            'pot_bpjs_kes' => $potBpjsKes,
            'pt_bpjs_kes' => $ptBpjsKes,
            'pot_jht' => $potJht,
            'pot_jp' => $potJp,
            'pot_bpjs_tk' => $potBpjsTk,
            'tarif_ter_persen' => $tarifPersen,
            'nilai_pph21' => $nilaiPph21,
            'pot_pph21_karyawan' => $potPph21Karyawan,
            'total_potongan' => $totalPotongan,
        ];
    }

    public function simpan_skema_potongan_pegawai(Request $request)
    {
        $validated = $request->validate([
            'hrm_m_pegawai_code' => 'required|string',
            'hrm_ptkp_code' => 'required|string',
            'npwp_nomor' => 'nullable|string|max:30',
            'is_npwp_valid' => 'required|boolean',
            'metode_pajak' => 'required|in:GROSS,NET,GROSS_UP',
            'is_bpjs_kes_aktif' => 'required|boolean',
            'mode_bpjs_tk' => 'required|in:FULL,JHT_ONLY,NONAKTIF',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan_tetap' => 'required|numeric|min:0',
            'dasar_upah_bpjs' => 'required|numeric|min:0',
        ]);

        DB::table('hrm_pegawai_pajak_bpjs')->updateOrInsert(
            ['hrm_m_pegawai_code' => $validated['hrm_m_pegawai_code']],
            array_merge($validated, ['updated_at' => now()])
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Pengaturan potongan pegawai berhasil disimpan.',
        ]);
    }
    public function simpan_skema_potongan_massal(Request $request)
    {
        $validated = $request->validate([
            'target_type' => 'required|in:all,divisi,jabatan',
            'target_value' => 'nullable|string',
            'is_bpjs_kes_aktif' => 'nullable|in:keep,0,1',
            'mode_bpjs_tk' => 'nullable|in:keep,FULL,JHT_ONLY,NONAKTIF',
            'metode_pajak' => 'nullable|in:keep,GROSS,NET,GROSS_UP',
        ]);

        $allPegawai = DB::table('hrm_master_pegawai')->pluck('hrm_m_pegawai_code');
        foreach ($allPegawai as $kodePegawai) {
            DB::table('hrm_pegawai_pajak_bpjs')->insertOrIgnore([
                'hrm_m_pegawai_code' => $kodePegawai,
                'hrm_ptkp_code' => 'TK/0',
                'metode_pajak' => 'GROSS',
                'is_bpjs_kes_aktif' => true,
                'mode_bpjs_tk' => 'FULL',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $query = DB::table('hrm_pegawai_pajak_bpjs');
        if ($validated['target_type'] === 'divisi' && !empty($validated['target_value'])) {
            $query->where('hrm_departemen_code', $validated['target_value']);
        } elseif ($validated['target_type'] === 'jabatan' && !empty($validated['target_value'])) {
            $query->where('hrm_jabatan_code', $validated['target_value']);
        }

        $updateData = ['updated_at' => now()];
        if (!empty($validated['is_bpjs_kes_aktif']) && $validated['is_bpjs_kes_aktif'] !== 'keep') {
            $updateData['is_bpjs_kes_aktif'] = (int) $validated['is_bpjs_kes_aktif'];
        }
        if (!empty($validated['mode_bpjs_tk']) && $validated['mode_bpjs_tk'] !== 'keep') {
            $updateData['mode_bpjs_tk'] = $validated['mode_bpjs_tk'];
        }
        if (!empty($validated['metode_pajak']) && $validated['metode_pajak'] !== 'keep') {
            $updateData['metode_pajak'] = $validated['metode_pajak'];
        }

        $affected = $query->update($updateData);

        return response()->json([
            'status' => 'success',
            'message' => "Skema potongan berhasil diterapkan ke {$affected} data pegawai.",
        ]);
    }
    public function simpan_master_tarif(Request $request)
    {
        $validated = $request->validate([
            'bpjs_kes_max_upah' => 'required|numeric|min:0',
            'bpjs_jp_max_upah' => 'required|numeric|min:0',
            'bpjs_jkk_perusahaan_persen' => 'required|numeric|min:0',
        ]);

        DB::table('hrm_master_bpjs_config')
            ->where('is_active', true)
            ->update(array_merge($validated, ['updated_at' => now()]));

        return response()->json([
            'status' => 'success',
            'message' => 'Parameter tarif BPJS berhasil diperbarui.',
        ]);
    }
    public function simpan_potongan_periode(Request $request)
    {
        $validated = $request->validate([
            'periode_payroll' => 'required|string|size:7', // YYYY-MM
        ]);

        $bpjsConfig = DB::table('hrm_master_bpjs_config')->where('is_active', true)->first();
        if (!$bpjsConfig) {
            return response()->json(['status' => 'error', 'message' => 'Konfigurasi BPJS aktif belum ditemukan.'], 422);
        }

        $listTer = DB::table('hrm_master_ter_tarif')->get();
        $rows = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_pegawai_pajak_bpjs as cfg', 'p.hrm_m_pegawai_code', '=', 'cfg.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_ptkp as ptkp', 'cfg.hrm_ptkp_code', '=', 'ptkp.hrm_ptkp_code')
            ->select([
                'p.hrm_m_pegawai_code',
                'cfg.hrm_departemen_code',
                'cfg.hrm_jabatan_code',
                DB::raw("COALESCE(cfg.hrm_ptkp_code, 'TK/0') as hrm_ptkp_code"),
                DB::raw("COALESCE(ptkp.hrm_ter_kategori, 'A') as hrm_ter_kategori"),
                DB::raw("COALESCE(cfg.metode_pajak, 'GROSS') as metode_pajak"),
                DB::raw("COALESCE(cfg.is_bpjs_kes_aktif, 1) as is_bpjs_kes_aktif"),
                DB::raw("COALESCE(cfg.mode_bpjs_tk, 'FULL') as mode_bpjs_tk"),
                DB::raw("COALESCE(cfg.gaji_pokok, 0) as gaji_pokok"),
                DB::raw("COALESCE(cfg.tunjangan_tetap, 0) as tunjangan_tetap"),
                DB::raw("COALESCE(cfg.dasar_upah_bpjs, 0) as dasar_upah_bpjs"),
            ])
            ->get();

        foreach ($rows as $row) {
            $bruto = (float) $row->gaji_pokok + (float) $row->tunjangan_tetap;
            $dasarBpjs = (float) $row->dasar_upah_bpjs > 0 ? (float) $row->dasar_upah_bpjs : $bruto;
            $calc = $this->hitungKomponenPotongan($row, $dasarBpjs, $bruto, $bpjsConfig, $listTer);

            DB::table('hrm_transaksi_potongan_bulanan')->updateOrInsert(
                [
                    'periode_payroll' => $validated['periode_payroll'],
                    'hrm_m_pegawai_code' => $row->hrm_m_pegawai_code,
                ],
                [
                    'kode_transaksi_potongan' => 'POT-' . str_replace('-', '', $validated['periode_payroll']) . '-' . $row->hrm_m_pegawai_code,
                    'hrm_departemen_code' => $row->hrm_departemen_code,
                    'hrm_jabatan_code' => $row->hrm_jabatan_code,
                    'hrm_ptkp_code' => $row->hrm_ptkp_code,
                    'hrm_ter_kategori' => $row->hrm_ter_kategori,
                    'metode_pajak' => $row->metode_pajak,
                    'dasar_upah_bpjs' => $dasarBpjs,
                    'penghasilan_bruto_pajak' => $bruto,
                    'pot_bpjs_kes_karyawan' => $calc['pot_bpjs_kes'],
                    'pot_bpjs_jht_karyawan' => $calc['pot_jht'],
                    'pot_bpjs_jp_karyawan' => $calc['pot_jp'],
                    'tarif_ter_persen' => $calc['tarif_ter_persen'],
                    'nilai_pph21' => $calc['nilai_pph21'],
                    'pot_pph21_karyawan' => $calc['pot_pph21_karyawan'],
                    'total_potongan_karyawan' => $calc['total_potongan'],
                    'tanggungan_bpjs_kes_pt' => $calc['pt_bpjs_kes'],
                    'tanggungan_bpjs_jkk_pt' => round($dasarBpjs * ((float) $bpjsConfig->bpjs_jkk_perusahaan_persen / 100)),
                    'tanggungan_bpjs_jkm_pt' => round($dasarBpjs * ((float) $bpjsConfig->bpjs_jkm_perusahaan_persen / 100)),
                    'status_posting' => 'DRAFT',
                    'updated_at' => now(),
                ]
            );
        }

        return response()->json([
            'status' => 'success',
            'message' => "Potongan periode {$validated['periode_payroll']} berhasil dihitung dan disimpan ke database.",
        ]);
    }

    public function get_data_potongan_pegawai(Request $request)
    {
        $periode = $request->get('periode', now()->format('Y-m'));
        $divisi = $request->get('divisi');
        $jabatan = $request->get('jabatan');
        $ptkpCode = $request->get('ptkp');

        $bpjsConfig = DB::table('hrm_master_bpjs_config')
            ->where('is_active', true)
            ->first() ?? (object) [
                'bpjs_kes_karyawan_persen' => 1.00,
                'bpjs_kes_perusahaan_persen' => 4.00,
                'bpjs_kes_max_upah' => 12000000,
                'bpjs_jht_karyawan_persen' => 2.00,
                'bpjs_jht_perusahaan_persen' => 3.70,
                'bpjs_jp_karyawan_persen' => 1.00,
                'bpjs_jp_perusahaan_persen' => 2.00,
                'bpjs_jp_max_upah' => 10547400,
                'bpjs_jkk_perusahaan_persen' => 0.24,
                'bpjs_jkm_perusahaan_persen' => 0.30,
            ];

        $listTer = DB::table('hrm_master_ter_tarif')
            ->orderBy('hrm_ter_kategori')
            ->orderBy('bruto_min')
            ->get();

        $query = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_pegawai_pajak_bpjs as cfg', 'p.hrm_m_pegawai_code', '=', 'cfg.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_ptkp as ptkp', 'cfg.hrm_ptkp_code', '=', 'ptkp.hrm_ptkp_code')
            ->leftJoin('hrm_departemen as dept', 'cfg.hrm_departemen_code', '=', 'dept.hrm_departemen_code')
            ->leftJoin('hrm_jabatan as jab', 'cfg.hrm_jabatan_code', '=', 'jab.hrm_jabatan_code')
            ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code')
            ->select([
                'p.id_hrm_m_pegawai',
                'p.hrm_m_pegawai_code',
                'p.hrm_m_pegawai_nip',
                'p.hrm_m_pegawai_nik',
                'p.hrm_m_pegawai_name',
                DB::raw("COALESCE(dept.hrm_departemen_name, 'Umum') as nama_departemen"),
                DB::raw("COALESCE(cfg.hrm_departemen_code, '') as hrm_departemen_code"),
                DB::raw("COALESCE(jab.hrm_jabatan_name, pos.hrm_master_position_name, 'Staff') as nama_jabatan"),
                DB::raw("COALESCE(cfg.hrm_jabatan_code, '') as hrm_jabatan_code"),
                DB::raw("COALESCE(cfg.npwp_nomor, '-') as npwp_nomor"),
                DB::raw("COALESCE(cfg.is_npwp_valid, 1) as is_npwp_valid"),
                DB::raw("COALESCE(cfg.hrm_ptkp_code, 'TK/0') as hrm_ptkp_code"),
                DB::raw("COALESCE(ptkp.hrm_ter_kategori, 'A') as hrm_ter_kategori"),
                DB::raw("COALESCE(cfg.metode_pajak, 'GROSS') as metode_pajak"),
                DB::raw("COALESCE(cfg.is_bpjs_kes_aktif, 1) as is_bpjs_kes_aktif"),
                DB::raw("COALESCE(cfg.mode_bpjs_tk, 'FULL') as mode_bpjs_tk"),
                DB::raw("COALESCE(cfg.gaji_pokok, 0) as gaji_pokok"),
                DB::raw("COALESCE(cfg.tunjangan_tetap, 0) as tunjangan_tetap"),
                DB::raw("COALESCE(cfg.dasar_upah_bpjs, 0) as dasar_upah_bpjs"),
            ]);

        if (!empty($divisi)) {
            $query->where('cfg.hrm_departemen_code', $divisi);
        }
        if (!empty($jabatan)) {
            $query->where('cfg.hrm_jabatan_code', $jabatan);
        }
        if (!empty($ptkpCode)) {
            $query->where(DB::raw("COALESCE(cfg.hrm_ptkp_code, 'TK/0')"), $ptkpCode);
        }

        $rows = $query->orderBy('p.hrm_m_pegawai_name')->get();

        $data = $rows->map(function ($row) use ($bpjsConfig, $listTer) {
            $brutoPajak = (float) $row->gaji_pokok + (float) $row->tunjangan_tetap;
            $dasarUpahBpjs = (float) $row->dasar_upah_bpjs > 0 ? (float) $row->dasar_upah_bpjs : $brutoPajak;
            $calc = $this->hitungKomponenPotongan($row, $dasarUpahBpjs, $brutoPajak, $bpjsConfig, $listTer);

            return [
                'id' => $row->id_hrm_m_pegawai,
                'code' => $row->hrm_m_pegawai_code,
                'nip' => $row->hrm_m_pegawai_nip,
                'nik' => $row->hrm_m_pegawai_nik,
                'nama' => $row->hrm_m_pegawai_name,
                'divisi' => $row->nama_departemen,
                'divisi_code' => $row->hrm_departemen_code,
                'jabatan' => $row->nama_jabatan,
                'jabatan_code' => $row->hrm_jabatan_code,
                'ptkp' => $row->hrm_ptkp_code,
                'ter_kategori' => $row->hrm_ter_kategori,
                'npwp' => $row->npwp_nomor,
                'hasNpwp' => (bool) $row->is_npwp_valid,
                'gajiPokok' => (float) $row->gaji_pokok,
                'tunjanganTetap' => (float) $row->tunjangan_tetap,
                'upahBpjs' => $dasarUpahBpjs,
                'brutoPajak' => $brutoPajak,
                'bpjsKesAktif' => (bool) $row->is_bpjs_kes_aktif,
                'bpjsTkMode' => strtolower($row->mode_bpjs_tk),
                'metodePajak' => $row->metode_pajak,
                'perhitungan' => $calc,
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'periode' => $periode,
            'total_potongan' => $data->sum(fn($item) => $item['perhitungan']['total_potongan']),
            'data' => $data,
        ]);
    }
    public function get_detail_potongan_pegawai(string $pegawaiCode)
    {
        $pegawai = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_pegawai_pajak_bpjs as cfg', 'p.hrm_m_pegawai_code', '=', 'cfg.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_ptkp as ptkp', 'cfg.hrm_ptkp_code', '=', 'ptkp.hrm_ptkp_code')
            ->where('p.hrm_m_pegawai_code', $pegawaiCode)
            ->select([
                'p.*',
                'cfg.hrm_departemen_code',
                'cfg.hrm_jabatan_code',
                'cfg.npwp_nomor',
                'cfg.is_npwp_valid',
                'cfg.hrm_ptkp_code',
                'ptkp.hrm_ter_kategori',
                'cfg.metode_pajak',
                'cfg.no_bpjs_kesehatan',
                'cfg.is_bpjs_kes_aktif',
                'cfg.no_bpjs_ketenagakerjaan',
                'cfg.mode_bpjs_tk',
                'cfg.gaji_pokok',
                'cfg.tunjangan_tetap',
                'cfg.dasar_upah_bpjs',
            ])
            ->first();

        if (!$pegawai) {
            return response()->json(['status' => 'error', 'message' => 'Data pegawai tidak ditemukan.'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $pegawai]);
    }
    public function get_master_referensi_pajak()
    {
        return response()->json([
            'status' => 'success',
            'bpjs_config' => DB::table('hrm_master_bpjs_config')->where('is_active', true)->first(),
            'ptkp' => DB::table('hrm_master_ptkp')->orderBy('id_hrm_master_ptkp')->get(),
            'ter_tarif' => DB::table('hrm_master_ter_tarif')->orderBy('hrm_ter_kategori')->orderBy('bruto_min')->get(),
            'departemen' => DB::table('hrm_departemen')->orderBy('hrm_departemen_name')->get(),
            'jabatan' => DB::table('hrm_jabatan')->orderBy('hrm_jabatan_name')->get(),
        ]);
    }
    public function get_rekap_potongan_periode(Request $request)
    {
        $periode = $request->get('periode_payroll', now()->format('Y-m'));

        $rows = DB::table('hrm_transaksi_potongan_bulanan as tr')
            ->leftJoin('hrm_master_pegawai as p', 'tr.hrm_m_pegawai_code', '=', 'p.hrm_m_pegawai_code')
            ->where('tr.periode_payroll', $periode)
            ->select('tr.*', 'p.hrm_m_pegawai_name', 'p.hrm_m_pegawai_nik')
            ->orderBy('p.hrm_m_pegawai_name')
            ->get();

        return response()->json([
            'status' => 'success',
            'periode_payroll' => $periode,
            'total_potongan_karyawan' => $rows->sum('total_potongan_karyawan'),
            'data' => $rows,
        ]);
    }
    public function posting_potongan_periode(Request $request)
    {
        $validated = $request->validate([
            'periode_payroll' => 'required|string|size:7',
        ]);

        $updated = DB::table('hrm_transaksi_potongan_bulanan')
            ->where('periode_payroll', $validated['periode_payroll'])
            ->update([
                'status_posting' => 'FINAL',
                'updated_at' => now(),
            ]);

        return response()->json([
            'status' => 'success',
            'message' => "Sebanyak {$updated} data potongan periode {$validated['periode_payroll']} berhasil di-posting (FINAL).",
        ]);
    }
    // TARGET KPI
    public function manajemen_kpi_target($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            // Ambil data pegawai beserta nama departemennya
            $pegawais = DB::table('hrm_master_pegawai as p')
                ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
                ->select(
                    'p.hrm_m_pegawai_code',
                    'p.hrm_m_pegawai_name',
                    'p.hrm_m_pegawai_nip',
                    'p.hrm_m_position_code',
                    'd.hrm_departemen_name'
                )
                ->get();

            // Query Rekapitulasi KPI
            $queryRekap = DB::table('hrm_kpi_rekap as r')
                ->leftJoin('hrm_master_pegawai as p', 'r.hrm_m_pegawai_code', '=', 'p.hrm_m_pegawai_code')
                ->select(
                    'r.id_hrm_kpi_rekap',
                    'r.hrm_kpi_rekap_code',
                    'r.hrm_m_pegawai_code',
                    'r.hrm_kpi_rekap_periode',
                    'r.hrm_kpi_rekap_total',
                    'r.hrm_kpi_rekap_cat',
                    'p.hrm_m_pegawai_name',
                    'p.hrm_m_pegawai_nip'
                );

            // Jika pegawai biasa, batasi rekap hanya milik NIP nya
            if (Auth::check() && Auth::user()->access_code !== 'master') {
                $userNip = Auth::user()->userid;
                $queryRekap->where('p.hrm_m_pegawai_nip', $userNip);
            }

            $rekaps = $queryRekap->orderBy('r.created_at', 'desc')->get();
            return view('app-hrm.manajemen.penilaian-kpi', compact('pegawais', 'rekaps'), ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function getKpiByDept($deptCode, Request $request)
    {
        // 1. Tangkap pegawai_code dan periode dari Query String atau Form Input
        $pegawaiCode = $request->input('pegawai_code') ?? $request->query('pegawai_code');
        $periode     = $request->input('periode') ?? $request->query('periode') ?? date('Y-m');

        // 2. Ambil Master KPI berdasarkan kode departemen
        $kpis = DB::table('hrm_kpi_master')
            ->where('hrm_departemen_code', $deptCode)
            ->get();

        // Fallback: Jika departemen tidak ditemukan (misal menggunakan relasi posisi)
        if ($kpis->isEmpty()) {
            $kpis = DB::table('hrm_kpi_master')->get(); // Ambil semua indikator sebagai fallback
        }

        // 3. Process Perhitungan Otomatis
        foreach ($kpis as $kpi) {
            $type = strtolower($kpi->hrm_kpi_master_type ?? 'manual');

            if ($type === 'kehadiran') {
                $kpi->auto_calculated_value = $this->calculateAttendanceScore($pegawaiCode, $periode);
            } elseif ($type === 'sistem') {
                $kpi->auto_calculated_value = $this->calculateSystemScore($pegawaiCode, $periode, $kpi->hrm_kpi_master_formula ?? null);
            } else {
                $kpi->auto_calculated_value = null; // Diisi manual
            }
        }

        return response()->json($kpis);
    }
    public function store(Request $request)
    {
        $request->validate([
            'hrm_m_pegawai_code' => 'required',
            'hrm_kpi_pegawai_periode' => 'required',
            'values' => 'required|array',
        ]);

        $pegawaiCode = $request->hrm_m_pegawai_code;
        $periode = $request->hrm_kpi_pegawai_periode;

        // Cek duplikasi pengisian KPI di bulan yang sama
        $sudahAdaPenilaian = DB::table('hrm_kpi_rekap')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->where('hrm_kpi_rekap_periode', $periode)
            ->exists();

        if ($sudahAdaPenilaian) {
            $pegawai = DB::table('hrm_master_pegawai')
                ->where('hrm_m_pegawai_code', $pegawaiCode)
                ->first();

            $namaPegawai = $pegawai->hrm_m_pegawai_name ?? 'Pegawai';

            return back()->with('error', "Penilaian KPI untuk {$namaPegawai} pada periode {$periode} sudah pernah dibuat. Anda tidak dapat mengisi ulang periode yang sama.");
        }

        DB::beginTransaction();
        try {
            $totalScoreWeighted = 0;
            $evaluator = Auth::user()->name ?? 'System/HRD';
            $now = now();

            foreach ($request->values as $kpiMasterCode => $realizationValue) {
                $kpiMaster = DB::table('hrm_kpi_master')
                    ->where('hrm_kpi_master_code', $kpiMasterCode)
                    ->first();

                if (!$kpiMaster) continue;

                $target = (float) $kpiMaster->hrm_kpi_master_target;
                $bobot = (float) $kpiMaster->hrm_kpi_master_bobot;
                $realisasi = (float) $realizationValue;

                $percentCapaian = $target > 0 ? ($realisasi / $target) * 100 : 0;
                $scoreWeighted = ($percentCapaian * $bobot) / 100;

                $totalScoreWeighted += $scoreWeighted;

                DB::table('hrm_kpi_pegawai')->insert([
                    'hrm_kpi_pegawai_code' => 'KPIG-' . Str::upper(Str::random(8)),
                    'hrm_m_pegawai_code' => $pegawaiCode,
                    'hrm_kpi_master_code' => $kpiMasterCode,
                    'hrm_kpi_pegawai_periode' => $periode,
                    'hrm_kpi_pegawai_value' => $realisasi,
                    'hrm_kpi_pegawai_score' => round($scoreWeighted, 2),
                    'hrm_kpi_pegawai_evaluator' => $evaluator,
                    'hrm_kpi_pegawai_catatan' => $request->catatan[$kpiMasterCode] ?? '-',
                    'hrm_kpi_pegawai_status' => 'SUBMITTED',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Kategori Predikat
            if ($totalScoreWeighted >= 90) {
                $kategori = 'A (Sangat Baik)';
            } elseif ($totalScoreWeighted >= 75) {
                $kategori = 'B (Baik)';
            } elseif ($totalScoreWeighted >= 60) {
                $kategori = 'C (Cukup)';
            } else {
                $kategori = 'D (Kurang)';
            }

            DB::table('hrm_kpi_rekap')->insert([
                'hrm_kpi_rekap_code' => 'RKP-' . Str::upper(Str::random(8)),
                'hrm_m_pegawai_code' => $pegawaiCode,
                'hrm_kpi_rekap_periode' => $periode,
                'hrm_kpi_rekap_total' => round($totalScoreWeighted, 2),
                'hrm_kpi_rekap_cat' => $kategori,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::commit();
            return back()->with('success', 'Penilaian KPI berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan penilaian: ' . $e->getMessage());
        }
    }
    public function show($pegawaiCode, $periode)
    {
        try {
            // 1. Validasi Auth & Hak Akses Pegawai
            if (Auth::check() && Auth::user()->access_code !== 'master') {
                $userNip = Auth::user()->userid;

                $pegawaiAkses = DB::table('hrm_master_pegawai')
                    ->where('hrm_m_pegawai_code', $pegawaiCode)
                    ->first();

                if (!$pegawaiAkses || $pegawaiAkses->hrm_m_pegawai_nip !== $userNip) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Akses ditolak. Anda tidak memiliki izin melihat data ini.'
                    ], 403);
                }
            }

            // 2. Ambil Data Master Pegawai & Departemen
            $pegawai = DB::table('hrm_master_pegawai as p')
                ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
                ->where('p.hrm_m_pegawai_code', $pegawaiCode)
                ->select('p.hrm_m_pegawai_code', 'p.hrm_m_pegawai_name', 'p.hrm_m_pegawai_nip', 'd.hrm_departemen_name')
                ->first();

            if (!$pegawai) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data pegawai tidak ditemukan.'
                ], 404);
            }

            // 3. Ambil Detail Transaksi Indikator KPI
            $details = DB::table('hrm_kpi_pegawai as kp')
                ->join('hrm_kpi_master as km', 'kp.hrm_kpi_master_code', '=', 'km.hrm_kpi_master_code')
                ->where('kp.hrm_m_pegawai_code', $pegawaiCode)
                ->where('kp.hrm_kpi_pegawai_periode', $periode)
                ->select(
                    'kp.hrm_kpi_pegawai_value',
                    'kp.hrm_kpi_pegawai_score',
                    'kp.hrm_kpi_pegawai_catatan',
                    'km.hrm_kpi_master_name',
                    'km.hrm_kpi_master_desc',
                    'km.hrm_kpi_master_bobot',
                    'km.hrm_kpi_master_target'
                )
                ->get();

            // 4. Ambil Rekapitulasi Akhir
            $rekap = DB::table('hrm_kpi_rekap')
                ->where('hrm_m_pegawai_code', $pegawaiCode)
                ->where('hrm_kpi_rekap_periode', $periode)
                ->first();

            // 5. Kembalikan Response JSON Murni
            return response()->json([
                'status'  => 'success',
                'periode' => $periode,
                'pegawai' => $pegawai,
                'rekap'   => $rekap,
                'details' => $details
            ], 200);
        } catch (\Exception $e) {
            // Tangkap exception jika terjadi query error/server error agar balasan tetap berupa JSON
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
    // JADWAL PELATIHAN
    public function pelatihan_pegawai_jadwal($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            return view('app-hrm.manajemen.jadwal-pelatihan', ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    // MASTER PEGAWAI
    public function master_data_pegawai($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {

            $divisi = DB::table('hrm_departemen')->get();
            return view('app-hrm.master-pegawai.data-pegawai', [
                'akses' => $akses,
                'code' => $id,
                'divisi' => $divisi
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function master_data_pegawai_add(Request $request)
    {
        $departemen = DB::table('hrm_departemen')->get();
        return view('app-hrm.master-pegawai.form.form-add-pegawai', compact('departemen'));
    }
    public function master_data_pegawai_data(Request $request)
    {
        $hasStatusCol = Schema::hasColumn('hrm_master_pegawai', 'hrm_m_pegawai_status');
        $hasDeptCol   = Schema::hasColumn('hrm_master_pegawai', 'hrm_departemen_code');

        $query = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_master_position as pos', 'p.hrm_m_position_code', '=', 'pos.hrm_master_position_code');

        if ($hasDeptCol) {
            $query->leftJoin('hrm_departemen as d', 'p.hrm_departemen_code', '=', 'd.hrm_departemen_code');
        }

        $selects = [
            'p.hrm_m_pegawai_code',
            'p.hrm_m_pegawai_name',
            'p.hrm_m_position_code',
            'pos.hrm_master_position_name',
            'p.hrm_m_pegawai_email',
            'p.hrm_m_pegawai_img',
            'p.hrm_m_pegawai_hp',
        ];

        if ($hasDeptCol) {
            $selects[] = 'p.hrm_departemen_code';
            $selects[] = 'd.hrm_departemen_name';
        }
        if ($hasStatusCol) {
            $selects[] = 'p.hrm_m_pegawai_status';
        }

        $defaultAvatar = asset('img/default-avatar.png');
        $profileSubdir = 'pegawai/profile/PA';

        $data = $query->select($selects)
            ->orderBy('p.hrm_m_pegawai_name')
            ->get()
            ->map(function ($item) use ($hasStatusCol, $hasDeptCol, $defaultAvatar, $profileSubdir) {
                $fotoUrl = $defaultAvatar;
                $rawImg  = trim((string) ($item->hrm_m_pegawai_img ?? ''));

                if ($rawImg !== '') {
                    if (preg_match('#^https?://#i', $rawImg)) {
                        $fotoUrl = $rawImg;
                    } else {
                        $clean = ltrim(str_replace('\\', '/', $rawImg), '/');

                        if (str_starts_with($clean, 'public/storage/')) {
                            $relativeStorage = substr($clean, strlen('public/storage/'));
                        } elseif (str_starts_with($clean, 'storage/')) {
                            $relativeStorage = substr($clean, strlen('storage/'));
                        } elseif (str_starts_with($clean, 'public/')) {
                            $relativeStorage = substr($clean, strlen('public/'));
                        } elseif (str_starts_with($clean, 'pegawai/')) {
                            $relativeStorage = $clean;
                        } else {
                            $relativeStorage = $profileSubdir . '/' . basename($clean);
                        }

                        $encodedPath = collect(explode('/', $relativeStorage))
                            ->map(fn($seg) => rawurlencode($seg))
                            ->implode('/');

                        $fotoUrl = asset('storage/' . $encodedPath);
                    }
                }

                $rawStatus = $hasStatusCol ? ($item->hrm_m_pegawai_status ?? 'Aktif') : 'Aktif';
                $isAktif   = in_array(strtolower(trim((string) $rawStatus)), ['1', 'aktif', 'active', 'true'], true);

                $deptCode = $hasDeptCol ? ($item->hrm_departemen_code ?? '') : '';
                $deptName = $hasDeptCol ? ($item->hrm_departemen_name ?? ($deptCode ?: '-')) : '-';

                return [
                    'code'         => $item->hrm_m_pegawai_code,
                    'nama'         => $item->hrm_m_pegawai_name,
                    'jabatan'      => $item->hrm_master_position_name ?? ($item->hrm_m_position_code ?? '-'),
                    'jabatan_code' => $item->hrm_m_position_code ?? '',
                    'divisi'       => $deptName,
                    'divisi_code'  => $deptCode,
                    'foto'         => $fotoUrl,
                    'kontak'       => $item->hrm_m_pegawai_hp ?? '-',
                    'email'        => $item->hrm_m_pegawai_email ?? '-',
                    'status'       => $isAktif ? 'Aktif' : 'Tidak Aktif',
                    'status_raw'   => $rawStatus,
                ];
            });

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }
    public function master_data_pegawai_create_login(Request $request)
    {
        $code = $request->code;

        // 1. Ambil data pegawai
        $pegawai = DB::table('hrm_master_pegawai')
            ->where('hrm_m_pegawai_code', $code)
            ->first();

        if (!$pegawai) {
            return response()->html('<div class="alert alert-danger p-3">Data pegawai tidak ditemukan.</div>');
        }

        // 2. Cek apakah user sudah memiliki akses login di tabel `user_mains` (via userid / email)
        $user = DB::table('user_mains')
            ->where('userid', $pegawai->hrm_m_pegawai_code)
            ->first();

        // 3. Render Blade View berdasarkan kondisi akun
        if ($user) {
            // SUDAH ADA: Tampilkan informasi detail akun
            return view('app-hrm.master-pegawai.form.detail-akses-login', [
                'pegawai'  => $pegawai,
                'user'     => $user,
                'is_exist' => true
            ]);
        } else {
            // BELUM ADA: Tampilkan form untuk buat akun baru
            return view('app-hrm.master-pegawai.form.form-akses-login', [
                'pegawai'  => $pegawai,
                'is_exist' => false
            ]);
        }
    }
    public function master_data_pegawai_save_login(Request $request)
    {
        // Validasi sesuai skema tabel user_mains
        $request->validate([
            'pegawai_code'     => 'required',
            'username'         => 'required|unique:user_mains,username',
            'email'            => 'required|email|unique:user_mains,email',
            'password'         => 'required|min:6',
            'access_cabang'    => 'required',
            'access_code'      => 'required',
        ]);

        try {
            DB::beginTransaction();

            // Cek ganda keamanan untuk mencegah duplikasi
            $isExist = DB::table('user_mains')
                ->where('userid', $request->pegawai_code)
                ->exists();

            if ($isExist) {
                return response()->json([
                    'status'  => 'warning',
                    'message' => 'Pegawai ini sudah memiliki akses login!'
                ], 400);
            }

            // Insert data ke tabel user_mains
            DB::table('user_mains')->insert([
                'fullname'         => $request->fullname,
                'username'         => $request->username,
                'userid'           => $request->pegawai_code,
                'email'            => $request->email,
                'number_handphone' => $request->number_handphone ?? '-',
                'password'         => Hash::make($request->password),
                'access_cabang'    => $request->access_cabang,
                'access_code'      => $request->access_code,
                'access_status'    => 1, // 1 = Aktif, 0 = Tidak Aktif
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Akses login berhasil dibuat!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal membuat akses login: ' . $e->getMessage()
            ], 500);
        }
    }
    public function master_data_pegawai_reset_password(Request $request)
    {
        try {
            DB::table('user_mains')
                ->where('userid', $request->userid)
                ->update([
                    'password'   => Hash::make('12345678'), // Default password baru
                    'updated_at' => now(),
                ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Password berhasil di-reset menjadi: 12345678'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mereset password: ' . $e->getMessage()
            ], 500);
        }
    }
    public function master_data_pegawai_upload_profile(Request $request)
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
            $path = $disk->putFileAs('public/pegawai/profile/' . auth::user()->access_cabang, $file, $fileName);
            // $path1 = $disk('videos', $file, $fileName);

            // delete chunked file
            unlink($file->getPathname());
            return [
                'path' => Storage::url('pegawai/profile/' . auth::user()->access_cabang . '/' . $fileName),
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
    public function master_data_pegawai_save(Request $request)
    {
        // 1. Validasi Input sesuai nama tabel hrm_master_pegawai
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'nik'       => 'required|numeric|digits:16|unique:hrm_master_pegawai,hrm_m_pegawai_nik',
            'nip'       => 'required|string|max:50|unique:hrm_master_pegawai,hrm_m_pegawai_nip',
            'jk'        => 'required|in:l,p',
            'posisi'    => 'required|string',
            'hp'        => 'required|numeric',
            'email'     => 'nullable|email|max:255',
            'place'     => 'nullable|string|max:255',
            'dob'       => 'nullable|date',
            'agama'     => 'nullable|string|max:100',
            'alamat'    => 'nullable|string',
            'link'      => 'nullable|string', // Foto dari Resumable.js
        ], [
            'name.required'   => 'Nama lengkap wajib diisi.',
            'nik.required'    => 'NIK wajib diisi.',
            'nik.digits'      => 'NIK harus berjumlah 16 digit.',
            'nik.unique'      => 'NIK sudah terdaftar dalam sistem.',
            'nip.required'    => 'NIP wajib diisi.',
            'nip.unique'      => 'NIP sudah terdaftar.',
            'jk.required'     => 'Jenis kelamin wajib dipilih.',
            'posisi.required' => 'Departemen/Jabatan wajib dipilih.',
            'hp.required'     => 'Nomor handphone wajib diisi.',
            'email.email'     => 'Format email tidak valid.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // 2. Pemindahan Foto dari Folder Temp ke Storage Permanen
            $fotoPath = null;
            if ($request->filled('link')) {
                $tempPath = 'public/tmp/' . $request->link;
                $newPath  = 'public/pegawai/foto/' . $request->link;

                if (Storage::exists($tempPath)) {
                    Storage::move($tempPath, $newPath);
                    $fotoPath = 'storage/pegawai/foto/' . $request->link;
                } else {
                    $fotoPath = $request->link;
                }
            }

            // 3. Generate Kode Pegawai Otomatis (Contoh: PEG-202609-001)
            $codePegawai = 'PEG-' . date('Ym') . '-' . Str::random(5);

            // 4. Direct Insert ke Database menggunakan Query Builder DB::table
            DB::table('hrm_master_pegawai')->insert([
                'hrm_m_pegawai_code'    => $codePegawai,
                'hrm_m_pegawai_nip'     => $request->nip,
                'hrm_m_pegawai_nik'     => $request->nik,
                'hrm_m_pegawai_name'    => $request->name,
                'hrm_master_pegawai_dob' => $request->dob ?? date('Y-m-d'),
                'hrm_master_pegawai_dop' => $request->place ?? '-',
                'hrm_m_pegawai_agama'   => $request->agama ?? '-',
                'hrm_m_pegawai_sex'     => $request->jk,
                'hrm_m_pegawai_hp'      => $request->hp,
                'hrm_m_pegawai_email'   => $request->email ?? '-',
                'hrm_m_position_code'   => $request->posisi,
                'hrm_m_position_loc'    => $request->kota ?? '-',
                'hrm_m_jam_kerja_code'  => null, // Sesuaikan jika ada input jam kerja
                'hrm_m_pegawai_address' => $request->alamat ?? '-',
                'hrm_m_pegawai_img'     => $fotoPath,
                'created_at'            => now(),
                'updated_at'            => now(),
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Data pegawai berhasil disimpan!'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }
    public function master_data_pegawai_update(Request $request)
    {
        $data = DB::table('hrm_master_pegawai')->where('hrm_m_pegawai_code', $request->code)->first();
        $departemen = DB::table('hrm_departemen')->get(); // Diperlukan untuk dropdown departemen

        return view('app-hrm.master-pegawai.form.form-update-pegawai', compact('data', 'departemen'));
    }
    // Method Simpan Perubahan Data
    public function master_data_pegawai_update_store(Request $request)
    {
        try {
            $dataToUpdate = [
                'hrm_m_pegawai_name'      => $request->name,
                'hrm_m_pegawai_gender'    => $request->jk,
                'hrm_m_pegawai_nik'       => $request->nik,
                'hrm_m_pegawai_nip'       => $request->nip,
                'hrm_m_pegawai_dob'       => $request->dob,
                'hrm_m_pegawai_pob'       => $request->place,
                'hrm_m_pegawai_religion'  => $request->agama,
                'hrm_m_pegawai_phone'     => $request->hp,
                'hrm_m_pegawai_email'     => $request->email,
                'hrm_m_pegawai_dept_code' => $request->posisi,
                'hrm_m_pegawai_provinsi'  => $request->provinsi,
                'hrm_m_pegawai_kota'      => $request->kota,
                'hrm_m_pegawai_kecamatan' => $request->kecamatan,
                'hrm_m_pegawai_address'   => $request->alamat,
                'updated_at'              => now(),
            ];

            // Hanya perbarui foto jika ada file foto baru yang diunggah
            if (!empty($request->link)) {
                $dataToUpdate['hrm_m_pegawai_image'] = $request->link;
            }

            DB::table('hrm_master_pegawai')
                ->where('hrm_m_pegawai_code', $request->code)
                ->update($dataToUpdate);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data pegawai berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }
    public function master_data_pegawai_detail(Request $request)
    {
        $code = $request->code;
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $periodeSaatIni = Carbon::now()->format('Y-m'); // Format: 2026-09

        // 1. Data Pegawai + Departemen
        $data = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
            ->leftJoin('hrm_master_pegawai as kepala', 'd.hrm_departemen_kepala', '=', 'kepala.hrm_m_pegawai_code')
            ->select(
                'p.*',
                'd.hrm_departemen_name',
                'd.hrm_departemen_lokasi',
                'kepala.hrm_m_pegawai_name as nama_kepala_departemen'
            )
            ->where('p.hrm_m_pegawai_code', $code)
            ->first();

        if (!$data) {
            return response()->json(['message' => 'Data pegawai tidak ditemukan.'], 404);
        }

        // 2. Data KPI Pegawai (Rekap + Detail Item KPI)
        $kpiRekap = DB::table('hrm_kpi_rekap')
            ->where('hrm_m_pegawai_code', $code)
            ->orderBy('hrm_kpi_rekap_periode', 'desc')
            ->first();

        $totalSkorKpi = $kpiRekap->hrm_kpi_rekap_total ?? 0;
        $kategoriKpi  = $kpiRekap->hrm_kpi_rekap_cat ?? 'Belum Dievaluasi';

        // Item Detail KPI Pegawai
        $kpiItems = DB::table('hrm_kpi_pegawai as kp')
            ->join('hrm_kpi_master as km', 'kp.hrm_kpi_master_code', '=', 'km.hrm_kpi_master_code')
            ->select(
                'km.hrm_kpi_master_name',
                'km.hrm_kpi_master_desc',
                'km.hrm_kpi_master_target',
                'km.hrm_kpi_master_bobot',
                'km.hrm_kpi_master_type',
                'kp.hrm_kpi_pegawai_value',
                'kp.hrm_kpi_pegawai_score',
                'kp.hrm_kpi_pegawai_status',
                'kp.hrm_kpi_pegawai_catatan'
            )
            ->where('kp.hrm_m_pegawai_code', $code)
            ->where('kp.hrm_kpi_pegawai_periode', $kpiRekap->hrm_kpi_rekap_periode ?? $periodeSaatIni)
            ->get();

        // 3. Summary Quick KPI Top Cards
        $totalHadir = DB::table('hrm_absensi')
            ->where('hrm_m_pegawai_code', $code)
            ->whereMonth('hrm_absensi_date', $currentMonth)
            ->whereYear('hrm_absensi_date', $currentYear)
            ->whereIn('hrm_absensi_status', ['hadir', 'terlambat', 'dinas_luar'])
            ->count();

        $totalTerlambat = DB::table('hrm_absensi')
            ->where('hrm_m_pegawai_code', $code)
            ->whereMonth('hrm_absensi_date', $currentMonth)
            ->whereYear('hrm_absensi_date', $currentYear)
            ->where('hrm_absensi_status', 'terlambat')
            ->count();

        $totalLembur = DB::table('hrm_absensi')
            ->where('hrm_m_pegawai_code', $code)
            ->whereMonth('hrm_absensi_date', $currentMonth)
            ->whereYear('hrm_absensi_date', $currentYear)
            ->sum('hrm_absensi_overtime_hours');

        $kpiSummary = [
            'skor_total'     => $totalSkorKpi,
            'kategori'       => $kategoriKpi,
            'tepat_waktu'    => max(0, $totalHadir - $totalTerlambat),
            'terlambat'      => $totalTerlambat,
            'overtime_hours' => number_format($totalLembur, 1)
        ];

        // 4. Riwayat Absensi
        $absensi = DB::table('hrm_absensi')
            ->where('hrm_m_pegawai_code', $code)
            ->orderBy('hrm_absensi_date', 'desc')
            ->limit(10)
            ->get();

        // 5. Data Master Gaji & Payroll
        $gajiPokok = DB::table('hrm_m_gaji_pokok')
            ->where('hrm_m_pegawai_code', $code)
            ->first();

        $payrollSlip = DB::table('hrm_payroll_slip')
            ->where('hrm_m_pegawai_code', $code)
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();

        return view('app-hrm.master-pegawai.form.form-detail-pegawai', compact(
            'data',
            'kpiSummary',
            'kpiRekap',
            'kpiItems',
            'absensi',
            'gajiPokok',
            'payrollSlip'
        ));
    }
    // MASTER Jabatan
    public function master_data_jabatan($akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $rows = DB::table('hrm_jabatan')
            ->orderBy('hrm_jabatan_level')
            ->orderBy('hrm_jabatan_name')
            ->get();

        $levels = $rows->pluck('hrm_jabatan_level')
            ->map(fn($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->values();

        return view('app-hrm.master-pegawai.data-jabatan', [
            'akses'      => $akses,
            'code'       => $id,
            'totalCount' => $rows->count(),
            'levels'     => $levels,
        ]);
    }

    public function master_data_jabatan_data(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $hasStatusCol = Schema::hasColumn('hrm_jabatan', 'hrm_jabatan_status');
        $hasPosCol    = Schema::hasTable('hrm_master_pegawai') && Schema::hasColumn('hrm_master_pegawai', 'hrm_m_position_code');
        $hasJabCol    = Schema::hasTable('hrm_master_pegawai') && Schema::hasColumn('hrm_master_pegawai', 'hrm_jabatan_code');

        $usageByPos = $hasPosCol
            ? DB::table('hrm_master_pegawai')
            ->select('hrm_m_position_code', DB::raw('COUNT(*) as total'))
            ->groupBy('hrm_m_position_code')
            ->pluck('total', 'hrm_m_position_code')
            : collect();

        $usageByJab = $hasJabCol
            ? DB::table('hrm_master_pegawai')
            ->select('hrm_jabatan_code', DB::raw('COUNT(*) as total'))
            ->groupBy('hrm_jabatan_code')
            ->pluck('total', 'hrm_jabatan_code')
            : collect();

        $rows = DB::table('hrm_jabatan')
            ->orderByDesc('id_hrm_jabatan')
            ->get()
            ->map(function ($row) use ($hasStatusCol, $usageByPos, $usageByJab) {
                $code    = (string) $row->hrm_jabatan_code;
                $dipakai = (int) ($usageByJab[$code] ?? ($usageByPos[$code] ?? 0));
                $status  = $hasStatusCol ? (string) ($row->hrm_jabatan_status ?? 'Aktif') : 'Aktif';

                return [
                    'id'         => (int) $row->id_hrm_jabatan,
                    'code'       => $code,
                    'name'       => (string) $row->hrm_jabatan_name,
                    'level'      => (string) $row->hrm_jabatan_level,
                    'desc'       => (string) ($row->hrm_jabatan_desc ?? ''),
                    'status'     => $status,
                    'used_count' => $dipakai,
                    'updated_at' => $row->updated_at
                        ? date('d/m/Y H:i', strtotime((string) $row->updated_at))
                        : '-',
                ];
            })
            ->values();

        $totalAll     = $rows->count();
        $totalAktif   = $rows->filter(fn($r) => strcasecmp($r['status'], 'Aktif') === 0 || $r['status'] === '1')->count();
        $totalDipakai = $rows->filter(fn($r) => $r['used_count'] > 0)->count();

        return response()->json([
            'success' => true,
            'summary' => [
                'total'   => $totalAll,
                'aktif'   => $totalAktif,
                'dipakai' => $totalDipakai,
            ],
            'data' => $rows,
        ]);
    }

    public function master_data_jabatan_store(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'hrm_jabatan_code'   => 'nullable|string|max:50|unique:hrm_jabatan,hrm_jabatan_code',
            'hrm_jabatan_name'   => 'required|string|max:150',
            'hrm_jabatan_level'  => 'required|string|max:50',
            'hrm_jabatan_desc'   => 'nullable|string|max:2000',
            'hrm_jabatan_status' => 'nullable|in:Aktif,Tidak Aktif',
        ], [
            'hrm_jabatan_code.unique'    => 'Kode jabatan sudah digunakan.',
            'hrm_jabatan_name.required'  => 'Nama jabatan wajib diisi.',
            'hrm_jabatan_level.required' => 'Level jabatan wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $code = strtoupper(trim((string) $request->hrm_jabatan_code));
        if ($code === '') {
            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string) $request->hrm_jabatan_name) ?: 'JAB', 0, 3));
            $code   = 'JAB-' . $prefix . '-' . strtoupper(Str::random(4));
        }

        $payload = [
            'hrm_jabatan_code'  => $code,
            'hrm_jabatan_name'  => trim((string) $request->hrm_jabatan_name),
            'hrm_jabatan_level' => trim((string) $request->hrm_jabatan_level),
            'hrm_jabatan_desc'  => trim((string) ($request->hrm_jabatan_desc ?? '-')),
            'created_at'        => now(),
            'updated_at'        => now(),
        ];

        if (Schema::hasColumn('hrm_jabatan', 'hrm_jabatan_status')) {
            $payload['hrm_jabatan_status'] = $request->hrm_jabatan_status ?? 'Aktif';
        }

        DB::beginTransaction();
        try {
            DB::table('hrm_jabatan')->insert($payload);
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Master jabatan berhasil ditambahkan.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan jabatan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function master_data_jabatan_update(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $jabatanId = (int) $request->id_hrm_jabatan;
        $existing  = DB::table('hrm_jabatan')->where('id_hrm_jabatan', $jabatanId)->first();

        if (!$existing) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data jabatan tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'id_hrm_jabatan'     => 'required|integer',
            'hrm_jabatan_code'   => 'required|string|max:50|unique:hrm_jabatan,hrm_jabatan_code,' . $jabatanId . ',id_hrm_jabatan',
            'hrm_jabatan_name'   => 'required|string|max:150',
            'hrm_jabatan_level'  => 'required|string|max:50',
            'hrm_jabatan_desc'   => 'nullable|string|max:2000',
            'hrm_jabatan_status' => 'nullable|in:Aktif,Tidak Aktif',
        ], [
            'hrm_jabatan_code.required'  => 'Kode jabatan wajib diisi.',
            'hrm_jabatan_code.unique'    => 'Kode jabatan sudah digunakan jabatan lain.',
            'hrm_jabatan_name.required'  => 'Nama jabatan wajib diisi.',
            'hrm_jabatan_level.required' => 'Level jabatan wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $payload = [
            'hrm_jabatan_code'  => strtoupper(trim((string) $request->hrm_jabatan_code)),
            'hrm_jabatan_name'  => trim((string) $request->hrm_jabatan_name),
            'hrm_jabatan_level' => trim((string) $request->hrm_jabatan_level),
            'hrm_jabatan_desc'  => trim((string) ($request->hrm_jabatan_desc ?? '-')),
            'updated_at'        => now(),
        ];

        if (Schema::hasColumn('hrm_jabatan', 'hrm_jabatan_status')) {
            $payload['hrm_jabatan_status'] = $request->hrm_jabatan_status ?? 'Aktif';
        }

        DB::beginTransaction();
        try {
            DB::table('hrm_jabatan')->where('id_hrm_jabatan', $jabatanId)->update($payload);
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Master jabatan berhasil diperbarui.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui jabatan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function master_data_jabatan_delete(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $jabatanId = (int) $request->id_hrm_jabatan;
        $existing  = DB::table('hrm_jabatan')->where('id_hrm_jabatan', $jabatanId)->first();

        if (!$existing) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data jabatan tidak ditemukan.',
            ], 404);
        }

        $hasPosCol = Schema::hasTable('hrm_master_pegawai') && Schema::hasColumn('hrm_master_pegawai', 'hrm_m_position_code');
        $hasJabCol = Schema::hasTable('hrm_master_pegawai') && Schema::hasColumn('hrm_master_pegawai', 'hrm_jabatan_code');

        $dipakaiPos = $hasPosCol
            ? DB::table('hrm_master_pegawai')->where('hrm_m_position_code', $existing->hrm_jabatan_code)->exists()
            : false;

        $dipakaiJab = $hasJabCol
            ? DB::table('hrm_master_pegawai')->where('hrm_jabatan_code', $existing->hrm_jabatan_code)->exists()
            : false;

        if ($dipakaiPos || $dipakaiJab) {
            return response()->json([
                'status'  => 'warning',
                'message' => 'Jabatan tidak dapat dihapus karena masih digunakan oleh data pegawai.',
            ], 409);
        }

        DB::beginTransaction();
        try {
            DB::table('hrm_jabatan')->where('id_hrm_jabatan', $jabatanId)->delete();
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Master jabatan berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menghapus jabatan: ' . $e->getMessage(),
            ], 500);
        }
    }
    // MASTER Departemen
    public function master_data_departemen($akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $data = DB::table('hrm_departemen')
            ->orderBy('hrm_departemen_name')
            ->get();

        $pegawaiList = Schema::hasTable('hrm_master_pegawai')
            ? DB::table('hrm_master_pegawai')
            ->select('hrm_m_pegawai_code', 'hrm_m_pegawai_name', 'hrm_m_position_code')
            ->orderBy('hrm_m_pegawai_name')
            ->get()
            : collect();

        $lokasiList = $data->pluck('hrm_departemen_lokasi')
            ->map(fn($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->values();

        return view('app-hrm.master-pegawai.data-departemen', [
            'akses'       => $akses,
            'code'        => $id,
            'data'        => $data,
            'pegawaiList' => $pegawaiList,
            'lokasiList'  => $lokasiList,
        ]);
    }

    public function master_data_departemen_data(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $hasStatusCol = Schema::hasColumn('hrm_departemen', 'hrm_departemen_status');
        $hasPegawai   = Schema::hasTable('hrm_master_pegawai');
        $hasDeptCol   = $hasPegawai && Schema::hasColumn('hrm_master_pegawai', 'hrm_departemen_code');
        $hasPosCol    = $hasPegawai && Schema::hasColumn('hrm_master_pegawai', 'hrm_m_position_code');

        $usageByDept = $hasDeptCol
            ? DB::table('hrm_master_pegawai')
            ->whereNotNull('hrm_departemen_code')
            ->select('hrm_departemen_code', DB::raw('COUNT(*) as total'))
            ->groupBy('hrm_departemen_code')
            ->pluck('total', 'hrm_departemen_code')
            : collect();

        $usageByPos = $hasPosCol
            ? DB::table('hrm_master_pegawai')
            ->select('hrm_m_position_code', DB::raw('COUNT(*) as total'))
            ->groupBy('hrm_m_position_code')
            ->pluck('total', 'hrm_m_position_code')
            : collect();

        $pegawaiMap = $hasPegawai
            ? DB::table('hrm_master_pegawai')
            ->pluck('hrm_m_pegawai_name', 'hrm_m_pegawai_code')
            : collect();

        $rows = DB::table('hrm_departemen')
            ->orderByDesc('id_hrm_departemen')
            ->get()
            ->map(function ($row) use ($hasStatusCol, $usageByDept, $usageByPos, $pegawaiMap) {
                $code        = (string) $row->hrm_departemen_code;
                $kepalaCode  = (string) ($row->hrm_departemen_kepala ?? '');
                $kepalaNama  = $pegawaiMap[$kepalaCode] ?? null;
                $jumlahStaff = (int) ($usageByDept[$code] ?? ($usageByPos[$code] ?? 0));
                $status      = $hasStatusCol ? (string) ($row->hrm_departemen_status ?? 'Aktif') : 'Aktif';

                return [
                    'id'           => (int) $row->id_hrm_departemen,
                    'code'         => $code,
                    'name'         => (string) $row->hrm_departemen_name,
                    'lokasi'       => (string) ($row->hrm_departemen_lokasi ?? '-'),
                    'kepala_code'  => $kepalaCode,
                    'kepala_nama'  => $kepalaNama ?: ($kepalaCode !== '' ? $kepalaCode : '-'),
                    'staff_count'  => $jumlahStaff,
                    'status'       => $status,
                    'updated_at'   => $row->updated_at
                        ? date('d/m/Y H:i', strtotime((string) $row->updated_at))
                        : '-',
                ];
            })
            ->values();

        $totalAll    = $rows->count();
        $totalAktif  = $rows->filter(fn($r) => strcasecmp($r['status'], 'Aktif') === 0 || $r['status'] === '1')->count();
        $totalLokasi = $rows->pluck('lokasi')->map(fn($v) => trim((string) $v))->filter(fn($v) => $v !== '' && $v !== '-')->unique()->count();

        return response()->json([
            'success' => true,
            'summary' => [
                'total'  => $totalAll,
                'aktif'  => $totalAktif,
                'lokasi' => $totalLokasi,
            ],
            'data' => $rows,
        ]);
    }

    public function master_data_departemen_store(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'hrm_departemen_code'   => 'nullable|string|max:50|unique:hrm_departemen,hrm_departemen_code',
            'hrm_departemen_name'   => 'required|string|max:150',
            'hrm_departemen_lokasi' => 'required|string|max:150',
            'hrm_departemen_kepala' => 'nullable|string|max:50',
            'hrm_departemen_status' => 'nullable|in:Aktif,Tidak Aktif',
        ], [
            'hrm_departemen_code.unique'     => 'Kode departemen sudah digunakan.',
            'hrm_departemen_name.required'   => 'Nama departemen wajib diisi.',
            'hrm_departemen_lokasi.required' => 'Lokasi departemen wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $code = strtoupper(trim((string) $request->hrm_departemen_code));
        if ($code === '') {
            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string) $request->hrm_departemen_name) ?: 'DEP', 0, 3));
            $code   = 'DEP-' . $prefix . '-' . strtoupper(Str::random(4));
        }

        $payload = [
            'hrm_departemen_code'   => $code,
            'hrm_departemen_name'   => trim((string) $request->hrm_departemen_name),
            'hrm_departemen_lokasi' => trim((string) $request->hrm_departemen_lokasi),
            'hrm_departemen_kepala' => trim((string) ($request->hrm_departemen_kepala ?? '')),
            'created_at'            => now(),
            'updated_at'            => now(),
        ];

        if (Schema::hasColumn('hrm_departemen', 'hrm_departemen_status')) {
            $payload['hrm_departemen_status'] = $request->hrm_departemen_status ?? 'Aktif';
        }

        DB::beginTransaction();
        try {
            DB::table('hrm_departemen')->insert($payload);
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Master departemen berhasil ditambahkan.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan departemen: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function master_data_departemen_update(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $deptId   = (int) $request->id_hrm_departemen;
        $existing = DB::table('hrm_departemen')->where('id_hrm_departemen', $deptId)->first();

        if (!$existing) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data departemen tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'id_hrm_departemen'     => 'required|integer',
            'hrm_departemen_code'   => 'required|string|max:50|unique:hrm_departemen,hrm_departemen_code,' . $deptId . ',id_hrm_departemen',
            'hrm_departemen_name'   => 'required|string|max:150',
            'hrm_departemen_lokasi' => 'required|string|max:150',
            'hrm_departemen_kepala' => 'nullable|string|max:50',
            'hrm_departemen_status' => 'nullable|in:Aktif,Tidak Aktif',
        ], [
            'hrm_departemen_code.required'   => 'Kode departemen wajib diisi.',
            'hrm_departemen_code.unique'     => 'Kode departemen sudah digunakan departemen lain.',
            'hrm_departemen_name.required'   => 'Nama departemen wajib diisi.',
            'hrm_departemen_lokasi.required' => 'Lokasi departemen wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $payload = [
            'hrm_departemen_code'   => strtoupper(trim((string) $request->hrm_departemen_code)),
            'hrm_departemen_name'   => trim((string) $request->hrm_departemen_name),
            'hrm_departemen_lokasi' => trim((string) $request->hrm_departemen_lokasi),
            'hrm_departemen_kepala' => trim((string) ($request->hrm_departemen_kepala ?? '')),
            'updated_at'            => now(),
        ];

        if (Schema::hasColumn('hrm_departemen', 'hrm_departemen_status')) {
            $payload['hrm_departemen_status'] = $request->hrm_departemen_status ?? 'Aktif';
        }

        DB::beginTransaction();
        try {
            DB::table('hrm_departemen')->where('id_hrm_departemen', $deptId)->update($payload);
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Master departemen berhasil diperbarui.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui departemen: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function master_data_departemen_delete(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak.',
            ], 403);
        }

        $deptId   = (int) $request->id_hrm_departemen;
        $existing = DB::table('hrm_departemen')->where('id_hrm_departemen', $deptId)->first();

        if (!$existing) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data departemen tidak ditemukan.',
            ], 404);
        }

        $hasPegawai = Schema::hasTable('hrm_master_pegawai');
        $dipakaiDept = ($hasPegawai && Schema::hasColumn('hrm_master_pegawai', 'hrm_departemen_code'))
            ? DB::table('hrm_master_pegawai')->where('hrm_departemen_code', $existing->hrm_departemen_code)->exists()
            : false;

        $dipakaiPos = ($hasPegawai && Schema::hasColumn('hrm_master_pegawai', 'hrm_m_position_code'))
            ? DB::table('hrm_master_pegawai')->where('hrm_m_position_code', $existing->hrm_departemen_code)->exists()
            : false;

        if ($dipakaiDept || $dipakaiPos) {
            return response()->json([
                'status'  => 'warning',
                'message' => 'Departemen tidak dapat dihapus karena masih digunakan oleh data pegawai.',
            ], 409);
        }

        DB::beginTransaction();
        try {
            DB::table('hrm_departemen')->where('id_hrm_departemen', $deptId)->delete();
            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Master departemen berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menghapus departemen: ' . $e->getMessage(),
            ], 500);
        }
    }
    // MASTER KPI
    public function master_data_kpi($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $data = DB::table('hrm_kpi_master')
                ->join('hrm_departemen', 'hrm_departemen.hrm_departemen_code', '=', 'hrm_kpi_master.hrm_departemen_code')
                ->select(
                    'hrm_kpi_master.*',
                    'hrm_departemen.hrm_departemen_name'
                )
                ->orderBy('hrm_departemen.hrm_departemen_name')
                ->orderBy('hrm_kpi_master.hrm_kpi_master_code')
                ->get();

            $departemenMaster = DB::table('hrm_departemen')
                ->select('hrm_departemen_code', 'hrm_departemen_name')
                ->orderBy('hrm_departemen_name')
                ->get();

            return view('app-hrm.master-kpi.master-kpi', [
                'akses'            => $akses,
                'code'             => $id,
                'data'             => $data,
                'departemenMaster' => $departemenMaster,
            ]);
        }

        return Redirect::to('dashboard/home');
    }
    public function master_data_kpi_add(Request $request)
    {
        $departemen = DB::table('hrm_departemen')->get();
        return view('app-hrm.master-kpi.master-kpi.form-add', compact('departemen'));
    }
    public function master_data_kpi_save(Request $request)
    {
        // 1. Validasi Input Data
        $validated = $request->validate([
            'nama'                  => 'required|string|max:255',
            'bobot'                 => 'required|numeric|min:0|max:100',
            'target'                => 'required|numeric',
            'departemen'            => 'required|string',
            'hrm_kpi_master_type'   => 'required|in:manual,kehadiran,sistem',
            'hrm_kpi_master_formula' => 'nullable|required_if:hrm_kpi_master_type,sistem|string',
            'desc'                  => 'nullable|string',
        ]);

        try {
            // 2. Insert ke Database
            DB::table('hrm_kpi_master')->insert([
                'hrm_kpi_master_code'    => (string) Str::uuid(),
                'hrm_departemen_code'    => $request->departemen,
                'hrm_kpi_master_name'    => $request->nama,
                'hrm_kpi_master_desc'    => $request->desc,
                'hrm_kpi_master_bobot'   => $request->bobot,
                'hrm_kpi_master_target'  => $request->target,
                'hrm_kpi_master_type'    => $request->hrm_kpi_master_type,
                'hrm_kpi_master_formula' => $request->hrm_kpi_master_type === 'sistem' ? $request->hrm_kpi_master_formula : null,
                'created_at'             => now(),
                'updated_at'             => now(),
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Master KPI berhasil disimpan!'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan Master KPI: ' . $th->getMessage()
            ], 500);
        }
    }
    // MASTER KPI Pegawai
    public function master_data_kpi_pegawai($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            return view('app-hrm.master-kpi.master-kpi-pegawai', ['akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    // MASTER KPI Rekap
    public function master_data_kpi_rekap($akses, $id, Request $request)
    {
        if ($this->url_akses($akses, $id) == true) {
            $departemens = DB::table('hrm_departemen')
                ->select('hrm_departemen_code', 'hrm_departemen_name')
                ->orderBy('hrm_departemen_name', 'asc')
                ->get();

            return view('app-hrm.master-kpi.master-kpi-rekap', [
                'id'              => $id,
                'departemens'     => $departemens,
                'selectedPeriode' => date('Y-m'),
                'akses' => $akses,
                'code' => $id
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function master_data_kpi_rekap_get(Request $request)
    {
        $selectedPeriode = $request->input('periode', date('Y-m'));
        $selectedDept    = $request->input('dept_code');
        $search          = $request->input('search');

        $query = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
            ->leftJoin('hrm_kpi_rekap as r', function ($join) use ($selectedPeriode) {
                $join->on('p.hrm_m_pegawai_code', '=', 'r.hrm_m_pegawai_code')
                    ->where('r.hrm_kpi_rekap_periode', '=', $selectedPeriode);
            })
            ->select(
                'p.hrm_m_pegawai_code',
                'p.hrm_m_pegawai_name',
                'p.hrm_m_pegawai_nip',
                'd.hrm_departemen_name',
                DB::raw("'$selectedPeriode' as periode"),
                DB::raw("COALESCE(r.hrm_kpi_rekap_total, 0) as total_score"),
                DB::raw("COALESCE(r.hrm_kpi_rekap_cat, 'Belum Dinilai') as kategori")
            );

        if (!empty($selectedDept)) {
            $query->where('p.hrm_m_position_code', $selectedDept);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('p.hrm_m_pegawai_name', 'LIKE', "%{$search}%")
                    ->orWhere('p.hrm_m_pegawai_nip', 'LIKE', "%{$search}%");
            });
        }

        $rekaps = $query->orderBy('total_score', 'desc')->get();

        $avgSkor = $rekaps->count() > 0 ? $rekaps->avg('total_score') : 0;
        $totalHighPerformer = $rekaps->where('total_score', '>=', 80)->count();
        $totalUnderPerformer = $rekaps->where('total_score', '>', 0)->where('total_score', '<', 70)->count();

        return response()->json([
            'status'              => 'success',
            'rekaps'              => $rekaps,
            'avgSkor'             => number_format($avgSkor, 1),
            'totalEvaluasi'       => $rekaps->count(),
            'totalHighPerformer'  => $totalHighPerformer,
            'totalUnderPerformer' => $totalUnderPerformer,
        ]);
    }
    // MASTER KPI Rekap
    public function accounting_hrm_payroll_payment($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $departemens = DB::table('hrm_departemen')
                ->orderBy('hrm_departemen_name')
                ->get();

            return view('app-hrm.accounting.payroll-payment', [
                'id'          => $id,
                'akses'       => $akses,
                'code'        => $id,
                'departemens' => $departemens,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function payroll_payment_get_data(Request $request)
    {
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));
        $statusFilter = strtoupper((string) $request->input('status_bayar', '')); // '', 'PAID', 'UNPAID'
        $periodeStr = sprintf('%04d-%02d', $tahun, $bulan);

        $query = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
            ->leftJoin('hrm_m_gaji_pokok as g', 'p.hrm_m_pegawai_code', '=', 'g.hrm_m_pegawai_code')
            ->leftJoin('hrm_pegawai_pajak_bpjs as cfg', 'p.hrm_m_pegawai_code', '=', 'cfg.hrm_m_pegawai_code')
            ->leftJoin('hrm_master_ptkp as ptkp', 'cfg.hrm_ptkp_code', '=', 'ptkp.hrm_ptkp_code')
            ->select(
                'p.hrm_m_pegawai_code',
                'p.hrm_m_pegawai_name',
                'p.hrm_m_pegawai_nip',
                'p.hrm_m_pegawai_nik',
                'p.hrm_m_position_code',
                'd.hrm_departemen_name',
                'd.hrm_departemen_lokasi',
                'g.nama_bank',
                'g.nomor_rekening',
                'cfg.hrm_ptkp_code',
                'ptkp.hrm_ter_kategori',
                'cfg.metode_pajak',
                'cfg.is_bpjs_kes_aktif',
                'cfg.mode_bpjs_tk',
                'cfg.gaji_pokok',
                'cfg.tunjangan_tetap',
                'cfg.dasar_upah_bpjs'
            );

        if ($request->filled('dept_code')) {
            $query->where('d.hrm_departemen_code', $request->dept_code);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('p.hrm_m_pegawai_name', 'like', "%{$search}%")
                    ->orWhere('p.hrm_m_pegawai_nip', 'like', "%{$search}%")
                    ->orWhere('p.hrm_m_pegawai_nik', 'like', "%{$search}%");
            });
        }

        $pegawaiList = $query->get();

        // Data transaksi hrm_penggajian pada bulan & tahun terpilih
        $penggajianMap = DB::table('hrm_penggajian')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()
            ->keyBy('hrm_m_pegawai_code');

        // Rekap potongan bulanan jika sudah ada
        $transaksiPotonganMap = DB::table('hrm_transaksi_potongan_bulanan')
            ->where('periode_payroll', $periodeStr)
            ->get()
            ->keyBy('hrm_m_pegawai_code');

        // Daftar pegawai yang punya konfigurasi komponen gaji SDM
        $configuredPegawaiCodes = DB::table('hrm_pegawai_komponen')
            ->distinct()
            ->pluck('hrm_m_pegawai_code')
            ->toArray();

        $bpjsConfig = DB::table('hrm_master_bpjs_config')
            ->where('is_active', true)
            ->first() ?? (object) [
                'bpjs_kes_karyawan_persen' => 1.00,
                'bpjs_kes_perusahaan_persen' => 4.00,
                'bpjs_kes_max_upah' => 12000000,
                'bpjs_jht_karyawan_persen' => 2.00,
                'bpjs_jht_perusahaan_persen' => 3.70,
                'bpjs_jp_karyawan_persen' => 1.00,
                'bpjs_jp_perusahaan_persen' => 2.00,
                'bpjs_jp_max_upah' => 10547400,
                'bpjs_jkk_perusahaan_persen' => 0.24,
                'bpjs_jkm_perusahaan_persen' => 0.30,
            ];

        $listTer = DB::table('hrm_master_ter_tarif')
            ->orderBy('hrm_ter_kategori')
            ->orderBy('bruto_min')
            ->get();

        $items = $pegawaiList->map(function ($p) use ($penggajianMap, $transaksiPotonganMap, $configuredPegawaiCodes, $bpjsConfig, $listTer) {
            $trxGaji = $penggajianMap->get($p->hrm_m_pegawai_code);
            $hasKomponen = in_array($p->hrm_m_pegawai_code, $configuredPegawaiCodes);
            $isVerified = $hasKomponen || ($trxGaji !== null);

            $pegawaiKomponen = DB::table('hrm_pegawai_komponen as pk')
                ->join('hrm_komponen_gaji as k', 'pk.id_komponen', '=', 'k.id_komponen')
                ->where('pk.hrm_m_pegawai_code', $p->hrm_m_pegawai_code)
                ->where('k.is_active', true)
                ->select('k.tipe', 'pk.nominal')
                ->get();

            $totalPendapatan = 0.0;
            $totalPotonganKomponen = 0.0;

            if ($pegawaiKomponen->isNotEmpty()) {
                foreach ($pegawaiKomponen as $pk) {
                    if ($pk->tipe === 'pendapatan') {
                        $totalPendapatan += floatval($pk->nominal);
                    } else {
                        $totalPotonganKomponen += floatval($pk->nominal);
                    }
                }
            } else {
                $defaultDept = DB::table('hrm_departemen_komponen as dk')
                    ->join('hrm_komponen_gaji as k', 'dk.id_komponen', '=', 'k.id_komponen')
                    ->where('dk.hrm_departemen_code', $p->hrm_m_position_code)
                    ->where('k.is_active', true)
                    ->select('k.tipe', 'dk.nominal_default')
                    ->get();

                foreach ($defaultDept as $dk) {
                    if ($dk->tipe === 'pendapatan') {
                        $totalPendapatan += floatval($dk->nominal_default);
                    } else {
                        $totalPotonganKomponen += floatval($dk->nominal_default);
                    }
                }
            }

            $trxPotongan = $transaksiPotonganMap->get($p->hrm_m_pegawai_code);
            if ($trxPotongan) {
                $potBpjsKes = (float) $trxPotongan->pot_bpjs_kes_karyawan;
                $potJht = (float) $trxPotongan->pot_bpjs_jht_karyawan;
                $potJp = (float) $trxPotongan->pot_bpjs_jp_karyawan;
                $potBpjsTk = $potJht + $potJp;
                $potPph21 = (float) $trxPotongan->pot_pph21_karyawan;
                $totalPotonganBpjsPajak = (float) $trxPotongan->total_potongan_karyawan;
            } else {
                $brutoPajak = ((float) ($p->gaji_pokok ?? 0) + (float) ($p->tunjangan_tetap ?? 0)) > 0
                    ? ((float) ($p->gaji_pokok ?? 0) + (float) ($p->tunjangan_tetap ?? 0))
                    : $totalPendapatan;

                $dasarUpahBpjs = (float) ($p->dasar_upah_bpjs ?? 0) > 0
                    ? (float) $p->dasar_upah_bpjs
                    : $brutoPajak;

                $calc = method_exists($this, 'hitungKomponenPotongan')
                    ? $this->hitungKomponenPotongan($p, $dasarUpahBpjs, $brutoPajak, $bpjsConfig, $listTer)
                    : [
                        'pot_bpjs_kes' => 0,
                        'pot_jht' => 0,
                        'pot_jp' => 0,
                        'pot_bpjs_tk' => 0,
                        'pot_pph21_karyawan' => 0,
                        'total_potongan' => 0,
                    ];

                $potBpjsKes = $calc['pot_bpjs_kes'];
                $potJht = $calc['pot_jht'];
                $potJp = $calc['pot_jp'];
                $potBpjsTk = $calc['pot_bpjs_tk'];
                $potPph21 = $calc['pot_pph21_karyawan'];
                $totalPotonganBpjsPajak = $calc['total_potongan'];
            }

            $totalPotongan = $totalPotonganKomponen + $totalPotonganBpjsPajak;
            $thp = $totalPendapatan - $totalPotongan;

            $isPaid = $trxGaji && strtoupper((string) $trxGaji->status) === 'PAID';
            if ($trxGaji && isset($trxGaji->total_thp) && (float) $trxGaji->total_thp > 0) {
                $thp = (float) $trxGaji->total_thp;
            }

            $p->is_verified = $isVerified;
            $p->is_paid = $isPaid;
            $p->payment_status = $isPaid ? 'PAID' : 'UNPAID';
            $p->tanggal_bayar = $trxGaji->tanggal_bayar ?? null;
            $p->metode_bayar = $trxGaji->metode_bayar ?? null;
            $p->catatan_bayar = $trxGaji->catatan ?? null;
            $p->total_pendapatan = $totalPendapatan;
            $p->total_potongan_komponen = $totalPotonganKomponen;
            $p->total_potongan_bpjs_pajak = $totalPotonganBpjsPajak;
            $p->total_potongan = $totalPotongan;
            $p->thp = $thp;
            $p->potongan_detail = [
                'bpjs_kes' => $potBpjsKes,
                'bpjs_tk_jht' => $potJht,
                'bpjs_tk_jp' => $potJp,
                'bpjs_tk' => $potBpjsTk,
                'pph21' => $potPph21,
                'ptkp' => $p->hrm_ptkp_code ?? 'TK/0',
            ];

            return $p;
        })
            // Tampilkan hanya pegawai yang sudah diverifikasi SDM
            ->filter(function ($item) {
                return $item->is_verified === true;
            });

        if ($statusFilter === 'PAID') {
            $items = $items->where('is_paid', true);
        } elseif ($statusFilter === 'UNPAID') {
            $items = $items->where('is_paid', false);
        }

        $data = $items->values();

        $totalSiapBayar = $data->where('is_paid', false)->sum('thp');
        $totalTerbayar = $data->where('is_paid', true)->sum('thp');
        $belumDibayarCount = $data->where('is_paid', false)->count();

        return response()->json([
            'status' => true,
            'periode' => $periodeStr,
            'data' => $data,
            'stats' => [
                'totalPegawai' => $data->count(),
                'totalSiapBayar' => 'Rp ' . number_format($totalSiapBayar, 0, ',', '.'),
                'totalTerbayar' => 'Rp ' . number_format($totalTerbayar, 0, ',', '.'),
                'belumDibayarCount' => $belumDibayarCount,
            ]
        ]);
    }
    public function payroll_payment_get_detail(Request $request, $pegawaiCode)
    {
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));
        $periodeStr = sprintf('%04d-%02d', $tahun, $bulan);

        $pegawai = DB::table('hrm_master_pegawai as p')
            ->leftJoin('hrm_departemen as d', 'p.hrm_m_position_code', '=', 'd.hrm_departemen_code')
            ->leftJoin('hrm_m_gaji_pokok as g', 'p.hrm_m_pegawai_code', '=', 'g.hrm_m_pegawai_code')
            ->where('p.hrm_m_pegawai_code', $pegawaiCode)
            ->select(
                'p.*',
                'd.hrm_departemen_name',
                'd.hrm_departemen_lokasi',
                'g.nama_bank',
                'g.nomor_rekening'
            )
            ->first();

        if (!$pegawai) {
            return response()->json(['status' => false, 'message' => 'Data pegawai tidak ditemukan.'], 404);
        }

        $komponen = DB::table('hrm_komponen_gaji as k')
            ->leftJoin('hrm_departemen_komponen as dk', function ($join) use ($pegawai) {
                $join->on('k.id_komponen', '=', 'dk.id_komponen')
                    ->where('dk.hrm_departemen_code', '=', $pegawai->hrm_m_position_code);
            })
            ->leftJoin('hrm_pegawai_komponen as pk', function ($join) use ($pegawaiCode) {
                $join->on('k.id_komponen', '=', 'pk.id_komponen')
                    ->where('pk.hrm_m_pegawai_code', '=', $pegawaiCode);
            })
            ->where('k.is_active', true)
            ->select(
                'k.kode_komponen',
                'k.nama_komponen',
                'k.tipe',
                DB::raw('COALESCE(pk.nominal, dk.nominal_default, 0) as nominal')
            )
            ->orderBy('k.id_komponen', 'asc')
            ->get();

        $trxGaji = DB::table('hrm_penggajian')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        $trxPotongan = DB::table('hrm_transaksi_potongan_bulanan')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->where('periode_payroll', $periodeStr)
            ->first();

        return response()->json([
            'status' => true,
            'periode' => $periodeStr,
            'pegawai' => $pegawai,
            'komponen' => $komponen,
            'potongan_bulanan' => $trxPotongan,
            'pembayaran' => $trxGaji,
        ]);
    }
    public function payroll_payment_pay(Request $request)
    {
        $request->validate([
            'hrm_m_pegawai_code' => 'required|string',
            'bulan'              => 'required|integer|min:1|max:12',
            'tahun'              => 'required|integer|min:2020|max:2100',
            'tanggal_bayar'      => 'required|date',
            'metode_bayar'       => 'required|string|max:50',
            'catatan'            => 'nullable|string|max:255',
        ]);

        $pegawaiCode = $request->hrm_m_pegawai_code;
        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;

        $pegawai = DB::table('hrm_master_pegawai')
            ->where('hrm_m_pegawai_code', $pegawaiCode)
            ->first();

        if (!$pegawai) {
            return response()->json(['status' => false, 'message' => 'Pegawai tidak ditemukan.'], 404);
        }

        // Hitung ulang THP terkini agar nominal terbayar konsisten
        $summary = $this->hitungRingkasanPayrollPegawai($pegawai, $bulan, $tahun);

        DB::beginTransaction();
        try {
            $existing = DB::table('hrm_penggajian')
                ->where('hrm_m_pegawai_code', $pegawaiCode)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->first();

            $payload = [
                'total_pendapatan' => $summary['total_pendapatan'],
                'total_potongan'   => $summary['total_potongan'],
                'total_thp'        => $summary['thp'],
                'status'           => 'PAID',
                'tanggal_bayar'    => $request->tanggal_bayar,
                'metode_bayar'     => $request->metode_bayar,
                'catatan'          => $request->catatan,
                'updated_at'       => now(),
            ];

            if (Auth::check()) {
                $payload['paid_by'] = Auth::id();
            }

            if ($existing) {
                DB::table('hrm_penggajian')
                    ->where('id', $existing->id)
                    ->update($payload);
            } else {
                $payload['hrm_m_pegawai_code'] = $pegawaiCode;
                $payload['bulan'] = $bulan;
                $payload['tahun'] = $tahun;
                $payload['created_at'] = now();
                DB::table('hrm_penggajian')->insert($payload);
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Pembayaran gaji ' . $pegawai->hrm_m_pegawai_name . ' periode ' . sprintf('%02d/%04d', $bulan, $tahun) . ' berhasil ditandai PAID.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Gagal memproses pembayaran: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function payroll_payment_pay_bulk(Request $request)
    {
        $request->validate([
            'pegawai_codes'   => 'required|array|min:1',
            'pegawai_codes.*' => 'required|string',
            'bulan'           => 'required|integer|min:1|max:12',
            'tahun'           => 'required|integer|min:2020|max:2100',
            'tanggal_bayar'   => 'required|date',
            'metode_bayar'    => 'required|string|max:50',
            'catatan'         => 'nullable|string|max:255',
        ]);

        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;
        $codes = array_unique($request->pegawai_codes);

        DB::beginTransaction();
        try {
            $processed = 0;

            foreach ($codes as $code) {
                $pegawai = DB::table('hrm_master_pegawai')
                    ->where('hrm_m_pegawai_code', $code)
                    ->first();

                if (!$pegawai) {
                    continue;
                }

                $summary = $this->hitungRingkasanPayrollPegawai($pegawai, $bulan, $tahun);

                $existing = DB::table('hrm_penggajian')
                    ->where('hrm_m_pegawai_code', $code)
                    ->where('bulan', $bulan)
                    ->where('tahun', $tahun)
                    ->first();

                $payload = [
                    'total_pendapatan' => $summary['total_pendapatan'],
                    'total_potongan'   => $summary['total_potongan'],
                    'total_thp'        => $summary['thp'],
                    'status'           => 'PAID',
                    'tanggal_bayar'    => $request->tanggal_bayar,
                    'metode_bayar'     => $request->metode_bayar,
                    'catatan'          => $request->catatan,
                    'updated_at'       => now(),
                ];

                if (Auth::check()) {
                    $payload['paid_by'] = Auth::id();
                }

                if ($existing) {
                    DB::table('hrm_penggajian')
                        ->where('id', $existing->id)
                        ->update($payload);
                } else {
                    $payload['hrm_m_pegawai_code'] = $code;
                    $payload['bulan'] = $bulan;
                    $payload['tahun'] = $tahun;
                    $payload['created_at'] = now();
                    DB::table('hrm_penggajian')->insert($payload);
                }

                $processed++;
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => "{$processed} data gaji pegawai berhasil diproses menjadi PAID.",
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Gagal memproses pembayaran massal: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function payroll_payment_export_excel(Request $request)
    {
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));
        $periodeStr = sprintf('%04d-%02d', $tahun, $bulan);

        $jsonResponse = $this->payroll_payment_get_data($request);
        $payload = $jsonResponse->getData(true);
        $rows = $payload['data'] ?? [];

        $filename = "rekap-payment-payroll-{$periodeStr}.csv";
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows, $periodeStr) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, [
                'Periode',
                'Kode Pegawai',
                'NIP',
                'Nama Pegawai',
                'Departemen',
                'Bank',
                'No Rekening',
                'Total Pendapatan',
                'Total Potongan',
                'THP',
                'Status Pembayaran',
                'Tanggal Bayar',
                'Metode Bayar',
            ]);

            foreach ($rows as $r) {
                fputcsv($handle, [
                    $periodeStr,
                    $r['hrm_m_pegawai_code'] ?? '',
                    $r['hrm_m_pegawai_nip'] ?? '',
                    $r['hrm_m_pegawai_name'] ?? '',
                    $r['hrm_departemen_name'] ?? '',
                    $r['nama_bank'] ?? '',
                    $r['nomor_rekening'] ?? '',
                    $r['total_pendapatan'] ?? 0,
                    $r['total_potongan'] ?? 0,
                    $r['thp'] ?? 0,
                    $r['payment_status'] ?? 'UNPAID',
                    $r['tanggal_bayar'] ?? '-',
                    $r['metode_bayar'] ?? '-',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
    private function hitungRingkasanPayrollPegawai($pegawai, int $bulan, int $tahun): array
    {
        $periodeStr = sprintf('%04d-%02d', $tahun, $bulan);

        $pegawaiKomponen = DB::table('hrm_pegawai_komponen as pk')
            ->join('hrm_komponen_gaji as k', 'pk.id_komponen', '=', 'k.id_komponen')
            ->where('pk.hrm_m_pegawai_code', $pegawai->hrm_m_pegawai_code)
            ->where('k.is_active', true)
            ->select('k.tipe', 'pk.nominal')
            ->get();

        $totalPendapatan = 0.0;
        $totalPotonganKomponen = 0.0;

        if ($pegawaiKomponen->isNotEmpty()) {
            foreach ($pegawaiKomponen as $pk) {
                if ($pk->tipe === 'pendapatan') {
                    $totalPendapatan += floatval($pk->nominal);
                } else {
                    $totalPotonganKomponen += floatval($pk->nominal);
                }
            }
        } else {
            $defaultDept = DB::table('hrm_departemen_komponen as dk')
                ->join('hrm_komponen_gaji as k', 'dk.id_komponen', '=', 'k.id_komponen')
                ->where('dk.hrm_departemen_code', $pegawai->hrm_m_position_code)
                ->where('k.is_active', true)
                ->select('k.tipe', 'dk.nominal_default')
                ->get();

            foreach ($defaultDept as $dk) {
                if ($dk->tipe === 'pendapatan') {
                    $totalPendapatan += floatval($dk->nominal_default);
                } else {
                    $totalPotonganKomponen += floatval($dk->nominal_default);
                }
            }
        }

        $trxPotongan = DB::table('hrm_transaksi_potongan_bulanan')
            ->where('hrm_m_pegawai_code', $pegawai->hrm_m_pegawai_code)
            ->where('periode_payroll', $periodeStr)
            ->first();

        if ($trxPotongan) {
            $totalPotonganBpjsPajak = (float) $trxPotongan->total_potongan_karyawan;
        } else {
            $cfg = DB::table('hrm_pegawai_pajak_bpjs as c')
                ->leftJoin('hrm_master_ptkp as t', 'c.hrm_ptkp_code', '=', 't.hrm_ptkp_code')
                ->where('c.hrm_m_pegawai_code', $pegawai->hrm_m_pegawai_code)
                ->select('c.*', 't.hrm_ter_kategori')
                ->first();

            $bpjsConfig = DB::table('hrm_master_bpjs_config')->where('is_active', true)->first() ?? (object) [
                'bpjs_kes_karyawan_persen' => 1.00,
                'bpjs_kes_perusahaan_persen' => 4.00,
                'bpjs_kes_max_upah' => 12000000,
                'bpjs_jht_karyawan_persen' => 2.00,
                'bpjs_jht_perusahaan_persen' => 3.70,
                'bpjs_jp_karyawan_persen' => 1.00,
                'bpjs_jp_perusahaan_persen' => 2.00,
                'bpjs_jp_max_upah' => 10547400,
                'bpjs_jkk_perusahaan_persen' => 0.24,
                'bpjs_jkm_perusahaan_persen' => 0.30,
            ];

            $listTer = DB::table('hrm_master_ter_tarif')
                ->orderBy('hrm_ter_kategori')
                ->orderBy('bruto_min')
                ->get();

            $brutoPajak = ((float) ($cfg->gaji_pokok ?? 0) + (float) ($cfg->tunjangan_tetap ?? 0)) > 0
                ? ((float) ($cfg->gaji_pokok ?? 0) + (float) ($cfg->tunjangan_tetap ?? 0))
                : $totalPendapatan;

            $dasarUpahBpjs = (float) ($cfg->dasar_upah_bpjs ?? 0) > 0
                ? (float) $cfg->dasar_upah_bpjs
                : $brutoPajak;

            $calc = method_exists($this, 'hitungKomponenPotongan')
                ? $this->hitungKomponenPotongan($cfg ?? (object) [], $dasarUpahBpjs, $brutoPajak, $bpjsConfig, $listTer)
                : ['total_potongan' => 0];

            $totalPotonganBpjsPajak = (float) ($calc['total_potongan'] ?? 0);
        }

        $totalPotongan = $totalPotonganKomponen + $totalPotonganBpjsPajak;
        $thp = $totalPendapatan - $totalPotongan;

        return [
            'total_pendapatan' => $totalPendapatan,
            'total_potongan'   => $totalPotongan,
            'thp'              => $thp,
        ];
    }
}
