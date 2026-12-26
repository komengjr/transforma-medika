<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use Maatwebsite\Excel\Facades\Excel;
use Session;
use Svg\Tag\Rect;
use App\Services\SatuSehatService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class PoliklinikController extends Controller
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
    // REGISTRASI POLI
    public function poliklinik_register_poli($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $poliklinik = DB::table('m_poli')->get();
            return view('application.poliklinik.registrasi-poliklinik', ['poliklinik' => $poliklinik, 'akses' => $akses, 'code' => $id]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function poliklinik_register_poli_searchPatient(Request $request)
    {
        $keyword = $request->query('keyword');

        if (!$keyword) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kata kunci pencarian tidak boleh kosong.'
            ], 400);
        }

        $patient = DB::table('master_patient')
            ->where('master_patient_nik', $keyword)
            ->orWhere('master_patient_code', $keyword)
            ->first();

        if ($patient) {
            return response()->json([
                'status' => 'success',
                'data'   => [
                    'id'           => $patient->id_master_patient,
                    'code'         => $patient->master_patient_code,
                    'nik'          => $patient->master_patient_nik,
                    'name'         => $patient->master_patient_name,
                    'jk'           => $patient->master_patient_jk,
                    'tgl_lahir'    => $patient->master_patient_tgl_lahir,
                    'tempat_lahir' => $patient->master_patient_tempat_lahir,
                    'agama'        => $patient->master_patient_agama,
                    'no_hp'        => $patient->master_patient_no_hp ?? '',
                    'email'        => $patient->master_patient_email ?? '',
                    'alamat'       => $patient->master_patient_alamat ?? '',
                ]
            ]);
        }

        return response()->json([
            'status'  => 'not_found',
            'message' => 'Data pasien tidak ditemukan.'
        ], 404);
    }
    // 3. Get Jadwal Dokter berdasarkan Poliklinik dan Tanggal Berobat
    public function poliklinik_register_poli_getAvailableDoctors(Request $request)
    {
        $poliCode = $request->query('m_poli_code');
        $date     = $request->query('date');

        if (!$poliCode || !$date) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Poliklinik dan tanggal harus diisi.'
            ], 400);
        }

        $dayName = Carbon::parse($date)->locale('id')->isoFormat('dddd');

        $schedules = DB::table('m_poli_doctor_schedule as s')
            ->join('m_poli_doctor as pd', 's.m_poli_doctor_id', '=', 'pd.id')
            ->join('master_doctor as d', 'pd.master_doctor_code', '=', 'd.master_doctor_code')
            ->select(
                // Ganti 's.id' dengan nama primary key asli tabel schedule Anda
                // Contoh jika kolomnya id_schedule:
                's.id_schedule as id_schedule',
                's.m_poli_code',
                's.day_name',
                's.time_start',
                's.time_end',
                's.quota',
                'd.master_doctor_code',
                'd.master_doctor_name',
                'd.master_doctor_title_f',
                'd.master_doctor_title_e'
            )
            ->where('s.m_poli_code', $poliCode)
            ->where('s.day_name', ucfirst($dayName))
            ->get();

        foreach ($schedules as $sch) {
            $sch->quota_used = DB::table('t_registrations')
                ->where('schedule_id', $sch->id_schedule)
                ->where('visit_date', $date)
                ->where('status', '!=', 'BATAL')
                ->count();
        }

        return response()->json([
            'status' => 'success',
            'data'   => $schedules
        ]);
    }

    // 4. Simpan Pendaftaran
    public function poliklinik_register_poli_store(Request $request)
    {
        $request->validate([
            'visit_date'                 => 'required|date',
            'm_poli_code'                => 'required',
            'schedule_id'                => 'required',
            'payment_method'             => 'required',
            'master_patient_nik'         => 'required',
            'master_patient_name'        => 'required',
            'master_patient_jk'          => 'required',
            'master_patient_tgl_lahir'   => 'required|date',
            'master_patient_tempat_lahir' => 'required',
            'master_patient_agama'       => 'required',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $patientId = $request->id_master_patient;

                // Pasien Baru: Simpan ke master_patient & Generate Kode RM
                if ($request->is_new_patient == "1" || !$patientId) {
                    $lastId = DB::table('master_patient')->max('id_master_patient') + 1;
                    $patientCode = 'RM' . str_pad($lastId, 6, '0', STR_PAD_LEFT);

                    $patientId = DB::table('master_patient')->insertGetId([
                        'master_patient_code'         => $patientCode,
                        'master_patient_nik'          => $request->master_patient_nik,
                        'master_patient_name'         => $request->master_patient_name,
                        'master_patient_jk'           => $request->master_patient_jk,
                        'master_patient_tgl_lahir'    => $request->master_patient_tgl_lahir,
                        'master_patient_tempat_lahir' => $request->master_patient_tempat_lahir,
                        'master_patient_agama'        => $request->master_patient_agama,
                        'master_patient_no_hp'        => $request->master_patient_no_hp,
                        'master_patient_email'        => $request->master_patient_email,
                        'master_patient_alamat'       => $request->master_patient_alamat,
                        'created_at'                  => now(),
                        'updated_at'                  => now(),
                    ]);
                }

                $patient = DB::table('master_patient')->where('id_master_patient', $patientId)->first();
                $poli    = DB::table('m_poli')->where('m_poli_code', $request->m_poli_code)->first();

                // Ambil info dokter untuk keperluan cetak tiket
                $schedule = DB::table('m_poli_doctor_schedule as s')
                    ->join('m_poli_doctor as pd', 's.m_poli_doctor_id', '=', 'pd.id')
                    ->join('master_doctor as d', 'pd.master_doctor_code', '=', 'd.master_doctor_code')
                    ->select('s.*', 'd.master_doctor_name', 'd.master_doctor_title_f', 'd.master_doctor_title_e')
                    ->where('s.id_schedule', $request->schedule_id) // <-- Sesuaikan 's.id_schedule' dengan nama kolom PK Anda
                    ->first();

                $doctorFullName = trim(($schedule->master_doctor_title_f ?? '') . ' ' . ($schedule->master_doctor_name ?? '') . ' ' . ($schedule->master_doctor_title_e ?? ''));

                // Generate Nomor Antrean
                $lastQueue = DB::table('t_registrations')
                    ->where('m_poli_code', $request->m_poli_code)
                    ->where('visit_date', $request->visit_date)
                    ->count();

                $queueNumber = 'A-' . str_pad($lastQueue + 1, 3, '0', STR_PAD_LEFT);

                // Insert ke Tabel Pendaftaran
                DB::table('t_registrations')->insert([
                    'queue_number'   => $queueNumber,
                    'patient_id'     => $patientId,
                    'm_poli_code'    => $request->m_poli_code,
                    'schedule_id'    => $request->schedule_id,
                    'visit_date'     => $request->visit_date,
                    'payment_method' => $request->payment_method,
                    'insurance_no'   => $request->insurance_no,
                    'status'         => 'MENUNGGU',
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Pendaftaran berhasil disimpan.',
                    'data'    => [
                        'queue_number'   => $queueNumber,
                        'poli_name'      => $poli->m_poli_name ?? $request->m_poli_code,
                        'doctor_name'    => $doctorFullName ?: '-',
                        'patient_code'   => $patient->master_patient_code,
                        'patient_name'   => $patient->master_patient_name,
                        'payment_method' => $request->payment_method,
                        'visit_date'     => $request->visit_date,
                    ]
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan pendaftaran: ' . $e->getMessage()
            ], 500);
        }
    }
    // DATA REGISTRASI POLI
    public function data_registrasi_poli(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $startDate = $request->input('start_date', Carbon::today()->toDateString());
            $endDate   = $request->input('end_date', Carbon::today()->toDateString());

            // Mengambil data dropdown dokter dari tabel `medical_master_doctor`
            $doctors = DB::table('medical_master_doctor')
                ->where('is_active', 1)
                ->select('id', 'nama_lengkap as master_doctor_name')
                ->get();

            $subPenjamins = DB::table('medical_sub_penjamin')->select('id', 'nama_sub_penjamin')->get();
            $polis = DB::table('medical_master_poli')->where('is_active', 1)->select('id', 'nama_poli')->get();

            return view('application.poliklinik.data-registrasi-poliklinik', [
                'doctors'       => $doctors,
                'subPenjamins'  => $subPenjamins,
                'polis'         => $polis,
                'startDate'     => $startDate,
                'endDate'       => $endDate,
                'akses'         => $akses ?? null,
                'code'          => $id
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    // Route khusus untuk memuat data tabel secara asinkron (AJAX)
    public function getDataPasienPoliJson(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-d'));
        $endDate   = $request->input('end_date', date('Y-m-d'));
        $keyword   = $request->input('keyword');
        $poliId    = $request->input('poli_id');
        $dokter    = $request->input('dokter');
        $subPenjId = $request->input('sub_penjamin_id');

        $query = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'p.id', '=', 'reg.pasien_id')
            ->leftJoin('medical_transaksi as t', 't.registrasi_id', '=', 'reg.id')
            ->leftJoin('medical_sub_penjamin as sp', 'sp.id', '=', 'reg.sub_penjamin_id')
            ->leftJoin('user_mains as u', 'u.userid', '=', 'reg.user_id')
            ->leftJoin('medical_master_poli as mmp', 'mmp.id', '=', 'reg.poli_id')
            ->leftJoin('medical_master_doctor as doc_poli', 'doc_poli.id', '=', 'reg.doctor_poli_id')
            ->leftJoin('medical_master_doctor as doc_pengirim', 'doc_pengirim.id', '=', 'reg.doctor_id')
            ->whereBetween('reg.tanggal_registrasi', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select([
                'reg.id',
                'reg.no_registrasi',
                'reg.tanggal_registrasi',
                'reg.jenis_layanan',
                'reg.janji_hasil',
                'reg.metode_pengiriman',
                'reg.status_kunjungan',
                'mmp.nama_poli as poli_nama',
                'doc_poli.nama_lengkap as dokter_poli_nama',
                'doc_pengirim.nama_lengkap as dokter_pengirim_nama',
                'p.nama as pasien_nama',
                'p.pid as pasien_pid',
                'sp.nama_sub_penjamin as agreement', // <--- Disamakan menjadi 'agreement' agar sesuai dengan script Blade
                'u.username as petugas_nama',
                't.total_tagihan',
                't.status_pembayaran'
            ]);

        // Filter berdasarkan Keyword (No Reg / Nama Pasien / PID)
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('reg.no_registrasi', 'like', "%{$keyword}%")
                    ->orWhere('p.nama', 'like', "%{$keyword}%")
                    ->orWhere('p.pid', 'like', "%{$keyword}%");
            });
        }

        // Filter berdasarkan Poli
        if (!empty($poliId)) {
            $query->where('reg.poli_id', $poliId);
        }

        // Filter berdasarkan Dokter
        if (!empty($dokter)) {
            $query->where(function ($q) use ($dokter) {
                $q->where('doc_poli.nama_lengkap', 'like', "%{$dokter}%")
                    ->orWhere('doc_pengirim.nama_lengkap', 'like', "%{$dokter}%");
            });
        }

        // Filter berdasarkan Sub Penjamin
        if (!empty($subPenjId)) {
            $query->where('reg.sub_penjamin_id', $subPenjId);
        }

        $data = $query->orderBy('reg.id', 'DESC')->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
    public function data_registrasi_poli_handling(Request $request)
    {
        // 1. Ambil data dari tabel medical_registrasi (pendaftaran baru)
        $data = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            // Join opsional ke poli jika ingin menampilkan nama poli
            ->leftJoin('medical_master_poli as poli', 'reg.poli_id', '=', 'poli.id')
            ->select(
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                'reg.tanggal_registrasi',
                'p.pid as master_patient_code',
                'p.nama as master_patient_name',
                'p.no_id as master_patient_nik',
                'p.jk as master_patient_jk',
                'p.tgl_lahir as master_patient_tgl_lahir',
                'p.foto as master_patient_profile',
                'poli.nama_poli'
            )
            ->where('reg.no_registrasi', $request->code)
            ->first();

        if (!$data) {
            return response()->json(['message' => 'Data Registrasi Tidak Ditemukan'], 404);
        }

        // 2. Ambil referensi form fisik & anamnesa (Tabel ini masih menggunakan tabel lama Anda)
        $fisik = DB::table('diag_poli_fisik_umum')->where('diag_poli_fisik_type', 'text')->get();
        $fisik1 = DB::table('diag_poli_fisik_umum')->where('diag_poli_fisik_type', 'textarea')->get();

        return view('application.poliklinik.data-registrasi.form-handling', [
            'data'   => $data,
            'code'   => $request->code,
            'fisik'  => $fisik,
            'fisik1' => $fisik1
        ]);
    }
    public function data_registrasi_poli_handling_pasien(Request $request)
    {
        $form = DB::table('diag_poli_fisik_umum')->get();
        foreach ($form as $f) {
            $data = $f->diag_poli_fisik_umum_code;
            if ($request[$data] == "") {
                # code...
            } else {
                $cek = DB::table('diag_poli_fisik_umum_d')
                    ->where('diag_poli_fisik_umum_code', $f->diag_poli_fisik_umum_code)
                    ->where('d_reg_order_poli_code', $request->no_registrasi)->first();
                if ($cek) {
                    $cek = DB::table('diag_poli_fisik_umum_d')
                        ->where('diag_poli_fisik_umum_code', $f->diag_poli_fisik_umum_code)
                        ->where('d_reg_order_poli_code', $request->no_registrasi)->update([
                            'diag_poli_fisik_umum_d_val' => $request[$data],
                            'updated_at' => now()
                        ]);
                } else {
                    DB::table('diag_poli_fisik_umum_d')->insert([
                        'diag_poli_fisik_umum_d_code' => str::uuid(),
                        'diag_poli_fisik_umum_code' => $f->diag_poli_fisik_umum_code,
                        'd_reg_order_poli_code' => $request->no_registrasi,
                        'diag_poli_fisik_umum_d_val' => $request[$data],
                        'created_at' => now()
                    ]);
                }
            }
        }
        DB::table('d_reg_order_poli')->where('d_reg_order_poli_code', $request->no_registrasi)->update([
            'd_reg_order_poli_status' => 1
        ]);
        return '<span class="badge bg-primary">Done</span>';
    }
    // POLIKLINIK HANDLING
    public function data_registrasi_poliklinik_handling(Request $request, $akses, $id = null)
    {
        // Validasi hak akses
        if ($this->url_akses_sub($akses, $id) == true) {

            // Inisialisasi Query dengan relasi ke tabel dokter terbaru
            $query = DB::table('medical_registrasi as reg')
                ->select(
                    'reg.id as registrasi_id',
                    'reg.no_registrasi',
                    'reg.tanggal_registrasi',
                    'reg.status_kunjungan',
                    'p.pid as master_patient_code',
                    'p.nama as master_patient_name',
                    'poli.nama_poli as m_poli_name',
                    'doc.nama_lengkap as master_doctor_name' // Disesuaikan dengan tabel medical_master_doctor
                )
                ->join('medical_patient as p', 'p.id', '=', 'reg.pasien_id')
                ->leftJoin('medical_master_poli as poli', 'poli.id', '=', 'reg.poli_id')
                ->leftJoin('medical_master_doctor as doc', 'doc.id', '=', 'reg.doctor_poli_id') // Relasi dokter pemeriksa
                ->where('reg.jenis_layanan', 'RAWAT_JALAN')
                ->whereIn('reg.status_kunjungan', ['MENUNGGU', 'PROSES']);

            // ==========================================
            // FILTER HANDLING
            // ==========================================
            // 1. Filter Range Tanggal
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween(DB::raw('DATE(reg.tanggal_registrasi)'), [$request->start_date, $request->end_date]);
            } elseif ($request->filled('start_date')) {
                $query->whereDate('reg.tanggal_registrasi', '>=', $request->start_date);
            } elseif ($request->filled('end_date')) {
                $query->whereDate('reg.tanggal_registrasi', '<=', $request->end_date);
            } else {
                // Default tampilkan hari ini
                $query->whereDate('reg.tanggal_registrasi', date('Y-m-d'));
            }

            // 2. Filter Poliklinik
            if ($request->filled('poli_id')) {
                $query->where('reg.poli_id', $request->poli_id);
            }

            // 3. Filter No Registrasi / Nama / RM
            if ($request->filled('search_query')) {
                $query->where(function ($q) use ($request) {
                    $q->where('reg.no_registrasi', 'like', '%' . $request->search_query . '%')
                        ->orWhere('p.nama', 'like', '%' . $request->search_query . '%')
                        ->orWhere('p.pid', 'like', '%' . $request->search_query . '%');
                });
            }

            $data = $query->orderBy('reg.tanggal_registrasi', 'asc')->get();

            // Ambil daftar poliklinik untuk dropdown filter
            $polis = DB::table('medical_master_poli')->get();

            return view('application.poliklinik.poliklinik-handling', [
                'data' => $data,
                'polis' => $polis,
                'akses' => $akses,
                'code' => $id,
                'request' => $request
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function data_registrasi_poliklinik_handling_detail(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        // 1. Query Utama Pasien & Registrasi (Termasuk template & menu_aktif)
        $data = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'p.id', '=', 'reg.pasien_id')
            ->leftJoin('medical_master_poli as poli', 'poli.id', '=', 'reg.poli_id')
            ->leftJoin('medical_master_doctor as doc', 'doc.id', '=', 'reg.doctor_poli_id')
            ->leftJoin('medical_poli_template_setting as tpl', 'tpl.poli_id', '=', 'poli.id')
            ->leftJoin('medical_sub_penjamin as sp', 'sp.id', '=', 'reg.sub_penjamin_id')
            ->leftJoin('medical_penjamin as pj', 'pj.id', '=', 'sp.penjamin_id')
            ->where('reg.no_registrasi', $request->code)
            ->select(
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                'reg.sub_penjamin_id',
                'pj.nama_penjamin',
                'sp.nama_sub_penjamin',
                'p.pid as master_patient_code',
                'p.nama as master_patient_name',
                'p.tgl_lahir as master_patient_tgl_lahir',
                'p.jk as master_patient_jk',
                'p.foto as master_patient_profile',
                'poli.nama_poli as m_poli_name',
                'doc.nama_lengkap as master_doctor_name',
                'tpl.jenis_template',
                'tpl.menu_aktif',
                'tpl.keterangan as instruksi_poli'
            )
            ->first();

        if (!$data) {
            return '<div class="card-retro bg-danger p-4 text-center"><h4 class="text-white fw-bolder">Data Registrasi Tidak Ditemukan!</h4></div>';
        }

        // CEK APAKAH TEMPLATE POLI SUDAH DISETTING ATAU BELUM
        if (empty($data->jenis_template)) {
            return '
        <div class="modal-body p-4 text-center" style="background-color: #f4f0ea;">
            <div class="card p-4 border-3 border-dark" style="border-radius: 12px; box-shadow: 4px 4px 0px #1e1e24; background-color: #fff;">
                <div class="text-warning mb-3"><i class="fas fa-exclamation-triangle fa-3x"></i></div>
                <h4 class="fw-bolder text-dark">Template Poliklinik Belum Dikonfigurasi!</h4>
                <p class="text-muted fw-bold mt-2">Poliklinik <strong>' . ($data->m_poli_name ?? 'Poli Ini') . '</strong> belum memiliki setting jenis template dan menu form. Silakan lakukan pengaturan terlebih dahulu pada menu <em>Master Setting Template Poliklinik</em>.</p>
                <button type="button" class="btn btn-secondary btn-sm fw-bold px-4 mt-3 border-dark" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>';
        }

        $template_type = $data->jenis_template;

        // Decode menu_aktif JSON menjadi Array
        $menu_aktif = [];
        if (!empty($data->menu_aktif)) {
            $menu_aktif = json_decode($data->menu_aktif, true) ?? [];
        } else {
            // Fallback jika template ada tapi menu aktif belum dicentang
            $menu_aktif = ['anamnesa', 'vital_sign', 'odontogram', 'tindakan', 'resep', 'diagnosa'];
        }

        // 2. Ambil Riwayat Pemeriksaan SOAP / Odontogram
        $existing_soap = DB::table('medical_poli_soap')
            ->where('registrasi_id', $data->registrasi_id)
            ->first();

        // 3. Ambil Riwayat Anamnesa Terpisah
        $existing_anamnesa = DB::table('medical_poli_anamnesa')
            ->where('registrasi_id', $data->registrasi_id)
            ->first();

        // 4. Ambil Riwayat Vital Sign Terpisah
        $existing_vs = DB::table('medical_poli_vital_sign')
            ->where('registrasi_id', $data->registrasi_id)
            ->first();

        // 5. Ambil Daftar Order Tindakan
        $existing_tindakan = DB::table('medical_poli_tindakan as pt')
            ->join('medical_master_pemeriksaan as mp', 'mp.id', '=', 'pt.master_pemeriksaan_id')
            ->join('medical_tipe_layanan as tl', 'tl.id', '=', 'mp.tipe_layanan_id')
            ->where('pt.registrasi_id', $data->registrasi_id)
            ->select('mp.id', 'mp.nama_layanan', 'tl.nama_tipe as kategori_tindakan', 'pt.tarif')
            ->get();

        // 6. Ambil Daftar Resep Obat
        $existing_resep = DB::table('medical_poli_resep as pr')
            ->join('farm_data_obat as obat', 'obat.farm_data_obat_code', '=', 'pr.farm_data_obat_code')
            ->where('pr.registrasi_id', $data->registrasi_id)
            ->select('obat.farm_data_obat_code', 'obat.farm_data_obat_name', 'obat.farm_data_obat_satuan', 'pr.qty', 'pr.signa', 'pr.harga')
            ->get();

        // 7. Query Master Pemeriksaan untuk Dropdown Order Baru
        $daftar_tindakan = DB::table('medical_master_pemeriksaan as mp')
            ->join('medical_tipe_layanan as tl', 'tl.id', '=', 'mp.tipe_layanan_id')
            ->leftJoin('medical_penjamin_pemeriksaan as mpp', function ($join) use ($data) {
                $join->on('mpp.master_pemeriksaan_id', '=', 'mp.id')
                    ->where('mpp.sub_penjamin_id', '=', $data->sub_penjamin_id);
            })
            ->where('mp.is_active', true)
            ->select(
                'mp.id',
                'mp.nama_layanan',
                'tl.nama_tipe as kategori_tindakan',
                DB::raw('(mp.harga - COALESCE(mpp.diskon, 0)) as harga_akhir')
            )
            ->get();

        // 8. Query Master Obat untuk Dropdown Resep Baru (Stok aktual dari farm_gudang_stok)
        $stokGudangSub = DB::table('farm_gudang_stok')
            ->select(
                'farm_data_obat_code',
                DB::raw('COALESCE(SUM(farm_stok_qty), 0) as stok_gudang')
            )
            ->groupBy('farm_data_obat_code');

        $daftar_obat = DB::table('farm_data_obat as obat')
            ->join('farm_penjamin_obat as fpo', 'fpo.farm_data_obat_code', '=', 'obat.farm_data_obat_code')
            ->leftJoinSub($stokGudangSub, 'gs', function ($join) {
                $join->on('gs.farm_data_obat_code', '=', 'obat.farm_data_obat_code');
            })
            ->where('fpo.sub_penjamin_id', $data->sub_penjamin_id)
            ->where('fpo.status', 1)
            ->select(
                'obat.farm_data_obat_code',
                'obat.farm_data_obat_name',
                'obat.farm_data_obat_satuan',
                DB::raw('COALESCE(gs.stok_gudang, 0) as farm_data_obat_stok'),
                'fpo.harga_jual'
            )
            ->get();

        $fisik = DB::table('diag_poli_fisik_umum')->where('diag_poli_fisik_type', 'text')->get();
        $fisik1 = DB::table('diag_poli_fisik_umum')->where('diag_poli_fisik_type', 'textarea')->get();

        return view('application.poliklinik.poliklinik-handling.form-handling', [
            'data'              => $data,
            'code'              => $request->code,
            'template_type'     => $template_type,
            'menu_aktif'        => $menu_aktif,
            'fisik'             => $fisik,
            'fisik1'            => $fisik1,
            'daftar_tindakan'   => $daftar_tindakan,
            'daftar_obat'       => $daftar_obat,
            'existing_soap'     => $existing_soap,
            'existing_anamnesa' => $existing_anamnesa,
            'existing_vs'       => $existing_vs,
            'existing_tindakan' => $existing_tindakan,
            'existing_resep'    => $existing_resep
        ]);
    }
    public function store_handling_medis(Request $request)
    {
        $request->validate([
            'no_registrasi'  => 'required|string',
            'jenis_template' => 'required|string',
            'diagnosa_akhir' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $registrasi = DB::table('medical_registrasi')
                ->where('no_registrasi', $request->no_registrasi)
                ->first();

            if (!$registrasi) {
                return response()->json(['success' => false, 'message' => 'Registrasi tidak ditemukan.'], 404);
            }

            // 1. Data Spesifik Poli (Odontogram dll)
            $dataSpesifik = null;
            if ($request->jenis_template === 'GIGI') {
                $dataSpesifik = [
                    'gigi_status'  => $request->gigi ?? [],
                    'gigi_catatan' => $request->catatan_gigi ?? [],
                    'kalkulus'     => $request->gigi_kalkulus ?? 'TIDAK_ADA'
                ];
            }

            // 2. Simpan SOAP (Update jika sudah ada, Insert jika belum)
            DB::table('medical_poli_soap')->updateOrInsert(
                ['registrasi_id' => $registrasi->id],
                [
                    'subjektif'          => $request->keluhan_utama ?? $request->subjektif ?? null,
                    'objektif'           => $request->pemeriksaan_fisik ?? $request->objektif ?? null,
                    'asesmen'            => $request->diagnosa_akhir,
                    'planning'           => 'Pemberian resep & tindakan medis',
                    'data_spesifik_poli' => $dataSpesifik ? json_encode($dataSpesifik) : null,
                    'input_by'           => auth()->user()->name ?? 'Dokter Poli',
                    'status_verifikasi'  => 'Pending',
                    'updated_at'         => now(),
                    'created_at'         => now()
                ]
            );
            // 1. Simpan / Update Anamnesa Lengkap
            DB::table('medical_poli_anamnesa')->updateOrInsert(
                ['registrasi_id' => $registrasi->id],
                [
                    'keluhan_utama'             => $request->keluhan_utama,
                    'riwayat_penyakit_sekarang' => $request->riwayat_penyakit_sekarang,
                    'riwayat_penyakit_dahulu'   => $request->riwayat_penyakit_dahulu,
                    'riwayat_penyakit_keluarga' => $request->riwayat_penyakit_keluarga,
                    'riwayat_alergi'            => $request->riwayat_alergi,
                    'riwayat_penggunaan_obat'   => $request->riwayat_penggunaan_obat,
                    'input_by'                  => auth()->user()->name ?? 'Dokter Poli',
                    'updated_at'                => now(),
                    'created_at'                => now()
                ]
            );

            // 2. Simpan / Update Vital Sign & Fisik Umum
            DB::table('medical_poli_vital_sign')->updateOrInsert(
                ['registrasi_id' => $registrasi->id],
                [
                    'kesadaran'               => $request->kesadaran,
                    'tekanan_darah'           => $request->tekanan_darah,
                    'nadi'                    => $request->nadi,
                    'suhu'                    => $request->suhu,
                    'pernapasan'              => $request->pernapasan,
                    'saturasi_o2'             => $request->saturasi_o2,
                    'berat_badan'             => $request->berat_badan,
                    'tinggi_badan'            => $request->tinggi_badan,
                    'pemeriksaan_fisik_lain'  => $request->pemeriksaan_fisik_lain,
                    'input_by'                => auth()->user()->name ?? 'Dokter Poli',
                    'updated_at'              => now(),
                    'created_at'              => now()
                ]
            );

            // 3. Update Order Tindakan (Hapus yang lama, masukkan yang baru dari form)
            DB::table('medical_poli_tindakan')->where('registrasi_id', $registrasi->id)->delete();
            if ($request->has('order_pemeriksaan_id')) {
                for ($i = 0; $i < count($request->order_pemeriksaan_id); $i++) {
                    DB::table('medical_poli_tindakan')->insert([
                        'registrasi_id'         => $registrasi->id,
                        'master_pemeriksaan_id' => $request->order_pemeriksaan_id[$i],
                        'tarif'                 => $request->order_tarif[$i] ?? 0,
                        'jumlah'                => 1,
                        'input_by'              => auth()->user()->name ?? 'Dokter Poli',
                        'status_verifikasi'     => 'Pending',
                        'created_at'            => now(),
                        'updated_at'            => now()
                    ]);
                }
            }

            // 4. Update E-Resep (Hapus yang lama, masukkan yang baru dari form)
            DB::table('medical_poli_resep')->where('registrasi_id', $registrasi->id)->delete();
            if ($request->has('resep_obat_code')) {
                $noResep = 'RSP-' . date('Ymd') . '-' . rand(1000, 9999);

                for ($i = 0; $i < count($request->resep_obat_code); $i++) {
                    DB::table('medical_poli_resep')->insert([
                        'registrasi_id'         => $registrasi->id,
                        'transaksi_id'          => null,
                        'no_resep'              => $noResep,
                        'farm_data_obat_code'   => $request->resep_obat_code[$i],
                        'qty'                   => $request->resep_jumlah[$i],
                        'harga'                 => $request->resep_harga[$i],
                        'signa'                 => $request->resep_signa[$i],
                        'input_by'              => auth()->user()->name ?? 'Dokter Poli',
                        'status_verifikasi'     => 'Pending',
                        'status_pembayaran'     => 'BELUM LUNAS',
                        'created_at'            => now(),
                        'updated_at'            => now()
                    ]);
                }
            }

            DB::commit();
            DB::table('medical_registrasi')
                ->where('no_registrasi', $request->no_registrasi)->update(['status_kunjungan' => 'PROSES']);
            return response()->json([
                'success' => true,
                'message' => 'Hasil pemeriksaan berhasil diperbarui dan disimpan!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
    public function data_registrasi_poliklinik_handling_order_layanan(Request $request)
    {
        //RADIOLOGI
        $catCode = $request->input('cat_code');
        $regCode = $request->input('reg_code');

        // Ambil data kategori order
        $kategori = DB::table('t_layanan_cat')
            ->where('t_layanan_cat_code', $catCode)
            ->first();

        // Ambil daftar item pemeriksaan/layanan berdasarkan kategori
        $items = DB::table('t_layanan_data')
            ->where('t_layanan_cat_code', $catCode)
            ->where('t_layanan_data_status', 1)
            ->get();

        // Ambil data riwayat order yang sudah pernah di-input sebelumnya (jika ada)
        // $existingOrders = DB::table('t_order_penunjang_detail')
        //     ->join('t_order_penunjang', 't_order_penunjang.id', '=', 't_order_penunjang_detail.order_id')
        //     ->where('t_order_penunjang.reg_code', $regCode)
        //     ->where('t_order_penunjang.cat_code', $catCode)
        //     ->pluck('t_order_penunjang_detail.item_code')
        //     ->toArray();

        return view('application.poliklinik.poliklinik-handling.form-order-poliklinik', compact('kategori', 'items', 'catCode', 'regCode'));
        // if ($request->code == '80304154-baeb-4b7a-8ba8-f818726a84df') {
        //     $dokter = DB::table('master_doctor')->get();
        //     $pemeriksaan = DB::table('p_sales_data')
        //         ->join('p_sales_cat', 'p_sales_cat.p_sales_cat_code', '=', 'p_sales_data.p_sales_cat_code')
        //         ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
        //         ->where('p_sales_cat.t_layanan_cat_code', $request->code)
        //         ->where('p_sales_cat.p_sales_cat_name', 'PEMERIKSAAN')
        //         ->get();
        //     return view('application.poliklinik.poliklinik-handling.order-radiologi', ['reg' => $request->reg, 'dokter' => $dokter, 'code' => $request->code, 'pemeriksaan' => $pemeriksaan]);
        // } else {
        //     return $request->code;
        // }
    }
    public function data_registrasi_poliklinik_handling_order_layanan_save(Request $request)
    {
        $request->validate([
            'reg_code' => 'required',
            'cat_code' => 'required',
            'items'    => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 1. Simpan Header Order
            $orderId = DB::table('t_order_penunjang')->insertGetId([
                'order_code'     => 'ORD-' . date('YmdHis') . '-' . rand(100, 999),
                'reg_code'       => $request->reg_code,
                'cat_code'       => $request->cat_code,
                'catatan_dokter' => $request->catatan_dokter,
                'created_by'     => Auth::user()->id ?? 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // 2. Simpan Detail Item Order
            $detailData = [];
            foreach ($request->items as $itemCode) {
                $detailData[] = [
                    'order_id'   => $orderId,
                    'item_code'  => $itemCode,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('t_order_penunjang_detail')->insert($detailData);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Order penunjang berhasil dikirim.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan order: ' . $e->getMessage()
            ], 500);
        }
    }
    public function data_registrasi_poliklinik_handling_order_layanan_rad(Request $request)
    {
        $total = DB::table('d_reg_order_rad')->where('d_reg_order_code', $request->no_reg)->count();
        $pemeriksaan = DB::table('p_sales_data')->where('p_sales_data_code', $request->pemeriksaan)->first();
        $code = 'R' . $request->no_reg . str_pad($total + 1, 4, '0', STR_PAD_LEFT);
        DB::table('d_reg_order_list')->insert([
            'd_reg_order_list_code' => $code,
            'd_reg_order_code' => $request->no_reg,
            't_layanan_cat_code' => $request->layanan,
            'd_reg_order_list_date' => now(),
            'created_at' => now(),
        ]);
        DB::table('d_reg_order_rad')->insert([
            'd_reg_order_rad_code' => $code,
            'd_reg_order_code' => $request->no_reg,
            'd_reg_order_rad_dr_rujukan' => $request->dokter,
            'd_reg_order_rad_date' => now(),
            'd_reg_order_rad_desc' => $request->desc,
            'd_reg_order_rad_number' => 1,
            'd_reg_order_rad_status' => 0,
            'd_reg_order_rad_user' => Auth::user()->userid,
            'created_at' => now()
        ]);
        DB::table('d_reg_order_rad_list')->insert([
            'order_rad_list_code' => str::uuid(),
            'd_reg_order_rad_code' => $code,
            'p_sales_data_code' => $request->pemeriksaan,
            'order_rad_log_price' => $pemeriksaan->p_sales_data_price,
            'order_rad_log_discount' => $pemeriksaan->p_sales_data_disc,
            'created_at' => now()
        ]);
        return redirect()->back()->withSuccess('Great! Berhasil Menambahkan Data Order');
    }
    public function data_registrasi_poliklinik_save_odontogram(Request $request)
    {
        $datas = $request->data;
        $json = $request->data;

        // Ubah JSON jadi array
        $data = json_decode($json, true);

        // Ambil semua key di level atas
        $keys = array_keys($data);
        if ($datas == '[]') {
            return 0;
        } else {
            foreach ($data as $key => $value) {
                $cek = DB::table('diag_poli_gigi_odon')->where('d_reg_order_poli_code', $request->id)->where('diag_poli_gigi_odon_no', $key)->first();
                if ($cek) {
                    DB::table('diag_poli_gigi_odon')->where('d_reg_order_poli_code', $request->id)->where('diag_poli_gigi_odon_no', $key)->update([
                        'diag_poli_gigi_odon_val' => implode(", ", $value['diagnosis']),
                        'diag_poli_gigi_odon_note' => $value['note'],
                    ]);
                } else {
                    DB::table('diag_poli_gigi_odon')->insert([
                        'diag_poli_gigi_odon_code' => str::uuid(),
                        'd_reg_order_poli_code' => $request->id,
                        'diag_poli_gigi_odon_no' => $key,
                        'diag_poli_gigi_odon_val' => implode(", ", $value['diagnosis']),
                        'diag_poli_gigi_odon_note' => $value['note'],
                        'diag_poli_gigi_odon_status' => 0,
                        'created_at' => now()
                    ]);
                }
                // echo "Key: $key <br>";
                // echo "Diagnosis: " . implode(", ", $value['diagnosis']) . "<br>";
                // echo "Note: " . $value['note'] . "<br><br>";
            }
            return 'Berhasil Meenyimpan , Jika Pemeriksaan pada pasien sudah lengkap silahkan untuk melakukan skip / simpan data';
            # code...
        }
    }
    public function data_registrasi_poliklinik_reset_odontogram(Request $request)
    {
        DB::table('diag_poli_gigi_odon')->where('d_reg_order_poli_code', $request->id)->delete();
    }
    public function data_registrasi_poliklinik_save_diagnosa(Request $request)
    {
        $cek = DB::table('diag_poli_gigi_umum')->where('d_reg_order_poli_code', $request->id)->where('diag_poli_gigi_umum_name', $request->name)->first();
        if ($cek) {
            return 0;
        } else {
            DB::table('diag_poli_gigi_umum')->insert([
                'diag_poli_gigi_umum_code' => str::uuid(),
                'd_reg_order_poli_code' => $request->id,
                'diag_poli_gigi_umum_name' => $request->name,
                'diag_poli_gigi_umum_desc' => $request->desc,
                'created_at' => now()
            ]);
            $data = DB::table('diag_poli_gigi_umum')->where('d_reg_order_poli_code', $request->id)->get();
            return view('application.poliklinik.poliklinik-handling.table.data-diagnosa-umum', ['data' => $data]);
        }
    }
    public function data_registrasi_poliklinik_data_penunjang(Request $request)
    {
        $data = DB::table('t_pasien_cat_data_poli')
            ->join('t_pasien_cat_data', 't_pasien_cat_data.id_t_pasien_cat_data', '=', 't_pasien_cat_data_poli.id_t_pasien_cat_data')
            ->where('t_pasien_cat_data.t_pasien_cat_data_type', 'file')
            ->where('t_pasien_cat_data_poli.d_reg_order_poli_code', $request->id)->first();
        return view('application.poliklinik.poliklinik-handling.form-penunjang-poliklinik', ['data' => $data]);
    }
    public function data_registrasi_poliklinik_save_diagnosa_pasien_poli(Request $request)
    {
        DB::table('d_reg_order_poli')->where('d_reg_order_poli_code', $request->id)->update([
            'd_reg_order_poli_status' => 2
        ]);
        return "done";
    }

    // POLIKLINIK VERIFIKASI DOKTER
    public function verifikasi_poliklinik_dokter(Request $request, $akses, $id = null)
    {
        if ($this->url_akses_sub($akses, $id) == true) {

            $hasSoapIcdCode    = Schema::hasTable('medical_poli_soap') && Schema::hasColumn('medical_poli_soap', 'icd10_code');
            $hasSoapIcdDisplay = Schema::hasTable('medical_poli_soap') && Schema::hasColumn('medical_poli_soap', 'icd10_display');
            $hasClinicalRes    = Schema::hasTable('ss_clinical_resource');
            $hasScrCodeVal     = $hasClinicalRes && Schema::hasColumn('ss_clinical_resource', 'code_value');
            $hasScrCodeDisp    = $hasClinicalRes && Schema::hasColumn('ss_clinical_resource', 'code_display');
            $hasScrNoReg       = $hasClinicalRes && Schema::hasColumn('ss_clinical_resource', 'no_registrasi');
            $hasScrResType     = $hasClinicalRes && Schema::hasColumn('ss_clinical_resource', 'resource_type');

            $canJoinScr = $hasClinicalRes && $hasScrNoReg && $hasScrResType && $hasScrCodeVal;

            $soapCodeExpr    = $hasSoapIcdCode ? "NULLIF(soap.icd10_code, '')" : 'NULL';
            $soapDisplayExpr = $hasSoapIcdDisplay ? "NULLIF(soap.icd10_display, '')" : 'NULL';

            $procCodeExpr    = ($canJoinScr) ? "NULLIF(scr_proc.code_value, '')" : 'NULL';
            $procDisplayExpr = ($canJoinScr && $hasScrCodeDisp) ? "NULLIF(scr_proc.code_display, '')" : 'NULL';

            $condCodeExpr    = ($canJoinScr) ? "NULLIF(scr.code_value, '')" : 'NULL';
            $condDisplayExpr = ($canJoinScr && $hasScrCodeDisp) ? "NULLIF(scr.code_display, '')" : 'NULL';

            $icdCodeExpr    = "COALESCE({$soapCodeExpr}, {$condCodeExpr})";
            $icdDisplayExpr = "COALESCE(NULLIF(icd.icd10_display_id, ''), NULLIF(icd.icd10_display, ''), {$condDisplayExpr}, {$soapDisplayExpr})";

            $query = DB::table('medical_registrasi as reg')
                ->select(
                    'reg.id as registrasi_id',
                    'reg.no_registrasi',
                    'reg.tanggal_registrasi',
                    'reg.status_kunjungan',
                    'p.pid as master_patient_code',
                    'p.nama as master_patient_name',
                    'poli.nama_poli as m_poli_name',
                    'doc.nama_lengkap as master_doctor_name',
                    'soap.status_verifikasi as status_verifikasi_dokter',
                    DB::raw("{$icdCodeExpr} as icd10_code"),
                    DB::raw("{$icdDisplayExpr} as icd10_display"),
                    DB::raw("{$procCodeExpr} as procedure_code"),
                    DB::raw("{$procDisplayExpr} as procedure_display")
                )
                ->join('medical_patient as p', 'p.id', '=', 'reg.pasien_id')
                ->leftJoin('medical_master_poli as poli', 'poli.id', '=', 'reg.poli_id')
                ->leftJoin('medical_master_doctor as doc', 'doc.id', '=', 'reg.doctor_poli_id')
                ->leftJoin('medical_poli_soap as soap', 'soap.registrasi_id', '=', 'reg.id');

            // Join ss_clinical_resource DULU sebelum icd agar alias scr & scr_proc sudah tersedia
            if ($canJoinScr) {
                $query->leftJoin('ss_clinical_resource as scr', function ($join) {
                    $join->on('scr.no_registrasi', '=', 'reg.no_registrasi')
                        ->where('scr.resource_type', '=', 'Condition');
                })->leftJoin('ss_clinical_resource as scr_proc', function ($join) {
                    $join->on('scr_proc.no_registrasi', '=', 'reg.no_registrasi')
                        ->where('scr_proc.resource_type', '=', 'Procedure');
                });
            }

            if (Schema::hasTable('medical_master_icd10')) {
                $query->leftJoin('medical_master_icd10 as icd', function ($join) use ($icdCodeExpr) {
                    $join->on('icd.icd10_code', '=', DB::raw($icdCodeExpr));
                });
            }

            $query->where('reg.jenis_layanan', 'RAWAT_JALAN')
                ->where('reg.status_kunjungan', 'PROSES');

            // Filter Tanggal (Default Hari Ini)
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween(DB::raw('DATE(reg.tanggal_registrasi)'), [$request->start_date, $request->end_date]);
            } else {
                $query->whereDate('reg.tanggal_registrasi', date('Y-m-d'));
            }

            if ($request->filled('poli_id')) {
                $query->where('reg.poli_id', $request->poli_id);
            }

            $data = $query->orderBy('reg.tanggal_registrasi', 'asc')->get();

            $polis = DB::table('medical_master_poli')
                ->orderBy('nama_poli', 'asc')
                ->get();

            return view('application.poliklinik.verifikasi-dokter-poliklinik', [
                'akses'   => $akses,
                'code'    => $id,
                'data'    => $data,
                'polis'   => $polis,
                'request' => $request
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function search_icd10(Request $request)
    {
        $q = trim((string) $request->input('q', ''));
        $qNoDot = str_replace('.', '', $q);

        if (!Schema::hasTable('medical_master_icd10')) {
            return response()->json(['results' => []]);
        }

        $query = DB::table('medical_master_icd10')
            ->where('is_active', 1)
            ->where('is_billable', 1);

        if ($q !== '') {
            $query->where(function ($sub) use ($q, $qNoDot) {
                $sub->where('icd10_code', 'like', $q . '%')
                    ->orWhere('icd10_code_nodot', 'like', $qNoDot . '%')
                    ->orWhere('icd10_display', 'like', '%' . $q . '%')
                    ->orWhere('icd10_display_id', 'like', '%' . $q . '%');
            });
        }

        $rows = $query
            ->orderByRaw('CASE WHEN icd10_code LIKE ? THEN 0 ELSE 1 END', [$q . '%'])
            ->orderBy('icd10_code')
            ->limit(30)
            ->get([
                'id_icd10',
                'icd10_code',
                'icd10_display',
                'icd10_display_id',
                'chapter_name',
            ]);

        $results = $rows->map(function ($row) {
            $label = $row->icd10_code . ' - ' . $row->icd10_display;
            if (!empty($row->icd10_display_id) && strcasecmp($row->icd10_display, $row->icd10_display_id) !== 0) {
                $label .= ' (' . $row->icd10_display_id . ')';
            }

            return [
                'id'               => $row->icd10_code,
                'text'             => $label,
                'icd10_code'       => $row->icd10_code,
                'icd10_display'    => $row->icd10_display,
                'icd10_display_id' => $row->icd10_display_id,
            ];
        });

        return response()->json(['results' => $results]);
    }
    public function verifikasi_poliklinik_dokter_detail(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        // 1. Query Utama Pasien & Registrasi
        $data = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'p.id', '=', 'reg.pasien_id')
            ->leftJoin('medical_master_poli as poli', 'poli.id', '=', 'reg.poli_id')
            ->leftJoin('medical_master_doctor as doc', 'doc.id', '=', 'reg.doctor_poli_id')
            ->leftJoin('medical_poli_template_setting as tpl', 'tpl.poli_id', '=', 'poli.id')
            ->leftJoin('medical_sub_penjamin as sp', 'sp.id', '=', 'reg.sub_penjamin_id')
            ->leftJoin('medical_penjamin as pj', 'pj.id', '=', 'sp.penjamin_id')
            ->where('reg.no_registrasi', $request->code)
            ->select(
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                'reg.sub_penjamin_id',
                'pj.nama_penjamin',
                'sp.nama_sub_penjamin',
                'p.pid as master_patient_code',
                'p.nama as master_patient_name',
                'p.tgl_lahir as master_patient_tgl_lahir',
                'p.jk as master_patient_jk',
                'p.foto as master_patient_profile',
                'poli.nama_poli as m_poli_name',
                'doc.nama_lengkap as master_doctor_name',
                'tpl.jenis_template',
                'tpl.menu_aktif',
                'tpl.keterangan as instruksi_poli'
            )
            ->first();

        if (!$data) {
            return '<div class="card-retro bg-danger p-4 text-center"><h4 class="text-white fw-bolder">Data Registrasi Tidak Ditemukan!</h4></div>';
        }

        $template_type = $data->jenis_template ?? 'UMUM';

        $menu_aktif = [];
        if (!empty($data->menu_aktif)) {
            $menu_aktif = json_decode($data->menu_aktif, true) ?? [];
        } else {
            $menu_aktif = ['anamnesa', 'vital_sign', 'odontogram', 'tindakan', 'resep', 'diagnosa'];
        }

        // 2. Ambil Riwayat SOAP / Diagnosa
        $existing_soap = DB::table('medical_poli_soap')
            ->where('registrasi_id', $data->registrasi_id)
            ->first();

        // 2b. Ambil Master ICD-10 terpilih jika sudah ada di SOAP atau ss_clinical_resource
        $selected_icd10 = null;
        $savedIcdCode = $existing_soap->icd10_code ?? $existing_soap->kode_icd10 ?? null;
        if (empty($savedIcdCode) && Schema::hasTable('ss_clinical_resource')) {
            $savedIcdCode = DB::table('ss_clinical_resource')
                ->where('no_registrasi', $data->no_registrasi)
                ->where('resource_type', 'Condition')
                ->value('code_value');
        }
        if (!empty($savedIcdCode) && Schema::hasTable('medical_master_icd10')) {
            $selected_icd10 = DB::table('medical_master_icd10')
                ->where('icd10_code', $savedIcdCode)
                ->first();
        }

        // 2c. Ambil Tindakan Medis SATUSEHAT (FHIR Procedure) tersimpan bila sudah ada
        $existing_procedure = null;
        if (Schema::hasTable('ss_clinical_resource')) {
            $existing_procedure = DB::table('ss_clinical_resource')
                ->where('no_registrasi', $data->no_registrasi)
                ->where('resource_type', 'Procedure')
                ->orderByDesc('id_ss_resource')
                ->first();
        }

        // 2d. Ambil Resource Medication & MedicationRequest tersimpan bila sudah ada
        $existing_ss_medications = collect();
        $existing_ss_medication_requests = collect();
        if (Schema::hasTable('ss_clinical_resource')) {
            $existing_ss_medications = DB::table('ss_clinical_resource')
                ->where('no_registrasi', $data->no_registrasi)
                ->where('resource_type', 'Medication')
                ->orderBy('id_ss_resource')
                ->get();

            $existing_ss_medication_requests = DB::table('ss_clinical_resource')
                ->where('no_registrasi', $data->no_registrasi)
                ->where('resource_type', 'MedicationRequest')
                ->orderBy('id_ss_resource')
                ->get();
        }

        $icd9_catalog = [
            ['code' => '89.03', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Interview and evaluation, described as brief', 'label' => 'Konsultasi / Evaluasi Medis Singkat'],
            ['code' => '89.7',  'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'General physical examination', 'label' => 'Pemeriksaan Fisik Umum'],
            ['code' => '99.29', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Injection or infusion of other therapeutic or prophylactic substance', 'label' => 'Injeksi / Infus Obat Terapeutik'],
            ['code' => '93.57', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Application of other wound dressing', 'label' => 'Perawatan / Balut Luka'],
            ['code' => '93.94', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Respiratory medication administered by nebulizer', 'label' => 'Terapi Nebulizer'],
            ['code' => '87.44', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Routine chest x-ray, so described', 'label' => 'Foto Toraks Rutin (X-Ray)'],
        ];

        // 3. Ambil Riwayat Anamnesa
        $existing_anamnesa = DB::table('medical_poli_anamnesa')
            ->where('registrasi_id', $data->registrasi_id)
            ->first();

        // 4. Ambil Riwayat Vital Sign
        $existing_vs = DB::table('medical_poli_vital_sign')
            ->where('registrasi_id', $data->registrasi_id)
            ->first();

        // 5. Ambil Daftar Tindakan Tersimpan
        $existing_tindakan = DB::table('medical_poli_tindakan as pt')
            ->join('medical_master_pemeriksaan as mp', 'mp.id', '=', 'pt.master_pemeriksaan_id')
            ->join('medical_tipe_layanan as tl', 'tl.id', '=', 'mp.tipe_layanan_id')
            ->where('pt.registrasi_id', $data->registrasi_id)
            ->select('pt.id', 'mp.id as master_pemeriksaan_id', 'mp.nama_layanan', 'tl.nama_tipe as kategori_tindakan', 'pt.tarif')
            ->get();

        // 6. Ambil Daftar Resep Obat Tersimpan
        $obatSelectCols = ['obat.farm_data_obat_code', 'obat.farm_data_obat_name', 'obat.farm_data_obat_satuan', 'pr.id', 'pr.qty', 'pr.signa', 'pr.harga'];
        if (Schema::hasColumn('farm_data_obat', 'kfa_code')) {
            $obatSelectCols[] = 'obat.kfa_code';
        } elseif (Schema::hasColumn('farm_data_obat', 'kode_kfa')) {
            $obatSelectCols[] = 'obat.kode_kfa';
        }

        $existing_resep = DB::table('medical_poli_resep as pr')
            ->join('farm_data_obat as obat', 'obat.farm_data_obat_code', '=', 'pr.farm_data_obat_code')
            ->where('pr.registrasi_id', $data->registrasi_id)
            ->select($obatSelectCols)
            ->get();

        // 7. Master Tindakan & Obat
        $daftar_tindakan = DB::table('medical_master_pemeriksaan as mp')
            ->join('medical_tipe_layanan as tl', 'tl.id', '=', 'mp.tipe_layanan_id')
            ->leftJoin('medical_penjamin_pemeriksaan as mpp', function ($join) use ($data) {
                $join->on('mpp.master_pemeriksaan_id', '=', 'mp.id')
                    ->where('mpp.sub_penjamin_id', '=', $data->sub_penjamin_id);
            })
            ->where('mp.is_active', true)
            ->select('mp.id', 'mp.nama_layanan', 'tl.nama_tipe as kategori_tindakan', DB::raw('(mp.harga - COALESCE(mpp.diskon, 0)) as harga_akhir'))
            ->get();

        $daftar_obat = DB::table('farm_data_obat as obat')
            ->join('farm_penjamin_obat as fpo', 'fpo.farm_data_obat_code', '=', 'obat.farm_data_obat_code')
            ->where('fpo.sub_penjamin_id', $data->sub_penjamin_id)
            ->where('fpo.status', 1)
            ->select('obat.farm_data_obat_code', 'obat.farm_data_obat_name', 'obat.farm_data_obat_satuan', 'obat.farm_data_obat_stok', 'fpo.harga_jual')
            ->get();

        return view('application.poliklinik.verifikasi-poli.form-verifikasi-preview', [
            'data'                              => $data,
            'code'                              => $request->code,
            'template_type'                     => $template_type,
            'menu_aktif'                        => $menu_aktif,
            'daftar_tindakan'                   => $daftar_tindakan,
            'daftar_obat'                       => $daftar_obat,
            'existing_soap'                     => $existing_soap,
            'selected_icd10'                    => $selected_icd10,
            'existing_procedure'                => $existing_procedure,
            'existing_ss_medications'           => $existing_ss_medications,
            'existing_ss_medication_requests'   => $existing_ss_medication_requests,
            'icd9_catalog'                      => $icd9_catalog,
            'existing_anamnesa'                 => $existing_anamnesa,
            'existing_vs'                       => $existing_vs,
            'existing_tindakan'                 => $existing_tindakan,
            'existing_resep'                    => $existing_resep
        ]);
    }
    public function verifikasi_poliklinik_dokter_save_verify(Request $request)
    {
        $regCode = trim((string) ($request->input('code') ?: $request->input('no_registrasi')));
        if ($regCode === '') {
            return response()->json([
                'success' => false,
                'message' => 'Kode registrasi wajib diisi.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            // 1. Ambil Data Registrasi
            $registrasi = DB::table('medical_registrasi')
                ->where('no_registrasi', $regCode)
                ->first();

            if (!$registrasi) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Data registrasi tidak ditemukan.'
                ]);
            }

            // 1b. Proses item tindakan & resep yang dihapus dokter di form verifikasi
            $rawDeletedTindakan = (array) $request->input('deleted_order_pemeriksaan_id', []);
            $deletedTindakanIds = [];
            foreach ($rawDeletedTindakan as $val) {
                if ($val !== null && trim((string) $val) !== '') {
                    $deletedTindakanIds[] = $val;
                }
            }
            if (!empty($deletedTindakanIds) && Schema::hasTable('medical_poli_tindakan')) {
                DB::table('medical_poli_tindakan')
                    ->where('registrasi_id', $registrasi->id)
                    ->whereIn('id', $deletedTindakanIds)
                    ->delete();
            }

            $rawDeletedResep = (array) $request->input('deleted_resep_obat_code', []);
            $deletedResepCodes = [];
            foreach ($rawDeletedResep as $val) {
                if ($val !== null && trim((string) $val) !== '') {
                    $deletedResepCodes[] = trim((string) $val);
                }
            }
            if (!empty($deletedResepCodes) && Schema::hasTable('medical_poli_resep')) {
                DB::table('medical_poli_resep')
                    ->where('registrasi_id', $registrasi->id)
                    ->whereIn('farm_data_obat_code', $deletedResepCodes)
                    ->delete();
            }

            // Ambil data resmi ICD-10 dari medical_master_icd10
            $icd10CodeInput = strtoupper(trim((string) $request->input('icd10_code', '')));
            $masterIcd = ($icd10CodeInput !== '' && Schema::hasTable('medical_master_icd10'))
                ? DB::table('medical_master_icd10')->where('icd10_code', $icd10CodeInput)->first()
                : null;

            $icd10Code = $masterIcd ? $masterIcd->icd10_code : $icd10CodeInput;
            $icd10Display = $masterIcd
                ? $masterIcd->icd10_display
                : trim((string) $request->input('icd10_display', ''));

            // 2. Update status verifikasi, diagnosa & data spesifik poli pada medical_poli_soap
            if (Schema::hasTable('medical_poli_soap')) {
                $soapUpdate = [
                    'status_verifikasi' => 'Verified',
                    'updated_at'        => now(),
                ];

                if ($request->filled('diagnosa_akhir')) {
                    $soapUpdate['asesmen'] = trim((string) $request->input('diagnosa_akhir'));
                } elseif ($masterIcd) {
                    $soapUpdate['asesmen'] = $masterIcd->icd10_code . ' - ' . ($masterIcd->icd10_display_id ?: $masterIcd->icd10_display);
                }

                if ($icd10Code !== '') {
                    if (Schema::hasColumn('medical_poli_soap', 'icd10_code')) {
                        $soapUpdate['icd10_code'] = $icd10Code;
                    } elseif (Schema::hasColumn('medical_poli_soap', 'kode_icd10')) {
                        $soapUpdate['kode_icd10'] = $icd10Code;
                    }
                    if ($icd10Display !== '' && Schema::hasColumn('medical_poli_soap', 'icd10_display')) {
                        $soapUpdate['icd10_display'] = $icd10Display;
                    }
                }

                if (Schema::hasColumn('medical_poli_soap', 'data_spesifik_poli') && ($request->has('gigi') || $request->has('gigi_kalkulus') || $request->has('keluhan_gigi'))) {
                    $existingSoapSpec = DB::table('medical_poli_soap')
                        ->where('registrasi_id', $registrasi->id)
                        ->value('data_spesifik_poli');
                    $decodedSpec = is_string($existingSoapSpec) ? json_decode($existingSoapSpec, true) : [];
                    $specArr = is_array($decodedSpec) ? $decodedSpec : [];

                    if ($request->has('gigi_kalkulus')) {
                        $specArr['kalkulus'] = $request->input('gigi_kalkulus');
                    }
                    if ($request->has('keluhan_gigi')) {
                        $specArr['keluhan_gigi'] = $request->input('keluhan_gigi');
                    }
                    if (is_array($request->input('gigi'))) {
                        $specArr['gigi_status'] = $request->input('gigi');
                    }
                    if (is_array($request->input('catatan_gigi'))) {
                        $specArr['gigi_catatan'] = $request->input('catatan_gigi');
                    }

                    $soapUpdate['data_spesifik_poli'] = json_encode($specArr, JSON_UNESCAPED_UNICODE);
                }

                $soapExists = DB::table('medical_poli_soap')->where('registrasi_id', $registrasi->id)->exists();
                if ($soapExists) {
                    DB::table('medical_poli_soap')
                        ->where('registrasi_id', $registrasi->id)
                        ->update($soapUpdate);
                }
            }

            // 2a. Update Anamnesa jika field dikirim dari form verifikasi
            if (Schema::hasTable('medical_poli_anamnesa') && DB::table('medical_poli_anamnesa')->where('registrasi_id', $registrasi->id)->exists()) {
                $anamnesaCols = [
                    'keluhan_utama',
                    'riwayat_penyakit_sekarang',
                    'riwayat_penyakit_dahulu',
                    'riwayat_penyakit_keluarga',
                    'riwayat_alergi',
                    'riwayat_penggunaan_obat',
                ];
                $anamnesaUpdate = ['updated_at' => now()];
                foreach ($anamnesaCols as $col) {
                    if ($request->has($col) && Schema::hasColumn('medical_poli_anamnesa', $col)) {
                        $anamnesaUpdate[$col] = $request->input($col);
                    }
                }
                if (count($anamnesaUpdate) > 1) {
                    DB::table('medical_poli_anamnesa')
                        ->where('registrasi_id', $registrasi->id)
                        ->update($anamnesaUpdate);
                }
            }

            // 2b. Update Vital Sign jika field dikirim dari form verifikasi
            if (Schema::hasTable('medical_poli_vital_sign') && DB::table('medical_poli_vital_sign')->where('registrasi_id', $registrasi->id)->exists()) {
                $vsCols = [
                    'kesadaran',
                    'tekanan_darah',
                    'nadi',
                    'suhu',
                    'pernapasan',
                    'saturasi_o2',
                    'berat_badan',
                    'tinggi_badan',
                    'pemeriksaan_fisik_lain',
                ];
                $vsUpdate = ['updated_at' => now()];
                foreach ($vsCols as $col) {
                    if ($request->has($col) && Schema::hasColumn('medical_poli_vital_sign', $col)) {
                        $vsUpdate[$col] = $request->input($col);
                    }
                }
                if (count($vsUpdate) > 1) {
                    DB::table('medical_poli_vital_sign')
                        ->where('registrasi_id', $registrasi->id)
                        ->update($vsUpdate);
                }
            }

            // 2c. Sinkronisasi Diagnosa Utama, EpisodeOfCare, Tanda Vital, Tindakan Medis, Obat, & Daftar Input SATUSEHAT ke ss_clinical_resource
            $soapRow = Schema::hasTable('medical_poli_soap')
                ? DB::table('medical_poli_soap')->where('registrasi_id', $registrasi->id)->first()
                : null;

            $vsRow = Schema::hasTable('medical_poli_vital_sign')
                ? DB::table('medical_poli_vital_sign')->where('registrasi_id', $registrasi->id)->first()
                : null;

            if ($icd10Code === '') {
                $icd10Code = strtoupper(trim((string) ($soapRow->icd10_code ?? $soapRow->kode_icd10 ?? '')));
                if ($icd10Code !== '' && Schema::hasTable('medical_master_icd10')) {
                    $masterIcd = DB::table('medical_master_icd10')->where('icd10_code', $icd10Code)->first();
                    if ($masterIcd) {
                        $icd10Display = $masterIcd->icd10_display;
                    }
                }
            }

            if ($icd10Display === '') {
                $icd10Display = trim((string) ($soapRow->asesmen ?? $icd10Code));
            }

            $savedSsListCount = 0;

            if (Schema::hasTable('ss_clinical_resource')) {
                $encRow = Schema::hasTable('ss_encounter')
                    ? DB::table('ss_encounter')->where('no_registrasi', $registrasi->no_registrasi)->first()
                    : null;

                $faskesCode = strtoupper(trim((string) (
                    ($encRow->ss_faskes_code ?? null)
                    ?: ($registrasi->ss_faskes_code ?? null)
                    ?: (Schema::hasTable('ss_config')
                        ? DB::table('ss_config')->orderByDesc('ss_status')->orderBy('id_ss_config')->value('ss_faskes_code')
                        : null)
                    ?: 'DEFAULT'
                )));

                $effectiveTime = now()->toIso8601String();

                // --- A. FHIR Condition (ICD-10) ---
                if ($icd10Code !== '') {
                    $internalRef = 'COND-POLI-' . $registrasi->no_registrasi . '-' . $icd10Code;

                    $fhirConditionPayload = [
                        'resourceType' => 'Condition',
                        'clinicalStatus' => [
                            'coding' => [
                                [
                                    'system'  => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                                    'code'    => 'active',
                                    'display' => 'Active',
                                ],
                            ],
                        ],
                        'category' => [
                            [
                                'coding' => [
                                    [
                                        'system'  => 'http://terminology.hl7.org/CodeSystem/condition-category',
                                        'code'    => 'encounter-diagnosis',
                                        'display' => 'Encounter Diagnosis',
                                    ],
                                ],
                            ],
                        ],
                        'code' => [
                            'coding' => [
                                [
                                    'system'  => 'http://hl7.org/fhir/sid/icd-10',
                                    'code'    => $icd10Code,
                                    'display' => $icd10Display,
                                ],
                            ],
                            'text' => trim((string) ($soapRow->asesmen ?? $icd10Display)),
                        ],
                        'recordedDate' => $effectiveTime,
                    ];

                    if (!empty($encRow->ihs_encounter_id)) {
                        $fhirConditionPayload['encounter'] = ['reference' => 'Encounter/' . $encRow->ihs_encounter_id];
                    }
                    if (!empty($encRow->ihs_patient_id)) {
                        $fhirConditionPayload['subject'] = ['reference' => 'Patient/' . $encRow->ihs_patient_id];
                    }

                    $existingCond = DB::table('ss_clinical_resource')
                        ->where('no_registrasi', $registrasi->no_registrasi)
                        ->where('resource_type', 'Condition')
                        ->orderBy('id_ss_resource')
                        ->first();

                    if ($existingCond) {
                        $nextStatus = ($existingCond->sync_status === 'success' && $existingCond->code_value === $icd10Code)
                            ? 'success'
                            : 'pending';

                        DB::table('ss_clinical_resource')
                            ->where('id_ss_resource', $existingCond->id_ss_resource)
                            ->update([
                                'ss_faskes_code'   => $faskesCode,
                                'ihs_encounter_id' => $encRow->ihs_encounter_id ?? $existingCond->ihs_encounter_id,
                                'code_system'      => 'http://hl7.org/fhir/sid/icd-10',
                                'code_value'       => $icd10Code,
                                'code_display'     => $icd10Display,
                                'payload_json'     => json_encode($fhirConditionPayload, JSON_UNESCAPED_SLASHES),
                                'sync_status'      => $nextStatus,
                                'updated_at'       => now(),
                            ]);
                    } else {
                        DB::table('ss_clinical_resource')->insert([
                            'ss_faskes_code'   => $faskesCode,
                            'no_registrasi'    => $registrasi->no_registrasi,
                            'ihs_encounter_id' => $encRow->ihs_encounter_id ?? null,
                            'resource_type'    => 'Condition',
                            'internal_ref_id'  => $internalRef,
                            'code_system'      => 'http://hl7.org/fhir/sid/icd-10',
                            'code_value'       => $icd10Code,
                            'code_display'     => $icd10Display,
                            'payload_json'     => json_encode($fhirConditionPayload, JSON_UNESCAPED_SLASHES),
                            'sync_status'      => 'pending',
                            'retry_count'      => 0,
                            'created_at'       => now(),
                            'updated_at'       => now(),
                        ]);
                    }
                }

                // --- A2. FHIR EpisodeOfCare (Selesai Verifikasi Dokter Poliklinik) ---
                $eocRefId = 'EOC-POLI-' . $registrasi->no_registrasi;
                $eocStatus = 'finished';
                $eocTypeCode = 'pac';
                $eocTypeDisplay = 'Postacute Care';

                $orgId = '';
                $faskesName = 'Faskes';
                if (Schema::hasTable('ss_config')) {
                    $cfgRow = DB::table('ss_config')
                        ->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$faskesCode])
                        ->where('ss_status', 1)
                        ->first();
                    if (!$cfgRow) {
                        $cfgRow = DB::table('ss_config')
                            ->orderByDesc('ss_status')
                            ->orderBy('id_ss_config')
                            ->first();
                    }
                    if ($cfgRow) {
                        $orgId = trim((string) ($cfgRow->ss_organization_id ?? ''));
                        $faskesName = trim((string) ($cfgRow->ss_faskes_name ?? 'Faskes'));
                    }
                }

                $startTimeIso = !empty($registrasi->tanggal_registrasi)
                    ? date('c', strtotime((string) $registrasi->tanggal_registrasi))
                    : (!empty($registrasi->tgl_registrasi)
                        ? date('c', strtotime((string) $registrasi->tgl_registrasi))
                        : $effectiveTime);

                $fhirEocPayload = [
                    'resourceType' => 'EpisodeOfCare',
                    'identifier'   => [
                        [
                            'system' => 'http://sys-ids.kemkes.go.id/episode-of-care/' . $orgId,
                            'use'    => 'official',
                            'value'  => $eocRefId,
                        ],
                    ],
                    'status' => $eocStatus,
                    'type'   => [
                        [
                            'coding' => [
                                [
                                    'system'  => 'http://terminology.hl7.org/CodeSystem/episodeofcare-type',
                                    'code'    => $eocTypeCode,
                                    'display' => $eocTypeDisplay,
                                ],
                            ],
                        ],
                    ],
                    'patient' => [
                        'reference' => !empty($encRow->ihs_patient_id)
                            ? 'Patient/' . $encRow->ihs_patient_id
                            : 'Patient/' . ($registrasi->no_rm ?? $registrasi->pasien_id ?? ''),
                    ],
                    'period' => [
                        'start' => $startTimeIso,
                        'end'   => $effectiveTime,
                    ],
                ];

                if ($orgId !== '') {
                    $fhirEocPayload['managingOrganization'] = [
                        'reference' => 'Organization/' . $orgId,
                        'display'   => $faskesName,
                    ];
                }

                $practitionerId = trim((string) ($encRow->ihs_practitioner_id ?? ''));
                if ($practitionerId !== '') {
                    $practRow = Schema::hasTable('ss_practitioner')
                        ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
                        : null;

                    $fhirEocPayload['careManager'] = [
                        'reference' => 'Practitioner/' . $practitionerId,
                        'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
                    ];
                }

                $condForEoc = DB::table('ss_clinical_resource')
                    ->where('no_registrasi', $registrasi->no_registrasi)
                    ->where('resource_type', 'Condition')
                    ->orderByDesc('id_ss_resource')
                    ->first();

                if ($condForEoc && !empty($condForEoc->ihs_resource_id)) {
                    $fhirEocPayload['diagnosis'] = [
                        [
                            'condition' => [
                                'reference' => 'Condition/' . $condForEoc->ihs_resource_id,
                                'display'   => $condForEoc->code_display ?: $icd10Display,
                            ],
                            'rank' => 1,
                        ],
                    ];
                }

                $existingEoc = DB::table('ss_clinical_resource')
                    ->where('no_registrasi', $registrasi->no_registrasi)
                    ->where('resource_type', 'EpisodeOfCare')
                    ->orderBy('id_ss_resource')
                    ->first();

                $encodedEoc = json_encode($fhirEocPayload, JSON_UNESCAPED_SLASHES);

                if ($existingEoc) {
                    $prevEoc = json_decode((string) $existingEoc->payload_json, true);
                    $prevStatus = data_get($prevEoc, 'status');
                    $prevEnd = data_get($prevEoc, 'period.end');
                    $nextEocStatus = ($existingEoc->sync_status === 'success' && $prevStatus === $eocStatus && $prevEnd === $effectiveTime)
                        ? 'success'
                        : 'pending';

                    $eocUpdate = [
                        'ss_faskes_code'   => $faskesCode,
                        'ihs_encounter_id' => $encRow->ihs_encounter_id ?? $existingEoc->ihs_encounter_id,
                        'code_system'      => 'http://terminology.hl7.org/CodeSystem/episodeofcare-type',
                        'code_value'       => $eocTypeCode,
                        'code_display'     => $eocTypeDisplay,
                        'sync_status'      => $nextEocStatus,
                        'updated_at'       => now(),
                    ];
                    if (Schema::hasColumn('ss_clinical_resource', 'payload_json')) {
                        $eocUpdate['payload_json'] = $encodedEoc;
                    }
                    if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
                        $eocUpdate['fhir_payload'] = $encodedEoc;
                    }

                    DB::table('ss_clinical_resource')
                        ->where('id_ss_resource', $existingEoc->id_ss_resource)
                        ->update($eocUpdate);
                } else {
                    $eocInsert = [
                        'ss_faskes_code'   => $faskesCode,
                        'no_registrasi'    => $registrasi->no_registrasi,
                        'ihs_encounter_id' => $encRow->ihs_encounter_id ?? null,
                        'resource_type'    => 'EpisodeOfCare',
                        'internal_ref_id'  => $eocRefId,
                        'code_system'      => 'http://terminology.hl7.org/CodeSystem/episodeofcare-type',
                        'code_value'       => $eocTypeCode,
                        'code_display'     => $eocTypeDisplay,
                        'sync_status'      => 'pending',
                        'retry_count'      => 0,
                        'created_at'       => now(),
                        'updated_at'       => now(),
                    ];
                    if (Schema::hasColumn('ss_clinical_resource', 'no_rm')) {
                        $eocInsert['no_rm'] = $encRow->no_rm ?? ($registrasi->no_rm ?? null);
                    }
                    if (Schema::hasColumn('ss_clinical_resource', 'payload_json')) {
                        $eocInsert['payload_json'] = $encodedEoc;
                    }
                    if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
                        $eocInsert['fhir_payload'] = $encodedEoc;
                    }

                    DB::table('ss_clinical_resource')->insert($eocInsert);
                }

                // --- B. FHIR Observation (vital_map -> SATUSEHAT) ---
                $vitalMap = [];
                if ($request->filled('vital_map_json')) {
                    $decodedJson = json_decode((string) $request->input('vital_map_json'), true);
                    if (is_array($decodedJson)) {
                        $vitalMap = $decodedJson;
                    }
                } elseif (is_array($request->input('vital_map'))) {
                    $vitalMap = $request->input('vital_map');
                }

                $tdInput = trim((string) ($request->input('tekanan_darah') ?: ($vsRow->tekanan_darah ?? '')));
                $tdParts = $tdInput !== '' ? preg_split('/\s*\/\s*/', $tdInput) : [];
                $sistolikDefault = $tdParts[0] ?? ($vitalMap['sistolik']['value'] ?? ($vsRow->sistolik ?? null));
                $diastolikDefault = $tdParts[1] ?? ($vitalMap['diastolik']['value'] ?? ($vsRow->diastolik ?? null));

                $fallbackSpecs = [
                    'sistolik' => [
                        'loinc'   => '8480-6',
                        'display' => 'Systolic blood pressure',
                        'unit'    => 'mm[Hg]',
                        'value'   => $sistolikDefault,
                    ],
                    'diastolik' => [
                        'loinc'   => '8462-4',
                        'display' => 'Diastolic blood pressure',
                        'unit'    => 'mm[Hg]',
                        'value'   => $diastolikDefault,
                    ],
                    'nadi' => [
                        'loinc'   => '8867-4',
                        'display' => 'Heart rate',
                        'unit'    => '{beats}/min',
                        'value'   => $request->input('nadi', $vitalMap['nadi']['value'] ?? ($vsRow->nadi ?? null)),
                    ],
                    'suhu' => [
                        'loinc'   => '8310-5',
                        'display' => 'Body temperature',
                        'unit'    => 'Cel',
                        'value'   => $request->input('suhu', $vitalMap['suhu']['value'] ?? ($vsRow->suhu ?? null)),
                    ],
                    'pernapasan' => [
                        'loinc'   => '9279-1',
                        'display' => 'Respiratory rate',
                        'unit'    => '{breaths}/min',
                        'value'   => $request->input('pernapasan', $vitalMap['pernapasan']['value'] ?? ($vsRow->pernapasan ?? null)),
                    ],
                    'saturasi_o2' => [
                        'loinc'   => '59408-5',
                        'display' => 'Oxygen saturation in Arterial blood by Pulse oximetry',
                        'unit'    => '%',
                        'value'   => $request->input('saturasi_o2', $vitalMap['saturasi_o2']['value'] ?? ($vsRow->saturasi_o2 ?? null)),
                    ],
                    'berat_badan' => [
                        'loinc'   => '29463-7',
                        'display' => 'Body weight',
                        'unit'    => 'kg',
                        'value'   => $request->input('berat_badan', $vitalMap['berat_badan']['value'] ?? ($vsRow->berat_badan ?? null)),
                    ],
                    'tinggi_badan' => [
                        'loinc'   => '8302-2',
                        'display' => 'Body height',
                        'unit'    => 'cm',
                        'value'   => $request->input('tinggi_badan', $vitalMap['tinggi_badan']['value'] ?? ($vsRow->tinggi_badan ?? null)),
                    ],
                ];

                foreach ($fallbackSpecs as $vitalKey => $spec) {
                    $entry = is_array($vitalMap[$vitalKey] ?? null) ? $vitalMap[$vitalKey] : [];
                    $rawVal = $entry['value'] ?? $spec['value'];

                    if ($rawVal === null || trim((string) $rawVal) === '' || !is_numeric($rawVal)) {
                        continue;
                    }

                    $numVal = (float) $rawVal;
                    $loincCode = trim((string) ($entry['loinc'] ?? $spec['loinc']));
                    $loincDisplay = trim((string) ($entry['display'] ?? $spec['display']));
                    $unitCode = trim((string) ($entry['unit'] ?? $spec['unit']));
                    $internalRef = 'OBS-' . strtoupper($vitalKey) . '-' . $registrasi->no_registrasi;

                    $fhirObsPayload = [
                        'resourceType' => 'Observation',
                        'status' => 'final',
                        'category' => [
                            [
                                'coding' => [
                                    [
                                        'system'  => 'http://terminology.hl7.org/CodeSystem/observation-category',
                                        'code'    => 'vital-signs',
                                        'display' => 'Vital Signs',
                                    ],
                                ],
                            ],
                        ],
                        'code' => [
                            'coding' => [
                                [
                                    'system'  => 'http://loinc.org',
                                    'code'    => $loincCode,
                                    'display' => $loincDisplay,
                                ],
                            ],
                            'text' => $loincDisplay,
                        ],
                        'effectiveDateTime' => $effectiveTime,
                        'issued'            => $effectiveTime,
                        'valueQuantity' => [
                            'value'  => $numVal,
                            'unit'   => $unitCode,
                            'system' => 'http://unitsofmeasure.org',
                            'code'   => $unitCode,
                        ],
                    ];

                    if (!empty($encRow->ihs_encounter_id)) {
                        $fhirObsPayload['encounter'] = ['reference' => 'Encounter/' . $encRow->ihs_encounter_id];
                    }
                    if (!empty($encRow->ihs_patient_id)) {
                        $fhirObsPayload['subject'] = ['reference' => 'Patient/' . $encRow->ihs_patient_id];
                    }

                    $existingObs = DB::table('ss_clinical_resource')
                        ->where('no_registrasi', $registrasi->no_registrasi)
                        ->where('resource_type', 'Observation')
                        ->where('code_value', $loincCode)
                        ->orderBy('id_ss_resource')
                        ->first();

                    $encodedObs = json_encode($fhirObsPayload, JSON_UNESCAPED_SLASHES);

                    if ($existingObs) {
                        $prevPayload = json_decode((string) $existingObs->payload_json, true);
                        $prevVal = $prevPayload['valueQuantity']['value'] ?? null;
                        $nextStatus = ($existingObs->sync_status === 'success' && (string) $prevVal === (string) $numVal)
                            ? 'success'
                            : 'pending';

                        DB::table('ss_clinical_resource')
                            ->where('id_ss_resource', $existingObs->id_ss_resource)
                            ->update([
                                'ss_faskes_code'   => $faskesCode,
                                'ihs_encounter_id' => $encRow->ihs_encounter_id ?? $existingObs->ihs_encounter_id,
                                'code_system'      => 'http://loinc.org',
                                'code_value'       => $loincCode,
                                'code_display'     => $loincDisplay,
                                'payload_json'     => $encodedObs,
                                'sync_status'      => $nextStatus,
                                'updated_at'       => now(),
                            ]);
                    } else {
                        DB::table('ss_clinical_resource')->insert([
                            'ss_faskes_code'   => $faskesCode,
                            'no_registrasi'    => $registrasi->no_registrasi,
                            'ihs_encounter_id' => $encRow->ihs_encounter_id ?? null,
                            'resource_type'    => 'Observation',
                            'internal_ref_id'  => $internalRef,
                            'code_system'      => 'http://loinc.org',
                            'code_value'       => $loincCode,
                            'code_display'     => $loincDisplay,
                            'payload_json'     => $encodedObs,
                            'sync_status'      => 'pending',
                            'retry_count'      => 0,
                            'created_at'       => now(),
                            'updated_at'       => now(),
                        ]);
                    }
                }

                // --- C. FHIR Procedure (Tindakan Medis -> ss_clinical_resource) ---
                $procCode    = trim((string) $request->input('procedure_code', ''));
                $procDisplay = trim((string) $request->input('procedure_display', ''));
                $procSystem  = trim((string) $request->input('procedure_system', 'http://hl7.org/fhir/sid/icd-9-cm')) ?: 'http://hl7.org/fhir/sid/icd-9-cm';
                $procBody    = trim((string) $request->input('procedure_body_site', ''));
                $procNote    = trim((string) $request->input('procedure_note', ''));

                if ($procCode !== '' && $procDisplay !== '') {
                    $internalProcRef = 'PROC-POLI-' . $registrasi->no_registrasi . '-' . $procCode;

                    $fhirProcPayload = [
                        'resourceType'      => 'Procedure',
                        'status'            => 'completed',
                        'code'              => [
                            'coding' => [
                                [
                                    'system'  => $procSystem,
                                    'code'    => $procCode,
                                    'display' => $procDisplay,
                                ],
                            ],
                            'text' => $procDisplay,
                        ],
                        'performedDateTime' => $effectiveTime,
                    ];

                    if (!empty($encRow->ihs_encounter_id)) {
                        $fhirProcPayload['encounter'] = ['reference' => 'Encounter/' . $encRow->ihs_encounter_id];
                    }
                    if (!empty($encRow->ihs_patient_id)) {
                        $fhirProcPayload['subject'] = ['reference' => 'Patient/' . $encRow->ihs_patient_id];
                    }
                    if ($procNote !== '') {
                        $fhirProcPayload['note'] = [['text' => $procNote]];
                    }

                    $existingProc = DB::table('ss_clinical_resource')
                        ->where('no_registrasi', $registrasi->no_registrasi)
                        ->where('resource_type', 'Procedure')
                        ->orderBy('id_ss_resource')
                        ->first();

                    $procData = [
                        'ss_faskes_code'   => $faskesCode,
                        'ihs_encounter_id' => $encRow->ihs_encounter_id ?? ($existingProc->ihs_encounter_id ?? null),
                        'code_system'      => $procSystem,
                        'code_value'       => $procCode,
                        'code_display'     => $procDisplay,
                        'sync_status'      => ($existingProc && $existingProc->sync_status === 'success' && $existingProc->code_value === $procCode)
                            ? 'success'
                            : 'pending',
                        'updated_at'       => now(),
                    ];

                    if (Schema::hasColumn('ss_clinical_resource', 'no_rm')) {
                        $procData['no_rm'] = $encRow->no_rm ?? ($registrasi->no_rm ?? null);
                    }
                    if (Schema::hasColumn('ss_clinical_resource', 'body_site_display') && $procBody !== '') {
                        $procData['body_site_display'] = $procBody;
                    }
                    if (Schema::hasColumn('ss_clinical_resource', 'note') && $procNote !== '') {
                        $procData['note'] = $procNote;
                    }
                    if (Schema::hasColumn('ss_clinical_resource', 'payload_json')) {
                        $procData['payload_json'] = json_encode($fhirProcPayload, JSON_UNESCAPED_SLASHES);
                    }
                    if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
                        $procData['fhir_payload'] = json_encode($fhirProcPayload, JSON_UNESCAPED_SLASHES);
                    }

                    if ($existingProc) {
                        DB::table('ss_clinical_resource')
                            ->where('id_ss_resource', $existingProc->id_ss_resource)
                            ->update($procData);
                    } else {
                        $procData['no_registrasi']   = $registrasi->no_registrasi;
                        $procData['resource_type']   = 'Procedure';
                        $procData['internal_ref_id'] = $internalProcRef;
                        $procData['retry_count']     = 0;
                        $procData['created_at']      = now();

                        DB::table('ss_clinical_resource')->insert($procData);
                    }
                }

                // --- D. Input List Data SATUSEHAT Tambahan (ss_list / ss_list_json) ---
                $rawSsList = $request->input('ss_list');
                if (is_string($rawSsList) && trim($rawSsList) !== '') {
                    $decodedList = json_decode($rawSsList, true);
                    $rawSsList = is_array($decodedList) ? $decodedList : [];
                } elseif ($request->filled('ss_list_json')) {
                    $decodedList = json_decode((string) $request->input('ss_list_json'), true);
                    $rawSsList = is_array($decodedList) ? $decodedList : [];
                }

                if (is_array($rawSsList)) {
                    foreach ($rawSsList as $idx => $item) {
                        if (!is_array($item)) {
                            continue;
                        }

                        $resType   = trim((string) ($item['resource_type'] ?? ''));
                        $codeVal   = trim((string) ($item['code_value'] ?? ''));
                        $codeDisp  = trim((string) ($item['code_display'] ?? ''));
                        $codeSys   = trim((string) ($item['code_system'] ?? ''));
                        $itemNote  = trim((string) ($item['note'] ?? ''));
                        $itemVal   = $item['value'] ?? null;
                        $itemUnit  = trim((string) ($item['unit'] ?? ''));

                        if ($resType === '' || $codeVal === '') {
                            continue;
                        }

                        if ($codeSys === '') {
                            $upperType = strtoupper($resType);
                            if ($upperType === 'CONDITION') {
                                $codeSys = 'http://hl7.org/fhir/sid/icd-10';
                            } elseif ($upperType === 'PROCEDURE') {
                                $codeSys = 'http://hl7.org/fhir/sid/icd-9-cm';
                            } elseif ($upperType === 'OBSERVATION') {
                                $codeSys = 'http://loinc.org';
                            } else {
                                $codeSys = 'http://terminology.hl7.org/CodeSystem/v3-ActCode';
                            }
                        }

                        if ($codeDisp === '') {
                            $codeDisp = $codeVal;
                        }

                        $internalItemRef = strtoupper(preg_replace('/[^A-Za-z0-9\-]/', '', $resType))
                            . '-LIST-' . $registrasi->no_registrasi . '-' . ($idx + 1) . '-' . strtoupper(preg_replace('/[^A-Za-z0-9\-]/', '', $codeVal));

                        $payloadItem = [
                            'resourceType' => $resType,
                            'code' => [
                                'coding' => [
                                    [
                                        'system'  => $codeSys,
                                        'code'    => $codeVal,
                                        'display' => $codeDisp,
                                    ],
                                ],
                                'text' => $codeDisp,
                            ],
                        ];

                        if (!empty($encRow->ihs_encounter_id)) {
                            $payloadItem['encounter'] = ['reference' => 'Encounter/' . $encRow->ihs_encounter_id];
                        }
                        if (!empty($encRow->ihs_patient_id)) {
                            $payloadItem['subject'] = ['reference' => 'Patient/' . $encRow->ihs_patient_id];
                        }
                        if ($itemVal !== null && $itemVal !== '' && is_numeric($itemVal)) {
                            $payloadItem['valueQuantity'] = [
                                'value'  => (float) $itemVal,
                                'unit'   => $itemUnit !== '' ? $itemUnit : '1',
                                'system' => 'http://unitsofmeasure.org',
                                'code'   => $itemUnit !== '' ? $itemUnit : '1',
                            ];
                        }
                        if ($itemNote !== '') {
                            $payloadItem['note'] = [['text' => $itemNote]];
                        }

                        $existingListItem = DB::table('ss_clinical_resource')
                            ->where('no_registrasi', $registrasi->no_registrasi)
                            ->where('internal_ref_id', $internalItemRef)
                            ->first();

                        $listRowData = [
                            'ss_faskes_code'   => $faskesCode,
                            'ihs_encounter_id' => $encRow->ihs_encounter_id ?? ($existingListItem->ihs_encounter_id ?? null),
                            'resource_type'    => $resType,
                            'code_system'      => $codeSys,
                            'code_value'       => $codeVal,
                            'code_display'     => $codeDisp,
                            'sync_status'      => ($existingListItem && $existingListItem->sync_status === 'success' && $existingListItem->code_value === $codeVal)
                                ? 'success'
                                : 'pending',
                            'updated_at'       => now(),
                        ];

                        if (Schema::hasColumn('ss_clinical_resource', 'note') && $itemNote !== '') {
                            $listRowData['note'] = $itemNote;
                        }
                        if (Schema::hasColumn('ss_clinical_resource', 'payload_json')) {
                            $listRowData['payload_json'] = json_encode($payloadItem, JSON_UNESCAPED_SLASHES);
                        }
                        if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
                            $listRowData['fhir_payload'] = json_encode($payloadItem, JSON_UNESCAPED_SLASHES);
                        }

                        if ($existingListItem) {
                            DB::table('ss_clinical_resource')
                                ->where('id_ss_resource', $existingListItem->id_ss_resource)
                                ->update($listRowData);
                        } else {
                            $listRowData['no_registrasi']   = $registrasi->no_registrasi;
                            $listRowData['internal_ref_id'] = $internalItemRef;
                            $listRowData['retry_count']     = 0;
                            $listRowData['created_at']      = now();

                            DB::table('ss_clinical_resource')->insert($listRowData);
                        }

                        $savedSsListCount++;
                    }
                }

                // --- E. FHIR Medication & MedicationRequest (List Resep Obat -> ss_clinical_resource) ---
                if (Schema::hasTable('medical_poli_resep') && Schema::hasTable('farm_data_obat')) {
                    $resepCols = [
                        'pr.id',
                        'pr.farm_data_obat_code',
                        'pr.qty',
                        'pr.signa',
                        'obat.farm_data_obat_name',
                        'obat.farm_data_obat_satuan',
                    ];

                    $hasKfaCol = null;
                    if (Schema::hasColumn('farm_data_obat', 'kfa_code')) {
                        $hasKfaCol = 'kfa_code';
                        $resepCols[] = 'obat.kfa_code';
                    } elseif (Schema::hasColumn('farm_data_obat', 'kode_kfa')) {
                        $hasKfaCol = 'kode_kfa';
                        $resepCols[] = 'obat.kode_kfa';
                    }

                    $resepItems = DB::table('medical_poli_resep as pr')
                        ->join('farm_data_obat as obat', 'obat.farm_data_obat_code', '=', 'pr.farm_data_obat_code')
                        ->where('pr.registrasi_id', $registrasi->id)
                        ->select($resepCols)
                        ->get();

                    $activeMedRefs = [];
                    $activeMedReqRefs = [];

                    foreach ($resepItems as $idxObat => $itemObat) {
                        $rawKfa = $hasKfaCol ? trim((string) ($itemObat->{$hasKfaCol} ?? '')) : '';
                        $obatCode = $rawKfa !== '' ? $rawKfa : trim((string) $itemObat->farm_data_obat_code);
                        $obatSystem = $rawKfa !== ''
                            ? 'http://sys-ids.kemkes.go.id/kfa'
                            : 'http://terminology.hl7.org/CodeSystem/v3-ActCode';
                        $obatName = trim((string) ($itemObat->farm_data_obat_name ?? $obatCode));
                        $satuanText = trim((string) ($itemObat->farm_data_obat_satuan ?? 'tablet'));
                        $qtyObat = (float) ($itemObat->qty ?? 1);
                        $signaText = trim((string) ($itemObat->signa ?? ''));

                        $medRefId = 'MED-POLI-' . $registrasi->no_registrasi . '-' . $itemObat->id;
                        $medReqRefId = 'MEDREQ-POLI-' . $registrasi->no_registrasi . '-' . $itemObat->id;
                        $activeMedRefs[] = $medRefId;
                        $activeMedReqRefs[] = $medReqRefId;

                        // 1) Payload FHIR Medication
                        $fhirMedPayload = [
                            'resourceType' => 'Medication',
                            'status'       => 'active',
                            'code'         => [
                                'coding' => [
                                    [
                                        'system'  => $obatSystem,
                                        'code'    => $obatCode,
                                        'display' => $obatName,
                                    ],
                                ],
                                'text' => $obatName,
                            ],
                        ];

                        $existingMed = DB::table('ss_clinical_resource')
                            ->where('no_registrasi', $registrasi->no_registrasi)
                            ->where('resource_type', 'Medication')
                            ->where('internal_ref_id', $medRefId)
                            ->first();

                        $medRowData = [
                            'ss_faskes_code'   => $faskesCode,
                            'ihs_encounter_id' => $encRow->ihs_encounter_id ?? ($existingMed->ihs_encounter_id ?? null),
                            'resource_type'    => 'Medication',
                            'code_system'      => $obatSystem,
                            'code_value'       => $obatCode,
                            'code_display'     => $obatName,
                            'sync_status'      => ($existingMed && $existingMed->sync_status === 'success' && $existingMed->code_value === $obatCode)
                                ? 'success'
                                : 'pending',
                            'updated_at'       => now(),
                        ];

                        if (Schema::hasColumn('ss_clinical_resource', 'no_rm')) {
                            $medRowData['no_rm'] = $encRow->no_rm ?? ($registrasi->no_rm ?? null);
                        }
                        if (Schema::hasColumn('ss_clinical_resource', 'payload_json')) {
                            $medRowData['payload_json'] = json_encode($fhirMedPayload, JSON_UNESCAPED_SLASHES);
                        }
                        if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
                            $medRowData['fhir_payload'] = json_encode($fhirMedPayload, JSON_UNESCAPED_SLASHES);
                        }

                        if ($existingMed) {
                            DB::table('ss_clinical_resource')
                                ->where('id_ss_resource', $existingMed->id_ss_resource)
                                ->update($medRowData);
                        } else {
                            $medRowData['no_registrasi']   = $registrasi->no_registrasi;
                            $medRowData['internal_ref_id'] = $medRefId;
                            $medRowData['retry_count']     = 0;
                            $medRowData['created_at']      = now();

                            DB::table('ss_clinical_resource')->insert($medRowData);
                        }

                        // 2) Payload FHIR MedicationRequest
                        $fhirMedReqPayload = [
                            'resourceType' => 'MedicationRequest',
                            'status'       => 'active',
                            'intent'       => 'order',
                            'medicationReference' => [
                                'reference' => 'Medication/' . $medRefId,
                                'display'   => $obatName,
                            ],
                            'authoredOn'   => $effectiveTime,
                            'dispenseRequest' => [
                                'quantity' => [
                                    'value' => $qtyObat,
                                    'unit'  => $satuanText,
                                ],
                            ],
                        ];

                        if (!empty($encRow->ihs_patient_id)) {
                            $fhirMedReqPayload['subject'] = ['reference' => 'Patient/' . $encRow->ihs_patient_id];
                        }
                        if (!empty($encRow->ihs_encounter_id)) {
                            $fhirMedReqPayload['encounter'] = ['reference' => 'Encounter/' . $encRow->ihs_encounter_id];
                        }
                        if ($signaText !== '') {
                            $fhirMedReqPayload['dosageInstruction'] = [
                                ['text' => $signaText],
                            ];
                        }

                        $existingMedReq = DB::table('ss_clinical_resource')
                            ->where('no_registrasi', $registrasi->no_registrasi)
                            ->where('resource_type', 'MedicationRequest')
                            ->where('internal_ref_id', $medReqRefId)
                            ->first();

                        $medReqRowData = [
                            'ss_faskes_code'   => $faskesCode,
                            'ihs_encounter_id' => $encRow->ihs_encounter_id ?? ($existingMedReq->ihs_encounter_id ?? null),
                            'resource_type'    => 'MedicationRequest',
                            'code_system'      => $obatSystem,
                            'code_value'       => $obatCode,
                            'code_display'     => $obatName,
                            'sync_status'      => ($existingMedReq && $existingMedReq->sync_status === 'success' && $existingMedReq->code_value === $obatCode)
                                ? 'success'
                                : 'pending',
                            'updated_at'       => now(),
                        ];

                        if (Schema::hasColumn('ss_clinical_resource', 'no_rm')) {
                            $medReqRowData['no_rm'] = $encRow->no_rm ?? ($registrasi->no_rm ?? null);
                        }
                        if (Schema::hasColumn('ss_clinical_resource', 'note') && $signaText !== '') {
                            $medReqRowData['note'] = $signaText;
                        }
                        if (Schema::hasColumn('ss_clinical_resource', 'payload_json')) {
                            $medReqRowData['payload_json'] = json_encode($fhirMedReqPayload, JSON_UNESCAPED_SLASHES);
                        }
                        if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
                            $medReqRowData['fhir_payload'] = json_encode($fhirMedReqPayload, JSON_UNESCAPED_SLASHES);
                        }

                        if ($existingMedReq) {
                            DB::table('ss_clinical_resource')
                                ->where('id_ss_resource', $existingMedReq->id_ss_resource)
                                ->update($medReqRowData);
                        } else {
                            $medReqRowData['no_registrasi']   = $registrasi->no_registrasi;
                            $medReqRowData['internal_ref_id'] = $medReqRefId;
                            $medReqRowData['retry_count']     = 0;
                            $medReqRowData['created_at']      = now();

                            DB::table('ss_clinical_resource')->insert($medReqRowData);
                        }
                    }

                    // Bersihkan Medication / MedicationRequest poli yang resepnya sudah dihapus
                    $delMedQuery = DB::table('ss_clinical_resource')
                        ->where('no_registrasi', $registrasi->no_registrasi)
                        ->where('resource_type', 'Medication')
                        ->where('internal_ref_id', 'like', 'MED-POLI-%');
                    if (!empty($activeMedRefs)) {
                        $delMedQuery->whereNotIn('internal_ref_id', $activeMedRefs);
                    }
                    $delMedQuery->delete();

                    $delMedReqQuery = DB::table('ss_clinical_resource')
                        ->where('no_registrasi', $registrasi->no_registrasi)
                        ->where('resource_type', 'MedicationRequest')
                        ->where('internal_ref_id', 'like', 'MEDREQ-POLI-%');
                    if (!empty($activeMedReqRefs)) {
                        $delMedReqQuery->whereNotIn('internal_ref_id', $activeMedReqRefs);
                    }
                    $delMedReqQuery->delete();
                }
            }

            // 3. Ambil ID Transaksi Utama (Kasir)
            $transaksi = DB::table('medical_transaksi')->where('registrasi_id', $registrasi->id)->first();

            if (!$transaksi) {
                $transaksiId = DB::table('medical_transaksi')->insertGetId([
                    'registrasi_id'     => $registrasi->id,
                    'total_tagihan'     => 0,
                    'total_bayar'       => 0,
                    'sisa_tagihan'      => 0,
                    'metode_bayar'      => 'CASH',
                    'status_pembayaran' => 'BELUM LUNAS',
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            } else {
                $transaksiId = $transaksi->id;
            }

            $akumulasiSelisihTagihan = 0.0;
            $tanggalFormat = date('dmy');

            // =================================================================================
            // TAHAP 1: CLEAN UP (Hapus tagihan di kasir jika dokter membatalkan/menghapus item)
            // =================================================================================

            $orphanedTindakan = DB::table('medical_transaksi_detail')
                ->where('transaksi_id', $transaksiId)
                ->where('sumber_tagihan', 'POLI_TINDAKAN')
                ->where('status_pembayaran', 'BELUM LUNAS')
                ->whereNotIn('sumber_id', function ($q) use ($registrasi) {
                    $q->select('id')->from('medical_poli_tindakan')->where('registrasi_id', $registrasi->id);
                })->get();

            foreach ($orphanedTindakan as $ot) {
                $akumulasiSelisihTagihan -= (float) $ot->harga_akhir;
                DB::table('medical_transaksi_detail')->where('id', $ot->id)->delete();
            }

            $orphanedResep = DB::table('medical_transaksi_detail')
                ->where('transaksi_id', $transaksiId)
                ->where('sumber_tagihan', 'POLI_RESEP')
                ->where('status_pembayaran', 'BELUM LUNAS')
                ->whereNotIn('sumber_id', function ($q) use ($registrasi) {
                    $q->select('id')->from('medical_poli_resep')->where('registrasi_id', $registrasi->id);
                })->get();

            foreach ($orphanedResep as $or) {
                $akumulasiSelisihTagihan -= (float) $or->harga_akhir;
                DB::table('medical_transaksi_detail')->where('id', $or->id)->delete();
            }

            // =================================================================================
            // TAHAP 2: SINKRONISASI TINDAKAN POLI
            // =================================================================================

            $tindakanPoli = DB::table('medical_poli_tindakan')
                ->where('registrasi_id', $registrasi->id)
                ->get();

            foreach ($tindakanPoli as $tind) {
                $tarifVal = (float) $tind->tarif;
                $detailKasir = DB::table('medical_transaksi_detail')
                    ->where('transaksi_id', $transaksiId)
                    ->where('sumber_tagihan', 'POLI_TINDAKAN')
                    ->where('sumber_id', $tind->id)
                    ->first();

                if (!$detailKasir) {
                    $master = DB::table('medical_master_pemeriksaan as mp')
                        ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
                        ->select('mp.nama_layanan', 'tl.prefix')
                        ->where('mp.id', $tind->master_pemeriksaan_id)
                        ->first();

                    $prefix = strtoupper($master->prefix ?? 'ORD');
                    $lastOrder = DB::table('medical_transaksi_detail')
                        ->where('no_pemeriksaan', 'like', "{$prefix}{$tanggalFormat}%")
                        ->orderBy('id', 'desc')->first();

                    $noUrutOrder = $lastOrder ? (int) substr($lastOrder->no_pemeriksaan, -4) + 1 : 1;
                    $noPemeriksaanBaru = $prefix . $tanggalFormat . str_pad($noUrutOrder, 4, '0', STR_PAD_LEFT);

                    DB::table('medical_transaksi_detail')->insert([
                        'transaksi_id'          => $transaksiId,
                        'jenis_item'            => 'TINDAKAN',
                        'nama_item'             => $master->nama_layanan ?? 'Tindakan Poli',
                        'master_pemeriksaan_id' => $tind->master_pemeriksaan_id,
                        'farm_data_obat_code'   => null,
                        'sumber_tagihan'        => 'POLI_TINDAKAN',
                        'sumber_id'             => $tind->id,
                        'no_pemeriksaan'        => $noPemeriksaanBaru,
                        'qty'                   => 1,
                        'harga_dasar'           => $tarifVal,
                        'harga_akhir'           => $tarifVal,
                        'status_pemeriksaan'    => 'MENUNGGU',
                        'status_pembayaran'     => 'BELUM LUNAS',
                        'created_at'            => now(),
                        'updated_at'            => now(),
                    ]);

                    $akumulasiSelisihTagihan += $tarifVal;
                } else {
                    if ($detailKasir->status_pembayaran == 'BELUM LUNAS' && (float) $detailKasir->harga_akhir != $tarifVal) {
                        $selisih = $tarifVal - (float) $detailKasir->harga_akhir;
                        $akumulasiSelisihTagihan += $selisih;

                        DB::table('medical_transaksi_detail')->where('id', $detailKasir->id)->update([
                            'harga_dasar' => $tarifVal,
                            'harga_akhir' => $tarifVal,
                            'updated_at'  => now()
                        ]);
                    }
                }

                DB::table('medical_poli_tindakan')->where('id', $tind->id)->update(['status_verifikasi' => 'Verified']);
            }

            // =================================================================================
            // TAHAP 3: SINKRONISASI RESEP OBAT
            // =================================================================================

            $resepPoli = DB::table('medical_poli_resep')
                ->where('registrasi_id', $registrasi->id)
                ->get();

            foreach ($resepPoli as $rsp) {
                $qtyVal = (float) $rsp->qty;
                $hargaVal = (float) $rsp->harga;
                $subtotalObat = $qtyVal * $hargaVal;

                $detailKasir = DB::table('medical_transaksi_detail')
                    ->where('transaksi_id', $transaksiId)
                    ->where('sumber_tagihan', 'POLI_RESEP')
                    ->where('sumber_id', $rsp->id)
                    ->first();

                if (!$detailKasir) {
                    $masterObat = DB::table('farm_data_obat')->where('farm_data_obat_code', $rsp->farm_data_obat_code)->first();

                    DB::table('medical_transaksi_detail')->insert([
                        'transaksi_id'          => $transaksiId,
                        'jenis_item'            => 'OBAT',
                        'nama_item'             => $masterObat->farm_data_obat_name ?? 'Obat Farmasi',
                        'farm_data_obat_code'   => $rsp->farm_data_obat_code,
                        'sumber_tagihan'        => 'POLI_RESEP',
                        'sumber_id'             => $rsp->id,
                        'qty'                   => $rsp->qty,
                        'harga_dasar'           => $hargaVal,
                        'harga_akhir'           => $subtotalObat,
                        'status_pemeriksaan'    => 'MENUNGGU',
                        'status_pembayaran'     => 'BELUM LUNAS',
                        'created_at'            => now(),
                        'updated_at'            => now(),
                    ]);

                    $akumulasiSelisihTagihan += $subtotalObat;
                } else {
                    if ($detailKasir->status_pembayaran == 'BELUM LUNAS' && (float) $detailKasir->harga_akhir != $subtotalObat) {
                        $selisih = $subtotalObat - (float) $detailKasir->harga_akhir;
                        $akumulasiSelisihTagihan += $selisih;

                        DB::table('medical_transaksi_detail')->where('id', $detailKasir->id)->update([
                            'qty'         => $rsp->qty,
                            'harga_dasar' => $hargaVal,
                            'harga_akhir' => $subtotalObat,
                            'updated_at'  => now()
                        ]);
                    }
                }

                DB::table('medical_poli_resep')->where('id', $rsp->id)->update([
                    'status_verifikasi' => 'Verified',
                    'transaksi_id'      => $transaksiId
                ]);
            }

            // =================================================================================
            // TAHAP 4: KALKULASI ULANG TOTAL TAGIHAN
            // =================================================================================

            if ($akumulasiSelisihTagihan != 0.0) {
                DB::table('medical_transaksi')
                    ->where('id', $transaksiId)
                    ->update([
                        'total_tagihan' => DB::raw("total_tagihan + ({$akumulasiSelisihTagihan})"),
                        'sisa_tagihan'  => DB::raw("sisa_tagihan + ({$akumulasiSelisihTagihan})"),
                    ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'saved_ss_list_count' => $savedSsListCount,
                'message' => 'Pemeriksaan poliklinik berhasil diverifikasi, resource EpisodeOfCare & obat serta daftar data SATUSEHAT tersimpan'
                    . ($savedSsListCount > 0 ? " ({$savedSsListCount} item list)" : '')
                    . ', serta tagihan diteruskan ke kasir!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    public function verifikasi_poliklinik_dokter_verify(Request $request)
    {
        $data = DB::table('d_reg_order_poli')
            ->join('d_reg_order', 'd_reg_order.d_reg_order_code', '=', 'd_reg_order_poli.d_reg_order_code')
            ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order_poli.d_reg_order_poli_code', $request->code)
            ->first();
        $fisik = DB::table('diag_poli_fisik_umum')->where('diag_poli_fisik_type', 'text')->get();
        $fisik1 = DB::table('diag_poli_fisik_umum')->where('diag_poli_fisik_type', 'textarea')->get();
        $paket = DB::table('p_m_sales')->where('p_m_sales_status', 1)->get();
        $list = DB::table('d_reg_order_poli_log')
            ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_poli_log.p_sales_data_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->where('d_reg_order_code', $request->code)->get();
        return view('application.poliklinik.verifikasi-poli.form-verifikasi', [
            'data' => $data,
            'code' => $request->code,
            'fisik' => $fisik,
            'fisik1' => $fisik1,
            'paket' => $paket,
            'list' => $list
        ]);
    }
    public function verifikasi_poliklinik_dokter_pilih_penjualan(Request $request)
    {
        $data = DB::table('p_sales')->where('p_m_sales_code', $request->id)->get();
        return view('application.poliklinik.verifikasi-poli.data-sub-penjualan', ['data' => $data]);
    }
    public function verifikasi_poliklinik_dokter_pilih_sub_penjualan(Request $request)
    {
        $data = DB::table('p_sales_data')
            ->join('p_sales_cat', 'p_sales_cat.p_sales_cat_code', '=', 'p_sales_data.p_sales_cat_code')
            ->join('p_sales', 'p_sales.p_sales_code', '=', 'p_sales_cat.p_sales_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->where('p_sales.p_sales_code', $request->code)->get();
        return view('application.poliklinik.verifikasi-poli.data-sub-paket', ['data' => $data]);
    }
    public function verifikasi_poliklinik_dokter_pilih_pemeriksaan(Request $request)
    {
        $data = DB::table('p_sales_data')->where('p_sales_data_code', $request->id)->first();
        $cek = DB::table('d_reg_order_poli_log')
            ->where('d_reg_order_code', $request->code)->where('p_sales_data_code', $request->id)->first();
        if ($cek) {
            return 1;
        } else {
            DB::table('d_reg_order_poli_log')->insert([
                'order_poli_log_code' => str::uuid(),
                'd_reg_order_code' => $request->code,
                'p_sales_data_code' => $request->id,
                'order_poli_log_price' => $data->p_sales_data_price,
                'order_poli_log_discount' => $data->p_sales_data_disc,
                'created_at' => now(),
            ]);
            $list = DB::table('d_reg_order_poli_log')
                ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_poli_log.p_sales_data_code')
                ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
                ->where('d_reg_order_code', $request->code)->get();
            return view('application.poliklinik.verifikasi-poli.table.list-harga-pemeriksaan', ['list' => $list, 'code' => $request->code]);
        }
    }
    public function verifikasi_poliklinik_dokter_remove_pemeriksaan(Request $request)
    {
        DB::table('d_reg_order_poli_log')->where('order_poli_log_code', $request->id)->delete();
        $list = DB::table('d_reg_order_poli_log')
            ->join('p_sales_data', 'p_sales_data.p_sales_data_code', '=', 'd_reg_order_poli_log.p_sales_data_code')
            ->join('t_pemeriksaan_list', 't_pemeriksaan_list.t_pemeriksaan_list_code', '=', 'p_sales_data.t_pemeriksaan_list_code')
            ->where('d_reg_order_code', $request->code)->get();
        return view('application.poliklinik.verifikasi-poli.table.list-harga-pemeriksaan', ['list' => $list, 'code' => $request->code]);
    }

    // POLIKLINIK DOKUMENTASI HASIL
    public function verifikasi_poliklinik_dokumentasi_hasil($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $poliList = Schema::hasTable('medical_master_poli')
            ? DB::table('medical_master_poli')->orderBy('nama_poli')->get()
            : collect();

        $dokterList = collect();
        if (Schema::hasTable('medical_master_doctor')) {
            $dokQuery = DB::table('medical_master_doctor as md')
                ->leftJoin('medical_master_spesialis as ms', 'md.kode_spesialis', '=', 'ms.kode_spesialis');

            if (Schema::hasColumn('medical_master_doctor', 'deleted_at')) {
                $dokQuery->whereNull('md.deleted_at');
            }
            if (Schema::hasColumn('medical_master_doctor', 'is_active')) {
                $dokQuery->where('md.is_active', 1);
            }

            $dokterList = $dokQuery
                ->select(
                    'md.id',
                    'md.kode_dokter',
                    'md.nama_lengkap',
                    'md.nama_lengkap as nama_dokter',
                    'md.kode_spesialis',
                    'ms.nama_spesialis'
                )
                ->orderBy('md.nama_lengkap')
                ->get();
        }

        return view('application.poliklinik.dokumentasi-hasil-poli', [
            'akses'      => $akses,
            'code'       => $id,
            'poliList'   => $poliList,
            'dokterList' => $dokterList,
        ]);
    }
public function find_poliklinik_dokumentasi_hasil(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $poliId      = trim((string) $request->input('poli_id', ''));
        $dokterId    = trim((string) $request->input('doctor_id', ''));
        $statusHasil = trim((string) $request->input('status_hasil', ''));
        $keyword     = trim((string) $request->input('keyword', ''));
        $tanggalRaw  = trim((string) $request->input('tanggal', ''));

        $hasDokTabel = Schema::hasTable('medical_poli_dokumentasi');
        $hasDokCol   = $hasDokTabel && Schema::hasColumn('medical_poli_dokumentasi', 'status_verifikasi');
        $hasCatCol   = $hasDokTabel && Schema::hasColumn('medical_poli_dokumentasi', 'catatan_verifikasi');
        $hasVerByCol = $hasDokTabel && Schema::hasColumn('medical_poli_dokumentasi', 'diverifikasi_oleh');
        $hasVerAtCol = $hasDokTabel && Schema::hasColumn('medical_poli_dokumentasi', 'waktu_verifikasi');
        $hasDiagCol  = $hasDokTabel && Schema::hasColumn('medical_poli_dokumentasi', 'diagnosa_utama');

        $query = DB::table('medical_registrasi as r')
            ->leftJoin('medical_patient as pt', 'r.pasien_id', '=', 'pt.id')
            ->leftJoin('medical_master_poli as mp', 'r.poli_id', '=', 'mp.id')
            ->leftJoin('medical_master_doctor as md', 'r.doctor_poli_id', '=', 'md.id')
            ->leftJoin('medical_master_spesialis as ms', 'md.kode_spesialis', '=', 'ms.kode_spesialis')
            ->leftJoin('medical_sub_penjamin as sp', 'r.sub_penjamin_id', '=', 'sp.id')
            ->leftJoin('medical_penjamin as p', 'sp.penjamin_id', '=', 'p.id')
            ->whereNull('r.deleted_at');

        if ($hasDokTabel) {
            $query->leftJoin('medical_poli_dokumentasi as dok', 'dok.registrasi_id', '=', 'r.id');
        }

        $selects = [
            'r.id as registrasi_id',
            'r.no_registrasi',
            'r.tanggal_registrasi',
            'r.jenis_layanan',
            'r.status_kunjungan',
            'r.keluhan_medis',
            DB::raw("TRIM(CONCAT_WS(' ', COALESCE(pt.awalan, ''), COALESCE(pt.nama, ''), COALESCE(pt.akhiran, ''))) as nama_pasien"),
            'pt.pid as patient_pid',
            'mp.nama_poli',
            'md.kode_dokter',
            'md.nama_lengkap as nama_dokter',
            'ms.nama_spesialis',
            'sp.nama_sub_penjamin',
            'p.nama_penjamin',
        ];

        if ($hasDokTabel) {
            $selects[] = 'dok.id as dokumentasi_id';
            $selects[] = $hasDiagCol ? 'dok.diagnosa_utama' : DB::raw('NULL as diagnosa_utama');
            $selects[] = $hasDokCol ? 'dok.status_verifikasi' : DB::raw("'BELUM_DIISI' as status_verifikasi");
            $selects[] = $hasVerByCol ? 'dok.diverifikasi_oleh' : DB::raw('NULL as diverifikasi_oleh');
            $selects[] = $hasVerAtCol ? 'dok.waktu_verifikasi' : DB::raw('NULL as waktu_verifikasi');
            $selects[] = $hasCatCol ? 'dok.catatan_verifikasi' : DB::raw('NULL as catatan_verifikasi');
        } else {
            $selects[] = DB::raw('NULL as dokumentasi_id');
            $selects[] = DB::raw('NULL as diagnosa_utama');
            $selects[] = DB::raw("'BELUM_DIISI' as status_verifikasi");
            $selects[] = DB::raw('NULL as diverifikasi_oleh');
            $selects[] = DB::raw('NULL as waktu_verifikasi');
            $selects[] = DB::raw('NULL as catatan_verifikasi');
        }

        $query->select($selects);

        if ($poliId !== '') {
            $query->where('r.poli_id', (int) $poliId);
        }
        if ($dokterId !== '') {
            $query->where('r.doctor_poli_id', (int) $dokterId);
        }
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('r.no_registrasi', 'like', "%{$keyword}%")
                    ->orWhere('pt.nama', 'like', "%{$keyword}%")
                    ->orWhere('pt.pid', 'like', "%{$keyword}%");
            });
        }
        if ($statusHasil !== '' && $hasDokTabel && $hasDokCol) {
            if ($statusHasil === 'BELUM_DIISI') {
                $query->where(function ($q) {
                    $q->whereNull('dok.id')
                        ->orWhere('dok.status_verifikasi', 'BELUM_DIISI');
                });
            } else {
                $query->where('dok.status_verifikasi', $statusHasil);
            }
        }
        if ($tanggalRaw !== '') {
            $parts    = preg_split('/\s*(?:to|s\/d|—)\s*|\s+-\s+/i', $tanggalRaw);
            $tglAwal  = trim($parts[0] ?? '');
            $tglAkhir = trim($parts[1] ?? $tglAwal);
            if ($tglAwal !== '' && $tglAkhir !== '') {
                $query->whereBetween(DB::raw('DATE(r.tanggal_registrasi)'), [$tglAwal, $tglAkhir]);
            }
        }

        $rows = $query->orderByDesc('r.tanggal_registrasi')->limit(500)->get();

        $rekapPoli = $rows->groupBy(function ($r) {
            return $r->nama_poli ?: 'Tanpa Poli';
        })->map(function ($grp, $namaPoli) {
            $total    = $grp->count();
            $verified = $grp->where('status_verifikasi', 'VERIFIED')->count();
            $draft    = $grp->where('status_verifikasi', 'DRAFT')->count();
            $revisi   = $grp->where('status_verifikasi', 'REVISI')->count();
            $belum    = max(0, $total - ($verified + $draft + $revisi));

            return (object) [
                'nama_poli' => $namaPoli,
                'total'     => $total,
                'verified'  => $verified,
                'draft'     => $draft,
                'revisi'    => $revisi,
                'belum'     => $belum,
            ];
        })->values();

        return view('application.poliklinik.dokumentasi-hasil.dokumentasi-hasil-table', [
            'akses'     => $akses,
            'code'      => $id,
            'rows'      => $rows,
            'rekapPoli' => $rekapPoli,
        ]);
    }

    public function detail_poliklinik_dokumentasi_hasil(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $registrasiId = (int) $request->input('registrasi_id');

        $header = DB::table('medical_registrasi as r')
            ->leftJoin('medical_patient as pt', 'r.pasien_id', '=', 'pt.id')
            ->leftJoin('medical_master_poli as mp', 'r.poli_id', '=', 'mp.id')
            ->leftJoin('medical_master_doctor as md', 'r.doctor_poli_id', '=', 'md.id')
            ->leftJoin('medical_master_spesialis as ms', 'md.kode_spesialis', '=', 'ms.kode_spesialis')
            ->leftJoin('medical_sub_penjamin as sp', 'r.sub_penjamin_id', '=', 'sp.id')
            ->leftJoin('medical_penjamin as p', 'sp.penjamin_id', '=', 'p.id')
            ->where('r.id', $registrasiId)
            ->select(
                'r.*',
                DB::raw("TRIM(CONCAT_WS(' ', COALESCE(pt.awalan, ''), COALESCE(pt.nama, ''), COALESCE(pt.akhiran, ''))) as nama_pasien"),
                'pt.pid as patient_pid',
                'pt.jk',
                'pt.tgl_lahir',
                'mp.nama_poli',
                'md.kode_dokter',
                'md.nama_lengkap as nama_dokter',
                'ms.nama_spesialis',
                'sp.nama_sub_penjamin',
                'p.nama_penjamin'
            )
            ->first();

        if (!$header) {
            return '<div class="p-4 text-center text-danger fw-semibold">Data registrasi tidak ditemukan.</div>';
        }

        $dokumentasi = Schema::hasTable('medical_poli_dokumentasi')
            ? DB::table('medical_poli_dokumentasi')->where('registrasi_id', $registrasiId)->first()
            : null;

        $tindakan = collect();
        if (Schema::hasTable('medical_transaksi') && Schema::hasTable('medical_transaksi_detail')) {
            $trxIds = DB::table('medical_transaksi')
                ->where('registrasi_id', $registrasiId)
                ->whereNull('deleted_at')
                ->pluck('id');

            if ($trxIds->isNotEmpty()) {
                $tindakan = DB::table('medical_transaksi_detail')
                    ->whereIn('transaksi_id', $trxIds)
                    ->whereNull('deleted_at')
                    ->orderBy('id')
                    ->get();
            }
        }

        return view('application.poliklinik.dokumentasi-hasil.dokumentasi-hasil-modal', [
            'akses'       => $akses,
            'code'        => $id,
            'header'      => $header,
            'dokumentasi' => $dokumentasi,
            'tindakan'    => $tindakan,
        ]);
    }

    public function print_poliklinik_dokumentasi_hasil($akses, $id, $registrasiId)
    {
        if ($this->url_akses_sub($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $header = DB::table('medical_registrasi as r')
            ->leftJoin('medical_patient as pt', 'r.pasien_id', '=', 'pt.id')
            ->leftJoin('medical_master_poli as mp', 'r.poli_id', '=', 'mp.id')
            ->leftJoin('medical_master_doctor as md', 'r.doctor_poli_id', '=', 'md.id')
            ->leftJoin('medical_master_spesialis as ms', 'md.kode_spesialis', '=', 'ms.kode_spesialis')
            ->leftJoin('medical_sub_penjamin as sp', 'r.sub_penjamin_id', '=', 'sp.id')
            ->leftJoin('medical_penjamin as p', 'sp.penjamin_id', '=', 'p.id')
            ->where('r.id', (int) $registrasiId)
            ->select(
                'r.*',
                DB::raw("TRIM(CONCAT_WS(' ', COALESCE(pt.awalan, ''), COALESCE(pt.nama, ''), COALESCE(pt.akhiran, ''))) as nama_pasien"),
                'pt.pid as patient_pid',
                'pt.jk',
                'pt.tgl_lahir',
                'mp.nama_poli',
                'md.kode_dokter',
                'md.nama_lengkap as nama_dokter',
                'ms.nama_spesialis',
                'sp.nama_sub_penjamin',
                'p.nama_penjamin'
            )
            ->first();

        if (!$header) {
            abort(404, 'Data registrasi tidak ditemukan.');
        }

        $dokumentasi = Schema::hasTable('medical_poli_dokumentasi')
            ? DB::table('medical_poli_dokumentasi')->where('registrasi_id', (int) $registrasiId)->first()
            : null;

        return view('application.poliklinik.dokumentasi-hasil.report.print-dokumentasi-hasil', [
            'akses'       => $akses,
            'code'        => $id,
            'header'      => $header,
            'dokumentasi' => $dokumentasi,
        ]);
    }
    public function verifikasi_poliklinik_dokumentasi_hasil_preview(Request $request)
    {
        return view('application.poliklinik.dokumentasi-hasil.form-preview-hasil', ['code' => $request->code]);
    }
    public function verifikasi_poliklinik_dokumentasi_hasil_preview_report(Request $request)
    {
        $image = base64_encode(file_get_contents(public_path('img/favicon.png')));
        $odon = DB::table('diag_poli_gigi_odon')->where('d_reg_order_poli_code', $request->code)->get();
        $fisik = DB::table('diag_poli_fisik_umum_d')
            ->join('diag_poli_fisik_umum', 'diag_poli_fisik_umum.diag_poli_fisik_umum_code', '=', 'diag_poli_fisik_umum_d.diag_poli_fisik_umum_code')
            ->where('d_reg_order_poli_code', $request->code)->get();
        $umum = DB::table('diag_poli_gigi_umum')->where('d_reg_order_poli_code', $request->code)->get();
        $pasien = DB::table('d_reg_order')
            ->join('d_reg_order_poli', 'd_reg_order_poli.d_reg_order_code', '=', 'd_reg_order.d_reg_order_code')
            ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order_poli.d_reg_order_poli_code', $request->code)->first();
        $tgl_lahir_carbon = Carbon::parse($pasien->master_patient_tgl_lahir);
        $umur_tahun = $tgl_lahir_carbon->diffInYears(); // Menghitung umur dalam tahun

        $umur = $umur_tahun . ' Th ';
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('application.poliklinik.dokumentasi-hasil.report.report-preview-hasil', [
            'code' => $request->code,
            'odon' => $odon,
            'fisik' => $fisik,
            'umum' => $umum,
            'pasien' => $pasien,
            'umur' => $umur,
        ], compact('image'))
            ->setPaper('A5', 'potrait')->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);
        $pdf->output();
        $dompdf = $pdf->getDomPDF();
        $font = $dompdf->getFontMetrics()->get_font("helvetica", "bold");
        $font1 = $dompdf->getFontMetrics()->get_font("helvetica", "normal");
        $dompdf->get_canvas()->page_text(300, 820, "{PAGE_NUM} / {PAGE_COUNT}", $font, 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(34, 820, "Print by. " . Auth::user()->fullname, $font1, 10, array(0, 0, 0));
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_script('
            // $pdf->set_opacity(.9);
            $pdf->image("img/cover.png", 12, 12, 400, 575);
            ');
        return base64_encode($pdf->stream());
    }
    public function verifikasi_poliklinik_dokumentasi_hasil_send_report(Request $request)
    {
        $image = base64_encode(file_get_contents(public_path('img/favicon.png')));
        $odon = DB::table('diag_poli_gigi_odon')->where('d_reg_order_poli_code', $request->code)->get();
        $fisik = DB::table('diag_poli_fisik_umum_d')
            ->join('diag_poli_fisik_umum', 'diag_poli_fisik_umum.diag_poli_fisik_umum_code', '=', 'diag_poli_fisik_umum_d.diag_poli_fisik_umum_code')
            ->where('d_reg_order_poli_code', $request->code)->get();
        $umum = DB::table('diag_poli_gigi_umum')->where('d_reg_order_poli_code', $request->code)->get();
        $pasien = DB::table('d_reg_order')
            ->join('d_reg_order_poli', 'd_reg_order_poli.d_reg_order_code', '=', 'd_reg_order.d_reg_order_code')
            ->join('master_patient', 'master_patient.master_patient_code', '=', 'd_reg_order.d_reg_order_rm')
            ->where('d_reg_order_poli.d_reg_order_poli_code', $request->code)->first();
        $tgl_lahir_carbon = Carbon::parse($pasien->master_patient_tgl_lahir);
        $umur_tahun = $tgl_lahir_carbon->diffInYears(); // Menghitung umur dalam tahun

        $umur = $umur_tahun . ' Th ';
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('application.poliklinik.dokumentasi-hasil.report.report-preview-hasil', [
            'code' => $request->code,
            'odon' => $odon,
            'fisik' => $fisik,
            'umum' => $umum,
            'pasien' => $pasien,
            'umur' => $umur,
        ], compact('image'))
            ->setPaper('A5', 'potrait')->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);
        $pdf->output();
        $dompdf = $pdf->getDomPDF();
        $font = $dompdf->getFontMetrics()->get_font("helvetica", "bold");
        $font1 = $dompdf->getFontMetrics()->get_font("helvetica", "normal");
        $dompdf->get_canvas()->page_text(300, 820, "{PAGE_NUM} / {PAGE_COUNT}", $font, 10, array(0, 0, 0));
        $dompdf->get_canvas()->page_text(34, 820, "Print by. " . Auth::user()->fullname, $font1, 10, array(0, 0, 0));
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_script('
            // $pdf->set_opacity(.9);
            $pdf->image("img/cover.png", 12, 12, 400, 575);
            ');
        $pdf->output();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $canvas->page_script('
            // $pdf->set_opacity(.9);
            $pdf->image("img/cover.png", 12, 12, 575, 823);
            ');
        $pdf->get_canvas()->get_cpdf()->setEncryption("admin", date('dmY', strtotime($pasien->master_patient_tgl_lahir)));
        $file = base64_encode($pdf->stream());
        $base64Pdf = 'data:application/pdf;base64,' . $file; // Your Base64 encoded PDF string
        list($type, $data) = explode(';', $base64Pdf);
        list(, $data) = explode(',', $data);
        $pdfBinaryData = base64_decode($data);
        $tempPdfPath = storage_path('app/public/hasil/poli/' . $request->code . '.pdf');
        file_put_contents($tempPdfPath, $pdfBinaryData);
        // PROSES KIRIM

        $nomorhp = $pasien->master_patient_no_hp;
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
        $name = storage_path('app/public/hasil/poli/' . $request->code . '.pdf');

        $img = file_get_contents($name);
        // a route is created, (it must already be created in its repository(pdf)).
        // $rute    = "pdf/" . $name;
        $pass = date('dmY', strtotime($pasien->master_patient_tgl_lahir));
        // decode base64
        $pdf_b64 = base64_encode($img);
        $cek = DB::table('v_log_whatsapp')->where('d_reg_order_list_code', $request->code)->first();
        // you record the file in existing folder
        if ($cek) {
            DB::table('v_log_whatsapp')->where('d_reg_order_list_code', $request->code)->update([
                'v_log_whatsapp_number' => $nomorhp,
                'v_log_whatsapp_name' => $pasien->master_patient_name,
                'v_log_whatsapp_filename' => $request->code . date('his'),
                'v_log_whatsapp_text' => "Halo, " . $pasien->master_patient_name . "\nHasil Pemeriksaan Gigi, Dengan Password Tanggal Lahir : Ex. 01011991",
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
                'v_log_whatsapp_name' => $pasien->master_patient_name,
                'v_log_whatsapp_filename' => $request->code . date('his'),
                'v_log_whatsapp_text' => "Halo, " . $pasien->master_patient_name . "\nHasil Pemeriksaan Gigi, Dengan Password Tanggal Lahir : Ex. 01011991",
                'v_log_whatsapp_file' => $pdf_b64,
                'v_log_whatsapp_picture' => '0',
                'v_log_whatsapp_status' => 0,
                'v_log_whatsapp_date' => now(),
                'v_log_whatsapp_pass' => $pass,
                'created_at' => now(),
            ]);
        }
        DB::table('d_reg_order_poli')->where('d_reg_order_poli_code', $request->code)->update([
            'd_reg_order_poli_status' => 4,
            'updated_at' => now(),
        ]);
        return 123;
    }

    // POLIKLINIK DOKUMENTASI HASIL
    public function master_poliklinik_template($akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {

            // Ambil data poliklinik beserta setting template dan menu_aktif-nya
            $data = DB::table('medical_master_poli as poli')
                ->leftJoin('medical_poli_template_setting as setting', 'poli.id', '=', 'setting.poli_id')
                ->select(
                    'poli.id as poli_id',
                    'poli.kode_poli',
                    'poli.nama_poli',
                    'setting.id as setting_id',
                    'setting.jenis_template',
                    'setting.menu_aktif', // <-- Tambahkan ini agar data JSON menu terbawa
                    'setting.keterangan',
                    'setting.is_active'
                )
                ->orderBy('poli.nama_poli', 'asc')
                ->get();

            // Pilihan template yang tersedia di sistem
            $template_options = [
                'UMUM' => 'Formulir Standar (Umum)',
                'GIGI' => 'Formulir Gigi & Odontogram',
                'KANDUNGAN' => 'Formulir Kandungan & USG',
                'MATA' => 'Formulir Pemeriksaan Mata (Visus)',
                'THT' => 'Formulir Pemeriksaan THT',
                'KULIT_KELAMIN' => 'Formulir Kulit & Kelamin',
                'CUSTOM' => 'Formulir Custom / Lainnya'
            ];

            return view('application.poliklinik.master-poliklinik-template', [
                'data' => $data,
                'template_options' => $template_options,
                'akses' => $akses,
                'code' => $id
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function save_poliklinik_template(Request $request)
    {
        // 1. Validasi input yang masuk
        $request->validate([
            'poli_id' => 'required|integer',
            'jenis_template' => 'required|string',
        ]);

        try {
            // 2. Ubah array menu_form dari checkbox menjadi string JSON (jika ada)
            $menuAktif = $request->has('menu_form') ? json_encode($request->menu_form) : null;

            // 3. Cek apakah setting untuk poli_id ini sudah ada di database
            $exists = DB::table('medical_poli_template_setting')
                ->where('poli_id', $request->poli_id)
                ->first();

            if ($exists) {
                // Jika sudah ada -> Lakukan Update
                DB::table('medical_poli_template_setting')
                    ->where('poli_id', $request->poli_id)
                    ->update([
                        'jenis_template' => $request->jenis_template,
                        'menu_aktif'     => $menuAktif, // Simpan konfigurasi menu aktif
                        'keterangan'     => $request->keterangan,
                        'updated_at'     => now()
                    ]);
            } else {
                // Jika belum ada -> Lakukan Insert Baru
                DB::table('medical_poli_template_setting')->insert([
                    'poli_id'        => $request->poli_id,
                    'jenis_template' => $request->jenis_template,
                    'menu_aktif'     => $menuAktif, // Simpan konfigurasi menu aktif
                    'keterangan'     => $request->keterangan,
                    'is_active'      => 1,
                    'created_at'     => now(),
                    'updated_at'     => now()
                ]);
            }

            // 4. Kembalikan response JSON karena request menggunakan AJAX
            return response()->json([
                'success' => true,
                'message' => 'Konfigurasi template dan menu poliklinik berhasil disimpan!'
            ]);
        } catch (\Exception $e) {
            // Tangkap error jika terjadi masalah pada database
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
    // POLIKLINIK DIAGNOSA DOCTOR
    protected function resolvePoliDiagnosaTable(): ?string
    {
        foreach (['medical_diagnosa_pasien', 'medical_pasien_diagnosa', 'ss_condition', 'ss_clinical_resource'] as $tbl) {
            if (Schema::hasTable($tbl)) {
                return $tbl;
            }
        }
        return null;
    }
    protected function resolvePoliDiagnosaPk(string $tableName): string
    {
        foreach (['id_diagnosa', 'id_ss_condition', 'id_ss_clinical', 'id'] as $col) {
            if (Schema::hasColumn($tableName, $col)) {
                return $col;
            }
        }

        $cols = Schema::getColumnListing($tableName);
        foreach ($cols as $col) {
            if (str_starts_with(strtolower((string) $col), 'id')) {
                return $col;
            }
        }

        return (string) ($cols[0] ?? 'id');
    }
    public function poliklinik_diagnosa_doctor(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $doctors = collect();
            if (Schema::hasTable('medical_master_doctor')) {
                $nameCol = Schema::hasColumn('medical_master_doctor', 'nama_lengkap')
                    ? 'nama_lengkap'
                    : (Schema::hasColumn('medical_master_doctor', 'nama') ? 'nama' : null);

                $doctors = DB::table('medical_master_doctor')
                    ->when($nameCol, fn($q) => $q->whereNotNull($nameCol)->where($nameCol, '!=', '')->orderBy($nameCol))
                    ->get()
                    ->map(fn($d) => (object) [
                        'nama_dokter' => $nameCol ? ($d->{$nameCol} ?? '') : '',
                    ])
                    ->filter(fn($d) => $d->nama_dokter !== '')
                    ->unique('nama_dokter')
                    ->values();
            }

            $polis = Schema::hasTable('medical_master_poli')
                ? DB::table('medical_master_poli')->orderBy('nama_poli')->get()
                : collect();

            $icd10List = Schema::hasTable('medical_master_icd10')
                ? DB::table('medical_master_icd10')
                ->where('is_active', 1)
                ->orderBy('icd10_code')
                ->limit(500)
                ->get()
                : collect();

            return view('application.poliklinik.diagnosa-doctor', [
                'akses'     => $akses,
                'code'      => $id,
                'startDate' => Carbon::now()->format('Y-m-d'),
                'endDate'   => Carbon::now()->format('Y-m-d'),
                'doctors'   => $doctors,
                'polis'     => $polis,
                'icd10List' => $icd10List,
            ]);
        }

        return Redirect::to('dashboard/home');
    }
    public function poliklinik_diagnosa_doctor_data(Request $request)
    {
        if (!Schema::hasTable('medical_registrasi')) {
            return response()->json(['success' => true, 'data' => []]);
        }

        $docNameCol = Schema::hasTable('medical_master_doctor')
            ? (Schema::hasColumn('medical_master_doctor', 'nama_lengkap')
                ? 'nama_lengkap'
                : (Schema::hasColumn('medical_master_doctor', 'nama') ? 'nama' : null))
            : null;

        $diagTable = $this->resolvePoliDiagnosaTable();
        $diagPk    = $diagTable ? $this->resolvePoliDiagnosaPk($diagTable) : 'id';

        $q = DB::table('medical_registrasi as reg')
            ->leftJoin('medical_patient as p', 'p.id', '=', 'reg.pasien_id')
            ->leftJoin('medical_master_poli as mmp', 'mmp.id', '=', 'reg.poli_id');

        if ($docNameCol) {
            $q->leftJoin('medical_master_doctor as doc_poli', 'doc_poli.id', '=', 'reg.doctor_poli_id')
                ->leftJoin('medical_master_doctor as doc_peng', 'doc_peng.id', '=', 'reg.doctor_id');
        }

        $selects = [
            'reg.id as registrasi_id',
            'reg.no_registrasi',
            'reg.created_at as tanggal_registrasi',
            'p.pid as no_rm',
            'p.nama as nama_pasien',
            'mmp.id as poli_id',
            'mmp.nama_poli',
        ];

        if ($docNameCol) {
            $selects[] = DB::raw("COALESCE(doc_poli.`{$docNameCol}`, doc_peng.`{$docNameCol}`, '-') as nama_dokter");
        } else {
            $selects[] = DB::raw("'-' as nama_dokter");
        }

        $q->select($selects);

        $startDate = trim((string) $request->input('start_date', ''));
        $endDate   = trim((string) $request->input('end_date', ''));
        $keyword   = trim((string) $request->input('keyword', ''));
        $poliId    = trim((string) $request->input('poli_id', ''));
        $dokter    = trim((string) $request->input('dokter', ''));
        $status    = strtoupper(trim((string) $request->input('status', '')));

        if ($startDate !== '') {
            $q->whereDate('reg.created_at', '>=', $startDate);
        }
        if ($endDate !== '') {
            $q->whereDate('reg.created_at', '<=', $endDate);
        }
        if ($poliId !== '') {
            $q->where('reg.poli_id', $poliId);
        }
        if ($dokter !== '' && $docNameCol) {
            $q->where(function ($sub) use ($dokter, $docNameCol) {
                $sub->where("doc_poli.{$docNameCol}", $dokter)
                    ->orWhere("doc_peng.{$docNameCol}", $dokter);
            });
        }
        if ($keyword !== '') {
            $q->where(function ($sub) use ($keyword) {
                $sub->where('reg.no_registrasi', 'like', '%' . $keyword . '%')
                    ->orWhere('p.pid', 'like', '%' . $keyword . '%')
                    ->orWhere('p.nama', 'like', '%' . $keyword . '%');
            });
        }

        $registrations = $q->orderByDesc('reg.id')->limit(250)->get();

        $noRegList   = $registrations->pluck('no_registrasi')->filter()->unique()->values()->all();
        $diagGrouped = collect();

        $codeCols = [
            'code_value',
            'icd10_code',
            'kode_icd10',
            'kd_icd10',
            'icd10',
            'diagnosa_code',
            'kode_diagnosa',
            'code',
        ];

        $displayCols = [
            'code_display',
            'display_name',
            'code_text',
            'icd10_display',
            'nama_diagnosa',
            'diagnosa_nama',
            'deskripsi_icd10',
            'icd10_desc',
            'diagnosa',
            'display',
        ];

        if ($diagTable && !empty($noRegList)) {
            $diagRows = DB::table($diagTable)
                ->whereIn('no_registrasi', $noRegList)
                ->orderByDesc($diagPk)
                ->get()
                ->map(function ($d) use ($diagPk, $codeCols, $displayCols) {
                    $arr  = (array) $d;
                    $code = '';
                    $disp = '';

                    foreach ($codeCols as $col) {
                        if (array_key_exists($col, $arr)) {
                            $v = trim((string) $arr[$col]);
                            if ($v !== '' && $v !== '-' && strtoupper($v) !== 'NULL') {
                                $code = strtoupper($v);
                                break;
                            }
                        }
                    }

                    foreach ($displayCols as $col) {
                        if (array_key_exists($col, $arr)) {
                            $v = trim((string) $arr[$col]);
                            if ($v !== '' && $v !== '-' && strtoupper($v) !== 'NULL') {
                                $disp = $v;
                                break;
                            }
                        }
                    }

                    if ($code === '') {
                        foreach (['payload_json', 'fhir_payload', 'request_payload', 'data_json'] as $jCol) {
                            if (!empty($arr[$jCol]) && is_string($arr[$jCol])) {
                                $decoded = json_decode($arr[$jCol], true);
                                if (is_array($decoded)) {
                                    $coding = data_get($decoded, 'code.coding.0') ?? [];
                                    $cVal   = trim((string) ($coding['code'] ?? data_get($decoded, 'code_value') ?? data_get($decoded, 'icd10_code') ?? ''));
                                    $dVal   = trim((string) ($coding['display'] ?? data_get($decoded, 'code.text') ?? data_get($decoded, 'code_display') ?? data_get($decoded, 'icd10_display') ?? ''));
                                    if ($cVal !== '' && $cVal !== '-') {
                                        $code = strtoupper($cVal);
                                    }
                                    if ($disp === '' && $dVal !== '' && $dVal !== '-') {
                                        $disp = $dVal;
                                    }
                                    if ($code !== '') {
                                        break;
                                    }
                                }
                            }
                        }
                    }

                    return [
                        'id'             => $d->{$diagPk} ?? 0,
                        'no_registrasi'  => $d->no_registrasi ?? '',
                        'icd10_code'     => $code !== '' ? $code : '-',
                        'icd10_display'  => $disp !== '' ? $disp : ($code !== '' ? $code : '-'),
                        'jenis_diagnosa' => strtoupper((string) ($d->jenis_diagnosa ?? 'UTAMA')),
                        'sync_status'    => strtolower((string) ($d->sync_status ?? 'pending')),
                        'ihs_condition'  => $d->ihs_condition_id ?? $d->ihs_resource_id ?? $d->fhir_id ?? null,
                    ];
                });

            $diagGrouped = $diagRows->groupBy('no_registrasi');
        }

        $result = $registrations->map(function ($reg) use ($diagGrouped) {
            $items   = $diagGrouped->get($reg->no_registrasi, collect())->values();
            $hasDiag = $items->isNotEmpty();

            return [
                'registrasi_id'      => $reg->registrasi_id,
                'no_registrasi'      => $reg->no_registrasi ?? '-',
                'no_rm'              => $reg->no_rm ?? '-',
                'nama_pasien'        => $reg->nama_pasien ?? '-',
                'nama_poli'          => $reg->nama_poli ?? 'Poliklinik',
                'nama_dokter'        => $reg->nama_dokter ?? '-',
                'tanggal_registrasi' => $reg->tanggal_registrasi ? Carbon::parse($reg->tanggal_registrasi)->toIso8601String() : null,
                'status_diagnosa'    => $hasDiag ? 'SUDAH DIAGNOSA' : 'BELUM DIAGNOSA',
                'diagnosa_items'     => $items,
            ];
        });

        if ($status !== '') {
            $result = $result->filter(fn($r) => $r['status_diagnosa'] === $status);
        }

        return response()->json([
            'success' => true,
            'data'    => $result->values(),
        ]);
    }
    public function poliklinik_diagnosa_doctor_store(Request $request)
    {
        $request->validate([
            'no_registrasi' => 'required|string|max:100',
            'icd10_code'    => 'required|string|max:30',
            'icd10_display' => 'required|string|max:255',
        ]);

        $diagTable = $this->resolvePoliDiagnosaTable();
        if (!$diagTable) {
            return back()->withInput()->with('error', 'Tabel diagnosa poliklinik belum ditemukan di database.');
        }

        $noRegistrasi = trim((string) $request->input('no_registrasi'));
        $icdCode      = strtoupper(trim((string) $request->input('icd10_code')));
        $icdDisplay   = trim((string) $request->input('icd10_display'));

        $reg = Schema::hasTable('medical_registrasi')
            ? DB::table('medical_registrasi')->where('no_registrasi', $noRegistrasi)->first()
            : null;

        $patient = ($reg && Schema::hasTable('medical_patient') && !empty($reg->pasien_id))
            ? DB::table('medical_patient')->where('id', $reg->pasien_id)->first()
            : null;

        $noRm = $patient->pid ?? ($request->input('no_rm') ?? null);

        $encRow = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter')->where('no_registrasi', $noRegistrasi)->first()
            : null;

        $patSsRow = (Schema::hasTable('ss_patient') && $noRm)
            ? DB::table('ss_patient')->where('no_rm', $noRm)->first()
            : null;

        $faskesCode = trim((string) (
            $request->input('ss_faskes_code')
            ?: ($encRow->ss_faskes_code ?? null)
            ?: ($reg->ss_faskes_code ?? null)
            ?: ($reg->faskes_code ?? null)
            ?: ($request->session()->get('ss_faskes_code') ?? null)
            ?: config('satusehat.faskes_code')
            ?: (Schema::hasTable($diagTable) && Schema::hasColumn($diagTable, 'ss_faskes_code')
                ? DB::table($diagTable)->whereNotNull('ss_faskes_code')->where('ss_faskes_code', '!=', '')->orderByDesc($this->resolvePoliDiagnosaPk($diagTable))->value('ss_faskes_code')
                : null)
            ?: (Schema::hasTable('ss_config') && Schema::hasColumn('ss_config', 'ss_faskes_code')
                ? DB::table('ss_config')->whereNotNull('ss_faskes_code')->where('ss_faskes_code', '!=', '')->value('ss_faskes_code')
                : null)
            ?: ''
        ));

        if (Schema::hasColumn($diagTable, 'ss_faskes_code') && $faskesCode === '') {
            return back()->withInput()->with('error', 'Kode faskes SATUSEHAT (ss_faskes_code) tidak ditemukan.');
        }

        $now = Carbon::now();
        $internalRefId = trim((string) ($request->input('internal_ref_id') ?? ''))
            ?: ($noRegistrasi . '-' . $icdCode . '-' . $now->format('His'));

        $data = [];

        $setIfCol = function (string $col, $val) use ($diagTable, &$data) {
            if (Schema::hasColumn($diagTable, $col)) {
                $data[$col] = $val;
            }
        };

        $setIfCol('ss_faskes_code', $faskesCode);
        $setIfCol('faskes_code', $faskesCode);
        $setIfCol('resource_type', 'Condition');
        $setIfCol('internal_ref_id', $internalRefId);

        $setIfCol('no_registrasi', $noRegistrasi);
        $setIfCol('no_rm', $noRm);
        $setIfCol('pasien_id', $reg->pasien_id ?? null);
        $setIfCol('poli_id', $reg->poli_id ?? null);
        $setIfCol('doctor_id', $reg->doctor_poli_id ?? ($reg->doctor_id ?? null));

        $setIfCol('ihs_encounter_id', $encRow->ihs_encounter_id ?? null);
        $setIfCol('ihs_patient_id', $patSsRow->ihs_patient_id ?? ($encRow->ihs_patient_id ?? null));

        // Simpan ke kolom standar ss_clinical_resource sekaligus kolom ICD-10 alternatif bila ada
        $setIfCol('code_system', 'http://hl7.org/fhir/sid/icd-10');
        $setIfCol('code_value', $icdCode);
        $setIfCol('icd10_code', $icdCode);
        $setIfCol('kode_icd10', $icdCode);
        $setIfCol('code', $icdCode);

        $setIfCol('code_display', $icdDisplay);
        $setIfCol('icd10_display', $icdDisplay);
        $setIfCol('nama_diagnosa', $icdDisplay);
        $setIfCol('display', $icdDisplay);

        $setIfCol('jenis_diagnosa', strtoupper((string) $request->input('jenis_diagnosa', 'UTAMA')));
        $setIfCol('clinical_status', $request->input('clinical_status', 'active'));
        $setIfCol('catatan_dokter', $request->input('catatan_dokter'));
        $setIfCol('note_text', $request->input('catatan_dokter'));
        $setIfCol('recorded_date', $now->toDateTimeString());
        $setIfCol('sync_status', 'pending');
        $setIfCol('created_at', $now);
        $setIfCol('updated_at', $now);

        $pk = $this->resolvePoliDiagnosaPk($diagTable);
        $recordId = DB::table($diagTable)->insertGetId($data, $pk);

        // Jika tabel diagnosa dokter terpisah dari ss_clinical_resource, sinkronkan ke ss_clinical_resource
        $ssResourceId = $diagTable === 'ss_clinical_resource'
            ? $recordId
            : $this->sinkronDiagnosaKeSsClinicalResource(
                $faskesCode,
                $noRegistrasi,
                $encRow->ihs_encounter_id ?? null,
                (string) ($diagTable . ':' . $recordId),
                $icdCode,
                $icdDisplay,
                $now
            );

        if ($request->boolean('kirim_satusehat') && class_exists(\App\Services\SatuSehatService::class)) {
            try {
                $ssService = app(\App\Services\SatuSehatService::class);
                if (method_exists($ssService, 'sendCondition')) {
                    $ssService->sendCondition($ssResourceId ?: $recordId);
                }
            } catch (\Throwable $e) {
                return back()->with('success', "Diagnosa {$icdCode} tersimpan, namun pengiriman SATUSEHAT gagal: " . $e->getMessage());
            }
        }

        return back()->with('success', "Diagnosa ICD-10 ({$icdCode}) berhasil disimpan.");
    }
    public function poliklinik_diagnosa_doctor_delete(Request $request)
    {
        $request->validate([
            'record_id' => 'required',
        ]);

        $diagTable = $this->resolvePoliDiagnosaTable();
        if (!$diagTable) {
            return back()->with('error', 'Tabel diagnosa tidak ditemukan.');
        }

        $pk = $this->resolvePoliDiagnosaPk($diagTable);
        DB::table($diagTable)->where($pk, $request->input('record_id'))->delete();

        return back()->with('success', 'Diagnosa berhasil dihapus.');
    }
}
