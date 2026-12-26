<?php

namespace App\Http\Controllers\SatuSehat;

use App\Http\Controllers\Controller;
use App\Services\SatuSehatService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class SatuSehatController extends Controller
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
    public function configPage($akses, $id, Request $request)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $configs = DB::table('ss_config')->orderBy('ss_faskes_name')->get();
        $selectedCode = $request->get('faskes_code') ?: ($configs->first()->ss_faskes_code ?? '');
        $activeConfig = $configs->firstWhere('ss_faskes_code', $selectedCode);

        return view('app-satusehat.config', compact('akses', 'id', 'configs', 'activeConfig'));
    }

    public function saveConfig($akses, $id, Request $request)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $data = $request->validate([
            'ss_faskes_code'     => 'required|string|max:30',
            'ss_faskes_name'     => 'required|string|max:150',
            'ss_environment'     => 'required|in:staging,production',
            'ss_organization_id' => 'required|string|max:100',
            'ss_client_id'       => 'required|string|max:255',
            'ss_client_secret'   => 'nullable|string',
            'ss_auth_url'        => 'required|string|max:255',
            'ss_base_url'        => 'required|string|max:255',
            'ss_consent_url'     => 'nullable|string|max:255',
            'ss_status'          => 'required|in:0,1',
        ]);

        $existing = DB::table('ss_config')->where('ss_faskes_code', $data['ss_faskes_code'])->first();
        $secret = !empty($data['ss_client_secret'])
            ? $data['ss_client_secret']
            : ($existing->ss_client_secret ?? '');

        DB::table('ss_config')->updateOrInsert(
            ['ss_faskes_code' => $data['ss_faskes_code']],
            [
                'ss_faskes_name'     => $data['ss_faskes_name'],
                'ss_environment'     => $data['ss_environment'],
                'ss_organization_id' => $data['ss_organization_id'],
                'ss_client_id'       => $data['ss_client_id'],
                'ss_client_secret'   => $secret,
                'ss_auth_url'        => $data['ss_auth_url'],
                'ss_base_url'        => $data['ss_base_url'],
                'ss_consent_url'     => $data['ss_consent_url'] ?? 'https://api-satusehat-stg.dto.kemkes.go.id/consent/v1',
                'ss_status'          => (int) $data['ss_status'],
                'updated_at'         => Carbon::now(),
                'created_at'         => $existing->created_at ?? Carbon::now(),
            ]
        );

        return back()->with('success', 'Konfigurasi SATUSEHAT berhasil disimpan.');
    }

    public function generateToken($akses, $id, Request $request, SatuSehatService $service)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $faskesCode = (string) $request->input('ss_faskes_code');
        $token = $service->getAccessToken($faskesCode, true);

        if (!$token) {
            return back()->with('error', 'Gagal mengambil token OAuth2. Periksa Client ID, Client Secret, dan Auth URL di ss_api_log.');
        }

        return back()->with('success', 'Access Token SATUSEHAT berhasil diperbarui.');
    }

    public function masterMappingPage($akses, $id, Request $request)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $faskesCode = (string) ($request->get('faskes_code') ?? '');

        $organizations = DB::table('ss_organization')
            ->when($faskesCode !== '', fn($q) => $q->where('ss_faskes_code', $faskesCode))
            ->orderBy('internal_unit_name')
            ->get();

        $locations = DB::table('ss_location')
            ->when($faskesCode !== '', fn($q) => $q->where('ss_faskes_code', $faskesCode))
            ->orderBy('internal_room_name')
            ->get();

        $practitioners = DB::table('ss_practitioner')->orderBy('doctor_name')->limit(100)->get();
        $patients = DB::table('ss_patient')->orderByDesc('updated_at')->limit(100)->get();
        $terminologies = DB::table('ss_terminology_map')->orderBy('domain_type')->orderBy('internal_item_name')->limit(100)->get();

        return view('app-satusehat.mapping', compact(
            'akses',
            'id',
            'faskesCode',
            'organizations',
            'locations',
            'practitioners',
            'patients',
            'terminologies'
        ));
    }

    public function lookupIhs($akses, $id, Request $request, SatuSehatService $service)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $type = $request->input('type'); // practitioner | patient
        $faskesCode = (string) $request->input('ss_faskes_code');

        if ($type === 'practitioner') {
            $row = DB::table('ss_practitioner')->where('id_ss_practitioner', $request->input('target_id'))->first();
            if ($row && $row->nik) {
                $ihsId = $service->lookupPractitionerByNik($faskesCode, $row->nik);
                DB::table('ss_practitioner')->where('id_ss_practitioner', $row->id_ss_practitioner)->update([
                    'ihs_practitioner_id' => $ihsId,
                    'sync_status'         => $ihsId ? 1 : 0,
                    'last_synced_at'      => Carbon::now(),
                    'updated_at'          => Carbon::now(),
                ]);
            }
        } elseif ($type === 'patient') {
            $row = DB::table('ss_patient')->where('id_ss_patient', $request->input('target_id'))->first();
            if ($row && $row->nik) {
                $ihsId = $service->lookupPatientByNik($faskesCode, $row->nik);
                DB::table('ss_patient')->where('id_ss_patient', $row->id_ss_patient)->update([
                    'ihs_patient_id' => $ihsId,
                    'sync_status'    => $ihsId ? 1 : 0,
                    'last_synced_at' => Carbon::now(),
                    'updated_at'     => Carbon::now(),
                ]);
            }
        }

        return back()->with('success', 'Proses lookup IHS selesai dijalankan.');
    }

    public function kirimEncounter($akses, $id, Request $request, SatuSehatService $service)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $idEnc = (int) $request->input('id_ss_encounter');
        $res = $service->sendEncounter($idEnc);

        return $res['ok']
            ? back()->with('success', $res['message'])
            : back()->with('error', 'Gagal kirim Encounter: ' . $res['message']);
    }

    public function logsPage($akses, $id, Request $request)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $queues = DB::table('ss_sync_queue')
            ->orderByRaw("FIELD(queue_status, 'failed', 'dead', 'waiting', 'processing', 'completed')")
            ->orderBy('priority')
            ->limit(100)
            ->get();

        $logs = DB::table('ss_api_log')
            ->orderByDesc('id_ss_log')
            ->limit(100)
            ->get();

        return view('app-satusehat.logs', compact('akses', 'id', 'queues', 'logs'));
    }
    // ENCOUNTER
    public function menu_satu_sehat_encounter(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $configs = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->where('ss_status', 1)->orderBy('ss_faskes_name')->get()
            : collect();

        $selectedFaskes = strtoupper(trim((string) ($request->get('faskes_code') ?: ($configs->first()->ss_faskes_code ?? ''))));
        $today          = Carbon::now()->toDateString();

        // Kompatibel dengan parameter lama `tanggal` sekaligus mendukung `start_date` & `end_date`
        $legacyDate = trim((string) $request->get('tanggal', ''));
        $startDate  = trim((string) ($request->get('start_date') ?: ($legacyDate ?: $today)));
        $endDate    = trim((string) ($request->get('end_date') ?: ($legacyDate ?: $startDate ?: $today)));

        if ($startDate !== '' && $endDate !== '' && $startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $filterStatus = strtolower(trim((string) ($request->get('sync_status') ?? '')));
        $search       = trim((string)$request->get('search', ''));

        $encounters = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter as e')
            ->leftJoin('ss_patient as p', function ($join) {
                $join->on('p.no_rm', '=', 'e.no_rm');
            })
            ->leftJoin('ss_practitioner as d', function ($join) {
                $join->on('d.ihs_practitioner_id', '=', 'e.ihs_practitioner_id');
            })
            ->leftJoin('ss_location as l', function ($join) {
                $join->on('l.ihs_location_id', '=', 'e.ihs_location_id');
            })
            ->select(
                'e.*',
                'p.patient_name',
                'p.nik as patient_nik',
                'd.doctor_name',
                'd.nik as doctor_nik',
                'l.internal_room_name'
            )
            ->when($selectedFaskes !== '', function ($q) use ($selectedFaskes) {
                $q->whereRaw('UPPER(TRIM(e.ss_faskes_code)) = ?', [$selectedFaskes]);
            })
            ->when($startDate !== '', function ($q) use ($startDate) {
                $q->whereDate('e.period_start', '>=', $startDate);
            })
            ->when($endDate !== '', function ($q) use ($endDate) {
                $q->whereDate('e.period_start', '<=', $endDate);
            })
            ->when($filterStatus !== '', function ($q) use ($filterStatus) {
                $q->whereRaw('LOWER(TRIM(e.sync_status)) = ?', [$filterStatus]);
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('e.no_registrasi', 'like', "\%{$search}%")
                        ->orWhere('e.no_rm', 'like', "%{$search}%")
                        ->orWhere('e.ihs_patient_id', 'like', "%{$search}%")
                        ->orWhere('e.ihs_encounter_id', 'like', "%{$search}%")
                        ->orWhere('p.patient_name', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('e.period_start')
            ->orderByDesc('e.id_ss_encounter')
            ->limit(200)
            ->get()
            : collect();

        $patients = Schema::hasTable('ss_patient')
            ? DB::table('ss_patient')
            ->whereNotNull('ihs_patient_id')
            ->where('ihs_patient_id', '!=', '')
            ->orderBy('patient_name')
            ->limit(200)
            ->get()
            : collect();

        $practitioners = Schema::hasTable('ss_practitioner')
            ? DB::table('ss_practitioner')
            ->whereNotNull('ihs_practitioner_id')
            ->where('ihs_practitioner_id', '!=', '')
            ->orderBy('doctor_name')
            ->limit(200)
            ->get()
            : collect();

        $locations = Schema::hasTable('ss_location')
            ? DB::table('ss_location')
            ->whereNotNull('ihs_location_id')
            ->where('ihs_location_id', '!=', '')
            ->when($selectedFaskes !== '', function ($q) use ($selectedFaskes) {
                $q->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$selectedFaskes]);
            })
            ->orderBy('internal_room_name')
            ->limit(200)
            ->get()
            : collect();

        $latestLogs = Schema::hasTable('ss_api_log')
            ? DB::table('ss_api_log')
            ->where('resource_type', 'Encounter')
            ->when($selectedFaskes !== '', function ($q) use ($selectedFaskes) {
                $q->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$selectedFaskes]);
            })
            ->orderByDesc('id_ss_log')
            ->limit(10)
            ->get()
            : collect();

        $cntTotal   = $encounters->count();
        $cntSuccess = $encounters->where('sync_status', 'success')->count();
        $cntPending = $encounters->whereIn('sync_status', ['pending', 'queued'])->count();
        $cntFailed  = $encounters->where('sync_status', 'failed')->count();

        return view('app-satu-sehat.menu.menu-encounter', [
            'akses'          => $akses,
            'code'           => $id,
            'configs'        => $configs,
            'selectedFaskes' => $selectedFaskes,
            'startDate'      => $startDate,
            'endDate'        => $endDate,
            'filterDate'     => $startDate,
            'filterStatus'   => $filterStatus,
            'filterSearch'   => $search,
            'encounters'     => $encounters,
            'patients'       => $patients,
            'practitioners'  => $practitioners,
            'locations'      => $locations,
            'latestLogs'     => $latestLogs,
            'cntTotal'       => $cntTotal,
            'cntSuccess'     => $cntSuccess,
            'cntPending'     => $cntPending,
            'cntFailed'      => $cntFailed,
        ]);
    }
    public function menu_satu_sehat_encounter_store(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $data = $request->validate([
            'ss_faskes_code'      => 'required|string|max:30',
            'no_registrasi'       => 'required|string|max:60',
            'no_rm'               => 'required|string|max:50',
            'ihs_patient_id'      => 'required|string|max:100',
            'ihs_practitioner_id' => 'required|string|max:100',
            'ihs_location_id'     => 'required|string|max:100',
            'encounter_class'     => 'required|in:AMB,IMP,EMER',
            'encounter_status'    => 'required|in:arrived,in-progress,finished,cancelled',
            'period_start'        => 'required|date',
            'period_end'          => 'nullable|date',
        ]);

        $faskesCode = strtoupper(trim($data['ss_faskes_code']));
        $noReg      = trim($data['no_registrasi']);

        $existing = DB::table('ss_encounter')->where('no_registrasi', $noReg)->first();

        DB::table('ss_encounter')->updateOrInsert(
            ['no_registrasi' => $noReg],
            [
                'ss_faskes_code'      => $faskesCode,
                'no_rm'               => trim($data['no_rm']),
                'ihs_patient_id'      => trim($data['ihs_patient_id']),
                'ihs_practitioner_id' => trim($data['ihs_practitioner_id']),
                'ihs_location_id'     => trim($data['ihs_location_id']),
                'encounter_class'     => $data['encounter_class'],
                'encounter_status'    => $data['encounter_status'],
                'period_start'        => Carbon::parse($data['period_start']),
                'period_end'          => !empty($data['period_end']) ? Carbon::parse($data['period_end']) : null,
                'sync_status'         => ($existing && !empty($existing->sync_status)) ? $existing->sync_status : 'pending',
                'updated_at'          => Carbon::now(),
                'created_at'          => ($existing && !empty($existing->created_at)) ? $existing->created_at : Carbon::now(),
            ]
        );

        if ($request->boolean('kirim_langsung')) {
            $row = DB::table('ss_encounter')->where('no_registrasi', $noReg)->first();
            if ($row) {
                $res = $this->pushEncounterToSatuSehat((int)$row->id_ss_encounter);
                return back()->with(
                    $res['ok'] ? 'success' : 'error',
                    $res['ok']
                        ? 'Encounter tersimpan & berhasil dikirim (' . $res['ihs_encounter_id'] . ').'
                        : 'Encounter tersimpan, namun gagal kirim: ' . $res['message']
                );
            }
        }

        return back()->with('success', 'Data Encounter (' . $noReg . ') berhasil disimpan ke antrean.');
    }
    public function menu_satu_sehat_encounter_send(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $idEnc = (int) $request->input('id_ss_encounter');
        $res = $this->pushEncounterToSatuSehat($idEnc);

        return back()->with(
            $res['ok'] ? 'success' : 'error',
            $res['ok']
                ? 'Encounter berhasil dikirim ke SATUSEHAT (IHS ID: ' . $res['ihs_encounter_id'] . ').'
                : 'Gagal mengirim Encounter: ' . $res['message']
        );
    }
    public function menu_satu_sehat_encounter_finish(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $idEnc = (int)$request->input('id_ss_encounter');
        $enc = DB::table('ss_encounter')->where('id_ss_encounter', $idEnc)->first();

        if (!$enc) {
            return back()->with('error', 'Data Encounter tidak ditemukan.');
        }

        if (empty($enc->ihs_encounter_id)) {
            return back()->with('error', 'Encounter belum memiliki IHS Encounter ID. Kirim Encounter terlebih dahulu.');
        }

        $periodEnd = !empty($request->input('period_end'))
            ? Carbon::parse($request->input('period_end'))
            : Carbon::now();

        DB::table('ss_encounter')
            ->where('id_ss_encounter', $idEnc)
            ->update([
                'encounter_status' => 'finished',
                'period_end'       => $periodEnd,
                'updated_at'       => Carbon::now(),
            ]);

        $res = $this->pushEncounterToSatuSehat($idEnc);

        return back()->with(
            $res['ok'] ? 'success' : 'error',
            $res['ok']
                ? 'Status Encounter diperbarui menjadi FINISHED di SATUSEHAT.'
                : 'Gagal update status finished: ' . $res['message']
        );
    }
    public function menu_satu_sehat_encounter_send_batch(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        if (!Schema::hasTable('ss_encounter')) {
            return back()->with('error', 'Tabel ss_encounter tidak ditemukan.');
        }

        $request->validate([
            'batch_mode'           => 'required|in:selected,date_range,all',
            'selected_encounters'  => 'nullable|array',
            'selected_encounters.*' => 'integer',
            'start_date'           => 'nullable|date',
            'end_date'             => 'nullable|date',
            'faskes_code'          => 'nullable|string|max:50',
            'only_unsent'          => 'nullable',
        ]);

        if (!class_exists(\App\Services\SatuSehatService::class)) {
            return back()->with('error', 'Layanan SatuSehatService belum tersedia.');
        }

        $ssService = app(\App\Services\SatuSehatService::class);
        if (!method_exists($ssService, 'sendEncounter')) {
            return back()->with('error', 'Method sendEncounter pada SatuSehatService belum tersedia.');
        }

        $mode       = (string) $request->input('batch_mode', 'selected');
        $onlyUnsent = $request->has('only_unsent') ? $request->boolean('only_unsent') : true;
        $faskesCode = trim((string)$request->input('faskes_code', ''));

        $query = DB::table('ss_encounter');

        if ($faskesCode !== '') {
            $query->where('ss_faskes_code', $faskesCode);
        }

        if ($mode === 'selected') {
            $ids = collect($request->input('selected_encounters', []))
                ->map(fn($v) => (int)$v)
                ->filter(fn($v) => $v > 0)
                ->unique()
                ->values()
                ->all();

            if (empty($ids)) {
                return back()->with('error', 'Pilih minimal 1 data Encounter terlebih dahulu untuk dikirim ke SATUSEHAT.');
            }

            $query->whereIn('id_ss_encounter', $ids);
        } elseif ($mode === 'date_range') {
            $startDate = trim((string)$request->input('start_date', ''));
            $endDate   = trim((string)$request->input('end_date', ''));

            if ($startDate === '' && $endDate === '') {
                return back()->with('error', 'Isi Tanggal Awal atau Tanggal Akhir untuk kirim berdasarkan rentang tanggal.');
            }

            if ($startDate !== '') {
                $query->whereDate('period_start', '>=', $startDate);
            }
            if ($endDate !== '') {
                $query->whereDate('period_start', '<=', $endDate);
            }
        }

        if ($onlyUnsent) {
            $query->where(function ($q) {
                $q->whereNull('ihs_encounter_id')
                    ->orWhere('ihs_encounter_id', '')
                    ->orWhereIn(DB::raw('LOWER(COALESCE(sync_status, "pending"))'), ['pending', 'queued', 'failed', 'draft', '']);
            });
        }

        $rows = $query->orderBy('id_ss_encounter')->limit(200)->get();

        if ($rows->isEmpty()) {
            return back()->with('error', 'Tidak ada data Encounter yang memenuhi kriteria pengiriman batch.');
        }

        $okCount   = 0;
        $failCount = 0;
        $errors    = [];

        foreach ($rows as $row) {
            $encId = (int)$row->id_ss_encounter;
            try {
                $ssService->sendEncounter($encId);
                $okCount++;
            } catch (\Throwable $e) {
                $failCount++;
                DB::table('ss_encounter')
                    ->where('id_ss_encounter', $encId)
                    ->update([
                        'sync_status'        => 'failed',
                        'last_error_message' => $e->getMessage(),
                        'updated_at'         => Carbon::now(),
                    ]);

                if (count($errors) < 5) {
                    $errors[] = "{$row->no_registrasi}: {$e->getMessage()}";
                }
            }
        }

        $msg = "Proses batch Encounter selesai: {$okCount} berhasil terkirim";
        if ($failCount > 0) {
            $msg .= ", {$failCount} gagal";
            if (!empty($errors)) {
                $msg .= " (" . implode('; ', $errors) . ")";
            }
            return back()->with('error', $msg);
        }

        return back()->with('success', $msg . ".");
    }
    protected function pushEncounterToSatuSehat($idSsEncounter)
    {
        $idSsEncounter = (int) $idSsEncounter;
        $enc = DB::table('ss_encounter')->where('id_ss_encounter', $idSsEncounter)->first();
        if (!$enc) {
            return ['ok' => false, 'message' => 'Data ss_encounter tidak ditemukan'];
        }

        $cfg = DB::table('ss_config')
            ->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [strtoupper(trim($enc->ss_faskes_code))])
            ->where('ss_status', 1)
            ->first();

        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi ss_config tidak aktif untuk faskes ' . $enc->ss_faskes_code];
        }

        if (empty($enc->ihs_patient_id) || empty($enc->ihs_practitioner_id) || empty($enc->ihs_location_id)) {
            $msg = 'IHS Patient / Practitioner / Location belum lengkap';
            DB::table('ss_encounter')->where('id_ss_encounter', $idSsEncounter)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $tokenValid = !empty($cfg->ss_access_token)
            && !empty($cfg->ss_token_expired_at)
            && Carbon::parse($cfg->ss_token_expired_at)->subMinute()->isFuture();

        if (!$tokenValid) {
            try {
                $tokenUrl = rtrim($cfg->ss_auth_url, '/') . '/accesstoken?grant_type=client_credentials';
                $tokRes = Http::asForm()->timeout(25)->post($tokenUrl, [
                    'client_id'     => $cfg->ss_client_id,
                    'client_secret' => $cfg->ss_client_secret,
                ]);
                $tokJson = $tokRes->json();
                if (!$tokRes->successful() || empty($tokJson['access_token'])) {
                    return ['ok' => false, 'message' => 'Token OAuth2 tidak valid dan gagal di-refresh'];
                }
                $expAt = Carbon::now()->addSeconds(max(60, (int) ($tokJson['expires_in'] ?? 3500)));
                DB::table('ss_config')->where('id_ss_config', $cfg->id_ss_config)->update([
                    'ss_access_token'     => $tokJson['access_token'],
                    'ss_token_expired_at' => $expAt,
                    'updated_at'          => Carbon::now(),
                ]);
                $cfg->ss_access_token = $tokJson['access_token'];
            } catch (\Throwable $e) {
                return ['ok' => false, 'message' => 'Gagal refresh token OAuth2: ' . $e->getMessage()];
            }
        }

        $patient = DB::table('ss_patient')->where('no_rm', $enc->no_rm)->first();
        $pract   = DB::table('ss_practitioner')->where('ihs_practitioner_id', $enc->ihs_practitioner_id)->first();
        $loc     = DB::table('ss_location')->where('ihs_location_id', $enc->ihs_location_id)->first();

        switch ($enc->encounter_class) {
            case 'IMP':
                $classDisplay = 'inpatient encounter';
                break;
            case 'EMER':
                $classDisplay = 'emergency';
                break;
            default:
                $classDisplay = 'ambulatory';
                break;
        }

        $encounterStatus = !empty($enc->encounter_status) ? trim($enc->encounter_status) : 'arrived';
        $encounterClass  = !empty($enc->encounter_class) ? trim($enc->encounter_class) : 'AMB';
        $patientDisplay  = ($patient && !empty($patient->patient_name)) ? trim($patient->patient_name) : trim($enc->no_rm);
        $practDisplay    = ($pract && !empty($pract->doctor_name)) ? trim($pract->doctor_name) : 'Practitioner';
        $locDisplay      = ($loc && !empty($loc->internal_room_name)) ? trim($loc->internal_room_name) : 'Location';

        $startIso = Carbon::parse($enc->period_start)->toIso8601String();
        $endIso   = !empty($enc->period_end) ? Carbon::parse($enc->period_end)->toIso8601String() : null;

        $statusHistory = [
            [
                'status' => $encounterStatus,
                'period' => [
                    'start' => $startIso,
                ],
            ],
        ];

        if ($endIso !== null) {
            $statusHistory[0]['period']['end'] = $endIso;
        }

        $payload = [
            'resourceType' => 'Encounter',
            'status'       => $encounterStatus,
            'class'        => [
                'system'  => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                'code'    => $encounterClass,
                'display' => $classDisplay,
            ],
            'subject' => [
                'reference' => 'Patient/' . trim($enc->ihs_patient_id),
                'display'   => $patientDisplay,
            ],
            'participant' => [
                [
                    'type' => [
                        [
                            'coding' => [
                                [
                                    'system'  => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                    'code'    => 'ATND',
                                    'display' => 'attender',
                                ],
                            ],
                        ],
                    ],
                    'individual' => [
                        'reference' => 'Practitioner/' . trim($enc->ihs_practitioner_id),
                        'display'   => $practDisplay,
                    ],
                ],
            ],
            'period' => [
                'start' => $startIso,
            ],
            'location' => [
                [
                    'location' => [
                        'reference' => 'Location/' . trim($enc->ihs_location_id),
                        'display'   => $locDisplay,
                    ],
                ],
            ],
            'statusHistory' => $statusHistory,
            'serviceProvider' => [
                'reference' => 'Organization/' . trim($cfg->ss_organization_id),
            ],
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/encounter/' . trim($cfg->ss_organization_id),
                    'value'  => trim($enc->no_registrasi),
                ],
            ],
        ];

        if ($endIso !== null) {
            $payload['period']['end'] = $endIso;
        }

        $isUpdate = !empty($enc->ihs_encounter_id);
        if ($isUpdate) {
            $payload['id'] = trim($enc->ihs_encounter_id);
            $endpoint = rtrim($cfg->ss_base_url, '/') . '/Encounter/' . urlencode(trim($enc->ihs_encounter_id));
            $method   = 'PUT';
        } else {
            $endpoint = rtrim($cfg->ss_base_url, '/') . '/Encounter';
            $method   = 'POST';
        }

        $startMs = (int) round(microtime(true) * 1000);

        try {
            $httpClient = Http::withToken($cfg->ss_access_token)
                ->acceptJson()
                ->contentType('application/json')
                ->timeout(30);

            $response = $isUpdate
                ? $httpClient->put($endpoint, $payload)
                : $httpClient->post($endpoint, $payload);

            $durationMs = (int) round(microtime(true) * 1000) - $startMs;
            $json = $response->json();

            if (Schema::hasTable('ss_api_log')) {
                DB::table('ss_api_log')->insert([
                    'ss_faskes_code'   => $enc->ss_faskes_code,
                    'no_registrasi'    => $enc->no_registrasi,
                    'resource_type'    => 'Encounter',
                    'http_method'      => $method,
                    'endpoint_url'     => $endpoint,
                    'http_status_code' => $response->status(),
                    'request_payload'  => json_encode($payload, JSON_UNESCAPED_SLASHES),
                    'response_payload' => $response->body(),
                    'duration_ms'      => $durationMs,
                    'triggered_by'     => (string) (auth()->id() ?: 'system'),
                    'created_at'       => Carbon::now(),
                    'updated_at'       => Carbon::now(),
                ]);
            }

            if ($response->successful()) {
                $ihsEncId = data_get($json, 'id') ?: $enc->ihs_encounter_id;

                DB::table('ss_encounter')->where('id_ss_encounter', $idSsEncounter)->update([
                    'ihs_encounter_id'   => $ihsEncId,
                    'sync_status'        => 'success',
                    'last_error_message' => null,
                    'synced_at'          => Carbon::now(),
                    'updated_at'         => Carbon::now(),
                ]);

                if (!empty($ihsEncId) && Schema::hasTable('ss_clinical_resource')) {
                    DB::table('ss_clinical_resource')
                        ->where('no_registrasi', $enc->no_registrasi)
                        ->whereNull('ihs_encounter_id')
                        ->update(['ihs_encounter_id' => $ihsEncId]);
                }

                return ['ok' => true, 'ihs_encounter_id' => $ihsEncId, 'message' => 'Berhasil'];
            }

            $errMsg = data_get($json, 'issue.0.diagnostics')
                ?: data_get($json, 'issue.0.details.text')
                ?: ('HTTP ' . $response->status());

            DB::table('ss_encounter')->where('id_ss_encounter', $idSsEncounter)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $errMsg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);

            return ['ok' => false, 'message' => $errMsg];
        } catch (\Throwable $e) {
            $errMsg = 'Exception: ' . $e->getMessage();
            DB::table('ss_encounter')->where('id_ss_encounter', $idSsEncounter)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $errMsg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);

            return ['ok' => false, 'message' => $errMsg];
        }
    }
    // DIAGNOSA
    protected function resolveConditionTargetTable(): ?string
    {
        if (Schema::hasTable('ss_condition')) {
            return 'ss_condition';
        }
        if (Schema::hasTable('ss_clinical_resource')) {
            return 'ss_clinical_resource';
        }
        return null;
    }
    protected function resolvePrimaryKeyColumn(string $tableName): string
    {
        foreach (['id_ss_condition', 'id_ss_clinical', 'id_ss_clinical_resource', 'id'] as $candidate) {
            if (Schema::hasColumn($tableName, $candidate)) {
                return $candidate;
            }
        }

        $columns = Schema::getColumnListing($tableName);
        foreach ($columns as $col) {
            if (str_starts_with(strtolower((string) $col), 'id')) {
                return $col;
            }
        }

        return (string) ($columns[0] ?? 'id_ss_clinical');
    }
    protected function buildFhirConditionPayload(object $row, string $orgId): array
    {
        $icdCode    = strtoupper(trim((string) ($row->icd10_code ?? $row->kode_icd10 ?? $row->code ?? 'Z00.0')));
        $icdDisplay = trim((string) ($row->icd10_display ?? $row->nama_diagnosa ?? $row->display ?? 'General medical examination'));
        $clinStatus = strtolower(trim((string) ($row->clinical_status ?? 'active')));
        if (!in_array($clinStatus, ['active', 'recurrence', 'relapse', 'inactive', 'remission', 'resolved'], true)) {
            $clinStatus = 'active';
        }

        $clinDisplayMap = [
            'active'     => 'Active',
            'recurrence' => 'Recurrence',
            'relapse'    => 'Relapse',
            'inactive'   => 'Inactive',
            'remission'  => 'Remission',
            'resolved'   => 'Resolved',
        ];

        $catCode    = strtolower(trim((string) ($row->category_code ?? 'encounter-diagnosis')));
        $catDisplay = $catCode === 'problem-list-item' ? 'Problem List Item' : 'Encounter Diagnosis';

        $ihsPatientId   = trim((string) ($row->ihs_patient_id ?? ''));
        $ihsEncounterId = trim((string) ($row->ihs_encounter_id ?? ''));
        $patientName    = trim((string) ($row->patient_name ?? $row->no_rm ?? 'Patient'));

        $payload = [
            'resourceType' => 'Condition',
            'clinicalStatus' => [
                'coding' => [
                    [
                        'system'  => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                        'code'    => $clinStatus,
                        'display' => $clinDisplayMap[$clinStatus] ?? 'Active',
                    ],
                ],
            ],
            'category' => [
                [
                    'coding' => [
                        [
                            'system'  => 'http://terminology.hl7.org/CodeSystem/condition-category',
                            'code'    => $catCode,
                            'display' => $catDisplay,
                        ],
                    ],
                ],
            ],
            'code' => [
                'coding' => [
                    [
                        'system'  => 'http://hl7.org/fhir/sid/icd-10',
                        'code'    => $icdCode,
                        'display' => $icdDisplay,
                    ],
                ],
                'text' => $icdDisplay,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => $patientName,
            ],
            'encounter' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
                'display'   => 'Kunjungan ' . ($row->no_registrasi ?? $ihsEncounterId),
            ],
            'recordedDate' => !empty($row->recorded_date)
                ? Carbon::parse($row->recorded_date)->toIso8601String()
                : Carbon::now()->toIso8601String(),
        ];

        if (!empty($row->note_text ?? '')) {
            $payload['note'] = [
                [
                    'text' => trim((string) $row->note_text),
                ],
            ];
        }

        if (!empty($row->ihs_condition_id ?? '')) {
            $payload['id'] = trim((string)$row->ihs_condition_id);
        }

        return $payload;
    }
    protected function kirimSatuConditionKeFhir(int $recordId, string $tableName): array
    {
        $ssService = app(\App\Services\SatuSehatService::class);
        $pkCol     = $this->resolvePrimaryKeyColumn($tableName);

        $row = DB::table($tableName)->where($pkCol, $recordId)->first();
        if (!$row) {
            return ['ok' => false, 'message' => 'Data diagnosa tidak ditemukan.'];
        }

        $faskesCode = trim((string) ($row->ss_faskes_code ?? 'INNOVENTRA MEDICAL HEALTH'));
        $cfg        = $ssService->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi ss_config aktif untuk faskes ' . $faskesCode . ' tidak ditemukan.'];
        }

        $enc = (!empty($row->no_registrasi) && Schema::hasTable('ss_encounter'))
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $noRm = trim((string) ($row->no_rm ?? ($enc->no_rm ?? '')));
        $pat  = ($noRm !== '' && Schema::hasTable('ss_patient'))
            ? DB::table('ss_patient')->where('no_rm', $noRm)->first()
            : null;

        $ihsPatientId   = trim((string) ($row->ihs_patient_id ?? ($enc->ihs_patient_id ?? ($pat->ihs_patient_id ?? ''))));
        $ihsEncounterId = trim((string) ($row->ihs_encounter_id ?? ($enc->ihs_encounter_id ?? '')));

        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            $msg       = 'IHS Patient ID atau IHS Encounter ID belum tersedia. Kirim Encounter ke SATUSEHAT terlebih dahulu.';
            $errUpdate = ['updated_at' => Carbon::now()];
            if (Schema::hasColumn($tableName, 'sync_status')) {
                $errUpdate['sync_status'] = 'failed';
            }
            if (Schema::hasColumn($tableName, 'last_error_message')) {
                $errUpdate['last_error_message'] = $msg;
            }
            if (Schema::hasColumn($tableName, 'retry_count')) {
                $errUpdate['retry_count'] = DB::raw('retry_count + 1');
            }
            DB::table($tableName)->where($pkCol, $recordId)->update($errUpdate);

            return ['ok' => false, 'message' => $msg];
        }

        $enriched = (object) array_merge((array)$row, [
            'ihs_patient_id'   => $ihsPatientId,
            'ihs_encounter_id' => $ihsEncounterId,
            'no_rm'            => $noRm,
            'patient_name'     => $pat->patient_name ?? $noRm,
        ]);

        $orgId             = trim((string) ($cfg->ss_organization_id ?? ''));
        $payload           = $this->buildFhirConditionPayload($enriched, $orgId);
        $existingIhsCondId = trim((string) ($row->ihs_condition_id ?? ''));

        if ($existingIhsCondId !== '') {
            $res = $ssService->requestFhir(
                $faskesCode,
                'PUT',
                'Condition/' . urlencode($existingIhsCondId),
                $payload,
                $row->no_registrasi ?? null,
                'Condition'
            );
        } else {
            $res = $ssService->requestFhir(
                $faskesCode,
                'POST',
                'Condition',
                $payload,
                $row->no_registrasi ?? null,
                'Condition'
            );
        }

        if (!empty($res['ok'])) {
            $newCondId = trim((string) (data_get($res['data'], 'id') ?: $existingIhsCondId));
            $okUpdate  = ['updated_at' => Carbon::now()];

            if (Schema::hasColumn($tableName, 'ihs_patient_id')) {
                $okUpdate['ihs_patient_id'] = $ihsPatientId;
            }
            if (Schema::hasColumn($tableName, 'ihs_encounter_id')) {
                $okUpdate['ihs_encounter_id'] = $ihsEncounterId;
            }
            if (Schema::hasColumn($tableName, 'ihs_condition_id') && $newCondId !== '') {
                $okUpdate['ihs_condition_id'] = $newCondId;
            }
            if (Schema::hasColumn($tableName, 'fhir_id') && $newCondId !== '') {
                $okUpdate['fhir_id'] = $newCondId;
            }
            if (Schema::hasColumn($tableName, 'sync_status')) {
                $okUpdate['sync_status'] = 'success';
            }
            if (Schema::hasColumn($tableName, 'last_error_message')) {
                $okUpdate['last_error_message'] = null;
            }
            if (Schema::hasColumn($tableName, 'synced_at')) {
                $okUpdate['synced_at'] = Carbon::now();
            }

            DB::table($tableName)->where($pkCol, $recordId)->update($okUpdate);

            return [
                'ok'               => true,
                'ihs_condition_id' => $newCondId,
                'message'          => 'Condition berhasil dikirim ke SATUSEHAT (ID: ' . $newCondId . ').',
            ];
        }

        $errMsg     = (string) ($res['error'] ?? 'Gagal mengirim Condition ke SATUSEHAT');
        $failUpdate = ['updated_at' => Carbon::now()];

        if (Schema::hasColumn($tableName, 'sync_status')) {
            $failUpdate['sync_status'] = 'failed';
        }
        if (Schema::hasColumn($tableName, 'last_error_message')) {
            $failUpdate['last_error_message'] = $errMsg;
        }
        if (Schema::hasColumn($tableName, 'retry_count')) {
            $failUpdate['retry_count'] = DB::raw('retry_count + 1');
        }

        DB::table($tableName)->where($pkCol, $recordId)->update($failUpdate);

        return ['ok' => false, 'message' => $errMsg];
    }
    // DIAGNOSA
    public function menu_satu_sehat_diagnosa(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $configs = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->where('ss_status', 1)->orderBy('ss_faskes_name')->get()
            : collect();

        $cfg = $configs->first();

        $selectedFaskes = strtoupper(trim((string) ($request->get('faskes_code') ?: ($cfg->ss_faskes_code ?? ''))));
        $today          = Carbon::now()->toDateString();
        $legacyDate     = trim((string) $request->get('tanggal', ''));
        $startDate      = trim((string) ($request->get('start_date') ?: ($legacyDate ?: $today)));
        $endDate        = trim((string) ($request->get('end_date') ?: ($legacyDate ?: $startDate ?: $today)));

        if ($startDate !== '' && $endDate !== '' && $startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $filterStatus = strtolower(trim((string) ($request->get('sync_status') ?? '')));
        $filterSearch = trim((string) ($request->get('search', '')));

        $encounters = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter as e')
            ->leftJoin('ss_patient as p', 'p.no_rm', '=', 'e.no_rm')
            ->when($selectedFaskes !== '', function ($q) use ($selectedFaskes) {
                $q->whereRaw('UPPER(TRIM(e.ss_faskes_code)) = ?', [$selectedFaskes]);
            })
            ->select([
                'e.*',
                'p.patient_name',
            ])
            ->orderByDesc('e.id_ss_encounter')
            ->limit(150)
            ->get()
            : collect();

        $targetTable = $this->resolveConditionTargetTable();
        $conditions  = collect();

        $codeCandidates = [
            'code_value',
            'icd10_code',
            'kode_icd10',
            'kd_icd10',
            'icd10',
            'diagnosa_code',
            'kode_diagnosa',
            'code',
        ];

        $displayCandidates = [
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

        $extractIcdFromRow = function ($row) use ($codeCandidates, $displayCandidates): array {
            $arr     = (array)$row;
            $code    = '';
            $display = '';

            foreach ($codeCandidates as $k) {
                if (array_key_exists($k, $arr)) {
                    $val = trim((string)$arr[$k]);
                    if ($val !== '' && $val !== '-' && strtoupper($val) !== 'NULL') {
                        $code = strtoupper($val);
                        break;
                    }
                }
            }

            foreach ($displayCandidates as $k) {
                if (array_key_exists($k, $arr)) {
                    $val = trim((string)$arr[$k]);
                    if ($val !== '' && $val !== '-' && strtoupper($val) !== 'NULL') {
                        $display = $val;
                        break;
                    }
                }
            }

            if ($code === '') {
                foreach (['payload_json', 'fhir_payload', 'request_payload', 'data_json', 'meta_json'] as $jsonCol) {
                    if (!empty($arr[$jsonCol]) && is_string($arr[$jsonCol])) {
                        $decoded = json_decode($arr[$jsonCol], true);
                        if (is_array($decoded)) {
                            $coding = data_get($decoded, 'code.coding.0') ?? [];
                            $cVal   = trim((string) ($coding['code'] ?? data_get($decoded, 'code_value') ?? data_get($decoded, 'icd10_code') ?? ''));
                            $dVal   = trim((string) ($coding['display'] ?? data_get($decoded, 'code.text') ?? data_get($decoded, 'code_display') ?? data_get($decoded, 'icd10_display') ?? ''));
                            if ($cVal !== '' && $cVal !== '-') {
                                $code = strtoupper($cVal);
                            }
                            if ($display === '' && $dVal !== '' && $dVal !== '-') {
                                $display = $dVal;
                            }
                            if ($code !== '') {
                                break;
                            }
                        }
                    }
                }
            }

            return [
                $code !== '' ? $code : '-',
                $display !== '' ? $display : ($code !== '' ? $code : '-'),
            ];
        };

        if ($targetTable) {
            $orderCol = $this->resolvePrimaryKeyColumn($targetTable);
            $qCond    = DB::table($targetTable);

            if ($selectedFaskes !== '' && Schema::hasColumn($targetTable, 'ss_faskes_code')) {
                $qCond->where(function ($q) use ($selectedFaskes) {
                    $q->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$selectedFaskes])
                        ->orWhereNull('ss_faskes_code')
                        ->orWhere('ss_faskes_code', '');
                });
            }

            $rows = $qCond->orderByDesc($orderCol)->limit(500)->get();

            $conditions = $rows->map(function ($row) use ($orderCol, $extractIcdFromRow) {
                [$icdCode, $icdDisplay] = $extractIcdFromRow($row);
                $row->record_id        = $row->{$orderCol} ?? 0;
                $row->icd_code_view    = $icdCode;
                $row->icd_display_view = $icdDisplay;
                $row->cond_id_view     = $row->ihs_condition_id ?? $row->ihs_resource_id ?? $row->fhir_id ?? null;
                $row->status_view      = strtolower(trim((string) ($row->sync_status ?? 'pending')));
                return $row;
            })->values();
        }

        // Lengkapi nama pasien, dokter, dan tanggal registrasi dari medical_registrasi / ss_encounter
        if ($conditions->isNotEmpty()) {
            $noRegs = $conditions->pluck('no_registrasi')->filter()->unique()->values()->all();

            $encMap = Schema::hasTable('ss_encounter') && !empty($noRegs)
                ? DB::table('ss_encounter')
                ->whereIn('no_registrasi', $noRegs)
                ->select('no_registrasi', 'period_start', 'ss_faskes_code')
                ->get()
                ->keyBy('no_registrasi')
                : collect();

            $regMap = collect();
            if (Schema::hasTable('medical_registrasi') && !empty($noRegs)) {
                $docNameCol = Schema::hasTable('medical_master_doctor')
                    ? (Schema::hasColumn('medical_master_doctor', 'nama_lengkap')
                        ? 'nama_lengkap'
                        : (Schema::hasColumn('medical_master_doctor', 'nama') ? 'nama' : null))
                    : null;

                $regQuery = DB::table('medical_registrasi as reg')
                    ->whereIn('reg.no_registrasi', $noRegs);

                if (Schema::hasTable('medical_patient')) {
                    $regQuery->leftJoin('medical_patient as pat', 'pat.id', '=', 'reg.pasien_id');
                }
                if ($docNameCol) {
                    $regQuery->leftJoin('medical_master_doctor as dp', 'dp.id', '=', 'reg.doctor_poli_id')
                        ->leftJoin('medical_master_doctor as dg', 'dg.id', '=', 'reg.doctor_id');
                }

                $regSelects = ['reg.no_registrasi', 'reg.tanggal_registrasi', 'reg.created_at as reg_created_at'];
                if (Schema::hasTable('medical_patient')) {
                    $regSelects[] = 'pat.nama as nama_pasien';
                    $regSelects[] = 'pat.pid as pid_rm';
                }
                if ($docNameCol) {
                    $regSelects[] = DB::raw("COALESCE(dp.`{$docNameCol}`, dg.`{$docNameCol}`, '-') as nama_dokter");
                }

                $regMap = $regQuery->select($regSelects)->get()->keyBy('no_registrasi');
            }

            $conditions = $conditions->map(function ($row) use ($regMap, $encMap) {
                $regKey  = $row->no_registrasi ?? '';
                $regInfo = $regMap->get($regKey);
                $encInfo = $encMap->get($regKey);

                if ($regInfo) {
                    if (empty($row->nama_pasien) && !empty($regInfo->nama_pasien)) {
                        $row->nama_pasien = $regInfo->nama_pasien;
                    }
                    if (empty($row->no_rm) && !empty($regInfo->pid_rm)) {
                        $row->no_rm = $regInfo->pid_rm;
                    }
                    if (empty($row->nama_dokter) && !empty($regInfo->nama_dokter)) {
                        $row->nama_dokter = $regInfo->nama_dokter;
                    }
                }

                $rawDate = $row->recorded_date
                    ?? ($encInfo->period_start ?? null)
                    ?? ($regInfo->tanggal_registrasi ?? null)
                    ?? ($row->created_at ?? null)
                    ?? ($regInfo->reg_created_at ?? null);

                $row->effective_date = $rawDate ? Carbon::parse($rawDate)->toDateString() : null;
                $row->effective_dt   = $rawDate ? Carbon::parse($rawDate)->format('Y-m-d H:i') : '-';
                $row->faskes_view    = strtoupper(trim((string) ($row->ss_faskes_code ?? ($encInfo->ss_faskes_code ?? ''))));

                return $row;
            });
        }

        $registrasiGroups = $conditions
            ->groupBy(function ($row) {
                $reg = trim((string) ($row->no_registrasi ?? ''));
                return $reg !== '' ? $reg : ('RECORD-' . ($row->record_id ?? uniqid()));
            })
            ->map(function ($groupRows, $regKey) {
                $items = $groupRows->values();
                $first = $items->first();

                $totalItems   = $items->count();
                $successItems = $items->where('status_view', 'success')->count();
                $failedItems  = $items->where('status_view', 'failed')->count();

                if ($totalItems > 0 && $successItems === $totalItems) {
                    $groupStatus = 'success';
                } elseif ($failedItems > 0) {
                    $groupStatus = 'failed';
                } else {
                    $groupStatus = 'pending';
                }

                $primaryItem = $items->first(function ($it) {
                    return $it->status_view !== 'success';
                }) ?? $first;

                $effectiveDate = $items->pluck('effective_date')->filter()->sortDesc()->first();
                $effectiveDt   = $items->pluck('effective_dt')->filter(fn($v) => $v !== '-')->sortDesc()->first() ?? '-';

                $allSearchText = mb_strtolower($items->map(function ($it) {
                    return implode(' ', [
                        $it->no_registrasi ?? '',
                        $it->no_rm ?? '',
                        $it->nama_pasien ?? '',
                        $it->patient_name ?? '',
                        $it->nama_dokter ?? '',
                        $it->icd_code_view ?? '',
                        $it->icd_display_view ?? '',
                        $it->cond_id_view ?? '',
                    ]);
                })->implode(' '));

                return (object) [
                    'group_key'      => $regKey,
                    'no_registrasi'  => $first->no_registrasi ?? '-',
                    'no_rm'          => $first->no_rm ?? '-',
                    'nama_pasien'    => $first->nama_pasien ?? ($first->patient_name ?? ''),
                    'nama_dokter'    => $first->nama_dokter ?? ($first->doctor_name ?? '-'),
                    'faskes_view'    => $first->faskes_view ?? '',
                    'effective_date' => $effectiveDate,
                    'effective_dt'   => $effectiveDt,
                    'total_items'    => $totalItems,
                    'success_items'  => $successItems,
                    'failed_items'   => $failedItems,
                    'status_view'    => $groupStatus,
                    'primary_item'   => $primaryItem,
                    'items'          => $items,
                    'search_blob'    => $allSearchText,
                ];
            })
            ->filter(function ($grp) use ($selectedFaskes, $startDate, $endDate, $filterStatus, $filterSearch) {
                if ($selectedFaskes !== '' && $grp->faskes_view !== '' && $grp->faskes_view !== $selectedFaskes) {
                    return false;
                }
                if ($startDate !== '' && !empty($grp->effective_date) && $grp->effective_date < $startDate) {
                    return false;
                }
                if ($endDate !== '' && !empty($grp->effective_date) && $grp->effective_date > $endDate) {
                    return false;
                }
                if ($filterStatus !== '' && $grp->status_view !== $filterStatus) {
                    return false;
                }
                if ($filterSearch !== '' && mb_strpos($grp->search_blob, mb_strtolower($filterSearch)) === false) {
                    return false;
                }
                return true;
            })
            ->sortByDesc(fn($grp) => $grp->effective_dt)
            ->values();

        $recentLogs = Schema::hasTable('ss_api_log')
            ? DB::table('ss_api_log')
            ->where('resource_type', 'Condition')
            ->orderByDesc('id_ss_log')
            ->limit(10)
            ->get()
            : collect();

        $cntTotal   = $registrasiGroups->count();
        $cntSuccess = $registrasiGroups->where('status_view', 'success')->count();
        $cntPending = $registrasiGroups->where('status_view', '!=', 'success')->count();
        $cntFailed  = $registrasiGroups->where('status_view', 'failed')->count();

        return view('app-satu-sehat.menu.menu-diagnosa', [
            'akses'            => $akses,
            'code'             => $id,
            'configs'          => $configs,
            'activeConfig'     => $cfg,
            'selectedFaskes'   => $selectedFaskes,
            'startDate'        => $startDate,
            'endDate'          => $endDate,
            'filterStatus'     => $filterStatus,
            'filterSearch'     => $filterSearch,
            'encounters'       => $encounters,
            'conditions'       => $conditions,
            'registrasiGroups' => $registrasiGroups,
            'recentLogs'       => $recentLogs,
            'targetTable'      => $targetTable,
            'cntTotal'         => $cntTotal,
            'cntSuccess'       => $cntSuccess,
            'cntPending'       => $cntPending,
            'cntFailed'        => $cntFailed,
        ]);
    }
    public function menu_satu_sehat_diagnosa_store(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $targetTable = $this->resolveConditionTargetTable();
        if (!$targetTable) {
            return back()->with('error', 'Tabel ss_condition atau ss_clinical_resource belum tersedia di database.');
        }

        $noRegistrasi = trim((string)$request->input('no_registrasi', ''));
        $icdCode      = strtoupper(trim((string)$request->input('icd10_code', '')));
        $icdDisplay   = trim((string)$request->input('icd10_display', ''));
        $clinStatus   = strtolower(trim((string)$request->input('clinical_status', 'active')));
        $catCode      = strtolower(trim((string)$request->input('category_code', 'encounter-diagnosis')));
        $noteText     = trim((string) $request->input('note_text', ''));
        $kirimFhir    = $request->boolean('kirim_fhir');

        if ($noRegistrasi === '' || $icdCode === '' || $icdDisplay === '') {
            return back()->withInput()->with('error', 'No. Registrasi, Kode ICD-10, dan Nama Diagnosa wajib diisi.');
        }

        $enc = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter')->where('no_registrasi', $noRegistrasi)->first()
            : null;

        if (!$enc) {
            return back()->withInput()->with('error', 'Data Encounter untuk No. Registrasi ' . $noRegistrasi . ' tidak ditemukan di ss_encounter.');
        }

        $cfg        = Schema::hasTable('ss_config') ? DB::table('ss_config')->where('ss_status', 1)->first() : null;
        $faskesCode = $enc->ss_faskes_code ?: ($cfg->ss_faskes_code ?? 'INNOVENTRA MEDICAL HEALTH');

        $insertData = ['updated_at' => Carbon::now()];

        $colMap = [
            'ss_faskes_code'   => $faskesCode,
            'no_registrasi'    => $enc->no_registrasi,
            'no_rm'            => $enc->no_rm,
            'ihs_patient_id'   => $enc->ihs_patient_id,
            'ihs_encounter_id' => $enc->ihs_encounter_id,
            'resource_type'    => 'Condition',
            'code_system'      => 'http://hl7.org/fhir/sid/icd-10',
            'code_value'       => $icdCode,
            'icd10_code'       => $icdCode,
            'kode_icd10'       => $icdCode,
            'code'             => $icdCode,
            'code_display'     => $icdDisplay,
            'display_name'     => $icdDisplay,
            'code_text'        => $icdDisplay,
            'icd10_display'    => $icdDisplay,
            'nama_diagnosa'    => $icdDisplay,
            'display'          => $icdDisplay,
            'clinical_status'  => $clinStatus,
            'category_code'    => $catCode,
            'note_text'        => $noteText !== '' ? $noteText : null,
            'recorded_date'    => Carbon::now(),
            'sync_status'      => 'pending',
            'retry_count'      => 0,
            'created_at'       => Carbon::now(),
        ];

        foreach ($colMap as $col => $val) {
            if (Schema::hasColumn($targetTable, $col)) {
                $insertData[$col] = $val;
            }
        }

        $newId = (int) DB::table($targetTable)->insertGetId($insertData);

        if ($kirimFhir) {
            $res = $this->kirimSatuConditionKeFhir($newId, $targetTable);
            if (!empty($res['ok'])) {
                return back()->with('success', 'Diagnosa ' . $icdCode . ' (' . $icdDisplay . ') tersimpan dan terkirim ke SATUSEHAT (ID: ' . ($res['ihs_condition_id'] ?? '-') . ').');
            }
            return back()->with('error', 'Diagnosa tersimpan di lokal, namun gagal kirim ke SATUSEHAT: ' . ($res['message'] ?? 'Error'));
        }

        return back()->with('success', 'Diagnosa ' . $icdCode . ' (' . $icdDisplay . ') berhasil ditambahkan ke daftar Condition.');
    }
    public function menu_satu_sehat_diagnosa_send(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $targetTable = $this->resolveConditionTargetTable();
        if (!$targetTable) {
            return back()->with('error', 'Tabel ss_condition atau ss_clinical_resource belum tersedia.');
        }

        $recordId = (int)$request->input('record_id', 0);
        if ($recordId <= 0) {
            return back()->with('error', 'ID diagnosa tidak valid.');
        }

        $res = $this->kirimSatuConditionKeFhir($recordId, $targetTable);
        if (!empty($res['ok'])) {
            return back()->with('success', $res['message']);
        }

        return back()->with('error', $res['message'] ?? 'Gagal mengirim Condition ke SATUSEHAT.');
    }
    protected function sinkronDiagnosaKeSsClinicalResource(
        string $faskesCode,
        string $noRegistrasi,
        ?string $ihsEncounterId,
        string $internalRefId,
        string $icdCode,
        string $icdDisplay,
        Carbon $now
    ): ?int {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return null;
        }

        $existing = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $noRegistrasi)
            ->where('resource_type', 'Condition')
            ->where('internal_ref_id', $internalRefId)
            ->first();

        $payload = [
            'ss_faskes_code'   => $faskesCode,
            'no_registrasi'    => $noRegistrasi,
            'ihs_encounter_id' => $ihsEncounterId,
            'resource_type'    => 'Condition',
            'internal_ref_id'  => $internalRefId,
            'code_system'      => 'http://hl7.org/fhir/sid/icd-10',
            'code_value'       => strtoupper(trim($icdCode)),
            'code_display'     => trim($icdDisplay),
            'updated_at'       => $now,
        ];

        if ($existing) {
            DB::table('ss_clinical_resource')
                ->where('id_ss_resource', $existing->id_ss_resource)
                ->update($payload);
            return (int) $existing->id_ss_resource;
        }

        $payload['sync_status']  = 'pending';
        $payload['retry_count']  = 0;
        $payload['created_at']   = $now;

        return (int) DB::table('ss_clinical_resource')->insertGetId($payload);
    }
    protected function identifikasiDiagnosaKeSatuSehat(?string $noRegistrasi = null): int
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return 0;
        }

        $updatedCount = 0;
        $now = Carbon::now();

        // Cari tabel asal diagnosa poliklinik yang memiliki kolom ICD-10
        foreach (['medical_poli_diagnosa', 'poliklinik_diagnosa', 'medical_pemeriksaan'] as $srcTable) {
            if (!Schema::hasTable($srcTable)) {
                continue;
            }

            $cols = Schema::getColumnListing($srcTable);
            $codeCol = collect(['icd10_code', 'kode_icd10', 'kd_icd10', 'icd10', 'diagnosa_code', 'code'])
                ->first(fn($c) => in_array($c, $cols, true));
            $dispCol = collect(['icd10_display', 'nama_diagnosa', 'diagnosa_nama', 'deskripsi_icd10', 'diagnosa', 'display'])
                ->first(fn($c) => in_array($c, $cols, true));

            if (!$codeCol || !in_array('no_registrasi', $cols, true)) {
                continue;
            }

            $pk = in_array('id', $cols, true) ? 'id' : ($cols[0] ?? 'id');
            $query = DB::table($srcTable)
                ->whereNotNull($codeCol)
                ->whereRaw("TRIM(`{$codeCol}`) != ''")
                ->whereRaw("TRIM(`{$codeCol}`) != '-'");

            if ($noRegistrasi) {
                $query->where('no_registrasi', $noRegistrasi);
            }

            $rows = $query->orderByDesc($pk)->limit(200)->get();

            foreach ($rows as $row) {
                $codeVal = strtoupper(trim((string) ($row->{$codeCol} ?? '')));
                if ($codeVal === '' || $codeVal === '-') {
                    continue;
                }

                $dispVal = $dispCol ? trim((string) ($row->{$dispCol} ?? '')) : '';
                if ($dispVal === '' || $dispVal === '-') {
                    $dispVal = $codeVal;
                }

                $regNo = trim((string) ($row->no_registrasi ?? ''));
                if ($regNo === '') {
                    continue;
                }

                $enc = Schema::hasTable('ss_encounter')
                    ? DB::table('ss_encounter')->where('no_registrasi', $regNo)->first()
                    : null;

                $faskes = trim((string) ($enc->ss_faskes_code ?? ($row->ss_faskes_code ?? '') ?: (
                    Schema::hasTable('ss_config')
                    ? (DB::table('ss_config')->where('ss_status', 1)->value('ss_faskes_code') ?? 'DEFAULT')
                    : 'DEFAULT'
                )));

                $this->sinkronDiagnosaKeSsClinicalResource(
                    $faskes,
                    $regNo,
                    $enc->ihs_encounter_id ?? null,
                    (string) ($srcTable . ':' . ($row->{$pk} ?? 0)),
                    $codeVal,
                    $dispVal,
                    $now
                );
                $updatedCount++;
            }
        }

        return $updatedCount;
    }
    // OBSERVASI
    public function menu_satu_sehat_observasi(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $configs = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->where('ss_status', 1)->orderBy('ss_faskes_name')->get()
            : collect();

        $cfg = $configs->first();

        $selectedFaskes = strtoupper(trim((string) ($request->get('faskes_code') ?: ($cfg->ss_faskes_code ?? ''))));
        $today          = Carbon::now()->toDateString();
        $legacyDate     = trim((string) $request->get('tanggal', ''));
        $startDate      = trim((string) ($request->get('start_date') ?: ($legacyDate ?: $today)));
        $endDate        = trim((string) ($request->get('end_date') ?: ($legacyDate ?: $startDate ?: $today)));

        if ($startDate !== '' && $endDate !== '' && $startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $filterDokter   = trim((string) $request->get('dokter', ''));
        $filterStatus   = strtoupper(trim((string) $request->get('status', '')));
        $filterKeyword  = trim((string) $request->get('keyword', ''));

        $encounters = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter as e')
            ->leftJoin('ss_patient as p', 'p.no_rm', '=', 'e.no_rm')
            ->when($selectedFaskes !== '', function ($q) use ($selectedFaskes) {
                $q->whereRaw('UPPER(TRIM(e.ss_faskes_code)) = ?', [$selectedFaskes]);
            })
            ->select([
                'e.*',
                'p.patient_name',
                'p.ihs_patient_id as ss_patient_ihs_id',
            ])
            ->orderByDesc('e.id_ss_encounter')
            ->limit(150)
            ->get()
            : collect();

        $rawObservations = collect();

        // 1. Ambil data Observation dari ss_clinical_resource
        if (Schema::hasTable('ss_clinical_resource')) {
            $qRes = DB::table('ss_clinical_resource')
                ->where('resource_type', 'Observation');

            if ($selectedFaskes !== '' && Schema::hasColumn('ss_clinical_resource', 'ss_faskes_code')) {
                $qRes->where(function ($q) use ($selectedFaskes) {
                    $q->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$selectedFaskes])
                        ->orWhereNull('ss_faskes_code')
                        ->orWhere('ss_faskes_code', '');
                });
            }

            $rows = $qRes->orderByDesc('id_ss_resource')->limit(500)->get();

            $rawObservations = $rows->map(function ($row) {
                $arr     = (array) $row;
                $decoded = [];

                foreach (['payload_json', 'fhir_payload', 'request_payload', 'data_json', 'meta_json'] as $jsonCol) {
                    if (!empty($arr[$jsonCol]) && is_string($arr[$jsonCol])) {
                        $tmp = json_decode($arr[$jsonCol], true);
                        if (is_array($tmp)) {
                            $decoded = $tmp;
                            break;
                        }
                    }
                }

                $coding   = data_get($decoded, 'code.coding.0') ?? [];
                $codeVal  = trim((string) ($row->code_value ?? $coding['code'] ?? data_get($decoded, 'code_value') ?? ''));
                $codeDisp = trim((string) ($row->code_display ?? $coding['display'] ?? data_get($decoded, 'code.text') ?? data_get($decoded, 'code_display') ?? ''));

                $valNum  = $arr['value_quantity'] ?? $arr['nilai_observasi'] ?? $arr['value'] ?? data_get($decoded, 'valueQuantity.value') ?? null;
                $valUnit = trim((string) ($arr['value_unit'] ?? $arr['satuan'] ?? $arr['unit'] ?? data_get($decoded, 'valueQuantity.unit') ?? data_get($decoded, 'valueQuantity.code') ?? ''));

                $components = data_get($decoded, 'component');
                if ((is_null($valNum) || $valNum === '') && is_array($components) && count($components) > 0) {
                    $parts = [];
                    foreach ($components as $comp) {
                        $cDisp = trim((string) data_get($comp, 'code.coding.0.display', ''));
                        $cVal  = data_get($comp, 'valueQuantity.value');
                        $cUnit = trim((string) data_get($comp, 'valueQuantity.unit', ''));
                        if ($cVal !== null && $cVal !== '') {
                            $label   = $cDisp !== '' ? "{$cDisp}: " : '';
                            $parts[] = "{$label}{$cVal}" . ($cUnit !== '' ? " {$cUnit}" : '');
                        }
                    }
                    $valNum  = !empty($parts) ? implode(' | ', $parts) : '-';
                    $valUnit = '';
                }

                $valDisplay = ($valNum !== null && trim((string) $valNum) !== '')
                    ? trim((string) $valNum) . ($valUnit !== '' ? " {$valUnit}" : '')
                    : '-';

                $obsId     = $row->ihs_resource_id ?? data_get($decoded, 'id') ?? null;
                $rawStatus = strtolower(trim((string) ($row->sync_status ?? 'pending')));
                $isSent    = ($rawStatus === 'success') || (!empty($obsId) && $rawStatus !== 'failed');

                $prettyPayload = '-';
                if (!empty($row->payload_json) && is_string($row->payload_json)) {
                    $tmpPretty = json_decode($row->payload_json, true);
                    $prettyPayload = (json_last_error() === JSON_ERROR_NONE && is_array($tmpPretty))
                        ? json_encode($tmpPretty, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                        : $row->payload_json;
                }

                $row->record_id           = $row->id_ss_resource ?? 0;
                $row->loinc_code_view     = $codeVal !== '' ? $codeVal : '-';
                $row->loinc_disp_view     = $codeDisp !== '' ? $codeDisp : ($codeVal !== '' ? $codeVal : '-');
                $row->nilai_view          = $valDisplay;
                $row->obs_id_view         = $obsId;
                $row->status_view         = $rawStatus !== '' ? $rawStatus : ($isSent ? 'success' : 'pending');
                $row->kirim_label_view    = $isSent ? 'SUDAH TERKIRIM' : 'BELUM TERKIRIM';
                $row->pretty_payload_view = $prettyPayload;

                return $row;
            })->values();
        }

        // 2. Fallback dari tabel pemeriksaan poliklinik jika belum masuk ss_clinical_resource
        $existingRefSet = $rawObservations
            ->map(fn($r) => ($r->no_registrasi ?? '') . '|' . ($r->internal_ref_id ?? '') . '|' . ($r->loinc_code_view ?? ''))
            ->flip();

        foreach (['medical_poli_observasi', 'medical_pemeriksaan_fisik', 'medical_pemeriksaan', 'poliklinik_observasi'] as $ttvTable) {
            if (!Schema::hasTable($ttvTable)) {
                continue;
            }

            $cols = Schema::getColumnListing($ttvTable);
            if (!in_array('no_registrasi', $cols, true)) {
                continue;
            }

            $pk      = in_array('id', $cols, true) ? 'id' : ($cols[0] ?? 'id');
            $ttvRows = DB::table($ttvTable)->orderByDesc($pk)->limit(150)->get();

            $vitalMap = [
                'heart_rate'       => ['8867-4',  'Heart rate',       '/min'],
                'nadi'             => ['8867-4',  'Heart rate',       '/min'],
                'suhu'             => ['8310-5',  'Body temperature', 'Cel'],
                'suhu_tubuh'       => ['8310-5',  'Body temperature', 'Cel'],
                'temperature'      => ['8310-5',  'Body temperature', 'Cel'],
                'respiratory_rate' => ['9279-1',  'Respiratory rate', '/min'],
                'rr'               => ['9279-1',  'Respiratory rate', '/min'],
                'spo2'             => ['59408-5', 'Oxygen saturation in Arterial blood by Pulse oximetry', '%'],
                'saturasi_o2'      => ['59408-5', 'Oxygen saturation in Arterial blood by Pulse oximetry', '%'],
                'tensi_sistolik'   => ['8480-6',  'Systolic blood pressure', 'mm[Hg]'],
                'sistolik'         => ['8480-6',  'Systolic blood pressure', 'mm[Hg]'],
                'tensi_diastolik'  => ['8462-4',  'Diastolic blood pressure', 'mm[Hg]'],
                'diastolik'        => ['8462-4',  'Diastolic blood pressure', 'mm[Hg]'],
                'berat_badan'      => ['29463-7', 'Body weight',      'kg'],
                'bb'               => ['29463-7', 'Body weight',      'kg'],
                'tinggi_badan'     => ['8302-2',  'Body height',      'cm'],
                'tb'               => ['8302-2',  'Body height',      'cm'],
            ];

            foreach ($ttvRows as $tRow) {
                $regNo = trim((string) ($tRow->no_registrasi ?? ''));
                if ($regNo === '') {
                    continue;
                }

                foreach ($vitalMap as $col => [$lCode, $lDisp, $lUnit]) {
                    if (!in_array($col, $cols, true)) {
                        continue;
                    }

                    $val = trim((string) ($tRow->{$col} ?? ''));
                    if ($val === '' || $val === '-' || !is_numeric($val)) {
                        continue;
                    }

                    $refKey = $regNo . '|' . ($ttvTable . ':' . ($tRow->{$pk} ?? 0) . ':' . $col) . '|' . $lCode;
                    if ($existingRefSet->has($refKey)) {
                        continue;
                    }

                    $existingRefSet[$refKey] = true;

                    $rawObservations->push((object) [
                        'record_id'           => 0,
                        'ss_faskes_code'      => $tRow->ss_faskes_code ?? ($cfg->ss_faskes_code ?? ''),
                        'no_registrasi'       => $regNo,
                        'no_rm'               => $tRow->no_rm ?? null,
                        'ihs_encounter_id'    => $tRow->ihs_encounter_id ?? null,
                        'resource_type'       => 'Observation',
                        'internal_ref_id'     => $ttvTable . ':' . ($tRow->{$pk} ?? 0) . ':' . $col,
                        'loinc_code_view'     => $lCode,
                        'loinc_disp_view'     => $lDisp,
                        'nilai_view'          => $val . ' ' . $lUnit,
                        'obs_id_view'         => null,
                        'status_view'         => 'pending',
                        'kirim_label_view'    => 'BELUM TERKIRIM',
                        'payload_json'        => null,
                        'pretty_payload_view' => '-',
                        'created_at'          => $tRow->created_at ?? null,
                        'synced_at'           => null,
                    ]);
                }
            }
        }

        // Lengkapi data pasien, No RM, dokter, dan tanggal efektif
        if ($rawObservations->isNotEmpty()) {
            $noRegs = $rawObservations->pluck('no_registrasi')->filter()->unique()->values()->all();

            $encMap = Schema::hasTable('ss_encounter') && !empty($noRegs)
                ? DB::table('ss_encounter')->whereIn('no_registrasi', $noRegs)->get()->keyBy('no_registrasi')
                : collect();

            $regMap = Schema::hasTable('medical_registrasi') && !empty($noRegs)
                ? (function () use ($noRegs) {
                    $docNameCol = Schema::hasTable('medical_master_doctor')
                        ? (Schema::hasColumn('medical_master_doctor', 'nama_lengkap')
                            ? 'nama_lengkap'
                            : (Schema::hasColumn('medical_master_doctor', 'nama') ? 'nama' : null))
                        : null;

                    $q = DB::table('medical_registrasi as reg')
                        ->whereIn('reg.no_registrasi', $noRegs);

                    if (Schema::hasTable('medical_patient')) {
                        $q->leftJoin('medical_patient as pat', 'pat.id', '=', 'reg.pasien_id');
                    }
                    if ($docNameCol) {
                        $q->leftJoin('medical_master_doctor as dp', 'dp.id', '=', 'reg.doctor_poli_id')
                            ->leftJoin('medical_master_doctor as dg', 'dg.id', '=', 'reg.doctor_id');
                    }

                    $selects = ['reg.no_registrasi', 'reg.tanggal_registrasi', 'reg.created_at as reg_created_at'];
                    if (Schema::hasTable('medical_patient')) {
                        $selects[] = 'pat.nama as nama_pasien';
                        $selects[] = 'pat.pid as pid_rm';
                    }
                    if ($docNameCol) {
                        $selects[] = DB::raw("COALESCE(dp.`{$docNameCol}`, dg.`{$docNameCol}`, '-') as nama_dokter");
                    }

                    return $q->select($selects)->get()->keyBy('no_registrasi');
                })()
                : collect();

            $allNoRm = collect($encMap->pluck('no_rm'))
                ->merge($rawObservations->pluck('no_rm'))
                ->merge($regMap->pluck('pid_rm'))
                ->filter()
                ->unique()
                ->values()
                ->all();

            $patMap = Schema::hasTable('ss_patient') && !empty($allNoRm)
                ? DB::table('ss_patient')->whereIn('no_rm', $allNoRm)->get()->keyBy('no_rm')
                : collect();

            $rawObservations = $rawObservations->map(function ($row) use ($encMap, $regMap, $patMap) {
                $regNo   = trim((string) ($row->no_registrasi ?? ''));
                $encInfo = $encMap->get($regNo);
                $regInfo = $regMap->get($regNo);

                $noRm = trim((string) ($row->no_rm ?? ''));
                if ($noRm === '' && $encInfo && !empty($encInfo->no_rm)) {
                    $noRm = trim((string) $encInfo->no_rm);
                }
                if ($noRm === '' && $regInfo && !empty($regInfo->pid_rm)) {
                    $noRm = trim((string) $regInfo->pid_rm);
                }
                $row->no_rm = $noRm !== '' ? $noRm : '-';

                $patSs = $patMap->get($row->no_rm);

                if (empty($row->nama_pasien)) {
                    if ($patSs && !empty($patSs->patient_name)) {
                        $row->nama_pasien = $patSs->patient_name;
                    } elseif ($regInfo && !empty($regInfo->nama_pasien)) {
                        $row->nama_pasien = $regInfo->nama_pasien;
                    }
                }

                if (empty($row->nama_dokter) && $regInfo && !empty($regInfo->nama_dokter)) {
                    $row->nama_dokter = $regInfo->nama_dokter;
                }

                if (empty($row->ihs_encounter_id) && $encInfo && !empty($encInfo->ihs_encounter_id)) {
                    $row->ihs_encounter_id = $encInfo->ihs_encounter_id;
                }

                $rawDate = $row->synced_at
                    ?? $row->created_at
                    ?? ($encInfo->period_start ?? null)
                    ?? ($regInfo->tanggal_registrasi ?? null)
                    ?? ($regInfo->reg_created_at ?? null);

                $row->effective_date = $rawDate ? Carbon::parse($rawDate)->toDateString() : null;
                $row->effective_dt   = $rawDate ? Carbon::parse($rawDate)->format('Y-m-d H:i:s') : null;

                $isSent = ($row->kirim_label_view ?? '') === 'SUDAH TERKIRIM'
                    || strtolower((string) ($row->status_view ?? '')) === 'success'
                    || !empty($row->obs_id_view);

                $row->kirim_label_view = $isSent ? 'SUDAH TERKIRIM' : 'BELUM TERKIRIM';

                return $row;
            });
        }

        // Opsi dokter diambil dari seluruh data sebelum filter dokter agar dropdown tetap lengkap
        $dokterOptions = $rawObservations->map(fn($r) => trim((string) ($r->nama_dokter ?? '')))
            ->filter(fn($v) => $v !== '' && $v !== '-')
            ->unique()
            ->sort()
            ->values();

        // Kelompokkan per no_registrasi
        $observationsGrouped = $rawObservations
            ->groupBy(fn($r) => trim((string) ($r->no_registrasi ?? '-')) ?: '-')
            ->map(function ($items, $regNo) {
                $itemsSorted = $items->sortByDesc(fn($i) => (int) ($i->record_id ?? 0))->values();
                $first       = $itemsSorted->first();

                $validItems = $itemsSorted->filter(fn($i) => ($i->loinc_code_view ?? '-') !== '-' || ($i->nilai_view ?? '-') !== '-')->values();
                $itemCount  = $validItems->count();

                $sentCount   = $validItems->filter(fn($i) => strtolower((string) ($i->status_view ?? 'pending')) === 'success' || !empty($i->obs_id_view))->count();
                $failedCount = $validItems->filter(fn($i) => strtolower((string) ($i->status_view ?? 'pending')) === 'failed')->count();

                if ($itemCount === 0) {
                    $overallStatus = 'PENDING';
                } elseif ($sentCount === $itemCount) {
                    $overallStatus = 'SUCCESS';
                } elseif ($failedCount > 0 && $sentCount === 0) {
                    $overallStatus = 'FAILED';
                } elseif ($sentCount > 0) {
                    $overallStatus = 'PARTIAL';
                } else {
                    $overallStatus = 'PENDING';
                }

                $summaryText = $validItems->take(3)->map(function ($it) {
                    $code = $it->loinc_code_view ?? '-';
                    $val  = $it->nilai_view ?? '-';
                    return "{$code}: {$val}";
                })->implode(' • ');

                if ($itemCount > 3) {
                    $summaryText .= ' (+' . ($itemCount - 3) . ' lainnya)';
                }

                $latestDate    = $itemsSorted->pluck('effective_dt')->filter()->sortDesc()->first();
                $effectiveDate = $itemsSorted->pluck('effective_date')->filter()->sortDesc()->first();

                $searchBlob = mb_strtolower(implode(' ', [
                    $regNo,
                    $first->no_rm ?? '',
                    $first->nama_pasien ?? '',
                    $first->nama_dokter ?? '',
                    $first->ihs_encounter_id ?? '',
                    $summaryText,
                ]));

                return (object) [
                    'no_registrasi'    => $regNo,
                    'no_rm'            => $first->no_rm ?? '-',
                    'nama_pasien'      => $first->nama_pasien ?? $first->patient_name ?? null,
                    'nama_dokter'      => $first->nama_dokter ?? $first->doctor_name ?? '-',
                    'ihs_encounter_id' => $first->ihs_encounter_id ?? null,
                    'ss_faskes_code'   => $first->ss_faskes_code ?? '',
                    'latest_date'      => $latestDate,
                    'effective_date'   => $effectiveDate,
                    'item_count'       => $itemCount,
                    'sent_count'       => $sentCount,
                    'failed_count'     => $failedCount,
                    'overall_status'   => $overallStatus,
                    'summary_text'     => $summaryText !== '' ? $summaryText : 'Belum ada nilai observasi',
                    'search_blob'      => $searchBlob,
                    'items'            => $itemsSorted,
                ];
            })
            ->filter(function ($g) use ($startDate, $endDate, $filterDokter, $filterStatus, $filterKeyword) {
                if ($startDate !== '' && !empty($g->effective_date) && $g->effective_date < $startDate) {
                    return false;
                }
                if ($endDate !== '' && !empty($g->effective_date) && $g->effective_date > $endDate) {
                    return false;
                }
                if ($filterDokter !== '' && strcasecmp(trim((string) $g->nama_dokter), $filterDokter) !== 0) {
                    return false;
                }
                if ($filterStatus !== '' && strtoupper((string) $g->overall_status) !== $filterStatus) {
                    return false;
                }
                if ($filterKeyword !== '' && mb_strpos($g->search_blob, mb_strtolower($filterKeyword)) === false) {
                    return false;
                }
                return true;
            })
            ->sortByDesc(fn($g) => $g->latest_date ?? '')
            ->values();

        $recentLogs = Schema::hasTable('ss_api_log')
            ? DB::table('ss_api_log')
            ->where('resource_type', 'Observation')
            ->orderByDesc('id_ss_log')
            ->limit(10)
            ->get()
            : collect();

        $filteredItems = $observationsGrouped->flatMap(fn($g) => collect($g->items));
        $cntTotal      = $filteredItems->count();
        $cntSuccess    = $filteredItems->filter(fn($r) => ($r->kirim_label_view ?? '') === 'SUDAH TERKIRIM')->count();
        $cntPending    = max(0, $cntTotal - $cntSuccess);

        $loincVitalCatalog = [
            ['code' => '8867-4',  'display' => 'Heart rate', 'unit' => '/min', 'ucum' => '/min', 'label' => 'Nadi / Denyut Jantung (/min)'],
            ['code' => '8310-5',  'display' => 'Body temperature', 'unit' => 'Cel', 'ucum' => 'Cel', 'label' => 'Suhu Tubuh (°C / Cel)'],
            ['code' => '9279-1',  'display' => 'Respiratory rate', 'unit' => '/min', 'ucum' => '/min', 'label' => 'Laju Napas / RR (/min)'],
            ['code' => '59408-5', 'display' => 'Oxygen saturation in Arterial blood by Pulse oximetry', 'unit' => '%', 'ucum' => '%', 'label' => 'Saturasi Oksigen / SpO2 (%)'],
            ['code' => '8480-6',  'display' => 'Systolic blood pressure', 'unit' => 'mm[Hg]', 'ucum' => 'mm[Hg]', 'label' => 'Tekanan Darah Sistolik (mmHg)'],
            ['code' => '8462-4',  'display' => 'Diastolic blood pressure', 'unit' => 'mm[Hg]', 'ucum' => 'mm[Hg]', 'label' => 'Tekanan Darah Diastolik (mmHg)'],
            ['code' => '29463-7', 'display' => 'Body weight', 'unit' => 'kg', 'ucum' => 'kg', 'label' => 'Berat Badan (kg)'],
            ['code' => '8302-2',  'display' => 'Body height', 'unit' => 'cm', 'ucum' => 'cm', 'label' => 'Tinggi Badan (cm)'],
        ];

        return view('app-satu-sehat.menu.menu-observasi', [
            'akses'             => $akses,
            'code'              => $id,
            'configs'           => $configs,
            'activeConfig'      => $cfg,
            'selectedFaskes'    => $selectedFaskes,
            'startDate'         => $startDate,
            'endDate'           => $endDate,
            'filterDokter'      => $filterDokter,
            'filterStatus'      => $filterStatus,
            'filterKeyword'     => $filterKeyword,
            'dokterOptions'     => $dokterOptions,
            'encounters'        => $encounters,
            'observations'      => $observationsGrouped,
            'rawObservations'   => $rawObservations,
            'recentLogs'        => $recentLogs,
            'loincVitalCatalog' => $loincVitalCatalog,
            'cntTotal'          => $cntTotal,
            'cntSuccess'        => $cntSuccess,
            'cntPending'        => $cntPending,
            'cntRegistrasi'     => $observationsGrouped->count(),
        ]);
    }
    public function menu_satu_sehat_observasi_store(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        if (!Schema::hasTable('ss_clinical_resource')) {
            return back()->withInput()->with('error', 'Tabel ss_clinical_resource tidak ditemukan.');
        }

        $request->validate([
            'no_registrasi' => 'required|string|max:60',
            'loinc_code'    => 'required|string|max:60',
            'loinc_display' => 'required|string|max:255',
            'nilai_angka'   => 'required|numeric',
            'satuan_ucum'   => 'nullable|string|max:40',
        ]);

        $noRegistrasi = trim((string)$request->input('no_registrasi'));
        $loincCode    = trim((string)$request->input('loinc_code'));
        $loincDisplay = trim((string)$request->input('loinc_display'));
        $nilaiAngka   = (float)$request->input('nilai_angka');
        $satuanUcum   = trim((string)$request->input('satuan_ucum', ''));

        $encRow = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter')->where('no_registrasi', $noRegistrasi)->first()
            : null;

        $faskesCode = trim((string) (
            ($encRow->ss_faskes_code ?? null)
            ?: (Schema::hasTable('ss_config')
                ? DB::table('ss_config')->where('ss_status', 1)->value('ss_faskes_code')
                : null)
            ?: ''
        ));

        if ($faskesCode === '') {
            return back()->withInput()->with('error', 'Kode faskes SATUSEHAT (ss_faskes_code) tidak ditemukan.');
        }

        $now           = Carbon::now();
        $internalRefId = 'OBS-' . $noRegistrasi . '-' . $loincCode . '-' . $now->format('His');

        $fhirPayload = [
            'resourceType' => 'Observation',
            'status'       => 'final',
            'category'     => [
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
            'valueQuantity' => [
                'value'  => $nilaiAngka,
                'unit'   => $satuanUcum !== '' ? $satuanUcum : null,
                'system' => 'http://unitsofmeasure.org',
                'code'   => $satuanUcum !== '' ? $satuanUcum : null,
            ],
            'effectiveDateTime' => $now->toIso8601String(),
            'issued'            => $now->toIso8601String(),
        ];

        if (!empty($encRow->ihs_encounter_id)) {
            $fhirPayload['encounter'] = [
                'reference' => 'Encounter/' . $encRow->ihs_encounter_id,
            ];
        }

        $recordId = DB::table('ss_clinical_resource')->insertGetId([
            'ss_faskes_code'   => $faskesCode,
            'no_registrasi'    => $noRegistrasi,
            'ihs_encounter_id' => $encRow->ihs_encounter_id ?? null,
            'resource_type'    => 'Observation',
            'internal_ref_id'  => $internalRefId,
            'code_system'      => 'http://loinc.org',
            'code_value'       => $loincCode,
            'code_display'     => $loincDisplay,
            'payload_json'     => json_encode($fhirPayload, JSON_UNESCAPED_SLASHES),
            'sync_status'      => 'pending',
            'retry_count'      => 0,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);

        if ($request->boolean('kirim_satusehat') && class_exists(\App\Services\SatuSehatService::class)) {
            try {
                $ssService = app(\App\Services\SatuSehatService::class);
                if (method_exists($ssService, 'sendObservation')) {
                    $ssService->sendObservation($recordId);
                }
            } catch (\Throwable $e) {
                return back()->with('success', "Observasi {$loincCode} tersimpan, namun pengiriman SATUSEHAT gagal: " . $e->getMessage());
            }
        }

        return back()->with('success', "Data observasi LOINC ({$loincCode} - {$loincDisplay}) berhasil disimpan.");
    }
    public function menu_satu_sehat_observasi_send(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $request->validate([
            'record_id' => 'required|integer',
        ]);

        $recordId = (int) $request->input('record_id');
        $row      = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'Observation')
            ->first();

        if (!$row) {
            return back()->with('error', 'Data observasi tidak ditemukan.');
        }

        if (class_exists(\App\Services\SatuSehatService::class)) {
            try {
                $ssService = app(\App\Services\SatuSehatService::class);
                if (method_exists($ssService, 'sendObservation')) {
                    $ssService->sendObservation($recordId);
                    return back()->with('success', "Observasi {$row->code_value} ({$row->no_registrasi}) berhasil diproses ke SATUSEHAT.");
                }
            } catch (\Throwable $e) {
                DB::table('ss_clinical_resource')
                    ->where('id_ss_resource', $recordId)
                    ->update([
                        'sync_status'        => 'failed',
                        'retry_count'        => ($row->retry_count ?? 0) + 1,
                        'last_error_message' => $e->getMessage(),
                        'updated_at'         => Carbon::now(),
                    ]);

                return back()->with('error', 'Gagal mengirim Observation ke SATUSEHAT: ' . $e->getMessage());
            }
        }

        return back()->with('error', 'Layanan SatuSehatService / sendObservation belum tersedia.');
    }
    public function menu_satu_sehat_observasi_send_batch(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        if (!Schema::hasTable('ss_clinical_resource')) {
            return back()->with('error', 'Tabel ss_clinical_resource tidak ditemukan.');
        }

        $request->validate([
            'batch_mode'     => 'required|in:selected,date_range,all',
            'selected_regs'  => 'nullable|array',
            'selected_regs.*' => 'string|max:60',
            'start_date'     => 'nullable|date',
            'end_date'       => 'nullable|date',
            'only_unsent'    => 'nullable',
        ]);

        if (!class_exists(\App\Services\SatuSehatService::class)) {
            return back()->with('error', 'Layanan SatuSehatService belum tersedia.');
        }

        $ssService = app(\App\Services\SatuSehatService::class);
        if (!method_exists($ssService, 'sendObservation')) {
            return back()->with('error', 'Method sendObservation pada SatuSehatService belum tersedia.');
        }

        $mode       = (string) $request->input('batch_mode', 'selected');
        $onlyUnsent = $request->has('only_unsent') ? $request->boolean('only_unsent') : true;

        $query = DB::table('ss_clinical_resource')
            ->where('resource_type', 'Observation');

        if ($mode === 'selected') {
            $selectedRegs = collect($request->input('selected_regs', []))
                ->map(fn($r) => trim((string)$r))
                ->filter()
                ->unique()
                ->values()
                ->all();

            if (empty($selectedRegs)) {
                return back()->with('error', 'Pilih minimal 1 nomor registrasi terlebih dahulu untuk dikirim ke SATUSEHAT.');
            }

            $query->whereIn('no_registrasi', $selectedRegs);
        } elseif ($mode === 'date_range') {
            $startDate = trim((string)$request->input('start_date', ''));
            $endDate   = trim((string)$request->input('end_date', ''));

            if ($startDate === '' && $endDate === '') {
                return back()->with('error', 'Isi Tanggal Awal atau Tanggal Akhir untuk kirim berdasarkan rentang tanggal.');
            }

            if ($startDate !== '') {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate !== '') {
                $query->whereDate('created_at', '<=', $endDate);
            }
        }

        if ($onlyUnsent) {
            $query->where(function ($q) {
                $q->whereNull('ihs_resource_id')
                    ->orWhere('ihs_resource_id', '')
                    ->orWhereIn(DB::raw('LOWER(COALESCE(sync_status, "pending"))'), ['pending', 'failed', 'draft', '']);
            });
        }

        $targetRows = $query->orderBy('id_ss_resource')->limit(200)->get();

        if ($targetRows->isEmpty()) {
            return back()->with('error', 'Tidak ada data Observation yang memenuhi kriteria pengiriman batch.');
        }

        $okCount   = 0;
        $failCount = 0;
        $errors    = [];

        foreach ($targetRows as $row) {
            $recId = (int)$row->id_ss_resource;
            try {
                $ssService->sendObservation($recId);
                $okCount++;
            } catch (\Throwable $e) {
                $failCount++;
                DB::table('ss_clinical_resource')
                    ->where('id_ss_resource', $recId)
                    ->update([
                        'sync_status'        => 'failed',
                        'retry_count'        => ($row->retry_count ?? 0) + 1,
                        'last_error_message' => $e->getMessage(),
                        'updated_at'         => Carbon::now(),
                    ]);

                if (count($errors) < 5) {
                    $errors[] = "{$row->no_registrasi} ({$row->code_value}): {$e->getMessage()}";
                }
            }
        }

        $msg = "Proses batch Observation selesai: {$okCount} berhasil terkirim";
        if ($failCount > 0) {
            $msg .= ", {$failCount} gagal";
            if (!empty($errors)) {
                $msg .= " (" . implode('; ', $errors) . ")";
            }
            return back()->with('error', $msg);
        }

        return back()->with('success', $msg . ".");
    }
    // TINDAKAN MEDIS
    public function menu_satu_tindakan_medis(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $filterStart  = trim((string) $request->input('start_date', ''));
        $filterEnd    = trim((string) $request->input('end_date', ''));
        $filterStatus = strtoupper(trim((string) $request->input('status', '')));
        $filterKeyword = trim((string) $request->input('keyword', ''));

        $activeConfig = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->orderByDesc('id_ss_config')->first()
            : null;

        $procedures = collect();
        $cntTotal   = 0;
        $cntSuccess = 0;
        $cntPending = 0;
        $cntFailed  = 0;

        if (Schema::hasTable('ss_clinical_resource')) {
            $hasEncTable = Schema::hasTable('ss_encounter');

            $query = DB::table('ss_clinical_resource as scr')
                ->where('scr.resource_type', 'Procedure');

            if ($hasEncTable) {
                $encSelect = ['se.ihs_encounter_id'];
                if (Schema::hasColumn('ss_encounter', 'patient_name')) {
                    $encSelect[] = 'se.patient_name as enc_patient_name';
                }
                if (Schema::hasColumn('ss_encounter', 'no_rm')) {
                    $encSelect[] = 'se.no_rm as enc_no_rm';
                }
                if (Schema::hasColumn('ss_encounter', 'doctor_name')) {
                    $encSelect[] = 'se.doctor_name as enc_doctor_name';
                }
                if (Schema::hasColumn('ss_encounter', 'ihs_patient_id')) {
                    $encSelect[] = 'se.ihs_patient_id as enc_ihs_patient_id';
                }
                if (Schema::hasColumn('ss_encounter', 'ihs_practitioner_id')) {
                    $encSelect[] = 'se.ihs_practitioner_id as enc_ihs_practitioner_id';
                }

                $query->leftJoin('ss_encounter as se', 'se.no_registrasi', '=', 'scr.no_registrasi')
                    ->addSelect(array_merge(['scr.*'], $encSelect));
            } else {
                $query->select('scr.*');
            }

            if ($filterStart !== '') {
                $query->whereDate('scr.created_at', '>=', $filterStart);
            }
            if ($filterEnd !== '') {
                $query->whereDate('scr.created_at', '<=', $filterEnd);
            }
            if ($filterKeyword !== '') {
                $query->where(function ($q) use ($filterKeyword) {
                    $q->where('scr.no_registrasi', 'like', "%{$filterKeyword}%")
                        ->orWhere('scr.no_rm', 'like', "%{$filterKeyword}%")
                        ->orWhere('scr.code_value', 'like', "%{$filterKeyword}%")
                        ->orWhere('scr.code_display', 'like', "%{$filterKeyword}%")
                        ->orWhere('scr.ihs_resource_id', 'like', "%{$filterKeyword}%");
                });
            }

            $rawRows = $query->orderByDesc('scr.id_ss_resource')->limit(500)->get();

            $procedures = $rawRows->map(function ($row) {
                $ihsId  = trim((string) ($row->ihs_resource_id ?? ''));
                $rawSt  = strtolower(trim((string) ($row->sync_status ?? 'pending')));

                if ($ihsId !== '' && in_array($rawSt, ['success', 'sent', 'synced'], true)) {
                    $statusUpper = 'SUCCESS';
                } elseif ($rawSt === 'failed' || $rawSt === 'error') {
                    $statusUpper = 'FAILED';
                } else {
                    $statusUpper = 'PENDING';
                }

                $rawPayload = $row->fhir_payload ?? $row->request_payload ?? '';
                if (is_array($rawPayload) || is_object($rawPayload)) {
                    $prettyPayload = json_encode($rawPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                } elseif (is_string($rawPayload) && trim($rawPayload) !== '') {
                    $decoded = json_decode($rawPayload, true);
                    $prettyPayload = json_last_error() === JSON_ERROR_NONE
                        ? json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                        : $rawPayload;
                } else {
                    $prettyPayload = '-';
                }

                $codingSystem = trim((string) ($row->code_system ?? 'ICD-9-CM'));
                $codeVal      = trim((string) ($row->code_value ?? '-'));
                $codeDisp     = trim((string) ($row->code_display ?? '-'));
                $namaPasien   = trim((string) ($row->enc_patient_name ?? $row->patient_name ?? ''));
                $noRm         = trim((string) ($row->enc_no_rm ?? $row->no_rm ?? '-'));
                $namaDokter   = trim((string) ($row->enc_doctor_name ?? $row->doctor_name ?? '-'));
                $bodySite     = trim((string) ($row->body_site_display ?? $row->body_site ?? ''));
                $catatan      = trim((string) ($row->note ?? $row->clinical_note ?? ''));

                return (object) [
                    'record_id'          => (int) $row->id_ss_resource,
                    'no_registrasi'      => trim((string) ($row->no_registrasi ?? '-')) ?: '-',
                    'no_rm'              => $noRm !== '' ? $noRm : '-',
                    'nama_pasien'        => $namaPasien,
                    'nama_dokter'        => $namaDokter !== '' ? $namaDokter : '-',
                    'ihs_encounter_id'   => trim((string) ($row->ihs_encounter_id ?? '')),
                    'ihs_resource_id'    => $ihsId,
                    'coding_system'      => $codingSystem !== '' ? $codingSystem : 'ICD-9-CM',
                    'code_value'         => $codeVal !== '' ? $codeVal : '-',
                    'code_display'       => $codeDisp !== '' ? $codeDisp : '-',
                    'body_site'          => $bodySite,
                    'note'               => $catatan,
                    'status_view'        => $statusUpper,
                    'last_error_message' => trim((string) ($row->last_error_message ?? '')),
                    'pretty_payload'     => $prettyPayload,
                    'created_at'         => $row->created_at ?? null,
                ];
            });

            if ($filterStatus !== '' && in_array($filterStatus, ['SUCCESS', 'PENDING', 'FAILED'], true)) {
                $procedures = $procedures->filter(fn($item) => $item->status_view === $filterStatus)->values();
            }

            $cntTotal   = $procedures->count();
            $cntSuccess = $procedures->where('status_view', 'SUCCESS')->count();
            $cntPending = $procedures->where('status_view', 'PENDING')->count();
            $cntFailed  = $procedures->where('status_view', 'FAILED')->count();
        }

        $encounters = collect();
        if (Schema::hasTable('ss_encounter')) {
            $encCols = ['no_registrasi'];
            if (Schema::hasColumn('ss_encounter', 'no_rm')) {
                $encCols[] = 'no_rm';
            }
            if (Schema::hasColumn('ss_encounter', 'patient_name')) {
                $encCols[] = 'patient_name';
            }
            if (Schema::hasColumn('ss_encounter', 'ihs_encounter_id')) {
                $encCols[] = 'ihs_encounter_id';
            }
            $encounters = DB::table('ss_encounter')
                ->select($encCols)
                ->orderByDesc('id_ss_encounter')
                ->limit(250)
                ->get();
        }

        $recentLogs = collect();
        if (Schema::hasTable('ss_api_log')) {
            $logQuery = DB::table('ss_api_log');
            if (Schema::hasColumn('ss_api_log', 'resource_type')) {
                $logQuery->where('resource_type', 'Procedure');
            } elseif (Schema::hasColumn('ss_api_log', 'endpoint_url')) {
                $logQuery->where('endpoint_url', 'like', '%Procedure%');
            }

            $orderCol = collect(['id_ss_api_log', 'id_log', 'id', 'created_at'])
                ->first(fn($col) => Schema::hasColumn('ss_api_log', $col));

            if ($orderCol) {
                $logQuery->orderByDesc($orderCol);
            }

            $recentLogs = $logQuery->limit(15)->get();
        }

        $icd9Catalog = [
            ['code' => '89.03', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Interview and evaluation, described as brief', 'label' => 'Konsultasi / Evaluasi Medis Singkat'],
            ['code' => '89.7',  'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'General physical examination', 'label' => 'Pemeriksaan Fisik Umum'],
            ['code' => '99.29', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Injection or infusion of other therapeutic or prophylactic substance', 'label' => 'Injeksi / Infus Obat Terapeutik'],
            ['code' => '93.57', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Application of other wound dressing', 'label' => 'Perawatan / Balut Luka'],
            ['code' => '93.94', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Respiratory medication administered by nebulizer', 'label' => 'Terapi Nebulizer'],
            ['code' => '87.44', 'system' => 'http://hl7.org/fhir/sid/icd-9-cm', 'display' => 'Routine chest x-ray, so described', 'label' => 'Foto Toraks Rutin (X-Ray)'],
        ];

        return view('app-satu-sehat.menu.menu-tindakan-medis', [
            'akses'         => $akses,
            'code'          => $id,
            'activeConfig'  => $activeConfig,
            'procedures'    => $procedures,
            'encounters'    => $encounters,
            'recentLogs'    => $recentLogs,
            'icd9Catalog'   => $icd9Catalog,
            'cntTotal'      => $cntTotal,
            'cntSuccess'    => $cntSuccess,
            'cntPending'    => $cntPending,
            'cntFailed'     => $cntFailed,
            'filterStart'   => $filterStart,
            'filterEnd'     => $filterEnd,
            'filterStatus'  => $filterStatus,
            'filterKeyword' => $filterKeyword,
        ]);
    }
    public function menu_satu_tindakan_medis_store(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        if (!Schema::hasTable('ss_clinical_resource')) {
            return back()->with('error', 'Tabel ss_clinical_resource tidak ditemukan.');
        }

        $request->validate([
            'no_registrasi'  => 'required|string|max:60',
            'code_value'     => 'required|string|max:40',
            'code_display'   => 'required|string|max:255',
            'code_system'    => 'nullable|string|max:120',
            'body_site'      => 'nullable|string|max:120',
            'note'           => 'nullable|string|max:500',
            'kirim_satusehat' => 'nullable',
        ]);

        $noReg = trim((string) $request->input('no_registrasi'));
        $enc   = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter')->where('no_registrasi', $noReg)->first()
            : null;

        $insertData = [
            'no_registrasi' => $noReg,
            'resource_type' => 'Procedure',
            'code_system'   => trim((string) $request->input('code_system', 'http://hl7.org/fhir/sid/icd-9-cm')) ?: 'http://hl7.org/fhir/sid/icd-9-cm',
            'code_value'    => trim((string) $request->input('code_value')),
            'code_display'  => trim((string) $request->input('code_display')),
            'sync_status'   => 'pending',
            'retry_count'   => 0,
            'created_at'    => Carbon::now(),
            'updated_at'    => Carbon::now(),
        ];

        if ($enc && Schema::hasColumn('ss_clinical_resource', 'no_rm') && isset($enc->no_rm)) {
            $insertData['no_rm'] = $enc->no_rm;
        }
        if ($enc && Schema::hasColumn('ss_clinical_resource', 'ihs_encounter_id') && isset($enc->ihs_encounter_id)) {
            $insertData['ihs_encounter_id'] = $enc->ihs_encounter_id;
        }
        if (Schema::hasColumn('ss_clinical_resource', 'body_site_display') && $request->filled('body_site')) {
            $insertData['body_site_display'] = trim((string) $request->input('body_site'));
        }
        if (Schema::hasColumn('ss_clinical_resource', 'note') && $request->filled('note')) {
            $insertData['note'] = trim((string) $request->input('note'));
        }

        $recordId = DB::table('ss_clinical_resource')->insertGetId($insertData);

        if ($request->boolean('kirim_satusehat')) {
            try {
                $ssService = app(\App\Services\SatuSehatService::class);
                if (method_exists($ssService, 'sendProcedure')) {
                    $ssService->sendProcedure((int) $recordId);
                    return back()->with('success', "Tindakan medis {$insertData['code_value']} berhasil disimpan dan dikirim ke SATUSEHAT.");
                }
            } catch (\Throwable $e) {
                DB::table('ss_clinical_resource')
                    ->where('id_ss_resource', $recordId)
                    ->update([
                        'sync_status'        => 'failed',
                        'last_error_message' => $e->getMessage(),
                        'updated_at'         => Carbon::now(),
                    ]);
                return back()->with('error', "Tindakan medis tersimpan, namun gagal kirim ke SATUSEHAT: " . $e->getMessage());
            }
        }

        return back()->with('success', "Tindakan medis {$insertData['code_value']} berhasil disimpan ke antrean.");
    }
    public function menu_satu_tindakan_medis_send(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $request->validate([
            'record_id' => 'required|integer',
        ]);

        $recordId = (int) $request->input('record_id');
        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'Procedure')
            ->first();

        if (!$row) {
            return back()->with('error', 'Data tindakan medis tidak ditemukan.');
        }

        try {
            $ssService = app(\App\Services\SatuSehatService::class);
            if (!method_exists($ssService, 'sendProcedure')) {
                return back()->with('error', 'Method sendProcedure pada SatuSehatService belum tersedia.');
            }
            $ssService->sendProcedure($recordId);
            return back()->with('success', "Tindakan medis {$row->code_value} (Reg: {$row->no_registrasi}) berhasil dikirim ke SATUSEHAT.");
        } catch (\Throwable $e) {
            DB::table('ss_clinical_resource')
                ->where('id_ss_resource', $recordId)
                ->update([
                    'sync_status'        => 'failed',
                    'retry_count'        => ($row->retry_count ?? 0) + 1,
                    'last_error_message' => $e->getMessage(),
                    'updated_at'         => Carbon::now(),
                ]);
            return back()->with('error', "Gagal kirim tindakan medis {$row->code_value}: " . $e->getMessage());
        }
    }
    public function menu_satu_tindakan_medis_send_batch(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        if (!Schema::hasTable('ss_clinical_resource')) {
            return back()->with('error', 'Tabel ss_clinical_resource tidak ditemukan.');
        }

        $request->validate([
            'batch_mode'         => 'required|in:selected,date_range,all',
            'selected_records'   => 'nullable|array',
            'selected_records.*' => 'integer',
            'start_date'         => 'nullable|date',
            'end_date'           => 'nullable|date',
            'only_unsent'        => 'nullable',
        ]);

        $ssService = app(\App\Services\SatuSehatService::class);
        if (!method_exists($ssService, 'sendProcedure')) {
            return back()->with('error', 'Method sendProcedure pada SatuSehatService belum tersedia.');
        }

        $mode       = (string) $request->input('batch_mode', 'selected');
        $onlyUnsent = $request->has('only_unsent') ? $request->boolean('only_unsent') : true;

        $query = DB::table('ss_clinical_resource')
            ->where('resource_type', 'Procedure');

        if ($mode === 'selected') {
            $ids = collect($request->input('selected_records', []))
                ->map(fn($v) => (int) $v)
                ->filter(fn($v) => $v > 0)
                ->unique()
                ->values()
                ->all();

            if (empty($ids)) {
                return back()->with('error', 'Pilih minimal 1 tindakan medis terlebih dahulu untuk dikirim ke SATUSEHAT.');
            }

            $query->whereIn('id_ss_resource', $ids);
        } elseif ($mode === 'date_range') {
            $startDate = trim((string) $request->input('start_date', ''));
            $endDate   = trim((string) $request->input('end_date', ''));

            if ($startDate === '' && $endDate === '') {
                return back()->with('error', 'Isi Tanggal Awal atau Tanggal Akhir untuk kirim berdasarkan rentang tanggal.');
            }

            if ($startDate !== '') {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate !== '') {
                $query->whereDate('created_at', '<=', $endDate);
            }
        }

        if ($onlyUnsent) {
            $query->where(function ($q) {
                $q->whereNull('ihs_resource_id')
                    ->orWhere('ihs_resource_id', '')
                    ->orWhereIn(DB::raw('LOWER(COALESCE(sync_status, "pending"))'), ['pending', 'failed', 'draft', '']);
            });
        }

        $rows = $query->orderBy('id_ss_resource')->limit(200)->get();

        if ($rows->isEmpty()) {
            return back()->with('error', 'Tidak ada data tindakan medis yang memenuhi kriteria pengiriman batch.');
        }

        $okCount   = 0;
        $failCount = 0;
        $errors    = [];

        foreach ($rows as $row) {
            $recId = (int) $row->id_ss_resource;
            try {
                $ssService->sendProcedure($recId);
                $okCount++;
            } catch (\Throwable $e) {
                $failCount++;
                DB::table('ss_clinical_resource')
                    ->where('id_ss_resource', $recId)
                    ->update([
                        'sync_status'        => 'failed',
                        'retry_count'        => ($row->retry_count ?? 0) + 1,
                        'last_error_message' => $e->getMessage(),
                        'updated_at'         => Carbon::now(),
                    ]);

                if (count($errors) < 5) {
                    $errors[] = "{$row->no_registrasi} ({$row->code_value}): {$e->getMessage()}";
                }
            }
        }

        $msg = "Batch Tindakan Medis selesai: {$okCount} berhasil terkirim";
        if ($failCount > 0) {
            $msg .= ", {$failCount} gagal";
            if (!empty($errors)) {
                $msg .= " (" . implode('; ', $errors) . ")";
            }
            return back()->with('error', $msg);
        }

        return back()->with('success', $msg . ".");
    }
    // SERVICE REQUEST
    public function menu_satu_service_request(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        return view('app-satu-sehat.menu.menu-service-request', [
            'akses' => $akses,
            'code'  => $id,
        ]);
    }
    public function menu_satu_service_request_list(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $rows = $this->buildServiceRequestRows($request);

        return response()->json([
            'status' => true,
            'data'   => $rows,
        ]);
    }
    private function classifyServiceRequestCategory(?string $prefix, ?string $noOrder, ?string $layananNama): string
    {
        $p = strtoupper(trim((string) $prefix));
        $o = strtoupper(trim((string) $noOrder));
        $n = strtoupper(trim((string) $layananNama));

        if (str_contains($p, 'LAB') || str_starts_with($o, 'LAB') || str_contains($n, 'LAB')) {
            return 'LABORATORIUM';
        }

        if (
            str_contains($p, 'RAD') ||
            str_starts_with($o, 'RAD') ||
            str_contains($n, 'RADIOLOGI') ||
            str_contains($n, 'RONTGEN') ||
            str_contains($n, 'USG') ||
            str_contains($n, 'CT') ||
            str_contains($n, 'MRI')
        ) {
            return 'RADIOLOGI';
        }

        return 'LAINNYA';
    }
    private function resolveSatusehatContext(string $noReg, $registrasi = null): array
    {
        $enc = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter')->where('no_registrasi', $noReg)->first()
            : null;

        $faskesCode = strtoupper(trim((string) (
            ($enc->ss_faskes_code ?? null)
            ?: ($registrasi->ss_faskes_code ?? null)
            ?: (Schema::hasTable('ss_config')
                ? DB::table('ss_config')->where('ss_status', 1)->orderBy('id_ss_config')->value('ss_faskes_code')
                : null)
            ?: (Schema::hasTable('ss_clinical_resource')
                ? DB::table('ss_clinical_resource')->whereNotNull('ss_faskes_code')->where('ss_faskes_code', '!=', '')->value('ss_faskes_code')
                : null)
            ?: config('services.satusehat.org_id', env('SATUSEHAT_ORG_ID', 'FASKES-DEFAULT'))
        )));

        $activeCfg = Schema::hasTable('ss_config')
            ? DB::table('ss_config')
            ->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$faskesCode])
            ->where('ss_status', 1)
            ->first()
            : null;

        if (!$activeCfg && Schema::hasTable('ss_config')) {
            $activeCfg = DB::table('ss_config')->where('ss_status', 1)->orderBy('id_ss_config')->first();
        }

        $orgId = trim((string) ($activeCfg->ss_organization_id ?? ''));
        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($practitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
            : null;

        $performer = [];
        if ($practitionerId !== '') {
            $performer[] = [
                'reference' => 'Practitioner/' . $practitionerId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        } elseif ($orgId !== '') {
            $performer[] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $activeCfg->ss_faskes_name ?? 'Organization',
            ];
        }

        return [
            'enc'             => $enc,
            'faskes_code'     => $faskesCode,
            'org_id'          => $orgId,
            'org_name'        => $activeCfg->ss_faskes_name ?? 'Organization',
            'practitioner_id' => $practitionerId,
            'practitioner_nm' => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            'performer'       => $performer,
        ];
    }
    private function upsertClinicalResourceRecord(array $meta): object
    {
        $noReg        = (string) $meta['no_registrasi'];
        $resType      = (string) $meta['resource_type'];
        $internalRef  = (string) $meta['internal_ref_id'];
        $codeSystem   = (string) ($meta['code_system'] ?? '');
        $codeValue    = (string) ($meta['code_value'] ?? '');
        $codeDisplay  = (string) ($meta['code_display'] ?? '');
        $payloadJson  = (string) ($meta['payload_json'] ?? '{}');
        $faskesCode   = (string) ($meta['ss_faskes_code'] ?? 'DEFAULT');
        $ihsEncId     = $meta['ihs_encounter_id'] ?? null;
        $noRm         = $meta['no_rm'] ?? null;
        $note         = $meta['note'] ?? null;
        $forcePending = (bool) ($meta['force_pending'] ?? false);

        $existing = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $noReg)
            ->where('resource_type', $resType)
            ->where('internal_ref_id', $internalRef)
            ->orderByDesc('id_ss_resource')
            ->first();

        $nextStatus = 'pending';
        if ($existing && !$forcePending && strtolower((string) $existing->sync_status) === 'success') {
            $prevPayload = json_decode((string) $existing->payload_json, true);
            $samePayload = is_array($prevPayload)
                && json_encode($prevPayload, JSON_UNESCAPED_SLASHES) === json_encode(json_decode($payloadJson, true), JSON_UNESCAPED_SLASHES);
            if ($samePayload && (string) $existing->code_value === $codeValue) {
                $nextStatus = 'success';
            }
        }

        $vals = [
            'ss_faskes_code'   => $faskesCode,
            'no_registrasi'    => $noReg,
            'ihs_encounter_id' => $ihsEncId ?? ($existing->ihs_encounter_id ?? null),
            'resource_type'    => $resType,
            'internal_ref_id'  => $internalRef,
            'code_system'      => $codeSystem,
            'code_value'       => $codeValue,
            'code_display'     => $codeDisplay,
            'sync_status'      => $nextStatus,
            'updated_at'       => now(),
        ];

        if ($nextStatus !== 'success') {
            $vals['last_error_message'] = null;
        }

        if (Schema::hasColumn('ss_clinical_resource', 'no_rm') && $noRm !== null) {
            $vals['no_rm'] = $noRm;
        }
        if (Schema::hasColumn('ss_clinical_resource', 'note') && $note !== null) {
            $vals['note'] = $note;
        }
        if (Schema::hasColumn('ss_clinical_resource', 'payload_json')) {
            $vals['payload_json'] = $payloadJson;
        }
        if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
            $vals['fhir_payload'] = $payloadJson;
        }

        $clean = [];
        foreach ($vals as $col => $val) {
            if (Schema::hasColumn('ss_clinical_resource', $col)) {
                $clean[$col] = $val;
            }
        }

        if ($existing) {
            DB::table('ss_clinical_resource')
                ->where('id_ss_resource', $existing->id_ss_resource)
                ->update($clean);
            $recordId = (int) $existing->id_ss_resource;
        } else {
            if (Schema::hasColumn('ss_clinical_resource', 'retry_count')) {
                $clean['retry_count'] = 0;
            }
            if (Schema::hasColumn('ss_clinical_resource', 'created_at')) {
                $clean['created_at'] = now();
            }
            $recordId = (int) DB::table('ss_clinical_resource')->insertGetId($clean, 'id_ss_resource');
        }

        return DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->first();
    }
    private function buildServiceRequestPayload(object $row, string $category, array $ctx, string $codeSystem, string $codeValue, string $codeDisplay): array
    {
        $encRecord = $ctx['enc'];
        $payloadObj = [
            'resourceType' => 'ServiceRequest',
            'status'       => 'active',
            'intent'       => 'order',
            'category'     => [
                [
                    'coding' => [[
                        'system'  => 'http://snomed.info/sct',
                        'code'    => $category === 'LABORATORIUM'
                            ? '108252007'
                            : ($category === 'RADIOLOGI' ? '363679005' : '387713003'),
                        'display' => $category === 'LABORATORIUM'
                            ? 'Laboratory procedure'
                            : ($category === 'RADIOLOGI' ? 'Imaging procedure' : 'Surgical / clinical procedure'),
                    ]],
                ],
            ],
            'code' => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $codeValue,
                    'display' => $codeDisplay,
                ]],
                'text' => $row->nama_layanan,
            ],
            'subject' => [
                'reference' => !empty($encRecord->ihs_patient_id) ? 'Patient/' . $encRecord->ihs_patient_id : 'Patient/' . ($row->pasien_rm ?? ''),
                'display'   => $row->pasien_nama,
            ],
            'encounter' => [
                'reference' => !empty($encRecord->ihs_encounter_id) ? 'Encounter/' . $encRecord->ihs_encounter_id : 'Encounter/' . ($row->no_registrasi ?? ''),
            ],
            'authoredOn' => !empty($row->tanggal_registrasi) ? date('c', strtotime($row->tanggal_registrasi)) : now()->toIso8601String(),
        ];

        if (!empty($ctx['performer'])) {
            $payloadObj['performer'] = $ctx['performer'];
        }

        return $payloadObj;
    }
    private function buildSpecimenPayload(object $row, array $ctx, ?object $srRecord, array $input = []): array
    {
        $encRecord = $ctx['enc'];
        $specCode    = trim((string) ($input['specimen_code'] ?? '119297000'));
        $specSystem  = trim((string) ($input['specimen_system'] ?? 'http://snomed.info/sct')) ?: 'http://snomed.info/sct';
        $specDisplay = trim((string) ($input['specimen_display'] ?? 'Blood specimen'));
        $specIdVal   = trim((string) ($input['specimen_identifier'] ?? ('SPEC-' . ($row->no_pemeriksaan ?: $row->detail_id))));
        $collectedAt = !empty($input['specimen_collected_at'])
            ? date('c', strtotime((string) $input['specimen_collected_at']))
            : (!empty($row->tanggal_registrasi) ? date('c', strtotime($row->tanggal_registrasi)) : now()->toIso8601String());

        $payload = [
            'resourceType' => 'Specimen',
            'status'       => 'available',
            'identifier'   => [
                [
                    'system' => $ctx['org_id'] !== '' ? ('http://sys-ids.kemkes.go.id/specimen/' . $ctx['org_id']) : 'urn:ietf:rfc:3986',
                    'value'  => $specIdVal,
                ],
            ],
            'type' => [
                'coding' => [[
                    'system'  => $specSystem,
                    'code'    => $specCode,
                    'display' => $specDisplay,
                ]],
                'text' => $specDisplay,
            ],
            'subject' => [
                'reference' => !empty($encRecord->ihs_patient_id) ? 'Patient/' . $encRecord->ihs_patient_id : 'Patient/' . ($row->pasien_rm ?? ''),
                'display'   => $row->pasien_nama,
            ],
            'collection' => [
                'collectedDateTime' => $collectedAt,
            ],
        ];

        if ($srRecord && !empty($srRecord->ihs_resource_id)) {
            $payload['request'] = [
                ['reference' => 'ServiceRequest/' . $srRecord->ihs_resource_id],
            ];
        }

        if ($ctx['practitioner_id'] !== '') {
            $payload['collection']['collector'] = [
                'reference' => 'Practitioner/' . $ctx['practitioner_id'],
                'display'   => $ctx['practitioner_nm'],
            ];
        }

        return $payload;
    }
    private function buildImagingStudyPayload(object $row, array $ctx, ?object $srRecord, array $input = []): array
    {
        $encRecord = $ctx['enc'];
        $modalityCode = strtoupper(trim((string) ($input['imaging_modality_code'] ?? 'CR')));
        $modalityDisp = trim((string) ($input['imaging_modality_display'] ?? 'Computed Radiography'));
        $studyUid     = trim((string) ($input['imaging_study_uid'] ?? ('2.16.840.1.113883.19.' . ($row->no_registrasi ?? 'REG') . '.' . $row->detail_id)));
        $startedAt    = !empty($input['imaging_started_at'])
            ? date('c', strtotime((string) $input['imaging_started_at']))
            : (!empty($row->tanggal_registrasi) ? date('c', strtotime($row->tanggal_registrasi)) : now()->toIso8601String());
        $seriesCount  = max(1, (int) ($input['imaging_series_count'] ?? 1));
        $instanceCnt  = max(1, (int) ($input['imaging_instance_count'] ?? 1));

        $payload = [
            'resourceType' => 'ImagingStudy',
            'status'       => 'available',
            'identifier'   => [
                [
                    'system' => 'urn:dicom:uid',
                    'value'  => str_starts_with($studyUid, 'urn:oid:') ? $studyUid : ('urn:oid:' . $studyUid),
                ],
            ],
            'modality' => [[
                'system'  => 'http://dicom.nema.org/resources/ontology/DCM',
                'code'    => $modalityCode,
                'display' => $modalityDisp,
            ]],
            'subject' => [
                'reference' => !empty($encRecord->ihs_patient_id) ? 'Patient/' . $encRecord->ihs_patient_id : 'Patient/' . ($row->pasien_rm ?? ''),
                'display'   => $row->pasien_nama,
            ],
            'started'         => $startedAt,
            'numberOfSeries'  => $seriesCount,
            'numberOfInstances' => $instanceCnt,
            'description'     => $row->nama_layanan,
            'series'          => [
                [
                    'uid'      => (str_starts_with($studyUid, 'urn:oid:') ? $studyUid : ('urn:oid:' . $studyUid)) . '.1',
                    'number'   => 1,
                    'modality' => [
                        'system'  => 'http://dicom.nema.org/resources/ontology/DCM',
                        'code'    => $modalityCode,
                        'display' => $modalityDisp,
                    ],
                    'description' => $row->nama_layanan,
                    'numberOfInstances' => $instanceCnt,
                ],
            ],
        ];

        if (!empty($encRecord->ihs_encounter_id)) {
            $payload['encounter'] = ['reference' => 'Encounter/' . $encRecord->ihs_encounter_id];
        }
        if ($srRecord && !empty($srRecord->ihs_resource_id)) {
            $payload['basedOn'] = [
                ['reference' => 'ServiceRequest/' . $srRecord->ihs_resource_id],
            ];
        }

        return $payload;
    }
    private function buildDiagnosticReportPayload(object $row, string $category, array $ctx, string $codeSystem, string $codeValue, string $codeDisplay, ?object $srRecord, ?object $specRecord, ?object $imgRecord, array $input = []): array
    {
        $encRecord  = $ctx['enc'];
        $conclusion = trim((string) ($input['diagnostic_conclusion'] ?? ('Hasil ' . ($row->nama_layanan ?? 'Pemeriksaan'))));
        $issuedAt   = !empty($input['diagnostic_issued_at'])
            ? date('c', strtotime((string) $input['diagnostic_issued_at']))
            : now()->toIso8601String();

        $payload = [
            'resourceType' => 'DiagnosticReport',
            'status'       => 'final',
            'category'     => [[
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/v2-0074',
                    'code'    => $category === 'LABORATORIUM' ? 'LAB' : ($category === 'RADIOLOGI' ? 'RAD' : 'OTH'),
                    'display' => $category === 'LABORATORIUM' ? 'Laboratory' : ($category === 'RADIOLOGI' ? 'Radiology' : 'Other'),
                ]],
            ]],
            'code' => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $codeValue,
                    'display' => $codeDisplay,
                ]],
                'text' => $row->nama_layanan,
            ],
            'subject' => [
                'reference' => !empty($encRecord->ihs_patient_id) ? 'Patient/' . $encRecord->ihs_patient_id : 'Patient/' . ($row->pasien_rm ?? ''),
                'display'   => $row->pasien_nama,
            ],
            'effectiveDateTime' => !empty($row->tanggal_registrasi) ? date('c', strtotime($row->tanggal_registrasi)) : $issuedAt,
            'issued'            => $issuedAt,
            'conclusion'        => $conclusion,
        ];

        if (!empty($encRecord->ihs_encounter_id)) {
            $payload['encounter'] = ['reference' => 'Encounter/' . $encRecord->ihs_encounter_id];
        }
        if (!empty($ctx['performer'])) {
            $payload['performer'] = $ctx['performer'];
        }
        if ($srRecord && !empty($srRecord->ihs_resource_id)) {
            $payload['basedOn'] = [
                ['reference' => 'ServiceRequest/' . $srRecord->ihs_resource_id],
            ];
        }
        if ($specRecord && !empty($specRecord->ihs_resource_id)) {
            $payload['specimen'] = [
                ['reference' => 'Specimen/' . $specRecord->ihs_resource_id],
            ];
        }
        if ($imgRecord && !empty($imgRecord->ihs_resource_id)) {
            $payload['imagingStudy'] = [
                ['reference' => 'ImagingStudy/' . $imgRecord->ihs_resource_id],
            ];
        }

        return $payload;
    }
    private function buildServiceRequestRows(Request $request)
    {
        $categoryFilter = strtoupper(trim((string) $request->input('category', 'ALL')));
        $statusFilter   = strtolower(trim((string) $request->input('sync_status', 'all')));
        $tglAwal        = trim((string) $request->input('tgl_awal', ''));
        $tglAkhir       = trim((string) $request->input('tgl_akhir', ''));
        $search         = strtolower(trim((string) $request->input('search', '')));

        $hasDetailTable = Schema::hasTable('medical_transaksi_detail')
            && Schema::hasTable('medical_transaksi')
            && Schema::hasTable('medical_registrasi')
            && Schema::hasTable('medical_patient')
            && Schema::hasTable('medical_master_pemeriksaan');

        if (!$hasDetailTable) {
            return collect();
        }

        $selectCols = [
            'td.id as detail_id',
            'td.no_pemeriksaan',
            'td.status_pemeriksaan',
            't.id as transaksi_id',
            'reg.id as registrasi_id',
            'reg.no_registrasi',
            'reg.tanggal_registrasi',
            'p.nama as pasien_nama',
            'p.pid as pasien_rm',
            'mp.id as pemeriksaan_id',
            'mp.nama_layanan',
            'mp.is_paket',
        ];

        if (Schema::hasColumn('medical_master_pemeriksaan', 'loinc_code')) {
            $selectCols[] = 'mp.loinc_code';
        }
        if (Schema::hasColumn('medical_master_pemeriksaan', 'loinc_display')) {
            $selectCols[] = 'mp.loinc_display';
        }
        if (Schema::hasColumn('medical_tipe_layanan', 'prefix')) {
            $selectCols[] = 'tl.prefix as layanan_prefix';
        }
        if (Schema::hasColumn('medical_tipe_layanan', 'nama_tipe')) {
            $selectCols[] = 'tl.nama_tipe as layanan_tipe_nama';
        }
        if (Schema::hasTable('medical_master_doctor') && Schema::hasColumn('medical_registrasi', 'doctor_id')) {
            $selectCols[] = 'doc.nama_lengkap as dokter_nama';
        }

        $query = DB::table('medical_transaksi_detail as td')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id');

        if (Schema::hasTable('medical_tipe_layanan') && Schema::hasColumn('medical_master_pemeriksaan', 'tipe_layanan_id')) {
            $query->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id');
        }
        if (Schema::hasTable('medical_master_doctor') && Schema::hasColumn('medical_registrasi', 'doctor_id')) {
            $query->leftJoin('medical_master_doctor as doc', 'reg.doctor_id', '=', 'doc.id');
        }

        // Filter tanggal registrasi langsung di SQL
        if ($tglAwal !== '') {
            $query->whereDate('reg.tanggal_registrasi', '>=', $tglAwal);
        }
        if ($tglAkhir !== '') {
            $query->whereDate('reg.tanggal_registrasi', '<=', $tglAkhir);
        }

        // Filter pencarian awal di SQL agar data terambil tepat sesuai kata kunci
        if ($search !== '') {
            $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $search) . '%';
            $query->where(function ($w) use ($like) {
                $w->whereRaw('LOWER(COALESCE(reg.no_registrasi, "")) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(p.nama, "")) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(p.pid, "")) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(mp.nama_layanan, "")) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(td.no_pemeriksaan, "")) LIKE ?', [$like]);
            });
        }

        $rawRows = $query->orderBy('reg.tanggal_registrasi', 'DESC')
            ->orderBy('td.id', 'ASC')
            ->limit(500)
            ->get($selectCols);

        if ($rawRows->isEmpty()) {
            return collect();
        }

        $encMap = collect();
        $ssResMap = collect();

        $regNos = $rawRows->pluck('no_registrasi')->filter()->unique()->values();
        if ($regNos->isNotEmpty()) {
            if (Schema::hasTable('ss_encounter')) {
                $encMap = DB::table('ss_encounter')
                    ->whereIn('no_registrasi', $regNos)
                    ->get()
                    ->keyBy('no_registrasi');
            }
            if (Schema::hasTable('ss_clinical_resource')) {
                $ssRows = DB::table('ss_clinical_resource')
                    ->whereIn('no_registrasi', $regNos)
                    ->whereIn('resource_type', ['ServiceRequest', 'Specimen', 'ImagingStudy', 'DiagnosticReport'])
                    ->orderBy('id_ss_resource', 'DESC')
                    ->get();

                foreach ($ssRows as $sr) {
                    $key = ($sr->no_registrasi ?? '') . '|' . ($sr->resource_type ?? '') . '|' . ($sr->internal_ref_id ?? '');
                    if (!$ssResMap->has($key)) {
                        $ssResMap->put($key, $sr);
                    }
                }
            }
        }

        $groupedByReg = $rawRows->groupBy(function ($r) {
            return (string) ($r->no_registrasi ?? ('REG-' . $r->registrasi_id));
        });

        $items = collect();

        foreach ($groupedByReg as $regKey => $regRows) {
            $firstRow  = $regRows->first();
            $noReg     = (string) ($firstRow->no_registrasi ?? $regKey);
            $encRecord = $encMap->get($noReg);
            $ctx       = $this->resolveSatusehatContext($noReg, $firstRow);

            $exams = collect();

            foreach ($regRows as $row) {
                $prefix   = $row->layanan_prefix ?? '';
                $category = $this->classifyServiceRequestCategory($prefix, $row->no_pemeriksaan ?? '', $row->nama_layanan ?? '');

                // Filter Jenis Permintaan per item pemeriksaan
                if ($categoryFilter !== '' && $categoryFilter !== 'ALL' && $category !== $categoryFilter) {
                    continue;
                }

                $srRef   = 'SR-' . ($row->no_registrasi ?? $row->registrasi_id) . '-Detail-' . $row->detail_id;
                $specRef = 'SPEC-' . ($row->no_registrasi ?? $row->registrasi_id) . '-Detail-' . $row->detail_id;
                $imgRef  = 'IMG-' . ($row->no_registrasi ?? $row->registrasi_id) . '-Detail-' . $row->detail_id;
                $drRef   = 'DR-' . ($row->no_registrasi ?? $row->registrasi_id) . '-Detail-' . $row->detail_id;

                $srRec   = $ssResMap->get(($row->no_registrasi ?? '') . '|ServiceRequest|' . $srRef);
                $specRec = $ssResMap->get(($row->no_registrasi ?? '') . '|Specimen|' . $specRef);
                $imgRec  = $ssResMap->get(($row->no_registrasi ?? '') . '|ImagingStudy|' . $imgRef);
                $drRec   = $ssResMap->get(($row->no_registrasi ?? '') . '|DiagnosticReport|' . $drRef);

                $srStatus   = strtolower((string) ($srRec->sync_status ?? 'pending'));
                $specStatus = strtolower((string) ($specRec->sync_status ?? 'pending'));
                $imgStatus  = strtolower((string) ($imgRec->sync_status ?? 'pending'));
                $drStatus   = strtolower((string) ($drRec->sync_status ?? 'pending'));

                $applicableStatuses = collect([$srStatus]);
                if ($category === 'LABORATORIUM') {
                    $applicableStatuses->push($specStatus, $drStatus);
                } elseif ($category === 'RADIOLOGI') {
                    $applicableStatuses->push($imgStatus, $drStatus);
                } else {
                    $applicableStatuses->push($drStatus);
                }

                if ($applicableStatuses->every(fn($s) => $s === 'success')) {
                    $examOverallStatus = 'success';
                } elseif ($applicableStatuses->contains(fn($s) => $s === 'failed')) {
                    $examOverallStatus = 'failed';
                } elseif ($applicableStatuses->contains(fn($s) => $s === 'success')) {
                    $examOverallStatus = 'partial';
                } else {
                    $examOverallStatus = 'pending';
                }

                $loincCode = trim((string) ($row->loinc_code ?? ''));
                if ($loincCode !== '') {
                    $codeSystem = 'http://loinc.org';
                    $codeValue  = $loincCode;
                } else {
                    $codeSystem = 'http://snomed.info/sct';
                    $codeValue  = $category === 'LABORATORIUM'
                        ? '108252007'
                        : ($category === 'RADIOLOGI' ? '363679005' : '387713003');
                }
                $codeDisplay = trim((string) ($row->loinc_display ?? $row->nama_layanan ?? 'Permintaan Pemeriksaan'));

                $srPayloadArr   = $srRec && !empty($srRec->payload_json)
                    ? json_decode((string) $srRec->payload_json, true)
                    : $this->buildServiceRequestPayload($row, $category, $ctx, $codeSystem, $codeValue, $codeDisplay);
                $specPayloadArr = $specRec && !empty($specRec->payload_json)
                    ? json_decode((string) $specRec->payload_json, true)
                    : $this->buildSpecimenPayload($row, $ctx, $srRec);
                $imgPayloadArr  = $imgRec && !empty($imgRec->payload_json)
                    ? json_decode((string) $imgRec->payload_json, true)
                    : $this->buildImagingStudyPayload($row, $ctx, $srRec);
                $drPayloadArr   = $drRec && !empty($drRec->payload_json)
                    ? json_decode((string) $drRec->payload_json, true)
                    : $this->buildDiagnosticReportPayload($row, $category, $ctx, $codeSystem, $codeValue, $codeDisplay, $srRec, $specRec, $imgRec);

                $specTypeCoding = data_get($specPayloadArr, 'type.0.coding.0', []);
                $imgModCoding   = data_get($imgPayloadArr, 'modality.0', []);
                $drConclusion   = (string) data_get($drPayloadArr, 'conclusion', 'Hasil ' . $row->nama_layanan);

                $examObj = (object) [
                    'detail_id'             => $row->detail_id,
                    'no_registrasi'         => $row->no_registrasi,
                    'no_pemeriksaan'        => $row->no_pemeriksaan ?: '-',
                    'nama_layanan'          => $row->nama_layanan,
                    'category'              => $category,
                    'code_system'           => $srRec->code_system ?? $codeSystem,
                    'code_value'            => $srRec->code_value ?? $codeValue,
                    'code_display'          => $srRec->code_display ?? $codeDisplay,
                    'sync_status'           => $examOverallStatus,
                    'sr_status'             => $srStatus,
                    'sr_ihs_id'             => $srRec->ihs_resource_id ?? null,
                    'sr_payload_json'       => json_encode($srPayloadArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    'spec_status'           => $specStatus,
                    'spec_ihs_id'           => $specRec->ihs_resource_id ?? null,
                    'spec_code'             => $specTypeCoding['code'] ?? '119297000',
                    'spec_system'           => $specTypeCoding['system'] ?? 'http://snomed.info/sct',
                    'spec_display'          => $specTypeCoding['display'] ?? 'Blood specimen',
                    'spec_identifier'       => data_get($specPayloadArr, 'identifier.0.value', 'SPEC-' . ($row->no_pemeriksaan ?: $row->detail_id)),
                    'spec_collected_at'     => data_get($specPayloadArr, 'collection.collectedDateTime', ''),
                    'spec_payload_json'     => json_encode($specPayloadArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    'img_status'            => $imgStatus,
                    'img_ihs_id'            => $imgRec->ihs_resource_id ?? null,
                    'img_modality_code'     => $imgModCoding['code'] ?? 'CR',
                    'img_modality_display'  => $imgModCoding['display'] ?? 'Computed Radiography',
                    'img_study_uid'         => str_replace('urn:oid:', '', (string) data_get($imgPayloadArr, 'identifier.0.value', '')),
                    'img_started_at'        => data_get($imgPayloadArr, 'started', ''),
                    'img_series_count'      => data_get($imgPayloadArr, 'numberOfSeries', 1),
                    'img_instance_count'    => data_get($imgPayloadArr, 'numberOfInstances', 1),
                    'img_payload_json'      => json_encode($imgPayloadArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    'dr_status'             => $drStatus,
                    'dr_ihs_id'             => $drRec->ihs_resource_id ?? null,
                    'dr_conclusion'         => $drConclusion,
                    'dr_issued_at'          => data_get($drPayloadArr, 'issued', ''),
                    'dr_payload_json'       => json_encode($drPayloadArr, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    'last_error'            => $drRec->last_error_message ?? ($imgRec->last_error_message ?? ($specRec->last_error_message ?? ($srRec->last_error_message ?? null))),
                ];

                // Filter pencarian teks penuh termasuk kesimpulan hasil diagnostik & kode LOINC/SNOMED
                if ($search !== '') {
                    $examHaystack = strtolower(
                        $noReg . ' ' .
                            ($row->pasien_nama ?? '') . ' ' .
                            ($row->pasien_rm ?? '') . ' ' .
                            ($examObj->nama_layanan ?? '') . ' ' .
                            ($examObj->no_pemeriksaan ?? '') . ' ' .
                            ($examObj->code_value ?? '') . ' ' .
                            ($examObj->code_display ?? '') . ' ' .
                            ($examObj->dr_conclusion ?? '')
                    );
                    if (!str_contains($examHaystack, $search)) {
                        continue;
                    }
                }

                $exams->push($examObj);
            }

            if ($exams->isEmpty()) {
                continue;
            }

            $categoriesUnique = $exams->pluck('category')->unique()->values();
            $summaryCategory  = $categoriesUnique->count() === 1 ? $categoriesUnique->first() : 'CAMPURAN';

            $statuses = $exams->pluck('sync_status')->map(fn($s) => strtolower((string) $s));
            if ($statuses->every(fn($s) => $s === 'success')) {
                $groupStatus = 'success';
            } elseif ($statuses->contains(fn($s) => $s === 'failed')) {
                $groupStatus = 'failed';
            } elseif ($statuses->contains(fn($s) => $s === 'success')) {
                $groupStatus = 'partial';
            } else {
                $groupStatus = 'pending';
            }

            // Filter Status SATUSEHAT:
            // - Jika memilih 'partial', tampilkan grup berstatus 'partial' atau item yang berstatus 'success'/'partial'
            // - Jika memilih 'pending' / 'success' / 'failed', saring item di dalam grup yang cocok lalu hitung ulang status grup
            if ($statusFilter !== '' && $statusFilter !== 'all') {
                if ($statusFilter === 'partial') {
                    $matchingExams = $exams->filter(fn($ex) => in_array(strtolower((string) $ex->sync_status), ['partial', 'success'], true));
                    if ($groupStatus !== 'partial' && $matchingExams->isEmpty()) {
                        continue;
                    }
                } else {
                    $matchingExams = $exams->filter(function ($ex) use ($statusFilter) {
                        $ov = strtolower((string) $ex->sync_status);
                        return $ov === $statusFilter
                            || strtolower((string) $ex->sr_status) === $statusFilter
                            || strtolower((string) $ex->spec_status) === $statusFilter
                            || strtolower((string) $ex->img_status) === $statusFilter
                            || strtolower((string) $ex->dr_status) === $statusFilter;
                    });

                    if ($matchingExams->isEmpty()) {
                        continue;
                    }
                    $exams = $matchingExams->values();
                }

                $categoriesUnique = $exams->pluck('category')->unique()->values();
                $summaryCategory  = $categoriesUnique->count() === 1 ? $categoriesUnique->first() : 'CAMPURAN';
                $statuses         = $exams->pluck('sync_status')->map(fn($s) => strtolower((string) $s));

                if ($statuses->every(fn($s) => $s === 'success')) {
                    $groupStatus = 'success';
                } elseif ($statuses->contains(fn($s) => $s === 'failed')) {
                    $groupStatus = 'failed';
                } elseif ($statuses->contains(fn($s) => $s === 'success') || $statuses->contains(fn($s) => $s === 'partial')) {
                    $groupStatus = 'partial';
                } else {
                    $groupStatus = 'pending';
                }
            }

            $firstExam = $exams->first();

            $items->push((object) [
                'no_registrasi'    => $noReg,
                'registrasi_id'    => $firstRow->registrasi_id,
                'tanggal_reg'      => !empty($firstRow->tanggal_registrasi) ? date('d-m-Y H:i', strtotime($firstRow->tanggal_registrasi)) : '-',
                'pasien_nama'      => $firstRow->pasien_nama,
                'pasien_rm'        => $firstRow->pasien_rm,
                'dokter_nama'      => $firstRow->dokter_nama ?? '-',
                'category'         => $summaryCategory,
                'categories'       => $categoriesUnique->values(),
                'exam_count'       => $exams->count(),
                'success_count'    => $statuses->filter(fn($s) => $s === 'success')->count(),
                'detail_ids'       => $exams->pluck('detail_id')->values(),
                'examinations'     => $exams->values(),
                'ihs_encounter_id' => $encRecord->ihs_encounter_id ?? null,
                'ihs_patient_id'   => $encRecord->ihs_patient_id ?? null,
                'code_value'       => $firstExam->code_value ?? '-',
                'code_display'     => $firstExam->code_display ?? '-',
                'sync_status'      => $groupStatus,
            ]);
        }

        return $items->values();
    }
    public function menu_satu_service_request_save(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'detail_id' => 'required',
        ]);

        if (!Schema::hasTable('ss_clinical_resource')) {
            return response()->json([
                'status'  => false,
                'message' => 'Tabel ss_clinical_resource belum tersedia.',
            ], 404);
        }

        $selectCols = [
            'td.id as detail_id',
            'td.no_pemeriksaan',
            'reg.id as registrasi_id',
            'reg.no_registrasi',
            'reg.tanggal_registrasi',
            'p.nama as pasien_nama',
            'p.pid as pasien_rm',
            'mp.id as pemeriksaan_id',
            'mp.nama_layanan',
            'tl.prefix as layanan_prefix',
        ];
        if (Schema::hasColumn('medical_master_pemeriksaan', 'loinc_code')) {
            $selectCols[] = 'mp.loinc_code';
        }
        if (Schema::hasColumn('medical_master_pemeriksaan', 'loinc_display')) {
            $selectCols[] = 'mp.loinc_display';
        }

        $detailRow = DB::table('medical_transaksi_detail as td')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
            ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
            ->where('td.id', $request->detail_id)
            ->select($selectCols)
            ->first();

        if (!$detailRow) {
            return response()->json(['status' => false, 'message' => 'Data permintaan pemeriksaan tidak ditemukan.'], 404);
        }

        $category = $this->classifyServiceRequestCategory(
            $detailRow->layanan_prefix ?? '',
            $detailRow->no_pemeriksaan ?? '',
            $detailRow->nama_layanan ?? ''
        );

        $loincCode    = trim((string) ($detailRow->loinc_code ?? ''));
        $rawInputCode = trim((string) $request->input('code_value', ''));
        $isOrderCode  = $rawInputCode !== ''
            && !empty($detailRow->no_pemeriksaan)
            && strcasecmp($rawInputCode, trim((string) $detailRow->no_pemeriksaan)) === 0;

        if ($loincCode !== '') {
            $codeSystem = trim((string) $request->input('code_system', 'http://loinc.org'));
            $codeValue  = $loincCode;
        } elseif ($rawInputCode !== '' && !$isOrderCode) {
            $codeSystem = trim((string) $request->input('code_system', 'http://loinc.org'));
            $codeValue  = $rawInputCode;
        } else {
            $codeSystem = 'http://snomed.info/sct';
            $codeValue  = $category === 'LABORATORIUM'
                ? '108252007'
                : ($category === 'RADIOLOGI' ? '363679005' : '387713003');
        }

        $codeDisplay = trim((string) $request->input('code_display', $detailRow->loinc_display ?? $detailRow->nama_layanan));
        $ctx = $this->resolveSatusehatContext((string) $detailRow->no_registrasi, $detailRow);
        $enc = $ctx['enc'];
        $faskesCode = $ctx['faskes_code'];

        $srRef   = 'SR-' . $detailRow->no_registrasi . '-Detail-' . $detailRow->detail_id;
        $specRef = 'SPEC-' . $detailRow->no_registrasi . '-Detail-' . $detailRow->detail_id;
        $imgRef  = 'IMG-' . $detailRow->no_registrasi . '-Detail-' . $detailRow->detail_id;
        $drRef   = 'DR-' . $detailRow->no_registrasi . '-Detail-' . $detailRow->detail_id;

        $srPayloadArr = $this->buildServiceRequestPayload($detailRow, $category, $ctx, $codeSystem, $codeValue, $codeDisplay);
        $srRec = $this->upsertClinicalResourceRecord([
            'ss_faskes_code'   => $faskesCode,
            'no_registrasi'    => $detailRow->no_registrasi,
            'no_rm'            => $detailRow->pasien_rm ?? null,
            'ihs_encounter_id' => $enc->ihs_encounter_id ?? null,
            'resource_type'    => 'ServiceRequest',
            'internal_ref_id'  => $srRef,
            'code_system'      => $codeSystem,
            'code_value'       => $codeValue,
            'code_display'     => $codeDisplay,
            'payload_json'     => json_encode($srPayloadArr, JSON_UNESCAPED_SLASHES),
        ]);

        $specRec = null;
        if ($category === 'LABORATORIUM') {
            $specArr = $this->buildSpecimenPayload($detailRow, $ctx, $srRec, $request->all());
            $specRec = $this->upsertClinicalResourceRecord([
                'ss_faskes_code'   => $faskesCode,
                'no_registrasi'    => $detailRow->no_registrasi,
                'no_rm'            => $detailRow->pasien_rm ?? null,
                'ihs_encounter_id' => $enc->ihs_encounter_id ?? null,
                'resource_type'    => 'Specimen',
                'internal_ref_id'  => $specRef,
                'code_system'      => data_get($specArr, 'type.0.coding.0.system', 'http://snomed.info/sct'),
                'code_value'       => data_get($specArr, 'type.0.coding.0.code', '119297000'),
                'code_display'     => data_get($specArr, 'type.0.coding.0.display', 'Blood specimen'),
                'payload_json'     => json_encode($specArr, JSON_UNESCAPED_SLASHES),
            ]);
        }

        $imgRec = null;
        if ($category === 'RADIOLOGI') {
            $imgArr = $this->buildImagingStudyPayload($detailRow, $ctx, $srRec, $request->all());
            $imgRec = $this->upsertClinicalResourceRecord([
                'ss_faskes_code'   => $faskesCode,
                'no_registrasi'    => $detailRow->no_registrasi,
                'no_rm'            => $detailRow->pasien_rm ?? null,
                'ihs_encounter_id' => $enc->ihs_encounter_id ?? null,
                'resource_type'    => 'ImagingStudy',
                'internal_ref_id'  => $imgRef,
                'code_system'      => 'http://dicom.nema.org/resources/ontology/DCM',
                'code_value'       => data_get($imgArr, 'modality.0.code', 'CR'),
                'code_display'     => data_get($imgArr, 'modality.0.display', 'Computed Radiography'),
                'payload_json'     => json_encode($imgArr, JSON_UNESCAPED_SLASHES),
            ]);
        }

        $drArr = $this->buildDiagnosticReportPayload($detailRow, $category, $ctx, $codeSystem, $codeValue, $codeDisplay, $srRec, $specRec, $imgRec, $request->all());
        $drRec = $this->upsertClinicalResourceRecord([
            'ss_faskes_code'   => $faskesCode,
            'no_registrasi'    => $detailRow->no_registrasi,
            'no_rm'            => $detailRow->pasien_rm ?? null,
            'ihs_encounter_id' => $enc->ihs_encounter_id ?? null,
            'resource_type'    => 'DiagnosticReport',
            'internal_ref_id'  => $drRef,
            'code_system'      => $codeSystem,
            'code_value'       => $codeValue,
            'code_display'     => $codeDisplay,
            'note'             => (string) data_get($drArr, 'conclusion', ''),
            'payload_json'     => json_encode($drArr, JSON_UNESCAPED_SLASHES),
        ]);

        return response()->json([
            'status'    => true,
            'record_id' => $srRec->id_ss_resource,
            'message'   => 'Data ServiceRequest, ' . ($category === 'LABORATORIUM' ? 'Specimen, ' : ($category === 'RADIOLOGI' ? 'ImagingStudy, ' : '')) . 'dan DiagnosticReport berhasil disimpan ke antrean SATUSEHAT.',
        ]);
    }
    private function dispatchClinicalResourceSend(SatuSehatService $satuSehatService, int $recordId, string $resourceType): array
    {
        if ($resourceType === 'ServiceRequest' && method_exists($satuSehatService, 'sendServiceRequest')) {
            return $satuSehatService->sendServiceRequest($recordId);
        }
        if ($resourceType === 'Specimen' && method_exists($satuSehatService, 'sendSpecimen')) {
            return $satuSehatService->sendSpecimen($recordId);
        }
        if ($resourceType === 'ImagingStudy' && method_exists($satuSehatService, 'sendImagingStudy')) {
            return $satuSehatService->sendImagingStudy($recordId);
        }
        if ($resourceType === 'DiagnosticReport' && method_exists($satuSehatService, 'sendDiagnosticReport')) {
            return $satuSehatService->sendDiagnosticReport($recordId);
        }
        if (method_exists($satuSehatService, 'sendClinicalResource')) {
            return $satuSehatService->sendClinicalResource($recordId);
        }

        return [
            'ok'      => false,
            'message' => "Method pengiriman {$resourceType} belum tersedia di SatuSehatService.",
        ];
    }
    public function menu_satu_service_request_send(Request $request, $akses, $id, SatuSehatService $satuSehatService)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'detail_id' => 'required',
        ]);

        $saveResponse = $this->menu_satu_service_request_save($request, $akses, $id);
        $saveData = json_decode($saveResponse->getContent(), true);
        if (empty($saveData['status'])) {
            return $saveResponse;
        }

        $detailRow = DB::table('medical_transaksi_detail as td')
            ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
            ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
            ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
            ->leftJoin('medical_tipe_layanan as tl', 'mp.tipe_layanan_id', '=', 'tl.id')
            ->where('td.id', $request->detail_id)
            ->select('td.id as detail_id', 'td.no_pemeriksaan', 'reg.no_registrasi', 'mp.nama_layanan', 'tl.prefix as layanan_prefix')
            ->first();

        if (!$detailRow) {
            return response()->json(['status' => false, 'message' => 'Data permintaan tidak ditemukan.'], 404);
        }

        $category = $this->classifyServiceRequestCategory(
            $detailRow->layanan_prefix ?? '',
            $detailRow->no_pemeriksaan ?? '',
            $detailRow->nama_layanan ?? ''
        );

        $mode = strtolower(trim((string) $request->input('resource_mode', 'all')));

        $steps = [];
        if ($mode === 'all') {
            $steps[] = ['type' => 'ServiceRequest', 'ref' => 'SR-' . $detailRow->no_registrasi . '-Detail-' . $detailRow->detail_id];
            if ($category === 'LABORATORIUM') {
                $steps[] = ['type' => 'Specimen', 'ref' => 'SPEC-' . $detailRow->no_registrasi . '-Detail-' . $detailRow->detail_id];
            }
            if ($category === 'RADIOLOGI') {
                $steps[] = ['type' => 'ImagingStudy', 'ref' => 'IMG-' . $detailRow->no_registrasi . '-Detail-' . $detailRow->detail_id];
            }
            $steps[] = ['type' => 'DiagnosticReport', 'ref' => 'DR-' . $detailRow->no_registrasi . '-Detail-' . $detailRow->detail_id];
        } else {
            $mapMode = [
                'servicerequest'   => 'ServiceRequest',
                'specimen'         => 'Specimen',
                'imagingstudy'     => 'ImagingStudy',
                'diagnosticreport' => 'DiagnosticReport',
            ];
            $resType = $mapMode[$mode] ?? 'ServiceRequest';
            $prefixMap = [
                'ServiceRequest'   => 'SR-',
                'Specimen'         => 'SPEC-',
                'ImagingStudy'     => 'IMG-',
                'DiagnosticReport' => 'DR-',
            ];
            $steps[] = ['type' => $resType, 'ref' => ($prefixMap[$resType] ?? 'SR-') . $detailRow->no_registrasi . '-Detail-' . $detailRow->detail_id];
        }

        $lastIhsId = null;
        $sentTypes = [];

        foreach ($steps as $st) {
            $rec = DB::table('ss_clinical_resource')
                ->where('no_registrasi', $detailRow->no_registrasi)
                ->where('resource_type', $st['type'])
                ->where('internal_ref_id', $st['ref'])
                ->orderByDesc('id_ss_resource')
                ->first();

            if (!$rec) {
                return response()->json(['status' => false, 'message' => "Record antrean {$st['type']} tidak ditemukan."], 404);
            }

            // Refresh payload terkait agar referensi IHS ID (ServiceRequest / Specimen / ImagingStudy) terbawa ke DiagnosticReport
            if ($st['type'] === 'DiagnosticReport') {
                $freshRow = DB::table('medical_transaksi_detail as td')
                    ->join('medical_transaksi as t', 'td.transaksi_id', '=', 't.id')
                    ->join('medical_registrasi as reg', 't.registrasi_id', '=', 'reg.id')
                    ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
                    ->join('medical_master_pemeriksaan as mp', 'td.master_pemeriksaan_id', '=', 'mp.id')
                    ->where('td.id', $request->detail_id)
                    ->select('td.id as detail_id', 'td.no_pemeriksaan', 'reg.no_registrasi', 'reg.tanggal_registrasi', 'p.nama as pasien_nama', 'p.pid as pasien_rm', 'mp.nama_layanan')
                    ->first();

                if ($freshRow) {
                    $ctx = $this->resolveSatusehatContext((string) $freshRow->no_registrasi, $freshRow);
                    $srRec = DB::table('ss_clinical_resource')->where('no_registrasi', $freshRow->no_registrasi)->where('resource_type', 'ServiceRequest')->where('internal_ref_id', 'SR-' . $freshRow->no_registrasi . '-Detail-' . $freshRow->detail_id)->orderByDesc('id_ss_resource')->first();
                    $specRec = DB::table('ss_clinical_resource')->where('no_registrasi', $freshRow->no_registrasi)->where('resource_type', 'Specimen')->where('internal_ref_id', 'SPEC-' . $freshRow->no_registrasi . '-Detail-' . $freshRow->detail_id)->orderByDesc('id_ss_resource')->first();
                    $imgRec = DB::table('ss_clinical_resource')->where('no_registrasi', $freshRow->no_registrasi)->where('resource_type', 'ImagingStudy')->where('internal_ref_id', 'IMG-' . $freshRow->no_registrasi . '-Detail-' . $freshRow->detail_id)->orderByDesc('id_ss_resource')->first();

                    $drArr = $this->buildDiagnosticReportPayload(
                        $freshRow,
                        $category,
                        $ctx,
                        $rec->code_system ?: 'http://loinc.org',
                        $rec->code_value ?: '108252007',
                        $rec->code_display ?: $freshRow->nama_layanan,
                        $srRec,
                        $specRec,
                        $imgRec,
                        $request->all()
                    );

                    $this->upsertClinicalResourceRecord([
                        'ss_faskes_code'   => $ctx['faskes_code'],
                        'no_registrasi'    => $freshRow->no_registrasi,
                        'no_rm'            => $freshRow->pasien_rm ?? null,
                        'ihs_encounter_id' => $ctx['enc']->ihs_encounter_id ?? null,
                        'resource_type'    => 'DiagnosticReport',
                        'internal_ref_id'  => $st['ref'],
                        'code_system'      => $rec->code_system ?: 'http://loinc.org',
                        'code_value'       => $rec->code_value ?: '108252007',
                        'code_display'     => $rec->code_display ?: $freshRow->nama_layanan,
                        'note'             => (string) data_get($drArr, 'conclusion', ''),
                        'payload_json'     => json_encode($drArr, JSON_UNESCAPED_SLASHES),
                        'force_pending'    => true,
                    ]);
                }
            }

            $result = $this->dispatchClinicalResourceSend($satuSehatService, (int) $rec->id_ss_resource, $st['type']);
            if (empty($result['ok'])) {
                return response()->json([
                    'status'  => false,
                    'message' => "[{$st['type']}] " . ($result['message'] ?? 'Gagal mengirim ke SATUSEHAT.'),
                ], 422);
            }

            $lastIhsId = $result['ihs_resource_id'] ?? $lastIhsId;
            $sentTypes[] = $st['type'];
        }

        return response()->json([
            'status'          => true,
            'ihs_resource_id' => $lastIhsId,
            'sent_resources'  => $sentTypes,
            'message'         => 'Berhasil dikirim ke SATUSEHAT: ' . implode(', ', $sentTypes) . '.',
        ]);
    }
    // RESEP
    public function menu_satu_resep(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        return view('app-satu-sehat.menu.menu-resep-satu-sehat', [
            'akses'     => $akses,
            'code'      => $id,
            'todayDate' => date('Y-m-d'),
        ]);
    }
    private function resolvePrescriptionSourceTable()
    {
        $candidates = [
            [
                'type'   => 'poli_resep',
                'detail' => 'medical_poli_resep',
                'header' => 'medical_registrasi',
                'master' => 'farm_data_obat',
            ],
            [
                'type'   => 'resep_detail',
                'detail' => 'medical_resep_detail',
                'header' => 'medical_resep',
                'master' => 'medical_master_obat',
            ],
            [
                'type'   => 'transaksi_obat',
                'detail' => 'medical_transaksi_obat',
                'header' => 'medical_transaksi',
                'master' => 'medical_master_obat',
            ],
            [
                'type'   => 'apotik_detail',
                'detail' => 'apotik_transaksi_detail',
                'header' => 'apotik_transaksi',
                'master' => 'apotik_master_obat',
            ],
        ];

        foreach ($candidates as $c) {
            if (Schema::hasTable($c['detail']) && Schema::hasTable('medical_registrasi') && Schema::hasTable('medical_patient')) {
                return $c;
            }
        }

        return null;
    }
    private function normalizeDispenseUnit($rawSatuan)
    {
        $clean = strtoupper(trim((string) $rawSatuan));
        $system = 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm';

        if ($clean === '') {
            return [
                'unit'   => 'Tablet',
                'code'   => 'TAB',
                'system' => $system,
            ];
        }

        $map = [
            'S0001'  => ['unit' => 'Tablet', 'code' => 'TAB', 'system' => $system],
            'TAB'    => ['unit' => 'Tablet', 'code' => 'TAB', 'system' => $system],
            'TABLET' => ['unit' => 'Tablet', 'code' => 'TAB', 'system' => $system],
            'KAP'    => ['unit' => 'Kapsul', 'code' => 'CAP', 'system' => $system],
            'KAPSUL' => ['unit' => 'Kapsul', 'code' => 'CAP', 'system' => $system],
            'CAP'    => ['unit' => 'Kapsul', 'code' => 'CAP', 'system' => $system],
            'BTL'    => ['unit' => 'Botol',  'code' => 'BTL', 'system' => $system],
            'BOTOL'  => ['unit' => 'Botol',  'code' => 'BTL', 'system' => $system],
        ];

        if (isset($map[$clean])) {
            return $map[$clean];
        }

        return [
            'unit'   => trim((string) $rawSatuan),
            'code'   => 'TAB',
            'system' => $system,
        ];
    }
    private function buildPrescriptionQuery(array $src, Request $request, $singleItemId = null)
    {
        $detailTbl = $src['detail'];
        $headerTbl = $src['header'];
        $masterTbl = $src['master'];
        $hasHeader = Schema::hasTable($headerTbl);
        $hasMaster = Schema::hasTable($masterTbl);

        $tglAwal  = trim((string) $request->input('tgl_awal', ''));
        $tglAkhir = trim((string) $request->input('tgl_akhir', ''));

        if ($singleItemId === null && $tglAwal === '' && $tglAkhir === '') {
            $today = date('Y-m-d');
            $tglAwal = $today;
            $tglAkhir = $today;
        }

        $tglRegCol = Schema::hasColumn('medical_registrasi', 'tanggal_registrasi')
            ? 'reg.tanggal_registrasi'
            : (Schema::hasColumn('medical_registrasi', 'tgl_registrasi') ? 'reg.tgl_registrasi' : 'reg.created_at');

        $selectCols = [
            'rd.id as item_id',
            'reg.id as registrasi_id',
            'reg.no_registrasi',
            DB::raw($tglRegCol . ' as tanggal_registrasi'),
            'p.nama as pasien_nama',
            'p.pid as pasien_rm',
        ];

        if ($hasMaster && Schema::hasColumn($detailTbl, 'farm_data_obat_code') && Schema::hasColumn($masterTbl, 'farm_data_obat_name')) {
            $selectCols[] = 'mo.farm_data_obat_name as nama_obat';
        } elseif ($hasMaster && Schema::hasColumn($detailTbl, 'obat_id') && Schema::hasColumn($masterTbl, 'nama_obat')) {
            $selectCols[] = 'mo.nama_obat as nama_obat';
        } elseif ($hasMaster && Schema::hasColumn($detailTbl, 'master_obat_id') && Schema::hasColumn($masterTbl, 'nama_obat')) {
            $selectCols[] = 'mo.nama_obat as nama_obat';
        } elseif (Schema::hasColumn($detailTbl, 'nama_obat')) {
            $selectCols[] = 'rd.nama_obat as nama_obat';
        } elseif (Schema::hasColumn($detailTbl, 'nama_item')) {
            $selectCols[] = 'rd.nama_item as nama_obat';
        } else {
            $selectCols[] = DB::raw("'Obat Resep' as nama_obat");
        }

        if ($hasMaster && Schema::hasColumn($masterTbl, 'kfa_code')) {
            $selectCols[] = 'mo.kfa_code as kfa_code';
        } elseif ($hasMaster && Schema::hasColumn($masterTbl, 'kode_kfa')) {
            $selectCols[] = 'mo.kode_kfa as kfa_code';
        } elseif (Schema::hasColumn($detailTbl, 'kfa_code')) {
            $selectCols[] = 'rd.kfa_code as kfa_code';
        } elseif (Schema::hasColumn($detailTbl, 'farm_data_obat_code')) {
            $selectCols[] = 'rd.farm_data_obat_code as kfa_code';
        } else {
            $selectCols[] = DB::raw("'' as kfa_code");
        }

        if (Schema::hasColumn($detailTbl, 'farm_data_obat_code')) {
            $selectCols[] = 'rd.farm_data_obat_code as obat_code_item';
        } else {
            $selectCols[] = DB::raw("'' as obat_code_item");
        }

        $selectCols[] = Schema::hasColumn($detailTbl, 'jumlah')
            ? 'rd.jumlah as jumlah'
            : (Schema::hasColumn($detailTbl, 'qty') ? 'rd.qty as jumlah' : DB::raw('1 as jumlah'));

        if ($hasMaster && Schema::hasColumn($detailTbl, 'farm_data_obat_code') && Schema::hasColumn($masterTbl, 'farm_data_obat_satuan')) {
            $selectCols[] = 'mo.farm_data_obat_satuan as satuan';
        } elseif (Schema::hasColumn($detailTbl, 'satuan')) {
            $selectCols[] = 'rd.satuan as satuan';
        } else {
            $selectCols[] = DB::raw("'TAB' as satuan");
        }

        $selectCols[] = Schema::hasColumn($detailTbl, 'aturan_pakai')
            ? 'rd.aturan_pakai as aturan_pakai'
            : (Schema::hasColumn($detailTbl, 'signa') ? 'rd.signa as aturan_pakai' : DB::raw("'Sesuai anjuran dokter' as aturan_pakai"));

        $selectCols[] = Schema::hasColumn($detailTbl, 'no_resep')
            ? 'rd.no_resep as no_resep'
            : ($hasHeader && Schema::hasColumn($headerTbl, 'no_resep') ? 'rh.no_resep as no_resep' : DB::raw("'' as no_resep"));

        $query = DB::table($detailTbl . ' as rd');

        if (Schema::hasColumn($detailTbl, 'registrasi_id')) {
            $query->join('medical_registrasi as reg', 'rd.registrasi_id', '=', 'reg.id');
        } elseif ($hasHeader && Schema::hasColumn($detailTbl, 'resep_id') && Schema::hasColumn($headerTbl, 'registrasi_id')) {
            $query->join($headerTbl . ' as rh', 'rd.resep_id', '=', 'rh.id')
                ->join('medical_registrasi as reg', 'rh.registrasi_id', '=', 'reg.id');
        } elseif ($hasHeader && Schema::hasColumn($detailTbl, 'transaksi_id') && Schema::hasColumn($headerTbl, 'registrasi_id')) {
            $query->join($headerTbl . ' as rh', 'rd.transaksi_id', '=', 'rh.id')
                ->join('medical_registrasi as reg', 'rh.registrasi_id', '=', 'reg.id');
        }

        $query->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id');

        if ($hasMaster && Schema::hasColumn($detailTbl, 'farm_data_obat_code') && Schema::hasColumn($masterTbl, 'farm_data_obat_code')) {
            $query->leftJoin($masterTbl . ' as mo', 'rd.farm_data_obat_code', '=', 'mo.farm_data_obat_code');
        } elseif ($hasMaster && Schema::hasColumn($detailTbl, 'obat_id')) {
            $query->leftJoin($masterTbl . ' as mo', 'rd.obat_id', '=', 'mo.id');
        } elseif ($hasMaster && Schema::hasColumn($detailTbl, 'master_obat_id')) {
            $query->leftJoin($masterTbl . ' as mo', 'rd.master_obat_id', '=', 'mo.id');
        }

        if ($singleItemId !== null) {
            return $query->where('rd.id', $singleItemId)->select($selectCols)->first();
        }

        if ($tglAwal !== '') {
            $query->whereDate(DB::raw($tglRegCol), '>=', $tglAwal);
        }
        if ($tglAkhir !== '') {
            $query->whereDate(DB::raw($tglRegCol), '<=', $tglAkhir);
        }

        return $query->orderBy(DB::raw($tglRegCol), 'DESC')
            ->orderBy('rd.id', 'ASC')
            ->limit(500)
            ->get($selectCols);
    }
    private function buildMedicationPayloads($row, $enc, $activeCfg, $practRow, array $opts)
    {
        $codeSystem  = $opts['code_system'];
        $codeValue   = $opts['code_value'];
        $codeDisplay = $opts['code_display'];
        $sigText     = $opts['aturan_pakai'];
        $quantityObj = $opts['quantity_obj'];
        $medRef      = $opts['med_ref'];
        $reqRef      = $opts['req_ref'];
        $dispRef     = $opts['disp_ref'];
        $stmtRef     = $opts['stmt_ref'];
        $medRefTarget = $opts['med_ref_target'];
        $reqIhsId    = $opts['req_ihs_id'];

        $orgId = trim((string) ($activeCfg->ss_organization_id ?? ''));
        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $patientRef = !empty($enc->ihs_patient_id)
            ? 'Patient/' . $enc->ihs_patient_id
            : 'Patient/' . ($row->pasien_rm ?? '');
        $encounterRef = !empty($enc->ihs_encounter_id)
            ? 'Encounter/' . $enc->ihs_encounter_id
            : 'Encounter/' . $row->no_registrasi;
        $authoredOn = !empty($row->tanggal_registrasi)
            ? date('c', strtotime($row->tanggal_registrasi))
            : now()->toIso8601String();

        $medPayload = [
            'resourceType' => 'Medication',
            'meta' => [
                'profile' => [
                    'https://fhir.kemkes.go.id/r4/StructureDefinition/Medication',
                ],
            ],
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/medication/' . $orgId,
                    'use'    => 'official',
                    'value'  => $medRef,
                ],
            ],
            'code' => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $codeValue,
                    'display' => $codeDisplay,
                ]],
                'text' => $row->nama_obat,
            ],
            'status' => 'active',
            'extension' => [
                [
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system'  => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                            'code'    => 'NC',
                            'display' => 'Non-compound',
                        ]],
                    ],
                ],
            ],
        ];

        $reqPayload = [
            'resourceType' => 'MedicationRequest',
            'identifier'   => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/prescription/' . $orgId,
                    'use'    => 'official',
                    'value'  => $reqRef,
                ],
            ],
            'status' => 'active',
            'intent' => 'order',
            'category' => [[
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/medicationrequest-category',
                    'code'    => 'outpatient',
                    'display' => 'Outpatient',
                ]],
            ]],
            'medicationReference' => [
                'reference' => $medRefTarget,
                'display'   => $codeDisplay,
            ],
            'subject' => [
                'reference' => $patientRef,
                'display'   => $row->pasien_nama,
            ],
            'encounter' => [
                'reference' => $encounterRef,
            ],
            'authoredOn' => $authoredOn,
            'dosageInstruction' => [[
                'sequence' => 1,
                'text'     => $sigText,
            ]],
            'dispenseRequest' => [
                'quantity' => $quantityObj,
            ],
        ];
        if ($practitionerId !== '') {
            $reqPayload['requester'] = [
                'reference' => 'Practitioner/' . $practitionerId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        }

        $dispPayload = [
            'resourceType' => 'MedicationDispense',
            'identifier'   => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $orgId,
                    'use'    => 'official',
                    'value'  => $dispRef,
                ],
            ],
            'status' => 'completed',
            'medicationReference' => [
                'reference' => $medRefTarget,
                'display'   => $codeDisplay,
            ],
            'subject' => [
                'reference' => $patientRef,
                'display'   => $row->pasien_nama,
            ],
            'context' => [
                'reference' => $encounterRef,
            ],
            'quantity'       => $quantityObj,
            'whenHandedOver' => now()->toIso8601String(),
        ];
        if ($reqIhsId !== '') {
            $dispPayload['authorizingPrescription'] = [[
                'reference' => 'MedicationRequest/' . $reqIhsId,
            ]];
        }
        if ($practitionerId !== '') {
            $dispPayload['performer'] = [[
                'actor' => [
                    'reference' => 'Practitioner/' . $practitionerId,
                    'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Petugas Farmasi',
                ],
            ]];
        } elseif ($orgId !== '') {
            $dispPayload['performer'] = [[
                'actor' => [
                    'reference' => 'Organization/' . $orgId,
                    'display'   => $activeCfg->ss_faskes_name ?? 'Farmasi',
                ],
            ]];
        }

        $infoSource = $practitionerId !== ''
            ? [
                'reference' => 'Practitioner/' . $practitionerId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ]
            : [
                'reference' => $patientRef,
                'display'   => $row->pasien_nama,
            ];

        $stmtPayload = [
            'resourceType' => 'MedicationStatement',
            'status'       => 'active',
            'category'     => [
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/medication-statement-category',
                    'code'    => 'outpatient',
                    'display' => 'Outpatient',
                ]],
            ],
            'medicationReference' => [
                'reference' => $medRefTarget,
                'display'   => $codeDisplay,
            ],
            'subject' => [
                'reference' => $patientRef,
                'display'   => $row->pasien_nama,
            ],
            'context' => [
                'reference' => $encounterRef,
            ],
            'effectiveDateTime' => $authoredOn,
            'dateAsserted'      => now()->toIso8601String(),
            'informationSource' => $infoSource,
            'dosage'            => [[
                'sequence' => 1,
                'text'     => $sigText,
            ]],
            'note' => [[
                'text' => 'Ref: ' . $stmtRef,
            ]],
        ];

        return [
            'medication' => $medPayload,
            'request'    => $reqPayload,
            'dispense'   => $dispPayload,
            'statement'  => $stmtPayload,
        ];
    }
    private function buildResepRows(Request $request)
    {
        $statusFilter = strtolower(trim((string) $request->input('sync_status', '')));
        $search       = strtolower(trim((string) $request->input('search', '')));

        $src = $this->resolvePrescriptionSourceTable();
        if (!$src) {
            return collect();
        }

        $rawRows = $this->buildPrescriptionQuery($src, $request, null);

        $encMap = collect();
        if (Schema::hasTable('ss_encounter') && $rawRows->isNotEmpty()) {
            $regNos = $rawRows->pluck('no_registrasi')->filter()->unique()->values();
            $encMap = DB::table('ss_encounter')
                ->whereIn('no_registrasi', $regNos)
                ->get()
                ->keyBy('no_registrasi');
        }

        $ssResMap = collect();
        if (Schema::hasTable('ss_clinical_resource') && $rawRows->isNotEmpty()) {
            $regNos = $rawRows->pluck('no_registrasi')->filter()->unique()->values();
            $ssRows = DB::table('ss_clinical_resource')
                ->whereIn('no_registrasi', $regNos)
                ->whereIn('resource_type', ['Medication', 'MedicationRequest', 'MedicationDispense', 'MedicationStatement'])
                ->orderBy('id_ss_resource', 'DESC')
                ->get();

            foreach ($ssRows as $sr) {
                $key = ($sr->no_registrasi ?? '') . '|' . ($sr->resource_type ?? '') . '|' . ($sr->internal_ref_id ?? '');
                if (!$ssResMap->has($key)) {
                    $ssResMap->put($key, $sr);
                }
            }
        }

        $cfgRows = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->where('ss_status', 1)->orderBy('id_ss_config')->get()
            : collect();
        $cfgByFaskes = [];
        foreach ($cfgRows as $c) {
            $cfgByFaskes[strtoupper(trim((string) ($c->ss_faskes_code ?? '')))] = $c;
        }
        $firstCfg = $cfgRows->first();
        $defaultFaskes = strtoupper(trim((string) ($firstCfg->ss_faskes_code ?? config('services.satusehat.org_id', env('SATUSEHAT_ORG_ID', 'FASKES-DEFAULT')))));

        $practMap = Schema::hasTable('ss_practitioner')
            ? DB::table('ss_practitioner')->get()->keyBy('ihs_practitioner_id')
            : collect();

        $grouped = [];
        foreach ($rawRows as $r) {
            $gKey = (string) ($r->no_registrasi ?? ('REG-' . $r->registrasi_id));
            if (!isset($grouped[$gKey])) {
                $grouped[$gKey] = collect();
            }
            $grouped[$gKey]->push($r);
        }

        $items = collect();

        foreach ($grouped as $regKey => $regRows) {
            $firstRow  = $regRows->first();
            $noReg     = (string) ($firstRow->no_registrasi ?? $regKey);
            $encRecord = $encMap->get($noReg);

            $faskesRef = strtoupper(trim((string) ($encRecord->ss_faskes_code ?? $defaultFaskes)));
            $activeCfg = $cfgByFaskes[$faskesRef] ?? $firstCfg;

            $practitionerId = trim((string) ($encRecord->ihs_practitioner_id ?? ''));
            $practRow       = $practitionerId !== '' ? $practMap->get($practitionerId) : null;

            $medications = collect();

            foreach ($regRows as $row) {
                $baseRef = ($row->no_registrasi ?? $row->registrasi_id) . '-Obat-' . $row->item_id;
                $medRef  = 'MED-' . $baseRef;
                $reqRef  = 'REQ-' . $baseRef;
                $dispRef = 'DISP-' . $baseRef;
                $stmtRef = 'STMT-' . $baseRef;

                $medSs  = $ssResMap->get($noReg . '|Medication|' . $medRef);
                $reqSs  = $ssResMap->get($noReg . '|MedicationRequest|' . $reqRef);
                $dispSs = $ssResMap->get($noReg . '|MedicationDispense|' . $dispRef);
                $stmtSs = $ssResMap->get($noReg . '|MedicationStatement|' . $stmtRef);

                $medStatus  = $medSs ? strtolower((string) ($medSs->sync_status ?? 'pending')) : 'pending';
                $reqStatus  = $reqSs ? strtolower((string) ($reqSs->sync_status ?? 'pending')) : 'pending';
                $dispStatus = $dispSs ? strtolower((string) ($dispSs->sync_status ?? 'pending')) : 'pending';
                $stmtStatus = $stmtSs ? strtolower((string) ($stmtSs->sync_status ?? 'pending')) : 'pending';

                if ($statusFilter !== '' && $statusFilter !== 'all') {
                    if (!in_array($statusFilter, [$medStatus, $reqStatus, $dispStatus, $stmtStatus], true)) {
                        continue;
                    }
                }

                $kfaCode     = trim((string) ($row->kfa_code ?? ''));
                $codeSystem  = $reqSs->code_system ?? ($medSs->code_system ?? 'http://sys-ids.kemkes.go.id/kfa');
                $codeValue   = $reqSs->code_value ?? ($medSs->code_value ?? ($kfaCode !== '' ? $kfaCode : ('OBT-' . $row->item_id)));
                $codeDisplay = $reqSs->code_display ?? ($medSs->code_display ?? trim((string) ($row->nama_obat ?? 'Obat')));

                $qtyVal   = (float) ($row->jumlah ?? 1);
                $qtyUnit  = trim((string) ($row->satuan ?? 'TAB')) ?: 'TAB';
                $unitInfo = $this->normalizeDispenseUnit($qtyUnit);
                $sigText  = trim((string) ($row->aturan_pakai ?? 'Sesuai anjuran dokter'));

                $quantityObj = [
                    'value'  => max(1, $qtyVal),
                    'unit'   => $unitInfo['unit'],
                    'system' => $unitInfo['system'],
                    'code'   => $unitInfo['code'],
                ];

                $medIhsId = trim((string) ($medSs->ihs_resource_id ?? ''));
                $medRefTarget = $medIhsId !== '' ? 'Medication/' . $medIhsId : 'Medication/' . $medRef;

                $payloads = $this->buildMedicationPayloads($row, $encRecord, $activeCfg, $practRow, [
                    'code_system'    => $codeSystem,
                    'code_value'     => $codeValue,
                    'code_display'   => $codeDisplay,
                    'aturan_pakai'   => $sigText,
                    'quantity_obj'   => $quantityObj,
                    'med_ref'        => $medRef,
                    'req_ref'        => $reqRef,
                    'disp_ref'       => $dispRef,
                    'stmt_ref'       => $stmtRef,
                    'med_ref_target' => $medRefTarget,
                    'req_ihs_id'     => trim((string) ($reqSs->ihs_resource_id ?? '')),
                ]);

                $medications->push((object) [
                    'item_id'           => $row->item_id,
                    'no_registrasi'     => $noReg,
                    'no_resep'          => $row->no_resep ?: '-',
                    'nama_obat'         => $row->nama_obat,
                    'jumlah'            => $qtyVal,
                    'satuan'            => $qtyUnit,
                    'aturan_pakai'      => $sigText,
                    'code_system'       => $codeSystem,
                    'code_value'        => $codeValue,
                    'code_display'      => $codeDisplay,
                    'med_ref_id'        => $medRef,
                    'req_ref_id'        => $reqRef,
                    'disp_ref_id'       => $dispRef,
                    'stmt_ref_id'       => $stmtRef,
                    'med_ihs_id'        => $medSs->ihs_resource_id ?? null,
                    'req_ihs_id'        => $reqSs->ihs_resource_id ?? null,
                    'disp_ihs_id'       => $dispSs->ihs_resource_id ?? null,
                    'stmt_ihs_id'       => $stmtSs->ihs_resource_id ?? null,
                    'med_status'        => $medStatus,
                    'req_status'        => $reqStatus,
                    'disp_status'       => $dispStatus,
                    'stmt_status'       => $stmtStatus,
                    'med_payload_json'  => $medSs->payload_json ?? json_encode($payloads['medication'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    'req_payload_json'  => $reqSs->payload_json ?? json_encode($payloads['request'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    'disp_payload_json' => $dispSs->payload_json ?? json_encode($payloads['dispense'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    'stmt_payload_json' => $stmtSs->payload_json ?? json_encode($payloads['statement'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                ]);
            }

            if ($medications->isEmpty()) {
                continue;
            }

            // Langkah inti: MedicationRequest + MedicationDispense (2 langkah per obat)
            $totalSteps = $medications->count() * 2;
            $doneSteps  = 0;
            $hasFailed  = false;
            $searchParts = [];

            foreach ($medications as $m) {
                if ($m->req_status === 'success') $doneSteps++;
                if ($m->disp_status === 'success') $doneSteps++;
                if (in_array('failed', [$m->med_status, $m->req_status, $m->disp_status, $m->stmt_status], true)) {
                    $hasFailed = true;
                }
                $searchParts[] = ($m->nama_obat ?? '') . ' ' . ($m->code_value ?? '') . ' ' . ($m->aturan_pakai ?? '');
            }

            if ($doneSteps === $totalSteps && $totalSteps > 0) {
                $groupStatus = 'success';
            } elseif ($hasFailed) {
                $groupStatus = 'failed';
            } elseif ($doneSteps > 0 || $medications->contains(fn($m) => $m->med_status === 'success' || $m->stmt_status === 'success')) {
                $groupStatus = 'partial';
            } else {
                $groupStatus = 'pending';
            }

            $groupObj = (object) [
                'no_registrasi'    => $noReg,
                'registrasi_id'    => $firstRow->registrasi_id,
                'tanggal_reg'      => !empty($firstRow->tanggal_registrasi) ? date('d-m-Y H:i', strtotime($firstRow->tanggal_registrasi)) : '-',
                'pasien_nama'      => $firstRow->pasien_nama,
                'pasien_rm'        => $firstRow->pasien_rm,
                'ihs_encounter_id' => $encRecord->ihs_encounter_id ?? null,
                'ihs_patient_id'   => $encRecord->ihs_patient_id ?? null,
                'med_count'        => $medications->count(),
                'done_steps'       => $doneSteps,
                'total_steps'      => $totalSteps,
                'sync_status'      => $groupStatus,
                'medications'      => $medications->values(),
            ];

            if ($search !== '') {
                $haystack = strtolower($noReg . ' ' . ($groupObj->pasien_nama ?? '') . ' ' . ($groupObj->pasien_rm ?? '') . ' ' . implode(' ', $searchParts));
                if (strpos($haystack, $search) === false) {
                    continue;
                }
            }

            $items->push($groupObj);
        }

        return $items->values();
    }
    public function menu_satu_resep_list(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        return response()->json([
            'status' => true,
            'data'   => $this->buildResepRows($request),
        ]);
    }
    public function menu_satu_resep_save(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'item_id' => 'required',
        ]);

        if (!Schema::hasTable('ss_clinical_resource')) {
            return response()->json(['status' => false, 'message' => 'Tabel ss_clinical_resource belum tersedia.'], 404);
        }

        $src = $this->resolvePrescriptionSourceTable();
        if (!$src) {
            return response()->json(['status' => false, 'message' => 'Tabel resep/obat tidak ditemukan.'], 404);
        }

        $row = $this->buildPrescriptionQuery($src, $request, $request->item_id);
        if (!$row) {
            return response()->json(['status' => false, 'message' => 'Data item obat tidak ditemukan.'], 404);
        }

        $enc = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $faskesCode = strtoupper(trim((string) (
            $enc->ss_faskes_code
            ?? (Schema::hasTable('ss_config')
                ? DB::table('ss_config')->where('ss_status', 1)->orderBy('id_ss_config')->value('ss_faskes_code')
                : null)
            ?? config('services.satusehat.org_id', env('SATUSEHAT_ORG_ID', 'FASKES-DEFAULT'))
        )));

        $activeCfg = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$faskesCode])->where('ss_status', 1)->first()
            : null;

        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($practitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
            : null;

        $codeSystem  = trim((string) $request->input('code_system', 'http://sys-ids.kemkes.go.id/kfa'));
        $codeValue   = trim((string) $request->input('code_value', 'OBT-' . $row->item_id));
        $codeDisplay = trim((string) $request->input('code_display', $row->nama_obat));
        $qtyVal      = max(1, (float) $request->input('jumlah', $row->jumlah ?? 1));
        $qtyUnit     = trim((string) $request->input('satuan', $row->satuan ?? 'TAB')) ?: 'TAB';
        $unitInfo    = $this->normalizeDispenseUnit($qtyUnit);
        $sigText     = trim((string) $request->input('aturan_pakai', $row->aturan_pakai ?? 'Sesuai anjuran dokter'));

        $quantityObj = [
            'value'  => $qtyVal,
            'unit'   => $unitInfo['unit'],
            'system' => $unitInfo['system'],
            'code'   => $unitInfo['code'],
        ];

        $baseRef = ($row->no_registrasi ?? $row->registrasi_id) . '-Obat-' . $row->item_id;
        $medRef  = 'MED-' . $baseRef;
        $reqRef  = 'REQ-' . $baseRef;
        $dispRef = 'DISP-' . $baseRef;
        $stmtRef = 'STMT-' . $baseRef;

        $existingMed = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'Medication')
            ->where('internal_ref_id', $medRef)
            ->orderBy('id_ss_resource', 'DESC')
            ->first();

        $existingReq = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'MedicationRequest')
            ->where('internal_ref_id', $reqRef)
            ->first();

        $existingDisp = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'MedicationDispense')
            ->where('internal_ref_id', $dispRef)
            ->first();

        $existingStmt = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'MedicationStatement')
            ->where('internal_ref_id', $stmtRef)
            ->first();

        $medIhsId = trim((string) ($existingMed->ihs_resource_id ?? ''));
        $medRefTarget = $medIhsId !== '' ? 'Medication/' . $medIhsId : 'Medication/' . $medRef;

        $payloads = $this->buildMedicationPayloads($row, $enc, $activeCfg, $practRow, [
            'code_system'    => $codeSystem,
            'code_value'     => $codeValue,
            'code_display'   => $codeDisplay,
            'aturan_pakai'   => $sigText,
            'quantity_obj'   => $quantityObj,
            'med_ref'        => $medRef,
            'req_ref'        => $reqRef,
            'disp_ref'       => $dispRef,
            'stmt_ref'       => $stmtRef,
            'med_ref_target' => $medRefTarget,
            'req_ihs_id'     => trim((string) ($existingReq->ihs_resource_id ?? '')),
        ]);

        $upsertRes = function ($resType, $internalRef, $existing, $payloadJson) use ($faskesCode, $row, $enc, $codeSystem, $codeValue, $codeDisplay) {
            $vals = [
                'ss_faskes_code'   => $faskesCode,
                'no_registrasi'    => $row->no_registrasi,
                'ihs_encounter_id' => $enc->ihs_encounter_id ?? null,
                'resource_type'    => $resType,
                'internal_ref_id'  => $internalRef,
                'code_system'      => $codeSystem,
                'code_value'       => $codeValue,
                'code_display'     => $codeDisplay,
                'payload_json'     => $payloadJson,
                'sync_status'      => ($existing && strtolower((string) $existing->sync_status) === 'success') ? 'success' : 'pending',
                'updated_at'       => now(),
            ];

            $clean = [];
            foreach ($vals as $col => $val) {
                if (Schema::hasColumn('ss_clinical_resource', $col)) {
                    $clean[$col] = $val;
                }
            }

            if ($existing) {
                DB::table('ss_clinical_resource')->where('id_ss_resource', $existing->id_ss_resource)->update($clean);
                return (int) $existing->id_ss_resource;
            }

            if (Schema::hasColumn('ss_clinical_resource', 'created_at')) {
                $clean['created_at'] = now();
            }
            return (int) DB::table('ss_clinical_resource')->insertGetId($clean, 'id_ss_resource');
        };

        $medId  = $upsertRes('Medication', $medRef, $existingMed, json_encode($payloads['medication'], JSON_UNESCAPED_SLASHES));
        $reqId  = $upsertRes('MedicationRequest', $reqRef, $existingReq, json_encode($payloads['request'], JSON_UNESCAPED_SLASHES));
        $dispId = $upsertRes('MedicationDispense', $dispRef, $existingDisp, json_encode($payloads['dispense'], JSON_UNESCAPED_SLASHES));
        $stmtId = $upsertRes('MedicationStatement', $stmtRef, $existingStmt, json_encode($payloads['statement'], JSON_UNESCAPED_SLASHES));

        return response()->json([
            'status'  => true,
            'med_id'  => $medId,
            'req_id'  => $reqId,
            'disp_id' => $dispId,
            'stmt_id' => $stmtId,
            'message' => 'Data Resep & Penyerahan Obat berhasil disimpan ke antrean SATUSEHAT.',
        ]);
    }
    public function menu_satu_resep_send(Request $request, $akses, $id, SatuSehatService $satuSehatService)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'item_id' => 'required',
        ]);

        // mode: medication | request | dispense | statement | all (default: all -> Medication + MedicationRequest + MedicationDispense + MedicationStatement)
        $mode = strtolower(trim((string) $request->input('mode', 'all')));

        $saveResp = $this->menu_satu_resep_save($request, $akses, $id);
        $saveData = json_decode($saveResp->getContent(), true);
        if (empty($saveData['status'])) {
            return $saveResp;
        }

        $medId  = (int) ($saveData['med_id'] ?? 0);
        $reqId  = (int) ($saveData['req_id'] ?? 0);
        $dispId = (int) ($saveData['disp_id'] ?? 0);
        $stmtId = (int) ($saveData['stmt_id'] ?? 0);

        $medIhsId = $medId > 0
            ? trim((string) DB::table('ss_clinical_resource')->where('id_ss_resource', $medId)->value('ihs_resource_id'))
            : '';

        $needMedication = in_array($mode, ['medication', 'request', 'dispense', 'statement', 'all'], true);
        if ($needMedication && $medId > 0 && $medIhsId === '' && method_exists($satuSehatService, 'sendMedication')) {
            $medSendRes = $satuSehatService->sendMedication($medId);
            if (!empty($medSendRes['ihs_resource_id'])) {
                $medIhsId = trim((string) $medSendRes['ihs_resource_id']);
            } else {
                $medIhsId = trim((string) DB::table('ss_clinical_resource')->where('id_ss_resource', $medId)->value('ihs_resource_id'));
            }
            if ($mode === 'medication' && empty($medSendRes['ok'])) {
                return response()->json([
                    'status'  => false,
                    'message' => $medSendRes['message'] ?? 'Gagal kirim Medication.',
                ], 422);
            }
        }

        if ($medIhsId !== '') {
            foreach (array_filter([$reqId, $dispId, $stmtId]) as $targetId) {
                $targetRow = DB::table('ss_clinical_resource')->where('id_ss_resource', $targetId)->first();
                if ($targetRow && !empty($targetRow->payload_json)) {
                    $decodedTarget = json_decode($targetRow->payload_json, true);
                    if (is_array($decodedTarget) && isset($decodedTarget['medicationReference'])) {
                        $decodedTarget['medicationReference']['reference'] = 'Medication/' . $medIhsId;
                        DB::table('ss_clinical_resource')->where('id_ss_resource', $targetId)->update([
                            'payload_json' => json_encode($decodedTarget, JSON_UNESCAPED_SLASHES),
                            'updated_at'   => now(),
                        ]);
                    }
                }
            }
        }

        $reqResult  = null;
        $dispResult = null;
        $stmtResult = null;

        if (in_array($mode, ['request', 'dispense', 'all'], true) && $reqId > 0) {
            $reqResult = $satuSehatService->sendMedicationRequest($reqId);
            if (empty($reqResult['ok']) && $mode !== 'dispense') {
                $msg = $reqResult['message'] ?? 'Gagal kirim MedicationRequest.';
                return response()->json([
                    'status'  => false,
                    'message' => $mode === 'all' ? ('MedicationRequest gagal dikirim: ' . $msg) : $msg,
                ], 422);
            }
        }

        if (in_array($mode, ['dispense', 'all'], true) && $dispId > 0) {
            $reqIhsId = trim((string) ($reqResult['ihs_resource_id'] ?? ''));
            if ($reqIhsId === '' && $reqId > 0) {
                $reqIhsId = trim((string) DB::table('ss_clinical_resource')->where('id_ss_resource', $reqId)->value('ihs_resource_id'));
            }

            if ($reqIhsId !== '') {
                $dispRow = DB::table('ss_clinical_resource')->where('id_ss_resource', $dispId)->first();
                if ($dispRow && !empty($dispRow->payload_json)) {
                    $decodedDisp = json_decode($dispRow->payload_json, true);
                    if (is_array($decodedDisp)) {
                        $decodedDisp['authorizingPrescription'] = [[
                            'reference' => 'MedicationRequest/' . $reqIhsId,
                        ]];
                        DB::table('ss_clinical_resource')->where('id_ss_resource', $dispId)->update([
                            'payload_json' => json_encode($decodedDisp, JSON_UNESCAPED_SLASHES),
                            'updated_at'   => now(),
                        ]);
                    }
                }
            }

            $dispResult = $satuSehatService->sendMedicationDispense($dispId, $reqIhsId !== '' ? $reqIhsId : null);
            if (empty($dispResult['ok'])) {
                $msg = $dispResult['message'] ?? 'Gagal kirim MedicationDispense.';
                if ($reqResult && !empty($reqResult['ok'])) {
                    $msg = 'MedicationRequest terkirim, namun MedicationDispense gagal: ' . $msg;
                }
                return response()->json([
                    'status'  => false,
                    'message' => $msg,
                ], 422);
            }
        }

        if (in_array($mode, ['statement', 'all'], true) && $stmtId > 0 && method_exists($satuSehatService, 'sendMedicationStatement')) {
            $stmtResult = $satuSehatService->sendMedicationStatement($stmtId);
            if (empty($stmtResult['ok']) && $mode === 'statement') {
                return response()->json([
                    'status'  => false,
                    'message' => $stmtResult['message'] ?? 'Gagal kirim MedicationStatement.',
                ], 422);
            }
        }

        $messageMap = [
            'medication' => 'Medication berhasil dikirim ke SATUSEHAT.',
            'request'    => $reqResult['message'] ?? 'MedicationRequest berhasil dikirim.',
            'dispense'   => $dispResult['message'] ?? 'MedicationDispense berhasil dikirim.',
            'statement'  => $stmtResult['message'] ?? 'MedicationStatement berhasil dikirim.',
            'all'        => 'Medication, MedicationRequest, MedicationDispense & MedicationStatement berhasil diproses ke SATUSEHAT.',
        ];

        return response()->json([
            'status'  => true,
            'message' => $messageMap[$mode] ?? 'Berhasil dikirim ke SATUSEHAT.',
        ]);
    }
    // EPISODE OF CARE
    public function menu_satu_episode_of_care(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        return view('app-satu-sehat.menu.menu-episode-of-care', [
            'akses' => $akses,
            'code'  => $id,
        ]);
    }
    private function buildCarePlanPayload(
        object $reg,
        $enc,
        $activeCfg,
        $practRow,
        string $internalRefCp,
        string $eocRefTarget,
        array $cpInput
    ): array {
        $orgId = trim((string) ($activeCfg->ss_organization_id ?? ''));
        $ihsPatientId = trim((string) ($enc->ihs_patient_id ?? ''));
        $ihsPractitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));

        $cpStatus = trim((string) ($cpInput['status'] ?? 'active')) ?: 'active';
        $cpIntent = trim((string) ($cpInput['intent'] ?? 'plan')) ?: 'plan';
        $cpTitle = trim((string) ($cpInput['title'] ?? 'Rencana Tindak Lanjut & Kontrol'));
        $cpDesc = trim((string) ($cpInput['description'] ?? 'Kontrol lanjutan dan evaluasi kondisi pasien sesuai episode perawatan.'));
        $cpActivityDesc = trim((string) ($cpInput['activity_detail'] ?? $cpDesc));
        $cpStart = trim((string) ($cpInput['start_date'] ?? ''));
        $cpEnd = trim((string) ($cpInput['end_date'] ?? ''));
        $cpScheduled = trim((string) ($cpInput['scheduled_date'] ?? ''));

        $startIso = $cpStart !== ''
            ? date('c', strtotime($cpStart))
            : (!empty($reg->tanggal_registrasi) ? date('c', strtotime($reg->tanggal_registrasi)) : now()->toIso8601String());

        $period = ['start' => $startIso];
        if ($cpEnd !== '') {
            $period['end'] = date('c', strtotime($cpEnd));
        } elseif ($cpScheduled !== '') {
            $period['end'] = date('c', strtotime($cpScheduled));
        }

        $activityDetail = [
            'status'      => 'scheduled',
            'description' => $cpActivityDesc !== '' ? $cpActivityDesc : $cpTitle,
        ];
        if ($cpScheduled !== '') {
            $activityDetail['scheduledString'] = date('Y-m-d H:i', strtotime($cpScheduled));
        }

        $payload = [
            'resourceType' => 'CarePlan',
            'identifier'   => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/careplan/' . $orgId,
                    'use'    => 'official',
                    'value'  => $internalRefCp,
                ],
            ],
            'status'      => $cpStatus,
            'intent'      => $cpIntent,
            'title'       => $cpTitle !== '' ? $cpTitle : 'Rencana Tindak Lanjut & Kontrol',
            'description' => $cpDesc !== '' ? $cpDesc : $cpTitle,
            'subject'     => [
                'reference' => $ihsPatientId !== '' ? 'Patient/' . $ihsPatientId : 'Patient/' . ($reg->pasien_rm ?? ''),
                'display'   => $reg->pasien_nama,
            ],
            'period'   => $period,
            'created'  => now()->toIso8601String(),
            'activity' => [
                [
                    'detail' => $activityDetail,
                ],
            ],
        ];

        if (!empty($enc->ihs_encounter_id)) {
            $payload['encounter'] = [
                'reference' => 'Encounter/' . trim((string) $enc->ihs_encounter_id),
            ];
        }

        if ($eocRefTarget !== '') {
            $payload['basedOn'] = [
                [
                    'reference' => $eocRefTarget,
                    'display'   => 'EpisodeOfCare ' . $reg->no_registrasi,
                ],
            ];
        }

        if ($ihsPractitionerId !== '') {
            $payload['author'] = [
                'reference' => 'Practitioner/' . $ihsPractitionerId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        } elseif ($orgId !== '') {
            $payload['author'] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $activeCfg->ss_faskes_name ?? 'Faskes',
            ];
        }

        return $payload;
    }
    public function menu_satu_episode_of_care_list(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $tglMulai = trim((string) $request->input('tgl_mulai', date('Y-m-d')));
        $tglSelesai = trim((string) $request->input('tgl_selesai', date('Y-m-d')));
        $search = trim((string) $request->input('search', ''));
        $statusFilter = strtolower(trim((string) $request->input('sync_status', 'all')));

        $tglRegCol = Schema::hasColumn('medical_registrasi', 'tanggal_registrasi')
            ? 'reg.tanggal_registrasi'
            : (Schema::hasColumn('medical_registrasi', 'tgl_registrasi') ? 'reg.tgl_registrasi' : 'reg.created_at');

        $query = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->leftJoin('ss_encounter as enc', 'reg.no_registrasi', '=', 'enc.no_registrasi')
            ->leftJoin('ss_clinical_resource as eoc', function ($join) {
                $join->on('reg.no_registrasi', '=', 'eoc.no_registrasi')
                    ->where('eoc.resource_type', '=', 'EpisodeOfCare');
            })
            ->leftJoin('ss_clinical_resource as cp', function ($join) {
                $join->on('reg.no_registrasi', '=', 'cp.no_registrasi')
                    ->where('cp.resource_type', '=', 'CarePlan');
            })
            ->select([
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                DB::raw($tglRegCol . ' as tanggal_registrasi'),
                'p.nama as pasien_nama',
                'p.pid as pasien_rm',
                'enc.ihs_patient_id',
                'enc.ihs_encounter_id',
                'enc.ihs_practitioner_id',
                'enc.ss_faskes_code',
                'eoc.id_ss_resource as eoc_id',
                'eoc.internal_ref_id',
                'eoc.ihs_resource_id as ihs_episode_id',
                'eoc.sync_status',
                'eoc.last_error_message',
                'eoc.payload_json',
                'eoc.synced_at',
                'cp.id_ss_resource as careplan_id',
                'cp.internal_ref_id as careplan_ref_id',
                'cp.ihs_resource_id as ihs_careplan_id',
                'cp.sync_status as careplan_sync_status',
                'cp.last_error_message as careplan_error_message',
                'cp.payload_json as careplan_payload_json',
                'cp.synced_at as careplan_synced_at',
            ]);

        if ($tglMulai !== '' && $tglSelesai !== '') {
            $query->whereBetween(DB::raw('DATE(' . $tglRegCol . ')'), [$tglMulai, $tglSelesai]);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reg.no_registrasi', 'like', '%' . $search . '%')
                    ->orWhere('p.nama', 'like', '%' . $search . '%')
                    ->orWhere('p.pid', 'like', '%' . $search . '%')
                    ->orWhere('eoc.ihs_resource_id', 'like', '%' . $search . '%')
                    ->orWhere('cp.ihs_resource_id', 'like', '%' . $search . '%');
            });
        }

        $rows = $query->orderByDesc('reg.id')->limit(200)->get();

        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $rows = $rows->filter(function ($r) use ($statusFilter) {
                $eocSt = strtolower((string) ($r->sync_status ?? 'pending'));
                $cpSt = strtolower((string) ($r->careplan_sync_status ?? ''));
                if ($statusFilter === 'pending') {
                    return ($r->eoc_id === null || $eocSt === 'pending') || ($r->careplan_id !== null && $cpSt === 'pending');
                }
                return $eocSt === $statusFilter || $cpSt === $statusFilter;
            })->values();
        }

        return response()->json([
            'status' => true,
            'data'   => $rows,
        ]);
    }
    public function menu_satu_episode_of_care_save(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'no_registrasi' => 'required',
        ]);

        if (!Schema::hasTable('ss_clinical_resource')) {
            return response()->json(['status' => false, 'message' => 'Tabel ss_clinical_resource belum tersedia.'], 404);
        }

        $noReg = trim((string) $request->input('no_registrasi'));

        $tglRegCol = Schema::hasColumn('medical_registrasi', 'tanggal_registrasi')
            ? 'reg.tanggal_registrasi'
            : (Schema::hasColumn('medical_registrasi', 'tgl_registrasi') ? 'reg.tgl_registrasi' : 'reg.created_at');

        $reg = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->where('reg.no_registrasi', $noReg)
            ->select([
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                DB::raw($tglRegCol . ' as tanggal_registrasi'),
                'p.nama as pasien_nama',
                'p.pid as pasien_rm',
            ])
            ->first();

        if (!$reg) {
            return response()->json(['status' => false, 'message' => 'Data registrasi tidak ditemukan.'], 404);
        }

        $enc = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter')->where('no_registrasi', $noReg)->first()
            : null;

        $faskesCode = strtoupper(trim((string) (
            $request->input('ss_faskes_code')
            ?: ($enc->ss_faskes_code ?? '')
            ?: (Schema::hasTable('ss_config')
                ? DB::table('ss_config')->where('ss_status', 1)->orderBy('id_ss_config')->value('ss_faskes_code')
                : '')
        )));

        $activeCfg = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$faskesCode])->where('ss_status', 1)->first()
            : null;

        $orgId = trim((string) ($activeCfg->ss_organization_id ?? ''));
        $ihsPatientId = trim((string) ($enc->ihs_patient_id ?? ''));
        $ihsPractitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($ihsPractitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $ihsPractitionerId)->first()
            : null;

        $eocStatus = trim((string) $request->input('status', 'active'));
        $eocTypeCode = trim((string) $request->input('type_code', 'pac'));
        $eocTypeDisplay = trim((string) $request->input('type_display', 'Postacute Care'));
        $startDate = trim((string) $request->input('start_date', ''));
        $endDate = trim((string) $request->input('end_date', ''));
        $conditionId = trim((string) $request->input('condition_id', ''));
        $conditionDisplay = trim((string) $request->input('condition_display', ''));

        $startIso = $startDate !== ''
            ? date('c', strtotime($startDate))
            : (!empty($reg->tanggal_registrasi) ? date('c', strtotime($reg->tanggal_registrasi)) : now()->toIso8601String());

        $period = ['start' => $startIso];
        if ($endDate !== '') {
            $period['end'] = date('c', strtotime($endDate));
        }

        $internalRef = 'EOC-' . $noReg . '-' . $reg->registrasi_id;

        $existing = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $noReg)
            ->where('resource_type', 'EpisodeOfCare')
            ->orderByDesc('id_ss_resource')
            ->first();

        $payload = [
            'resourceType' => 'EpisodeOfCare',
            'identifier'   => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/episode-of-care/' . $orgId,
                    'use'    => 'official',
                    'value'  => $internalRef,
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
                'reference' => $ihsPatientId !== '' ? 'Patient/' . $ihsPatientId : 'Patient/' . ($reg->pasien_rm ?? ''),
                'display'   => $reg->pasien_nama,
            ],
            'period' => $period,
        ];

        if ($orgId !== '') {
            $payload['managingOrganization'] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $activeCfg->ss_faskes_name ?? 'Faskes',
            ];
        }

        if ($ihsPractitionerId !== '') {
            $payload['careManager'] = [
                'reference' => 'Practitioner/' . $ihsPractitionerId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        }

        if ($conditionId !== '') {
            $payload['diagnosis'] = [
                [
                    'condition' => [
                        'reference' => 'Condition/' . $conditionId,
                        'display'   => $conditionDisplay !== '' ? $conditionDisplay : 'Diagnosis',
                    ],
                    'rank' => 1,
                ],
            ];
        }

        $vals = [
            'ss_faskes_code'   => $faskesCode,
            'no_registrasi'    => $noReg,
            'ihs_encounter_id' => $enc->ihs_encounter_id ?? null,
            'resource_type'    => 'EpisodeOfCare',
            'internal_ref_id'  => $existing->internal_ref_id ?? $internalRef,
            'code_system'      => 'http://terminology.hl7.org/CodeSystem/episodeofcare-type',
            'code_value'       => $eocTypeCode,
            'code_display'     => $eocTypeDisplay,
            'payload_json'     => json_encode($payload, JSON_UNESCAPED_SLASHES),
            'sync_status'      => ($existing && strtolower((string) $existing->sync_status) === 'success') ? 'success' : 'pending',
            'updated_at'       => now(),
        ];

        $clean = [];
        foreach ($vals as $col => $val) {
            if (Schema::hasColumn('ss_clinical_resource', $col)) {
                $clean[$col] = $val;
            }
        }

        if ($existing) {
            DB::table('ss_clinical_resource')->where('id_ss_resource', $existing->id_ss_resource)->update($clean);
            $eocId = (int) $existing->id_ss_resource;
        } else {
            if (Schema::hasColumn('ss_clinical_resource', 'created_at')) {
                $clean['created_at'] = now();
            }
            $eocId = (int) DB::table('ss_clinical_resource')->insertGetId($clean, 'id_ss_resource');
        }

        $existingCp = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $noReg)
            ->where('resource_type', 'CarePlan')
            ->orderByDesc('id_ss_resource')
            ->first();

        $hasCpInput = $request->hasAny([
            'careplan_enabled',
            'careplan_status',
            'careplan_intent',
            'careplan_title',
            'careplan_description',
            'careplan_activity_detail',
            'careplan_start_date',
            'careplan_end_date',
            'careplan_scheduled_date',
        ]);

        $cpEnabledRaw = $request->input('careplan_enabled', null);
        $cpEnabled = $cpEnabledRaw !== null
            ? in_array((string) $cpEnabledRaw, ['1', 'true', 'on', 'yes'], true)
            : ($existingCp !== null || $hasCpInput);

        $carePlanId = $existingCp ? (int) $existingCp->id_ss_resource : 0;
        $carePlanPayload = null;

        if ($cpEnabled) {
            $existingCpDecoded = [];
            if ($existingCp && !empty($existingCp->payload_json)) {
                $tmpCp = json_decode((string) $existingCp->payload_json, true);
                if (is_array($tmpCp)) {
                    $existingCpDecoded = $tmpCp;
                }
            }

            $eocIhsId = trim((string) ($existing->ihs_resource_id ?? ''));
            $eocRefTarget = $eocIhsId !== '' ? 'EpisodeOfCare/' . $eocIhsId : 'EpisodeOfCare/' . $internalRef;
            $internalRefCp = $existingCp->internal_ref_id ?? ('CP-' . $noReg . '-' . $reg->registrasi_id);

            $cpTitleVal = trim((string) ($request->input('careplan_title') ?? data_get($existingCpDecoded, 'title', 'Rencana Tindak Lanjut & Kontrol')));
            $cpDescVal = trim((string) ($request->input('careplan_description') ?? data_get($existingCpDecoded, 'description', 'Kontrol lanjutan dan evaluasi kondisi pasien.')));
            $cpActVal = trim((string) ($request->input('careplan_activity_detail') ?? data_get($existingCpDecoded, 'activity.0.detail.description', $cpDescVal)));

            $carePlanPayload = $this->buildCarePlanPayload(
                $reg,
                $enc,
                $activeCfg,
                $practRow,
                $internalRefCp,
                $eocRefTarget,
                [
                    'status'          => $request->input('careplan_status') ?? data_get($existingCpDecoded, 'status', 'active'),
                    'intent'          => $request->input('careplan_intent') ?? data_get($existingCpDecoded, 'intent', 'plan'),
                    'title'           => $cpTitleVal,
                    'description'     => $cpDescVal,
                    'activity_detail' => $cpActVal,
                    'start_date'      => $request->input('careplan_start_date') ?? data_get($existingCpDecoded, 'period.start', ''),
                    'end_date'        => $request->input('careplan_end_date') ?? data_get($existingCpDecoded, 'period.end', ''),
                    'scheduled_date'  => $request->input('careplan_scheduled_date') ?? data_get($existingCpDecoded, 'activity.0.detail.scheduledString', ''),
                ]
            );

            $cpVals = [
                'ss_faskes_code'   => $faskesCode,
                'no_registrasi'    => $noReg,
                'ihs_encounter_id' => $enc->ihs_encounter_id ?? null,
                'resource_type'    => 'CarePlan',
                'internal_ref_id'  => $internalRefCp,
                'code_system'      => 'http://terminology.hl7.org/CodeSystem/careplan-category',
                'code_value'       => trim((string) ($request->input('careplan_intent') ?? data_get($existingCpDecoded, 'intent', 'plan'))),
                'code_display'     => $cpTitleVal !== '' ? $cpTitleVal : 'Rencana Tindak Lanjut & Kontrol',
                'payload_json'     => json_encode($carePlanPayload, JSON_UNESCAPED_SLASHES),
                'sync_status'      => ($existingCp && strtolower((string) $existingCp->sync_status) === 'success') ? 'success' : 'pending',
                'updated_at'       => now(),
            ];

            $cleanCp = [];
            foreach ($cpVals as $col => $val) {
                if (Schema::hasColumn('ss_clinical_resource', $col)) {
                    $cleanCp[$col] = $val;
                }
            }

            if ($existingCp) {
                DB::table('ss_clinical_resource')->where('id_ss_resource', $existingCp->id_ss_resource)->update($cleanCp);
                $carePlanId = (int) $existingCp->id_ss_resource;
            } else {
                if (Schema::hasColumn('ss_clinical_resource', 'created_at')) {
                    $cleanCp['created_at'] = now();
                }
                $carePlanId = (int) DB::table('ss_clinical_resource')->insertGetId($cleanCp, 'id_ss_resource');
            }
        }

        return response()->json([
            'status'           => true,
            'eoc_id'           => $eocId,
            'careplan_id'      => $carePlanId,
            'payload'          => $payload,
            'careplan_payload' => $carePlanPayload,
            'message'          => $cpEnabled
                ? 'Data EpisodeOfCare & Rencana Perawatan (CarePlan) berhasil disimpan ke antrean SATUSEHAT.'
                : 'Data EpisodeOfCare berhasil disimpan ke antrean SATUSEHAT.',
        ]);
    }
    public function menu_satu_episode_of_care_send(Request $request, $akses, $id, SatuSehatService $satuSehatService)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'no_registrasi' => 'required',
        ]);

        $mode = strtolower(trim((string) $request->input('mode', 'all')));

        // Simpan/perbarui antrean terlebih dahulu
        $saveResp = $this->menu_satu_episode_of_care_save($request, $akses, $id);
        $saveData = json_decode($saveResp->getContent(), true);
        if (empty($saveData['status'])) {
            return $saveResp;
        }

        $eocId      = (int) ($saveData['eoc_id'] ?? 0);
        $carePlanId = (int) ($saveData['careplan_id'] ?? 0);
        $noReg      = trim((string) $request->input('no_registrasi'));

        $uuidPattern = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i';
        $eocIhsId = null;

        if (in_array($mode, ['eoc', 'careplan', 'all'], true) && $eocId > 0) {
            $eocRow = DB::table('ss_clinical_resource')
                ->where('id_ss_resource', $eocId)
                ->first();

            $existingEocIhs = trim((string) ($eocRow->ihs_resource_id ?? ''));
            $isValidEocUuid = $existingEocIhs !== '' && (bool) preg_match($uuidPattern, $existingEocIhs);

            if ($mode !== 'careplan' || !$isValidEocUuid) {
                $result = $satuSehatService->sendEpisodeOfCare($eocId);
                if (empty($result['ok'])) {
                    $errMsg = (string) ($result['message'] ?? 'Gagal mengirim EpisodeOfCare ke SATUSEHAT.');
                    $errorCode = 'EOC_SEND_FAILED';

                    $isInvalidUuid = stripos($errMsg, '20020') !== false || stripos($errMsg, 'UUID') !== false;
                    $isDuplicateActive = stripos($errMsg, '10109') !== false || stripos($errMsg, 'duplicated EpisodeOfCare') !== false;

                    // Jika ditolak 10109 (duplikat active), otomatis cari & tautkan UUID EOC aktif di SATUSEHAT
                    if ($isDuplicateActive && method_exists($satuSehatService, 'lookupActiveEpisodeOfCareId')) {
                        $encRow = DB::table('ss_encounter')->where('no_registrasi', $noReg)->first();
                        $foundId = $satuSehatService->lookupActiveEpisodeOfCareId(
                            strtoupper((string) ($eocRow->ss_faskes_code ?? $encRow->ss_faskes_code ?? '')),
                            (string) ($encRow->ihs_patient_id ?? ''),
                            (string) ($eocRow->code_value ?? 'pac')
                        );

                        if ($foundId !== null && (bool) preg_match($uuidPattern, $foundId)) {
                            DB::table('ss_clinical_resource')->where('id_ss_resource', $eocId)->update([
                                'ihs_resource_id'    => $foundId,
                                'sync_status'        => 'success',
                                'last_error_message' => null,
                                'synced_at'          => now(),
                                'updated_at'         => now(),
                            ]);
                            $existingEocIhs = $foundId;
                            $isValidEocUuid = true;
                            $isDuplicateActive = false;
                        }
                    }

                    if ($isValidEocUuid && !$isDuplicateActive) {
                        $eocIhsId = $existingEocIhs;
                    } else {
                        if ($isInvalidUuid) {
                            $errorCode = 'EOC_INVALID_UUID';
                            $errMsg .= ' (ihs_resource_id di ss_clinical_resource bukan UUID valid; kosongkan atau isi UUID asli dari SATUSEHAT).';
                        } elseif ($isDuplicateActive) {
                            $errorCode = 'EOC_DUPLICATE_ACTIVE';
                            $errMsg .= ' (EpisodeOfCare tipe/status active sudah ada di SATUSEHAT; selesaikan episode lama atau tautkan ihs_resource_id yang aktif).';
                        }

                        return response()->json([
                            'status'     => false,
                            'error_code' => $errorCode,
                            'message'    => $errMsg,
                        ], 422);
                    }
                } else {
                    $eocIhsId = $result['ihs_resource_id'] ?? null;
                }
            } else {
                $eocIhsId = $existingEocIhs;
            }
        }

        $cpIhsId = null;
        $sendCp = in_array($mode, ['careplan', 'all'], true) && $carePlanId > 0;
        if ($sendCp) {
            $cpRow = DB::table('ss_clinical_resource')->where('id_ss_resource', $carePlanId)->first();
            if ($cpRow && !empty($cpRow->payload_json)) {
                $cpDecoded = json_decode((string) $cpRow->payload_json, true);
                if (is_array($cpDecoded) && !empty($eocIhsId)) {
                    $cpDecoded['basedOn'] = [[
                        'reference' => 'EpisodeOfCare/' . $eocIhsId,
                        'display'   => 'EpisodeOfCare ' . $noReg,
                    ]];
                    DB::table('ss_clinical_resource')->where('id_ss_resource', $carePlanId)->update([
                        'payload_json' => json_encode($cpDecoded, JSON_UNESCAPED_SLASHES),
                        'updated_at'   => now(),
                    ]);
                }
            }

            $cpRes = method_exists($satuSehatService, 'sendCarePlan')
                ? $satuSehatService->sendCarePlan($carePlanId)
                : $satuSehatService->sendClinicalResource($carePlanId);

            if (empty($cpRes['ok'])) {
                return response()->json([
                    'status'  => false,
                    'message' => $cpRes['message'] ?? 'Gagal mengirim Rencana Perawatan (CarePlan) ke SATUSEHAT.',
                ], 422);
            }
            $cpIhsId = $cpRes['ihs_resource_id'] ?? null;
        }

        $msg = 'EpisodeOfCare berhasil dikirim ke SATUSEHAT.';
        if ($mode === 'careplan') {
            $msg = 'Rencana Perawatan (CarePlan) berhasil dikirim ke SATUSEHAT.';
        } elseif ($mode === 'all' && $carePlanId > 0) {
            $msg = 'EpisodeOfCare & Rencana Perawatan (CarePlan) berhasil dikirim ke SATUSEHAT.';
        }

        return response()->json([
            'status'          => true,
            'ihs_resource_id' => $eocIhsId ?? $cpIhsId,
            'ihs_careplan_id' => $cpIhsId,
            'message'         => $msg,
        ]);
    }
    // RIWAYAT ALERGI KLINIK
    public function menu_satu_alergi_riwayat_klinik(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        return view('app-satu-sehat.menu.menu-alergi-riwayat-klinik', [
            'akses' => $akses,
            'code'  => $id,
        ]);
    }
    public function menu_satu_alergi_riwayat_klinik_list(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $tglMulai     = trim((string) $request->input('tgl_mulai', date('Y-m-d')));
        $tglSelesai   = trim((string) $request->input('tgl_selesai', date('Y-m-d')));
        $search       = trim((string) $request->input('search', ''));
        $statusFilter = strtolower(trim((string) $request->input('sync_status', 'all')));
        $typeFilter   = trim((string) $request->input('resource_type', 'all'));

        $tglRegCol = Schema::hasColumn('medical_registrasi', 'tanggal_registrasi')
            ? 'reg.tanggal_registrasi'
            : (Schema::hasColumn('medical_registrasi', 'tgl_registrasi') ? 'reg.tgl_registrasi' : 'reg.created_at');

        $query = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->leftJoin('ss_encounter as enc', 'reg.no_registrasi', '=', 'enc.no_registrasi')
            ->select([
                'reg.id as registrasi_id',
                'reg.no_registrasi',
                DB::raw($tglRegCol . ' as tanggal_registrasi'),
                'p.nama as pasien_nama',
                'p.pid as pasien_rm',
                'enc.ihs_patient_id',
                'enc.ihs_encounter_id',
                'enc.ihs_practitioner_id',
                'enc.ss_faskes_code',
            ]);

        if ($tglMulai !== '' && $tglSelesai !== '') {
            $query->whereBetween(DB::raw('DATE(' . $tglRegCol . ')'), [$tglMulai, $tglSelesai]);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('reg.no_registrasi', 'like', '%' . $search . '%')
                    ->orWhere('p.nama', 'like', '%' . $search . '%')
                    ->orWhere('p.pid', 'like', '%' . $search . '%')
                    ->orWhere('enc.ihs_patient_id', 'like', '%' . $search . '%');
            });
        }

        $regs = $query->orderByDesc('reg.id')->limit(200)->get();
        $noRegs = $regs->pluck('no_registrasi')->filter()->unique()->values()->all();

        $resourcesByReg = [];
        if (!empty($noRegs) && Schema::hasTable('ss_clinical_resource')) {
            $resQuery = DB::table('ss_clinical_resource')
                ->whereIn('no_registrasi', $noRegs)
                ->whereIn('resource_type', ['AllergyIntolerance', 'Condition']);

            if ($typeFilter !== 'all' && in_array($typeFilter, ['AllergyIntolerance', 'Condition'], true)) {
                $resQuery->where('resource_type', $typeFilter);
            }

            $resRows = $resQuery->orderByDesc('id_ss_resource')->get();
            foreach ($resRows as $r) {
                $resourcesByReg[$r->no_registrasi][] = $r;
            }
        }

        $items = [];
        foreach ($regs as $reg) {
            $listRes = $resourcesByReg[$reg->no_registrasi] ?? [];
            $allergyRows = array_values(array_filter($listRes, fn($x) => $x->resource_type === 'AllergyIntolerance'));
            $condRows    = array_values(array_filter($listRes, fn($x) => $x->resource_type === 'Condition'));

            $allergyOk = count(array_filter($allergyRows, fn($x) => strtolower((string) $x->sync_status) === 'success'));
            $condOk    = count(array_filter($condRows, fn($x) => strtolower((string) $x->sync_status) === 'success'));
            $anyErr    = collect($listRes)->first(fn($x) => strtolower((string) $x->sync_status) === 'failed');

            $rowStatus = 'pending';
            if (count($listRes) > 0 && $allergyOk + $condOk === count($listRes)) {
                $rowStatus = 'success';
            } elseif ($anyErr) {
                $rowStatus = 'failed';
            }

            if ($statusFilter !== 'all' && $rowStatus !== $statusFilter) {
                continue;
            }

            $items[] = [
                'registrasi_id'        => $reg->registrasi_id,
                'no_registrasi'        => $reg->no_registrasi,
                'tanggal_registrasi'   => $reg->tanggal_registrasi,
                'pasien_nama'          => $reg->pasien_nama,
                'pasien_rm'            => $reg->pasien_rm,
                'ihs_patient_id'       => $reg->ihs_patient_id,
                'ihs_encounter_id'     => $reg->ihs_encounter_id,
                'ihs_practitioner_id'  => $reg->ihs_practitioner_id,
                'ss_faskes_code'       => $reg->ss_faskes_code,
                'allergy_count'        => count($allergyRows),
                'allergy_success'      => $allergyOk,
                'condition_count'      => count($condRows),
                'condition_success'    => $condOk,
                'summary_status'       => $rowStatus,
                'last_error_message'   => $anyErr->last_error_message ?? null,
                'resources'            => $listRes,
            ];
        }

        return response()->json([
            'status' => true,
            'data'   => $items,
        ]);
    }
    public function menu_satu_alergi_riwayat_klinik_save(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'no_registrasi' => 'required|string',
            'resource_type' => 'required|in:AllergyIntolerance,Condition',
            'code_value'    => 'required|string',
            'code_display'  => 'required|string',
        ]);

        if (!Schema::hasTable('ss_clinical_resource')) {
            return response()->json(['status' => false, 'message' => 'Tabel ss_clinical_resource belum tersedia.'], 404);
        }

        $noReg        = trim((string) $request->input('no_registrasi'));
        $resourceType = trim((string) $request->input('resource_type'));
        $recordId     = (int) $request->input('id_ss_resource', 0);

        $reg = DB::table('medical_registrasi as reg')
            ->join('medical_patient as p', 'reg.pasien_id', '=', 'p.id')
            ->where('reg.no_registrasi', $noReg)
            ->select('reg.id as registrasi_id', 'reg.no_registrasi', 'p.nama as pasien_nama', 'p.pid as pasien_rm')
            ->first();

        if (!$reg) {
            return response()->json(['status' => false, 'message' => 'Data registrasi tidak ditemukan.'], 404);
        }

        $enc = Schema::hasTable('ss_encounter')
            ? DB::table('ss_encounter')->where('no_registrasi', $noReg)->first()
            : null;

        $faskesCode = strtoupper(trim((string) (
            $request->input('ss_faskes_code')
            ?: ($enc->ss_faskes_code ?? '')
            ?: (Schema::hasTable('ss_config')
                ? DB::table('ss_config')->where('ss_status', 1)->orderBy('id_ss_config')->value('ss_faskes_code')
                : '')
        )));

        $cfg = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$faskesCode])->where('ss_status', 1)->first()
            : null;

        $orgId            = trim((string) ($cfg->ss_organization_id ?? ''));
        $ihsPatientId     = trim((string) ($enc->ihs_patient_id ?? ''));
        $ihsEncounterId   = trim((string) ($enc->ihs_encounter_id ?? ''));
        $ihsPractitioner  = trim((string) ($enc->ihs_practitioner_id ?? ''));

        $codeSystem  = trim((string) $request->input('code_system', ''));
        $codeValue   = trim((string) $request->input('code_value'));
        $codeDisplay = trim((string) $request->input('code_display'));
        $onsetDate   = trim((string) $request->input('onset_date', ''));
        $noteText    = trim((string) $request->input('note', ''));

        $existing = $recordId > 0
            ? DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->first()
            : null;

        $internalRef = $existing->internal_ref_id
            ?? (($resourceType === 'AllergyIntolerance' ? 'ALG-' : 'COND-') . $noReg . '-' . ($recordId > 0 ? $recordId : time()));

        if ($resourceType === 'AllergyIntolerance') {
            $codeSystem = $codeSystem !== '' ? $codeSystem : 'http://snomed.info/sct';
            $category   = trim((string) $request->input('category', 'medication'));
            $criticality = trim((string) $request->input('criticality', 'low'));
            $clinStatus = trim((string) $request->input('clinical_status', 'active'));
            $verStatus  = trim((string) $request->input('verification_status', 'confirmed'));
            $reactionText = trim((string) $request->input('reaction_manifestation', ''));
            $severity     = trim((string) $request->input('reaction_severity', 'mild'));

            $payload = [
                'resourceType' => 'AllergyIntolerance',
                'meta'         => [
                    'profile' => ['https://fhir.kemkes.go.id/r4/StructureDefinition/AllergyIntolerance'],
                ],
                'identifier' => [[
                    'system' => 'http://sys-ids.kemkes.go.id/allergy/' . $orgId,
                    'use'    => 'official',
                    'value'  => $internalRef,
                ]],
                'clinicalStatus' => [
                    'coding' => [[
                        'system'  => 'http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical',
                        'code'    => $clinStatus,
                        'display' => ucfirst($clinStatus),
                    ]],
                ],
                'verificationStatus' => [
                    'coding' => [[
                        'system'  => 'http://terminology.hl7.org/CodeSystem/allergyintolerance-verification',
                        'code'    => $verStatus,
                        'display' => ucfirst($verStatus),
                    ]],
                ],
                'category'    => [$category],
                'criticality' => $criticality,
                'code'        => [
                    'coding' => [[
                        'system'  => $codeSystem,
                        'code'    => $codeValue,
                        'display' => $codeDisplay,
                    ]],
                    'text' => $codeDisplay,
                ],
                'patient' => [
                    'reference' => 'Patient/' . ($ihsPatientId !== '' ? $ihsPatientId : ($reg->pasien_rm ?? '')),
                    'display'   => $reg->pasien_nama,
                ],
                'recordedDate' => now()->toIso8601String(),
            ];

            if ($ihsEncounterId !== '') {
                $payload['encounter'] = ['reference' => 'Encounter/' . $ihsEncounterId];
            }
            if ($ihsPractitioner !== '') {
                $payload['recorder'] = ['reference' => 'Practitioner/' . $ihsPractitioner];
            }
            if ($onsetDate !== '') {
                $payload['onsetDateTime'] = date('c', strtotime($onsetDate));
            }
            if ($noteText !== '') {
                $payload['note'] = [['text' => $noteText]];
            }
            if ($reactionText !== '') {
                $payload['reaction'] = [[
                    'manifestation' => [[
                        'coding' => [[
                            'system'  => 'http://snomed.info/sct',
                            'code'    => '271807003',
                            'display' => $reactionText,
                        ]],
                        'text' => $reactionText,
                    ]],
                    'severity' => $severity,
                ]];
            }
        } else {
            $codeSystem = $codeSystem !== '' ? $codeSystem : 'http://hl7.org/fhir/sid/icd-10';
            $clinStatus = trim((string) $request->input('clinical_status', 'active'));
            $verStatus  = trim((string) $request->input('verification_status', 'confirmed'));
            $catCode    = trim((string) $request->input('condition_category', 'problem-list-item'));
            $catDisplay = $catCode === 'encounter-diagnosis' ? 'Encounter Diagnosis' : 'Problem List Item';

            $payload = [
                'resourceType' => 'Condition',
                'meta'         => [
                    'profile' => ['https://fhir.kemkes.go.id/r4/StructureDefinition/Condition'],
                ],
                'clinicalStatus' => [
                    'coding' => [[
                        'system'  => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                        'code'    => $clinStatus,
                        'display' => ucfirst($clinStatus),
                    ]],
                ],
                'verificationStatus' => [
                    'coding' => [[
                        'system'  => 'http://terminology.hl7.org/CodeSystem/condition-ver-status',
                        'code'    => $verStatus,
                        'display' => ucfirst($verStatus),
                    ]],
                ],
                'category' => [[
                    'coding' => [[
                        'system'  => 'http://terminology.hl7.org/CodeSystem/condition-category',
                        'code'    => $catCode,
                        'display' => $catDisplay,
                    ]],
                ]],
                'code' => [
                    'coding' => [[
                        'system'  => $codeSystem,
                        'code'    => $codeValue,
                        'display' => $codeDisplay,
                    ]],
                    'text' => $codeDisplay,
                ],
                'subject' => [
                    'reference' => 'Patient/' . ($ihsPatientId !== '' ? $ihsPatientId : ($reg->pasien_rm ?? '')),
                    'display'   => $reg->pasien_nama,
                ],
                'recordedDate' => now()->toIso8601String(),
            ];

            if ($ihsEncounterId !== '') {
                $payload['encounter'] = ['reference' => 'Encounter/' . $ihsEncounterId];
            }
            if ($onsetDate !== '') {
                $payload['onsetDateTime'] = date('c', strtotime($onsetDate));
            }
            if ($noteText !== '') {
                $payload['note'] = [['text' => $noteText]];
            }
        }

        $vals = [
            'ss_faskes_code'   => $faskesCode,
            'no_registrasi'    => $noReg,
            'ihs_encounter_id' => $ihsEncounterId !== '' ? $ihsEncounterId : null,
            'resource_type'    => $resourceType,
            'internal_ref_id'  => $internalRef,
            'code_system'      => $codeSystem,
            'code_value'       => $codeValue,
            'code_display'     => $codeDisplay,
            'payload_json'     => json_encode($payload, JSON_UNESCAPED_SLASHES),
            'sync_status'      => ($existing && strtolower((string) $existing->sync_status) === 'success') ? 'success' : 'pending',
            'updated_at'       => now(),
        ];

        $clean = array_filter(
            $vals,
            fn($v, $col) => Schema::hasColumn('ss_clinical_resource', $col),
            ARRAY_FILTER_USE_BOTH
        );

        if ($existing) {
            DB::table('ss_clinical_resource')->where('id_ss_resource', $existing->id_ss_resource)->update($clean);
            $savedId = (int) $existing->id_ss_resource;
        } else {
            if (Schema::hasColumn('ss_clinical_resource', 'created_at')) {
                $clean['created_at'] = now();
            }
            $savedId = (int) DB::table('ss_clinical_resource')->insertGetId($clean, 'id_ss_resource');
        }

        return response()->json([
            'status'         => true,
            'id_ss_resource' => $savedId,
            'payload'        => $payload,
            'message'        => 'Data ' . $resourceType . ' berhasil disimpan ke antrean.',
        ]);
    }
    public function menu_satu_alergi_riwayat_klinik_send(Request $request, $akses, $id, SatuSehatService $satuSehatService)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $recordId = (int) $request->input('id_ss_resource', 0);
        if ($recordId <= 0) {
            return response()->json(['status' => false, 'message' => 'ID resource tidak valid.'], 422);
        }

        $row = DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->first();
        if (!$row) {
            return response()->json(['status' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        if ($row->resource_type === 'AllergyIntolerance' && method_exists($satuSehatService, 'sendAllergyIntolerance')) {
            $res = $satuSehatService->sendAllergyIntolerance($recordId);
        } elseif ($row->resource_type === 'Condition' && method_exists($satuSehatService, 'sendCondition')) {
            $res = $satuSehatService->sendCondition($recordId);
        } else {
            $res = $satuSehatService->sendClinicalResource($recordId);
        }

        if (empty($res['ok'])) {
            return response()->json([
                'status'  => false,
                'message' => $res['message'] ?? 'Gagal mengirim ke SATUSEHAT.',
            ], 422);
        }

        return response()->json([
            'status'          => true,
            'ihs_resource_id' => $res['ihs_resource_id'] ?? null,
            'message'         => $row->resource_type . ' berhasil dikirim ke SATUSEHAT.',
        ]);
    }
    public function menu_satu_alergi_riwayat_klinik_send_batch(Request $request, $akses, $id, SatuSehatService $satuSehatService)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['status' => false, 'message' => 'Pilih minimal 1 data untuk dikirim.'], 422);
        }

        $success = 0;
        $failed  = [];

        foreach ($ids as $recId) {
            $recId = (int) $recId;
            $row = DB::table('ss_clinical_resource')->where('id_ss_resource', $recId)->first();
            if (!$row) {
                $failed[] = "#{$recId}: data tidak ditemukan";
                continue;
            }

            if ($row->resource_type === 'AllergyIntolerance' && method_exists($satuSehatService, 'sendAllergyIntolerance')) {
                $res = $satuSehatService->sendAllergyIntolerance($recId);
            } elseif ($row->resource_type === 'Condition' && method_exists($satuSehatService, 'sendCondition')) {
                $res = $satuSehatService->sendCondition($recId);
            } else {
                $res = $satuSehatService->sendClinicalResource($recId);
            }

            if (!empty($res['ok'])) {
                $success++;
            } else {
                $failed[] = ($row->no_registrasi ?? "#{$recId}") . ' (' . $row->resource_type . '): ' . ($res['message'] ?? 'Gagal');
            }
        }

        return response()->json([
            'status'  => count($failed) === 0,
            'success' => $success,
            'failed'  => $failed,
            'message' => "Selesai: {$success} berhasil, " . count($failed) . " gagal.",
        ]);
    }
    // ASESMENT RENCANA KLINIK
    public function menu_satu_asesmen_rencana_klinik(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        return view('app-satu-sehat.menu.menu-asesment-rencana-klinik', [
            'akses' => $akses,
            'code'  => $id,
        ]);
    }
    public function menu_satu_asesmen_rencana_klinik_list(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $syncStatus   = $request->get('sync_status', 'all');
        $resourceType = $request->get('resource_type', 'all');
        $tglMulai     = $request->get('tgl_mulai', date('Y-m-d'));
        $tglSelesai   = $request->get('tgl_selesai', date('Y-m-d'));
        $search       = trim((string) $request->get('search', ''));

        $query = DB::table('medical_registrasi as r')
            ->leftJoin('medical_patient as p', 'p.id', '=', 'r.pasien_id')
            ->leftJoin('ss_patient as ssp', function ($join) {
                $join->on('ssp.no_rm', '=', 'p.pid')
                    ->orOn(function ($q) {
                        $q->on('ssp.nik', '=', 'p.no_id')
                            ->whereNotNull('p.no_id')
                            ->where('p.no_id', '!=', '');
                    });
            })
            ->leftJoin('ss_encounter as enc', 'enc.no_registrasi', '=', 'r.no_registrasi')
            ->select([
                'r.id as registrasi_id',
                'r.no_registrasi',
                'r.tanggal_registrasi',
                'r.jenis_layanan',
                'r.status_kunjungan',
                'p.pid as pasien_rm',
                'p.nama as pasien_nama',
                'p.no_id as pasien_nik',
                'ssp.ihs_patient_id',
                'enc.ihs_encounter_id as ihs_encounter_id',
                'enc.ss_faskes_code',
            ])
            ->whereNull('r.deleted_at')
            ->whereDate('r.tanggal_registrasi', '>=', $tglMulai)
            ->whereDate('r.tanggal_registrasi', '<=', $tglSelesai);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('r.no_registrasi', 'like', "%{$search}%")
                    ->orWhere('p.pid', 'like', "%{$search}%")
                    ->orWhere('p.nama', 'like', "%{$search}%")
                    ->orWhere('p.no_id', 'like', "%{$search}%")
                    ->orWhere('ssp.ihs_patient_id', 'like', "%{$search}%")
                    ->orWhere('enc.ihs_encounter_id', 'like', "%{$search}%");
            });
        }

        $registrations = $query
            ->orderByDesc('r.tanggal_registrasi')
            ->limit(200)
            ->get()
            ->unique('no_registrasi')
            ->values();

        $regNumbers = $registrations->pluck('no_registrasi')->filter()->values();

        $resourcesByReg = collect();
        if ($regNumbers->isNotEmpty() && Schema::hasTable('ss_asesmen_rencana_klinik')) {
            $resQuery = DB::table('ss_asesmen_rencana_klinik')
                ->whereIn('no_registrasi', $regNumbers);

            if ($resourceType !== 'all' && $resourceType !== '') {
                $resQuery->where('resource_type', $resourceType);
            }

            $resourcesByReg = $resQuery->orderBy('id_ss_resource')->get()->groupBy('no_registrasi');
        }

        $data = [];
        foreach ($registrations as $reg) {
            $items = $resourcesByReg->get($reg->no_registrasi, collect());

            if ($syncStatus !== 'all' && $syncStatus !== '') {
                $items = $items->filter(function ($item) use ($syncStatus) {
                    return strtolower((string) ($item->sync_status ?? 'pending')) === strtolower($syncStatus);
                })->values();

                if ($items->isEmpty()) {
                    continue;
                }
            }

            $data[] = [
                'registrasi_id'      => $reg->registrasi_id,
                'no_registrasi'      => $reg->no_registrasi,
                'tanggal_registrasi' => $reg->tanggal_registrasi,
                'jenis_layanan'      => $reg->jenis_layanan,
                'status_kunjungan'   => $reg->status_kunjungan,
                'pasien_rm'          => $reg->pasien_rm,
                'pasien_nama'        => $reg->pasien_nama,
                'pasien_nik'         => $reg->pasien_nik,
                'ihs_patient_id'     => $reg->ihs_patient_id,
                'ihs_encounter_id'   => $reg->ihs_encounter_id,
                'ss_faskes_code'     => $reg->ss_faskes_code ?? $id,
                'resources'          => $items->values()->all(),
            ];
        }

        return response()->json([
            'status' => true,
            'data'   => $data,
        ]);
    }
    private function arklGetContext(string $noReg, string $faskesCode): array
    {
        $row = DB::table('medical_registrasi as r')
            ->leftJoin('medical_patient as p', 'p.id', '=', 'r.pasien_id')
            ->leftJoin('ss_patient as ssp', function ($join) {
                $join->on('ssp.no_rm', '=', 'p.pid')
                    ->orOn(function ($q) {
                        $q->on('ssp.nik', '=', 'p.no_id')
                            ->whereNotNull('p.no_id')
                            ->where('p.no_id', '!=', '');
                    });
            })
            ->leftJoin('ss_encounter as enc', 'enc.no_registrasi', '=', 'r.no_registrasi')
            ->leftJoin('ss_practitioner as prac', 'prac.id_ss_practitioner', '=', 'r.doctor_poli_id')
            ->leftJoin('ss_config as cfg', 'cfg.ss_faskes_code', '=', DB::raw('COALESCE(enc.ss_faskes_code, ' . DB::getPdo()->quote($faskesCode) . ')'))
            ->select([
                'r.id as registrasi_id',
                'r.no_registrasi',
                'r.tanggal_registrasi',
                'p.pid as pasien_rm',
                'p.nama as pasien_nama',
                'p.no_id as pasien_nik',
                'ssp.ihs_patient_id',
                'enc.ihs_encounter_id',
                'prac.ihs_practitioner_id',
                'cfg.ss_organization_id',
            ])
            ->where('r.no_registrasi', $noReg)
            ->first();

        return [
            'registrasi_id'       => $row->registrasi_id ?? null,
            'no_registrasi'       => $noReg,
            'faskes_code'         => $faskesCode,
            'pasien_rm'           => $row->pasien_rm ?? '',
            'pasien_nama'         => $row->pasien_nama ?? '',
            'pasien_nik'          => $row->pasien_nik ?? '',
            'ihs_patient_id'      => $row->ihs_patient_id ?? '',
            'ihs_encounter_id'    => $row->ihs_encounter_id ?? '',
            'ihs_practitioner_id' => $row->ihs_practitioner_id ?? '',
            'ss_organization_id'  => $row->ss_organization_id ?? config('satusehat.organization_id'),
        ];
    }
    public function menu_satu_asesmen_rencana_klinik_save(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'no_registrasi' => 'required|string|max:64',
            'resource_type' => 'required|in:ClinicalImpression,CarePlan,ServiceRequest',
            'code_value'    => 'required|string|max:64',
            'code_display'  => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $noReg        = $request->input('no_registrasi');
        $resourceType = $request->input('resource_type');
        $status       = $request->input('status', 'completed');
        $codeValue    = trim($request->input('code_value'));
        $codeDisplay  = trim($request->input('code_display'));
        $faskesCode   = $request->input('ss_faskes_code') ?: $id;

        $ctx = $this->arklGetContext($noReg, $faskesCode);
        if (empty($ctx['ihs_patient_id'])) {
            return response()->json([
                'status'  => false,
                'message' => 'IHS Patient ID belum tersedia untuk registrasi ini.',
            ], 422);
        }

        $effectiveIso = $this->arklToIsoDateTime($request->input('effective_date'));
        $payload      = $this->arklBuildFhirPayload($request, $ctx, $effectiveIso);

        $record = [
            'no_registrasi' => $noReg,
            'ss_faskes_code' => $faskesCode,
            'resource_type' => $resourceType,
            'code_value'    => $codeValue,
            'code_display'  => $codeDisplay,
            'payload_json'  => json_encode($payload, JSON_UNESCAPED_SLASHES),
            'updated_at'    => now(),
        ];

        $existingId = $request->input('id_ss_resource');
        if ($existingId) {
            DB::table('ss_asesmen_rencana_klinik')
                ->where('id_ss_resource', $existingId)
                ->update($record);
            $resourceId = (int) $existingId;
        } else {
            $record['sync_status'] = 'pending';
            $record['created_at']  = now();
            $resourceId = (int) DB::table('ss_asesmen_rencana_klinik')->insertGetId($record);
        }

        return response()->json([
            'status'         => true,
            'id_ss_resource' => $resourceId,
            'payload'        => $payload,
            'message'        => "Antrean {$resourceType} ({$status}) berhasil disimpan.",
        ]);
    }
    public function menu_satu_asesmen_rencana_klinik_send(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $resourceId = $request->input('id_ss_resource');
        if (!$resourceId) {
            return response()->json(['status' => false, 'message' => 'id_ss_resource wajib diisi.'], 422);
        }

        $result = $this->arklDispatchResource((int) $resourceId, $id);
        return response()->json($result, $result['status'] ? 200 : 422);
    }
    public function menu_satu_asesmen_rencana_klinik_send_batch(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['status' => false, 'message' => 'Daftar ID resource kosong.'], 422);
        }

        $success = 0;
        $failed  = [];

        foreach ($ids as $resId) {
            $res = $this->arklDispatchResource((int) $resId, $id);
            if (!empty($res['status'])) {
                $success++;
            } else {
                $failed[] = "#{$resId}: " . ($res['message'] ?? 'Gagal mengirim');
            }
        }

        return response()->json([
            'status'  => true,
            'success' => $success,
            'failed'  => $failed,
        ]);
    }
    private function arklToIsoDateTime(?string $val): string
    {
        if (!$val) {
            return Carbon::now('Asia/Jakarta')->toIso8601String();
        }
        return Carbon::parse($val, 'Asia/Jakarta')->toIso8601String();
    }
    private function arklBuildFhirPayload(Request $request, array $ctx, string $effectiveIso): array
    {
        $type        = $request->input('resource_type');
        $status      = $request->input('status', 'completed');
        $codeValue   = trim((string) $request->input('code_value'));
        $codeDisplay = trim((string) $request->input('code_display'));

        $patientRef = [
            'reference' => 'Patient/' . $ctx['ihs_patient_id'],
            'display'   => $ctx['pasien_nama'],
        ];

        $encounterRef = !empty($ctx['ihs_encounter_id'])
            ? [
                'reference' => 'Encounter/' . $ctx['ihs_encounter_id'],
                'display'   => 'Kunjungan ' . $ctx['no_registrasi'],
            ]
            : null;

        if ($type === 'ClinicalImpression') {
            $payload = [
                'resourceType'      => 'ClinicalImpression',
                'status'            => $status,
                'subject'           => $patientRef,
                'effectiveDateTime' => $effectiveIso,
                'summary'           => (string) $request->input('summary', $codeDisplay),
            ];

            if ($encounterRef) {
                $payload['encounter'] = $encounterRef;
            }
            if (!empty($ctx['ihs_practitioner_id'])) {
                $payload['assessor'] = ['reference' => 'Practitioner/' . $ctx['ihs_practitioner_id']];
            }

            $condId = trim((string) $request->input('condition_id', ''));
            if ($condId !== '') {
                $payload['problem'] = [[
                    'reference' => 'Condition/' . $condId,
                    'display'   => $codeDisplay,
                ]];
            }

            $prognosis = trim((string) $request->input('prognosis', ''));
            if ($prognosis !== '') {
                $payload['prognosisReference'] = [['display' => $prognosis]];
            }

            return $payload;
        }

        if ($type === 'CarePlan') {
            $schedIso = $request->input('cp_scheduled_date')
                ? $this->arklToIsoDateTime($request->input('cp_scheduled_date'))
                : null;

            $detail = [
                'status'      => 'scheduled',
                'description' => (string) $request->input('cp_description', $codeDisplay),
            ];
            if ($schedIso) {
                $detail['scheduledString'] = $schedIso;
            }

            $payload = [
                'resourceType' => 'CarePlan',
                'status'       => $status,
                'intent'       => $request->input('cp_intent', 'plan'),
                'title'        => trim((string) $request->input('cp_title', '')) ?: $codeDisplay,
                'description'  => (string) $request->input('cp_description', $codeDisplay),
                'subject'      => $patientRef,
                'period'       => ['start' => $effectiveIso],
                'activity'     => [['detail' => $detail]],
            ];

            if ($encounterRef) {
                $payload['encounter'] = $encounterRef;
            }

            return $payload;
        }

        // ServiceRequest
        $srCategory = $request->input('sr_category', '108252007');
        $payload = [
            'resourceType' => 'ServiceRequest',
            'status'       => $status,
            'intent'       => $request->input('sr_intent', 'order'),
            'priority'     => $request->input('sr_priority', 'routine'),
            'category'     => [[
                'coding' => [[
                    'system'  => 'http://snomed.info/sct',
                    'code'    => $srCategory,
                    'display' => $srCategory === '363679005' ? 'Imaging' : 'Laboratory procedure',
                ]],
            ]],
            'code' => [
                'coding' => [[
                    'system'  => 'http://loinc.org',
                    'code'    => $codeValue,
                    'display' => $codeDisplay,
                ]],
                'text' => $codeDisplay,
            ],
            'subject'    => $patientRef,
            'authoredOn' => $effectiveIso,
        ];

        if ($encounterRef) {
            $payload['encounter'] = $encounterRef;
        }
        if (!empty($ctx['ihs_practitioner_id'])) {
            $payload['requester'] = ['reference' => 'Practitioner/' . $ctx['ihs_practitioner_id']];
        }

        $note = trim((string) $request->input('sr_note', ''));
        if ($note !== '') {
            $payload['note'] = [['text' => $note]];
        }

        return $payload;
    }
    private function arklDispatchResource(int $resourceId, string $faskesCode): array
    {
        $row = DB::table('ss_asesmen_rencana_klinik')
            ->where('id_ss_resource', $resourceId)
            ->first();

        if (!$row) {
            return ['status' => false, 'message' => 'Resource tidak ditemukan.'];
        }

        $payload = json_decode((string) $row->payload_json, true);
        if (!is_array($payload) || empty($payload['resourceType'])) {
            return ['status' => false, 'message' => 'Payload JSON tidak valid.'];
        }

        $token = $this->getSatuSehatToken($faskesCode); // sesuaikan helper token Anda
        if (!$token) {
            return ['status' => false, 'message' => 'Token SATUSEHAT tidak tersedia.'];
        }

        $baseFhirUrl = rtrim((string) config('satusehat.fhir_url', 'https://api-satusehat.kemkes.go.id/fhir-r4/v1'), '/');
        $endpoint    = "{$baseFhirUrl}/{$payload['resourceType']}";

        $response = Http::withToken($token)
            ->timeout(30)
            ->post($endpoint, $payload);

        if ($response->successful()) {
            $body = $response->json();
            $ssId = $body['id'] ?? $row->satusehat_id;

            DB::table('ss_asesmen_rencana_klinik')
                ->where('id_ss_resource', $resourceId)
                ->update([
                    'satusehat_id'       => $ssId,
                    'sync_status'        => 'success',
                    'last_error_message' => null,
                    'response_json'      => $response->body(),
                    'synced_at'          => now(),
                    'updated_at'         => now(),
                ]);

            return [
                'status'       => true,
                'satusehat_id' => $ssId,
                'message'      => "{$payload['resourceType']} berhasil dikirim ke SATUSEHAT.",
            ];
        }

        $errMsg = data_get($response->json(), 'issue.0.diagnostics')
            ?? data_get($response->json(), 'issue.0.details.text')
            ?? $response->body();

        DB::table('ss_asesmen_rencana_klinik')
            ->where('id_ss_resource', $resourceId)
            ->update([
                'sync_status'        => 'failed',
                'last_error_message' => mb_substr((string) $errMsg, 0, 500),
                'response_json'      => $response->body(),
                'updated_at'         => now(),
            ]);

        return [
            'status'  => false,
            'message' => mb_substr((string) $errMsg, 0, 300),
        ];
    }
    // SKRINING IMUNISASI
    public function menu_satu_skrining_imunisasi(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        return view('app-satu-sehat.menu.menu-skrining-imunisasi', [
            'akses' => $akses,
            'code'  => $id,
        ]);
    }
    public function menu_satu_skrining_imunisasi_list(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $syncStatus   = $request->get('sync_status', 'all');
        $resourceType = $request->get('resource_type', 'all');
        $tglMulai     = $request->get('tgl_mulai', date('Y-m-d'));
        $tglSelesai   = $request->get('tgl_selesai', date('Y-m-d'));
        $search       = trim((string) $request->get('search', ''));

        $query = DB::table('medical_registrasi as r')
            ->leftJoin('medical_patient as p', 'p.id', '=', 'r.pasien_id')
            ->leftJoin('ss_patient as ssp', function ($join) {
                $join->on('ssp.no_rm', '=', 'p.pid')
                    ->orOn(function ($q) {
                        $q->on('ssp.nik', '=', 'p.no_id')
                            ->whereNotNull('p.no_id')
                            ->where('p.no_id', '!=', '');
                    });
            })
            ->leftJoin('ss_encounter as enc', 'enc.no_registrasi', '=', 'r.no_registrasi')
            ->select([
                'r.id as registrasi_id',
                'r.no_registrasi',
                'r.tanggal_registrasi',
                'p.pid as pasien_rm',
                'p.nama as pasien_nama',
                'p.no_id as pasien_nik',
                'ssp.ihs_patient_id',
                'enc.ihs_encounter_id',
                'enc.ss_faskes_code',
            ])
            ->whereNull('r.deleted_at')
            ->whereDate('r.tanggal_registrasi', '>=', $tglMulai)
            ->whereDate('r.tanggal_registrasi', '<=', $tglSelesai);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('r.no_registrasi', 'like', "%{$search}%")
                    ->orWhere('p.pid', 'like', "%{$search}%")
                    ->orWhere('p.nama', 'like', "%{$search}%")
                    ->orWhere('p.no_id', 'like', "%{$search}%")
                    ->orWhere('ssp.ihs_patient_id', 'like', "%{$search}%")
                    ->orWhere('enc.ihs_encounter_id', 'like', "%{$search}%");
            });
        }

        $registrations = $query
            ->orderByDesc('r.tanggal_registrasi')
            ->limit(200)
            ->get()
            ->unique('no_registrasi')
            ->values();

        $regNumbers = $registrations->pluck('no_registrasi')->filter()->values();

        $resourcesByReg = collect();
        if ($regNumbers->isNotEmpty() && Schema::hasTable('ss_skrining_imunisasi')) {
            $resQuery = DB::table('ss_skrining_imunisasi')
                ->whereIn('no_registrasi', $regNumbers);

            if ($resourceType !== 'all' && $resourceType !== '') {
                $resQuery->where('resource_type', $resourceType);
            }

            $resourcesByReg = $resQuery->orderBy('id_ss_resource')->get()->groupBy('no_registrasi');
        }

        $data = [];
        foreach ($registrations as $reg) {
            $items = $resourcesByReg->get($reg->no_registrasi, collect());

            if ($syncStatus !== 'all' && $syncStatus !== '') {
                $items = $items->filter(function ($item) use ($syncStatus) {
                    return strtolower((string) ($item->sync_status ?? 'pending')) === strtolower($syncStatus);
                })->values();

                if ($items->isEmpty()) {
                    continue;
                }
            }

            $data[] = [
                'registrasi_id'      => $reg->registrasi_id,
                'no_registrasi'      => $reg->no_registrasi,
                'tanggal_registrasi' => $reg->tanggal_registrasi,
                'pasien_rm'          => $reg->pasien_rm,
                'pasien_nama'        => $reg->pasien_nama,
                'pasien_nik'         => $reg->pasien_nik,
                'ihs_patient_id'     => $reg->ihs_patient_id,
                'ihs_encounter_id'   => $reg->ihs_encounter_id,
                'ss_faskes_code'     => $reg->ss_faskes_code ?? $id,
                'resources'          => $items->values()->all(),
            ];
        }

        return response()->json([
            'status' => true,
            'data'   => $data,
        ]);
    }

    public function menu_satu_skrining_imunisasi_save(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'no_registrasi' => 'required|string|max:64',
            'resource_type' => 'required|in:QuestionnaireResponse,Immunization,Observation',
            'code_value'    => 'required|string|max:64',
            'code_display'  => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $noReg        = $request->input('no_registrasi');
        $resourceType = $request->input('resource_type');
        $codeSystem   = trim((string) $request->input('code_system', 'http://sys-ids.kemkes.go.id/kfa'));
        $codeValue    = trim((string) $request->input('code_value'));
        $codeDisplay  = trim((string) $request->input('code_display'));
        $faskesCode   = $request->input('ss_faskes_code') ?: $id;

        $ctx = $this->siGetContext($noReg, $faskesCode);
        if (empty($ctx['ihs_patient_id'])) {
            return response()->json([
                'status'  => false,
                'message' => 'IHS Patient ID belum tersedia untuk registrasi ini.',
            ], 422);
        }

        $occIso  = $this->siToIsoDateTime($request->input('occurrence_date'));
        $payload = $this->siBuildFhirPayload($request, $ctx, $occIso, $codeSystem, $codeValue, $codeDisplay);

        $record = [
            'no_registrasi' => $noReg,
            'ss_faskes_code' => $faskesCode,
            'resource_type' => $resourceType,
            'code_system'   => $codeSystem,
            'code_value'    => $codeValue,
            'code_display'  => $codeDisplay,
            'payload_json'  => json_encode($payload, JSON_UNESCAPED_SLASHES),
            'updated_at'    => now(),
        ];

        $existingId = $request->input('id_ss_resource');
        if ($existingId) {
            DB::table('ss_skrining_imunisasi')
                ->where('id_ss_resource', $existingId)
                ->update($record);
            $resourceId = (int) $existingId;
        } else {
            $record['sync_status'] = 'pending';
            $record['created_at']  = now();
            $resourceId = (int) DB::table('ss_skrining_imunisasi')->insertGetId($record);
        }

        return response()->json([
            'status'         => true,
            'id_ss_resource' => $resourceId,
            'payload'        => $payload,
            'message'        => "Antrean {$resourceType} berhasil disimpan.",
        ]);
    }

    public function menu_satu_skrining_imunisasi_send(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $resourceId = $request->input('id_ss_resource');
        if (!$resourceId) {
            return response()->json(['status' => false, 'message' => 'id_ss_resource wajib diisi.'], 422);
        }

        $result = $this->siDispatchResource((int) $resourceId, $id);
        return response()->json($result, $result['status'] ? 200 : 422);
    }
    public function menu_satu_skrining_imunisasi_send_batch(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $ids = $request->input('ids', []);
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['status' => false, 'message' => 'Daftar ID resource kosong.'], 422);
        }

        $success = 0;
        $failed  = [];

        foreach ($ids as $resId) {
            $res = $this->siDispatchResource((int) $resId, $id);
            if (!empty($res['status'])) {
                $success++;
            } else {
                $failed[] = "#{$resId}: " . ($res['message'] ?? 'Gagal mengirim');
            }
        }

        return response()->json([
            'status'  => true,
            'success' => $success,
            'failed'  => $failed,
        ]);
    }
    private function siGetContext(string $noReg, string $faskesCode): array
    {
        $row = DB::table('medical_registrasi as r')
            ->leftJoin('medical_patient as p', 'p.id', '=', 'r.pasien_id')
            ->leftJoin('ss_patient as ssp', function ($join) {
                $join->on('ssp.no_rm', '=', 'p.pid')
                    ->orOn(function ($q) {
                        $q->on('ssp.nik', '=', 'p.no_id')
                            ->whereNotNull('p.no_id')
                            ->where('p.no_id', '!=', '');
                    });
            })
            ->leftJoin('ss_encounter as enc', 'enc.no_registrasi', '=', 'r.no_registrasi')
            ->leftJoin('ss_practitioner as prac', 'prac.id_ss_practitioner', '=', 'r.doctor_poli_id')
            ->leftJoin('ss_config as cfg', 'cfg.ss_faskes_code', '=', DB::raw('COALESCE(enc.ss_faskes_code, ' . DB::getPdo()->quote($faskesCode) . ')'))
            ->select([
                'r.id as registrasi_id',
                'r.no_registrasi',
                'p.pid as pasien_rm',
                'p.nama as pasien_nama',
                'ssp.ihs_patient_id',
                'enc.ihs_encounter_id',
                'prac.ihs_practitioner_id',
                'cfg.ss_organization_id',
            ])
            ->where('r.no_registrasi', $noReg)
            ->first();

        return [
            'registrasi_id'       => $row->registrasi_id ?? null,
            'no_registrasi'       => $noReg,
            'faskes_code'         => $faskesCode,
            'pasien_rm'           => $row->pasien_rm ?? '',
            'pasien_nama'         => $row->pasien_nama ?? '',
            'ihs_patient_id'      => $row->ihs_patient_id ?? '',
            'ihs_encounter_id'    => $row->ihs_encounter_id ?? '',
            'ihs_practitioner_id' => $row->ihs_practitioner_id ?? '',
            'ss_organization_id'  => $row->ss_organization_id ?? config('satusehat.organization_id'),
        ];
    }
    private function siToIsoDateTime(?string $val): string
    {
        if (!$val) {
            return Carbon::now('Asia/Jakarta')->toIso8601String();
        }
        return Carbon::parse($val, 'Asia/Jakarta')->toIso8601String();
    }
    private function siBuildFhirPayload(
        Request $request,
        array $ctx,
        string $occIso,
        string $codeSystem,
        string $codeValue,
        string $codeDisplay
    ): array {
        $type   = $request->input('resource_type');
        $status = $request->input('status', 'completed');

        $patientRef = [
            'reference' => 'Patient/' . $ctx['ihs_patient_id'],
            'display'   => $ctx['pasien_nama'],
        ];

        $encounterRef = !empty($ctx['ihs_encounter_id'])
            ? ['reference' => 'Encounter/' . $ctx['ihs_encounter_id']]
            : null;

        if ($type === 'QuestionnaireResponse') {
            $items = [
                [
                    'linkId' => 'kelayakan',
                    'text'   => 'Status Kelayakan Vaksin',
                    'answer' => [['valueString' => (string) $request->input('qr_layak', 'LAYAK')]],
                ],
                [
                    'linkId' => 'gejala-7-hari',
                    'text'   => 'Demam / Batuk / ISPA 7 Hari Terakhir',
                    'answer' => [['valueBoolean' => $request->input('qr_gejala') === 'true']],
                ],
                [
                    'linkId' => 'alergi-vaksin',
                    'text'   => 'Riwayat Alergi Vaksin',
                    'answer' => [['valueBoolean' => $request->input('qr_alergi') === 'true']],
                ],
            ];

            $note = trim((string) $request->input('qr_note', ''));
            if ($note !== '') {
                $items[] = [
                    'linkId' => 'catatan',
                    'text'   => 'Catatan Skrining',
                    'answer' => [['valueString' => $note]],
                ];
            }

            $payload = [
                'resourceType' => 'QuestionnaireResponse',
                'status'       => $status,
                'subject'      => $patientRef,
                'authored'     => $occIso,
                'item'         => $items,
            ];

            if ($encounterRef) {
                $payload['encounter'] = $encounterRef;
            }
            if (!empty($ctx['ihs_practitioner_id'])) {
                $payload['author'] = ['reference' => 'Practitioner/' . $ctx['ihs_practitioner_id']];
            }

            return $payload;
        }

        if ($type === 'Immunization') {
            $routeCode = (string) $request->input('route_code', 'IM');
            $siteCode  = (string) $request->input('site_code', 'LA');
            $doseNum   = max(1, (int) $request->input('dose_number', 1));

            $payload = [
                'resourceType'       => 'Immunization',
                'status'             => $status,
                'vaccineCode'        => [
                    'coding' => [[
                        'system'  => $codeSystem,
                        'code'    => $codeValue,
                        'display' => $codeDisplay,
                    ]],
                ],
                'patient'            => $patientRef,
                'occurrenceDateTime' => $occIso,
                'primarySource'      => (string) $request->input('primary_source', '1') === '1',
                'route'              => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/v3-RouteOfAdministration',
                        'code'   => $routeCode,
                    ]],
                ],
                'site'               => [
                    'coding' => [[
                        'system' => 'http://terminology.hl7.org/CodeSystem/v3-ActSite',
                        'code'   => $siteCode,
                    ]],
                ],
                'protocolApplied'    => [[
                    'doseNumberPositiveInt' => $doseNum,
                ]],
            ];

            if ($encounterRef) {
                $payload['encounter'] = $encounterRef;
            }

            $lot = trim((string) $request->input('lot_number', ''));
            if ($lot !== '') {
                $payload['lotNumber'] = $lot;
            }

            return $payload;
        }

        // Observation (KIPI / Observasi Pasca-Vaksin)
        $payload = [
            'resourceType'      => 'Observation',
            'status'            => $status === 'completed' ? 'final' : 'preliminary',
            'category'          => [[
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/observation-category',
                    'code'    => 'exam',
                    'display' => 'Exam',
                ]],
            ]],
            'code'              => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $codeValue,
                    'display' => $codeDisplay,
                ]],
            ],
            'subject'           => $patientRef,
            'effectiveDateTime' => $occIso,
        ];

        if ($encounterRef) {
            $payload['encounter'] = $encounterRef;
        }

        $obsVal  = trim((string) $request->input('obs_value', ''));
        $obsUnit = trim((string) $request->input('obs_unit', ''));
        if ($obsVal !== '') {
            if (is_numeric($obsVal) && $obsUnit !== '') {
                $payload['valueQuantity'] = [
                    'value' => (float) $obsVal,
                    'unit'  => $obsUnit,
                ];
            } else {
                $payload['valueString'] = $obsVal;
            }
        }

        return $payload;
    }
    private function siDispatchResource(int $resourceId, string $faskesCode): array
    {
        $row = DB::table('ss_skrining_imunisasi')
            ->where('id_ss_resource', $resourceId)
            ->first();

        if (!$row) {
            return ['status' => false, 'message' => 'Resource tidak ditemukan.'];
        }

        $payload = json_decode((string) $row->payload_json, true);
        if (!is_array($payload) || empty($payload['resourceType'])) {
            return ['status' => false, 'message' => 'Payload JSON tidak valid.'];
        }

        $token = $this->getSatuSehatToken($faskesCode);
        if (!$token) {
            return ['status' => false, 'message' => 'Token SATUSEHAT tidak tersedia.'];
        }

        $baseFhirUrl = rtrim((string) config('satusehat.fhir_url', 'https://api-satusehat.kemkes.go.id/fhir-r4/v1'), '/');
        $endpoint    = "{$baseFhirUrl}/{$payload['resourceType']}";

        $response = Http::withToken($token)
            ->timeout(30)
            ->post($endpoint, $payload);

        if ($response->successful()) {
            $body = $response->json();
            $ssId = $body['id'] ?? $row->satusehat_id;

            DB::table('ss_skrining_imunisasi')
                ->where('id_ss_resource', $resourceId)
                ->update([
                    'satusehat_id'       => $ssId,
                    'sync_status'        => 'success',
                    'last_error_message' => null,
                    'response_json'      => $response->body(),
                    'synced_at'          => now(),
                    'updated_at'         => now(),
                ]);

            return [
                'status'       => true,
                'satusehat_id' => $ssId,
                'message'      => "{$payload['resourceType']} berhasil dikirim ke SATUSEHAT.",
            ];
        }

        $errMsg = data_get($response->json(), 'issue.0.diagnostics')
            ?? data_get($response->json(), 'issue.0.details.text')
            ?? $response->body();

        DB::table('ss_skrining_imunisasi')
            ->where('id_ss_resource', $resourceId)
            ->update([
                'sync_status'        => 'failed',
                'last_error_message' => mb_substr((string) $errMsg, 0, 500),
                'response_json'      => $response->body(),
                'updated_at'         => now(),
            ]);

        return [
            'status'  => false,
            'message' => mb_substr((string) $errMsg, 0, 300),
        ];
    }
    // RESUME MEDIS
    public function menu_satu_resume_medis(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        return view('app-satu-sehat.menu.menu-resume-medis', [
            'akses' => $akses,
            'code'  => $id,
        ]);
    }
    public function menu_satu_resume_medis_list(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $syncStatus   = $request->get('sync_status', 'all');
        $jenisLayanan = $request->get('jenis_layanan', 'all');
        $tglMulai     = $request->get('tgl_mulai', date('Y-m-d'));
        $tglSelesai   = $request->get('tgl_selesai', date('Y-m-d'));
        $search       = trim((string) $request->get('search', ''));

        $query = DB::table('medical_registrasi as r')
            ->leftJoin('medical_patient as p', 'p.id', '=', 'r.pasien_id')
            ->leftJoin('ss_patient as ssp', function ($join) {
                $join->on('ssp.no_rm', '=', 'p.pid')
                    ->orOn(function ($q) {
                        $q->on('ssp.nik', '=', 'p.no_id')
                            ->whereNotNull('p.no_id')
                            ->where('p.no_id', '!=', '');
                    });
            })
            ->leftJoin('ss_encounter as enc', 'enc.no_registrasi', '=', 'r.no_registrasi')
            ->select([
                'r.id as registrasi_id',
                'r.no_registrasi',
                'r.tanggal_registrasi',
                'r.jenis_layanan',
                'r.keluhan_medis',
                'p.pid as pasien_rm',
                'p.nama as pasien_nama',
                'p.no_id as pasien_nik',
                'ssp.ihs_patient_id',
                'enc.ihs_encounter_id',
                'enc.ss_faskes_code',
            ])
            ->whereNull('r.deleted_at')
            ->whereDate('r.tanggal_registrasi', '>=', $tglMulai)
            ->whereDate('r.tanggal_registrasi', '<=', $tglSelesai);

        if ($jenisLayanan !== 'all' && $jenisLayanan !== '') {
            $query->where('r.jenis_layanan', $jenisLayanan);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('r.no_registrasi', 'like', "%{$search}%")
                    ->orWhere('p.pid', 'like', "%{$search}%")
                    ->orWhere('p.nama', 'like', "%{$search}%")
                    ->orWhere('p.no_id', 'like', "%{$search}%")
                    ->orWhere('ssp.ihs_patient_id', 'like', "%{$search}%")
                    ->orWhere('enc.ihs_encounter_id', 'like', "%{$search}%");
            });
        }

        $registrations = $query
            ->orderByDesc('r.tanggal_registrasi')
            ->limit(200)
            ->get()
            ->unique('no_registrasi')
            ->values();

        $regNumbers = $registrations->pluck('no_registrasi')->filter()->values();

        $resumeByReg = collect();
        if ($regNumbers->isNotEmpty() && Schema::hasTable('ss_resume_medis')) {
            $resumeByReg = DB::table('ss_resume_medis')
                ->whereIn('no_registrasi', $regNumbers)
                ->get()
                ->keyBy('no_registrasi');
        }

        $data = [];
        foreach ($registrations as $reg) {
            $rm = $resumeByReg->get($reg->no_registrasi);
            $status = strtolower((string) ($rm->sync_status ?? 'pending'));

            if ($syncStatus !== 'all' && $syncStatus !== '' && $status !== strtolower($syncStatus)) {
                continue;
            }

            $data[] = [
                'registrasi_id'      => $reg->registrasi_id,
                'no_registrasi'      => $reg->no_registrasi,
                'tanggal_registrasi' => $reg->tanggal_registrasi,
                'jenis_layanan'      => $reg->jenis_layanan,
                'keluhan_medis'      => $reg->keluhan_medis,
                'pasien_rm'          => $reg->pasien_rm,
                'pasien_nama'        => $reg->pasien_nama,
                'pasien_nik'         => $reg->pasien_nik,
                'ihs_patient_id'     => $reg->ihs_patient_id,
                'ihs_encounter_id'   => $reg->ihs_encounter_id,
                'ss_faskes_code'     => $reg->ss_faskes_code ?? $id,
                'resume'             => $rm,
            ];
        }

        return response()->json([
            'status' => true,
            'data'   => $data,
        ]);
    }
    public function menu_satu_resume_medis_save(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'no_registrasi'      => 'required|string|max:64',
            'composition_status' => 'required|in:preliminary,final,amended,entered-in-error',
            'title'              => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $noReg      = $request->input('no_registrasi');
        $faskesCode = $request->input('ss_faskes_code') ?: $id;

        $ctx = $this->rmGetContext($noReg, $faskesCode);
        if (empty($ctx['ihs_patient_id'])) {
            return response()->json([
                'status'  => false,
                'message' => 'IHS Patient ID belum tersedia untuk registrasi ini.',
            ], 422);
        }

        $payload = $this->rmBuildCompositionPayload($request, $ctx);

        $record = [
            'ss_faskes_code'        => $faskesCode,
            'resource_type'         => 'Composition',
            'composition_status'    => $request->input('composition_status', 'final'),
            'title'                 => trim((string) $request->input('title', 'Resume Medis Pasien')),
            'discharge_disposition' => $request->input('discharge_disposition', 'home'),
            'chief_complaint'       => $request->input('chief_complaint'),
            'clinical_summary'      => $request->input('clinical_summary'),
            'diagnosis_summary'     => $request->input('diagnosis_summary'),
            'procedure_summary'     => $request->input('procedure_summary'),
            'medication_summary'    => $request->input('medication_summary'),
            'discharge_instruction' => $request->input('discharge_instruction'),
            'payload_json'          => json_encode($payload, JSON_UNESCAPED_SLASHES),
            'updated_at'            => now(),
        ];

        $existing = DB::table('ss_resume_medis')->where('no_registrasi', $noReg)->first();
        if ($existing) {
            DB::table('ss_resume_medis')->where('no_registrasi', $noReg)->update($record);
            $resumeId = (int) $existing->id_ss_resume;
        } else {
            $record['no_registrasi'] = $noReg;
            $record['sync_status']   = 'pending';
            $record['created_at']    = now();
            $resumeId = (int) DB::table('ss_resume_medis')->insertGetId($record);
        }

        return response()->json([
            'status'       => true,
            'id_ss_resume' => $resumeId,
            'payload'      => $payload,
            'message'      => 'Resume medis berhasil disimpan.',
        ]);
    }
    public function menu_satu_resume_medis_send(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $noReg = $request->input('no_registrasi');
        if (!$noReg) {
            return response()->json(['status' => false, 'message' => 'no_registrasi wajib diisi.'], 422);
        }

        $result = $this->rmDispatch($noReg, $id);
        return response()->json($result, $result['status'] ? 200 : 422);
    }
    public function menu_satu_resume_medis_send_batch(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $regs = $request->input('no_registrasi', []);
        if (!is_array($regs) || empty($regs)) {
            return response()->json(['status' => false, 'message' => 'Daftar registrasi kosong.'], 422);
        }

        $success = 0;
        $failed  = [];

        foreach ($regs as $noReg) {
            $res = $this->rmDispatch((string) $noReg, $id);
            if (!empty($res['status'])) {
                $success++;
            } else {
                $failed[] = "{$noReg}: " . ($res['message'] ?? 'Gagal mengirim');
            }
        }

        return response()->json([
            'status'  => true,
            'success' => $success,
            'failed'  => $failed,
        ]);
    }
    private function rmGetContext(string $noReg, string $faskesCode): array
    {
        $row = DB::table('medical_registrasi as r')
            ->leftJoin('medical_patient as p', 'p.id', '=', 'r.pasien_id')
            ->leftJoin('ss_patient as ssp', function ($join) {
                $join->on('ssp.no_rm', '=', 'p.pid')
                    ->orOn(function ($q) {
                        $q->on('ssp.nik', '=', 'p.no_id')
                            ->whereNotNull('p.no_id')
                            ->where('p.no_id', '!=', '');
                    });
            })
            ->leftJoin('ss_encounter as enc', 'enc.no_registrasi', '=', 'r.no_registrasi')
            ->leftJoin('ss_practitioner as prac', 'prac.id_ss_practitioner', '=', 'r.doctor_poli_id')
            ->leftJoin('ss_config as cfg', 'cfg.ss_faskes_code', '=', DB::raw('COALESCE(enc.ss_faskes_code, ' . DB::getPdo()->quote($faskesCode) . ')'))
            ->select([
                'r.id as registrasi_id',
                'r.no_registrasi',
                'r.tanggal_registrasi',
                'p.pid as pasien_rm',
                'p.nama as pasien_nama',
                'ssp.ihs_patient_id',
                'enc.ihs_encounter_id',
                'prac.ihs_practitioner_id',
                'cfg.ss_organization_id',
            ])
            ->where('r.no_registrasi', $noReg)
            ->first();

        return [
            'registrasi_id'       => $row->registrasi_id ?? null,
            'no_registrasi'       => $noReg,
            'faskes_code'         => $faskesCode,
            'pasien_rm'           => $row->pasien_rm ?? '',
            'pasien_nama'         => $row->pasien_nama ?? '',
            'ihs_patient_id'      => $row->ihs_patient_id ?? '',
            'ihs_encounter_id'    => $row->ihs_encounter_id ?? '',
            'ihs_practitioner_id' => $row->ihs_practitioner_id ?? '',
            'ss_organization_id'  => $row->ss_organization_id ?? config('satusehat.organization_id'),
        ];
    }
    private function rmBuildCompositionPayload(Request $request, array $ctx): array
    {
        $sections = [
            [
                'title' => 'Keluhan Utama',
                'text'  => (string) $request->input('chief_complaint', '-'),
            ],
            [
                'title' => 'Ringkasan Klinis',
                'text'  => (string) $request->input('clinical_summary', '-'),
            ],
            [
                'title' => 'Diagnosis',
                'text'  => (string) $request->input('diagnosis_summary', '-'),
            ],
            [
                'title' => 'Tindakan / Prosedur',
                'text'  => (string) $request->input('procedure_summary', '-'),
            ],
            [
                'title' => 'Terapi / Obat Pulang',
                'text'  => (string) $request->input('medication_summary', '-'),
            ],
            [
                'title' => 'Instruksi Tindak Lanjut & Kondisi Pulang (' . (string) $request->input('discharge_disposition', 'home') . ')',
                'text'  => (string) $request->input('discharge_instruction', '-'),
            ],
        ];

        $fhirSections = array_map(function ($sec) {
            return [
                'title' => $sec['title'],
                'text'  => [
                    'status' => 'additional',
                    'div'    => '<div xmlns="http://www.w3.org/1999/xhtml">' . e($sec['text']) . '</div>',
                ],
            ];
        }, $sections);

        $payload = [
            'resourceType' => 'Composition',
            'status'       => $request->input('composition_status', 'final'),
            'type'         => [
                'coding' => [[
                    'system'  => 'http://loinc.org',
                    'code'    => '18842-5',
                    'display' => 'Discharge summary',
                ]],
            ],
            'subject'      => [
                'reference' => 'Patient/' . $ctx['ihs_patient_id'],
                'display'   => $ctx['pasien_nama'],
            ],
            'date'         => Carbon::now('Asia/Jakarta')->toIso8601String(),
            'title'        => trim((string) $request->input('title', 'Resume Medis Pasien')),
            'section'      => $fhirSections,
        ];

        if (!empty($ctx['ihs_encounter_id'])) {
            $payload['encounter'] = [
                'reference' => 'Encounter/' . $ctx['ihs_encounter_id'],
            ];
        }

        if (!empty($ctx['ihs_practitioner_id'])) {
            $payload['author'] = [[
                'reference' => 'Practitioner/' . $ctx['ihs_practitioner_id'],
            ]];
        }

        if (!empty($ctx['ss_organization_id'])) {
            $payload['custodian'] = [
                'reference' => 'Organization/' . $ctx['ss_organization_id'],
            ];
        }

        return $payload;
    }
    private function rmDispatch(string $noReg, string $faskesCode): array
    {
        $row = DB::table('ss_resume_medis')->where('no_registrasi', $noReg)->first();
        if (!$row) {
            return ['status' => false, 'message' => 'Resume medis belum disimpan ke antrean.'];
        }

        $payload = json_decode((string) $row->payload_json, true);
        if (!is_array($payload) || empty($payload['resourceType'])) {
            return ['status' => false, 'message' => 'Payload JSON tidak valid.'];
        }

        $token = $this->getSatuSehatToken($faskesCode);
        if (!$token) {
            return ['status' => false, 'message' => 'Token SATUSEHAT tidak tersedia.'];
        }

        $baseFhirUrl = rtrim((string) config('satusehat.fhir_url', 'https://api-satusehat.kemkes.go.id/fhir-r4/v1'), '/');
        $endpoint    = "{$baseFhirUrl}/Composition";

        $response = Http::withToken($token)
            ->timeout(30)
            ->post($endpoint, $payload);

        if ($response->successful()) {
            $body = $response->json();
            $ssId = $body['id'] ?? $row->satusehat_id;

            DB::table('ss_resume_medis')
                ->where('no_registrasi', $noReg)
                ->update([
                    'satusehat_id'       => $ssId,
                    'sync_status'        => 'success',
                    'last_error_message' => null,
                    'response_json'      => $response->body(),
                    'synced_at'          => now(),
                    'updated_at'         => now(),
                ]);

            return [
                'status'       => true,
                'satusehat_id' => $ssId,
                'message'      => 'Resume medis berhasil dikirim ke SATUSEHAT.',
            ];
        }

        $errMsg = data_get($response->json(), 'issue.0.diagnostics')
            ?? data_get($response->json(), 'issue.0.details.text')
            ?? $response->body();

        DB::table('ss_resume_medis')
            ->where('no_registrasi', $noReg)
            ->update([
                'sync_status'        => 'failed',
                'last_error_message' => mb_substr((string) $errMsg, 0, 500),
                'response_json'      => $response->body(),
                'updated_at'         => now(),
            ]);

        return [
            'status'  => false,
            'message' => mb_substr((string) $errMsg, 0, 300),
        ];
    }
    // SETUP SATU SEHAT
    public function master_satu_sehat_setup(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $configs = Schema::hasTable('ss_config')
                ? DB::table('ss_config')->orderBy('ss_faskes_name')->get()
                : collect();

            $selectedCode = trim((string) ($request->get('faskes_code') ?? ($configs->first()->ss_faskes_code ?? '')));

            if ($request->get('new') == '1') {
                $activeConfig = null;
            } else {
                $activeConfig = $configs->firstWhere('ss_faskes_code', $selectedCode) ?? $configs->first();
            }

            $recentLogs = Schema::hasTable('ss_api_log')
                ? DB::table('ss_api_log')
                ->whereIn('resource_type', ['OAuthToken', 'ConnectionTest', 'Organization'])
                ->when(!empty($activeConfig->ss_faskes_code), function ($q) use ($activeConfig) {
                    $q->where('ss_faskes_code', $activeConfig->ss_faskes_code);
                })
                ->orderByDesc('id_ss_log')
                ->limit(15)
                ->get()
                : collect();

            return view('app-satu-sehat.master.setup-satu-sehat', [
                'akses'        => $akses,
                'code'         => $id,
                'configs'      => $configs,
                'activeConfig' => $activeConfig,
                'recentLogs'   => $recentLogs,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function master_satu_sehat_setup_save(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $validated = $request->validate([
            'ss_faskes_code'     => 'required|string|max:30',
            'ss_faskes_name'     => 'required|string|max:150',
            'ss_environment'     => 'required|in:staging,production',
            'ss_organization_id' => 'required|string|max:100',
            'ss_client_id'       => 'required|string|max:255',
            'ss_client_secret'   => 'nullable|string',
            'ss_auth_url'        => 'required|string|max:255',
            'ss_base_url'        => 'required|string|max:255',
            'ss_consent_url'     => 'nullable|string|max:255',
            'ss_status'          => 'required|in:0,1',
        ]);

        $faskesCode = strtoupper(trim($validated['ss_faskes_code']));

        $existing = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->where('ss_faskes_code', $faskesCode)->first()
            : null;

        $secret = !empty($validated['ss_client_secret'])
            ? $validated['ss_client_secret']
            : ($existing->ss_client_secret ?? '');

        if (empty($secret)) {
            return back()->withInput()->with('error', 'Client Secret wajib diisi untuk konfigurasi baru.');
        }

        DB::table('ss_config')->updateOrInsert(
            ['ss_faskes_code' => $faskesCode],
            [
                'ss_faskes_name'     => trim($validated['ss_faskes_name']),
                'ss_environment'     => $validated['ss_environment'],
                'ss_organization_id' => trim($validated['ss_organization_id']),
                'ss_client_id'       => trim($validated['ss_client_id']),
                'ss_client_secret'   => $secret,
                'ss_auth_url'        => rtrim(trim($validated['ss_auth_url']), '/'),
                'ss_base_url'        => rtrim(trim($validated['ss_base_url']), '/'),
                'ss_consent_url'     => rtrim(trim($validated['ss_consent_url'] ?: 'https://api-satusehat-stg.dto.kemkes.go.id/consent/v1'), '/'),
                'ss_status'          => (int) $validated['ss_status'],
                'updated_at'         => Carbon::now(),
                'created_at'         => $existing->created_at ?? Carbon::now(),
            ]
        );

        $redirectUrl = route('master_satu_sehat_setup', ['akses' => $akses, 'id' => $id]) . '?faskes_code=' . urlencode($faskesCode);

        return redirect()->to($redirectUrl)
            ->with('success', 'Konfigurasi SATUSEHAT untuk ' . $faskesCode . ' berhasil disimpan.');
    }
    public function master_satu_sehat_token(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $faskesCode = strtoupper(trim((string) $request->input('ss_faskes_code')));
        $cfg = DB::table('ss_config')->where('ss_faskes_code', $faskesCode)->first();

        if (!$cfg) {
            return back()->with('error', 'Konfigurasi faskes tidak ditemukan.');
        }

        $url = rtrim($cfg->ss_auth_url, '/') . '/accesstoken?grant_type=client_credentials';
        $startMs = (int) round(microtime(true) * 1000);

        try {
            $response = Http::asForm()
                ->timeout(25)
                ->post($url, [
                    'client_id'     => $cfg->ss_client_id,
                    'client_secret' => $cfg->ss_client_secret,
                ]);

            $durationMs = (int) round(microtime(true) * 1000) - $startMs;
            $json = $response->json();

            if (Schema::hasTable('ss_api_log')) {
                DB::table('ss_api_log')->insert([
                    'ss_faskes_code'   => $faskesCode,
                    'no_registrasi'    => null,
                    'resource_type'    => 'OAuthToken',
                    'http_method'      => 'POST',
                    'endpoint_url'     => $url,
                    'http_status_code' => $response->status(),
                    'request_payload'  => json_encode(['grant_type' => 'client_credentials', 'client_id' => $cfg->ss_client_id]),
                    'response_payload' => $response->body(),
                    'duration_ms'      => $durationMs,
                    'triggered_by'     => (string) (auth()->id() ?: 'system'),
                    'created_at'       => Carbon::now(),
                    'updated_at'       => Carbon::now(),
                ]);
            }

            if (!$response->successful() || empty($json['access_token'])) {
                $errDetail = data_get($json, 'error_description') ?: data_get($json, 'issue.0.diagnostics') ?: ('HTTP ' . $response->status());
                return back()->with('error', 'Gagal generate token OAuth2: ' . $errDetail);
            }

            $expiresIn = (int) ($json['expires_in'] ?? 3500);
            $expiredAt = Carbon::now()->addSeconds(max(60, $expiresIn));

            DB::table('ss_config')
                ->where('id_ss_config', $cfg->id_ss_config)
                ->update([
                    'ss_access_token'     => $json['access_token'],
                    'ss_token_expired_at' => $expiredAt,
                    'updated_at'          => Carbon::now(),
                ]);

            return back()->with('success', 'Access Token OAuth2 berhasil diperbarui (berlaku s/d ' . $expiredAt->format('Y-m-d H:i:s') . ').');
        } catch (\Throwable $e) {
            return back()->with('error', 'Terjadi kesalahan koneksi saat request token: ' . $e->getMessage());
        }
    }
    public function master_satu_sehat_test_koneksi(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $faskesCode = strtoupper(trim((string) $request->input('ss_faskes_code')));
        $cfg = DB::table('ss_config')->where('ss_faskes_code', $faskesCode)->first();

        if (!$cfg) {
            return back()->with('error', 'Konfigurasi faskes tidak ditemukan.');
        }

        $tokenValid = !empty($cfg->ss_access_token)
            && !empty($cfg->ss_token_expired_at)
            && Carbon::parse($cfg->ss_token_expired_at)->subMinute()->isFuture();

        if (!$tokenValid) {
            return back()->with('error', 'Access Token kosong atau sudah kedaluwarsa. Klik tombol Generate Token terlebih dahulu.');
        }

        $endpoint = rtrim($cfg->ss_base_url, '/') . '/Organization/' . urlencode($cfg->ss_organization_id);
        $startMs = (int) round(microtime(true) * 1000);

        try {
            $response = Http::withToken($cfg->ss_access_token)
                ->acceptJson()
                ->timeout(25)
                ->get($endpoint);

            $durationMs = (int) round(microtime(true) * 1000) - $startMs;
            $json = $response->json();

            if (Schema::hasTable('ss_api_log')) {
                DB::table('ss_api_log')->insert([
                    'ss_faskes_code'   => $faskesCode,
                    'no_registrasi'    => null,
                    'resource_type'    => 'ConnectionTest',
                    'http_method'      => 'GET',
                    'endpoint_url'     => $endpoint,
                    'http_status_code' => $response->status(),
                    'request_payload'  => json_encode(['organization_id' => $cfg->ss_organization_id]),
                    'response_payload' => $response->body(),
                    'duration_ms'      => $durationMs,
                    'triggered_by'     => (string) (auth()->id() ?? 'system'),
                    'created_at'       => Carbon::now(),
                    'updated_at'       => Carbon::now(),
                ]);
            }

            if ($response->successful()) {
                $orgName = data_get($json, 'name', $cfg->ss_organization_id);
                return back()->with('success', 'Koneksi SATUSEHAT berhasil (HTTP ' . $response->status() . ', ' . $durationMs . ' ms) — Organization: ' . $orgName);
            }

            $msg = data_get($json, 'issue.0.diagnostics') ?? ('HTTP ' . $response->status());
            return back()->with('error', 'Respons SATUSEHAT tidak sukses: ' . $msg);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghubungi server SATUSEHAT: ' . $e->getMessage());
        }
    }
    public function master_satu_sehat_location(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $configs = Schema::hasTable('ss_config')
                ? DB::table('ss_config')->where('ss_status', 1)->orderBy('ss_faskes_name')->get()
                : collect();

            $selectedFaskes = strtoupper(trim((string) ($request->get('faskes_code') ?: ($configs->first()->ss_faskes_code ?? ''))));
            $activeConfig   = $configs->firstWhere('ss_faskes_code', $selectedFaskes) ?: $configs->first();

            $editId = (int) $request->get('edit_id');
            $editLocation = ($editId > 0 && Schema::hasTable('ss_location'))
                ? DB::table('ss_location')->where('id_ss_location', $editId)->first()
                : null;

            $locations = Schema::hasTable('ss_location')
                ? DB::table('ss_location')
                ->when($selectedFaskes !== '', function ($q) use ($selectedFaskes) {
                    $q->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$selectedFaskes]);
                })
                ->orderByDesc('id_ss_location')
                ->limit(200)
                ->get()
                : collect();

            $recentLogs = Schema::hasTable('ss_api_log')
                ? DB::table('ss_api_log')
                ->where('resource_type', 'Location')
                ->when($selectedFaskes !== '', function ($q) use ($selectedFaskes) {
                    $q->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$selectedFaskes]);
                })
                ->orderByDesc('id_ss_log')
                ->limit(10)
                ->get()
                : collect();

            $cntTotal  = $locations->count();
            $cntSynced = $locations->filter(function ($item) {
                return (int) ($item->sync_status ?? 0) === 1 && !empty($item->ihs_location_id ?? '');
            })->count();
            $cntDraft  = max(0, $cntTotal - $cntSynced);

            return view('app-satu-sehat.master.setup-location', [
                'akses'          => $akses,
                'code'           => $id,
                'configs'        => $configs,
                'activeConfig'   => $activeConfig,
                'selectedFaskes' => $selectedFaskes,
                'editLocation'   => $editLocation,
                'locations'      => $locations,
                'recentLogs'     => $recentLogs,
                'cntTotal'       => $cntTotal,
                'cntSynced'      => $cntSynced,
                'cntDraft'       => $cntDraft,
            ]);
        }

        return Redirect::to('dashboard/home');
    }
    public function master_satu_sehat_location_save(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $validated = $request->validate([
            'id_ss_location'        => 'nullable|integer',
            'ss_faskes_code'        => 'required|string|max:30',
            'internal_room_code'    => 'required|string|max:50',
            'internal_room_name'    => 'required|string|max:150',
            'physical_type_code'    => 'required|in:ro,bu,wi,wa,area,ve',
            'physical_type_display' => 'nullable|string|max:100',
            'managing_org_ihs_id'   => 'nullable|string|max:100',
            'ihs_location_id'       => 'nullable|string|max:100',
        ]);

        $faskesCode = strtoupper(trim($validated['ss_faskes_code']));
        $roomCode   = strtoupper(trim($validated['internal_room_code']));
        $roomName   = trim($validated['internal_room_name']);
        $typeCode   = trim($validated['physical_type_code']);

        $defaultDisplays = [
            'ro'   => 'Room',
            'bu'   => 'Building',
            'wi'   => 'Wing',
            'wa'   => 'Ward',
            'area' => 'Area',
            've'   => 'Vehicle',
        ];
        $typeDisplay = !empty($validated['physical_type_display'])
            ? trim($validated['physical_type_display'])
            : ($defaultDisplays[$typeCode] ?? 'Room');

        $cfg = DB::table('ss_config')
            ->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$faskesCode])
            ->first();

        $orgIhsId = !empty($validated['managing_org_ihs_id'])
            ? trim($validated['managing_org_ihs_id'])
            : ($cfg->ss_organization_id ?? '');

        $ihsLocId = !empty($validated['ihs_location_id']) ? trim($validated['ihs_location_id']) : null;
        $isSynced = !empty($ihsLocId) ? 1 : 0;

        $existing = !empty($validated['id_ss_location'])
            ? DB::table('ss_location')->where('id_ss_location', (int) $validated['id_ss_location'])->first()
            : DB::table('ss_location')
            ->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$faskesCode])
            ->whereRaw('UPPER(TRIM(internal_room_code)) = ?', [$roomCode])
            ->first();

        $rowData = [
            'ss_faskes_code'      => $faskesCode,
            'internal_room_code'  => $roomCode,
            'internal_room_name'  => $roomName,
            'physical_type_code'  => $typeCode,
            'managing_org_ihs_id' => $orgIhsId,
            'ihs_location_id'     => $ihsLocId,
            'sync_status'         => $isSynced,
            'updated_at'          => Carbon::now(),
        ];

        if (Schema::hasColumn('ss_location', 'physical_type_display')) {
            $rowData['physical_type_display'] = $typeDisplay;
        }

        if ($existing) {
            DB::table('ss_location')
                ->where('id_ss_location', $existing->id_ss_location)
                ->update($rowData);
            $targetId = (int) $existing->id_ss_location;
        } else {
            $rowData['created_at'] = Carbon::now();
            $targetId = (int) DB::table('ss_location')->insertGetId($rowData);
        }

        if ($request->boolean('daftar_sekarang')) {
            return $this->pushLocationToSatuSehat($targetId);
        }

        return back()->with('success', 'Data lokasi (' . $roomCode . ' - ' . $roomName . ') berhasil disimpan.');
    }
    public function master_satu_sehat_location_register(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $idLoc = (int) $request->input('id_ss_location');
        return $this->pushLocationToSatuSehat($idLoc);
    }
    protected function pushLocationToSatuSehat(int $idSsLocation)
    {
        $loc = DB::table('ss_location')->where('id_ss_location', $idSsLocation)->first();
        if (!$loc) {
            return back()->with('error', 'Data lokasi (ss_location) tidak ditemukan.');
        }

        $faskesCode = strtoupper(trim($loc->ss_faskes_code ?? ''));
        $cfg = DB::table('ss_config')
            ->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [$faskesCode])
            ->where('ss_status', 1)
            ->first();

        if (!$cfg) {
            return back()->with('error', 'Konfigurasi ss_config aktif tidak ditemukan untuk faskes ' . $faskesCode);
        }

        $orgId = !empty($loc->managing_org_ihs_id ?? '')
            ? trim($loc->managing_org_ihs_id)
            : trim($cfg->ss_organization_id ?? '');

        if (empty($orgId)) {
            return back()->with('error', 'Organization IHS ID kosong. Isi Managing Organization IHS ID terlebih dahulu.');
        }

        $tokenValid = !empty($cfg->ss_access_token)
            && !empty($cfg->ss_token_expired_at)
            && Carbon::parse($cfg->ss_token_expired_at)->subMinute()->isFuture();

        if (!$tokenValid) {
            try {
                $tokenUrl = rtrim($cfg->ss_auth_url, '/') . '/accesstoken?grant_type=client_credentials';
                $tokRes = Http::asForm()->timeout(25)->post($tokenUrl, [
                    'client_id'     => $cfg->ss_client_id,
                    'client_secret' => $cfg->ss_client_secret,
                ]);
                $tokJson = $tokRes->json();
                if (!$tokRes->successful() || empty($tokJson['access_token'])) {
                    return back()->with('error', 'Token OAuth2 tidak valid dan gagal di-refresh.');
                }
                $expAt = Carbon::now()->addSeconds(max(60, (int) ($tokJson['expires_in'] ?? 3500)));
                DB::table('ss_config')->where('id_ss_config', $cfg->id_ss_config)->update([
                    'ss_access_token'     => $tokJson['access_token'],
                    'ss_token_expired_at' => $expAt,
                    'updated_at'          => Carbon::now(),
                ]);
                $cfg->ss_access_token = $tokJson['access_token'];
            } catch (\Throwable $e) {
                return back()->with('error', 'Gagal refresh token OAuth2: ' . $e->getMessage());
            }
        }

        $typeCode    = !empty($loc->physical_type_code ?? '') ? trim($loc->physical_type_code) : 'ro';
        $typeDisplay = !empty($loc->physical_type_display ?? '') ? trim($loc->physical_type_display) : 'Room';
        $roomCode    = trim($loc->internal_room_code ?? '');
        $roomName    = trim($loc->internal_room_name ?? '');

        $payload = [
            'resourceType' => 'Location',
            'status'       => 'active',
            'name'         => $roomName,
            'mode'         => 'instance',
            'identifier'   => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/location/' . $orgId,
                    'value'  => $roomCode,
                ],
            ],
            'physicalType' => [
                'coding' => [
                    [
                        'system'  => 'http://terminology.hl7.org/CodeSystem/location-physical-type',
                        'code'    => $typeCode,
                        'display' => $typeDisplay,
                    ],
                ],
            ],
            'managingOrganization' => [
                'reference' => 'Organization/' . $orgId,
            ],
        ];

        $isUpdate = !empty($loc->ihs_location_id ?? '');
        if ($isUpdate) {
            $payload['id'] = trim($loc->ihs_location_id);
            $endpoint = rtrim($cfg->ss_base_url, '/') . '/Location/' . urlencode(trim($loc->ihs_location_id));
            $method   = 'PUT';
        } else {
            $endpoint = rtrim($cfg->ss_base_url, '/') . '/Location';
            $method   = 'POST';
        }

        $startMs = (int) round(microtime(true) * 1000);

        try {
            $client = Http::withToken($cfg->ss_access_token)
                ->acceptJson()
                ->contentType('application/json')
                ->timeout(30);

            $response = $isUpdate
                ? $client->put($endpoint, $payload)
                : $client->post($endpoint, $payload);

            $durationMs = (int) round(microtime(true) * 1000) - $startMs;
            $json = $response->json();

            if (Schema::hasTable('ss_api_log')) {
                DB::table('ss_api_log')->insert([
                    'ss_faskes_code'   => $faskesCode,
                    'no_registrasi'    => null,
                    'resource_type'    => 'Location',
                    'http_method'      => $method,
                    'endpoint_url'     => $endpoint,
                    'http_status_code' => $response->status(),
                    'request_payload'  => json_encode($payload, JSON_UNESCAPED_SLASHES),
                    'response_payload' => $response->body(),
                    'duration_ms'      => $durationMs,
                    'triggered_by'     => (string) (auth()->id() ?: 'system'),
                    'created_at'       => Carbon::now(),
                    'updated_at'       => Carbon::now(),
                ]);
            }

            if ($response->successful()) {
                $ihsLocId = data_get($json, 'id') ?: ($loc->ihs_location_id ?? null);

                DB::table('ss_location')->where('id_ss_location', $idSsLocation)->update([
                    'managing_org_ihs_id' => $orgId,
                    'ihs_location_id'     => $ihsLocId,
                    'sync_status'         => 1,
                    'last_synced_at'      => Carbon::now(),
                    'updated_at'          => Carbon::now(),
                ]);

                return back()->with('success', 'Location berhasil didaftarkan ke SATUSEHAT (UUID: ' . $ihsLocId . ').');
            }

            $errMsg = data_get($json, 'issue.0.diagnostics')
                ?: data_get($json, 'issue.0.details.text')
                ?: ('HTTP ' . $response->status());

            DB::table('ss_location')->where('id_ss_location', $idSsLocation)->update([
                'sync_status' => 0,
                'updated_at'  => Carbon::now(),
            ]);

            return back()->with('error', 'Gagal mendaftarkan Location ke SATUSEHAT: ' . $errMsg);
        } catch (\Throwable $e) {
            return back()->with('error', 'Exception saat mendaftarkan Location: ' . $e->getMessage());
        }
    }

    protected function simpanHasilPractitionerLookup(
        string $faskesCode,
        string $nikClean,
        string $namaDokter,
        string $internalCode,
        string $foundIhs
    ): void {
        if (!Schema::hasTable('ss_practitioner')) {
            return;
        }

        $ssPrNikCol = Schema::hasColumn('ss_practitioner', 'nik')
            ? 'nik'
            : (Schema::hasColumn('ss_practitioner', 'no_id') ? 'no_id' : null);

        $existing = $ssPrNikCol
            ? DB::table('ss_practitioner')->where($ssPrNikCol, $nikClean)->first()
            : null;

        $kodeFinal = trim($internalCode);
        if ($kodeFinal === '') {
            $kodeFinal = !empty($existing->internal_doctor_code ?? '')
                ? trim($existing->internal_doctor_code)
                : ('DOC-' . substr($nikClean, -6));
        }

        $saveData = [
            'ihs_practitioner_id' => trim($foundIhs),
            'updated_at'          => Carbon::now(),
        ];

        if (Schema::hasColumn('ss_practitioner', 'internal_doctor_code')) {
            $saveData['internal_doctor_code'] = $kodeFinal;
        }
        if (Schema::hasColumn('ss_practitioner', 'ss_faskes_code')) {
            $saveData['ss_faskes_code'] = $faskesCode;
        }
        if ($ssPrNikCol) {
            $saveData[$ssPrNikCol] = $nikClean;
        }
        if (Schema::hasColumn('ss_practitioner', 'doctor_name')) {
            $saveData['doctor_name'] = $namaDokter !== '' ? $namaDokter : 'Practitioner';
        }
        if (Schema::hasColumn('ss_practitioner', 'sync_status')) {
            $saveData['sync_status'] = 1;
        }
        if (Schema::hasColumn('ss_practitioner', 'last_synced_at')) {
            $saveData['last_synced_at'] = Carbon::now();
        }

        if ($existing && isset($existing->id_ss_practitioner)) {
            DB::table('ss_practitioner')
                ->where('id_ss_practitioner', $existing->id_ss_practitioner)
                ->update($saveData);
        } elseif ($ssPrNikCol) {
            $saveData['created_at'] = Carbon::now();
            DB::table('ss_practitioner')->insert($saveData);
        }

        if (Schema::hasTable('ss_encounter')) {
            DB::table('ss_encounter')
                ->where(function ($q) use ($foundIhs) {
                    $q->whereNull('ihs_practitioner_id')
                        ->orWhere('ihs_practitioner_id', '');
                })
                ->update([
                    'ihs_practitioner_id' => trim($foundIhs),
                    'updated_at'          => Carbon::now(),
                ]);
        }
    }

    public function master_satu_sehat_tenaga_medis(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $cfg = Schema::hasTable('ss_config')
                ? DB::table('ss_config')->where('ss_status', 1)->orderBy('id_ss_config')->first()
                : null;

            $docNikCol = Schema::hasColumn('medical_master_doctor', 'nik')
                ? 'nik'
                : (Schema::hasColumn('medical_master_doctor', 'no_id') ? 'no_id' : null);

            $docNameCol = Schema::hasColumn('medical_master_doctor', 'nama_lengkap')
                ? 'nama_lengkap'
                : (Schema::hasColumn('medical_master_doctor', 'nama') ? 'nama' : null);

            $docCodeCol = Schema::hasColumn('medical_master_doctor', 'kode_dokter')
                ? 'kode_dokter'
                : (Schema::hasColumn('medical_master_doctor', 'kode') ? 'kode' : null);

            $ssPrNikCol = Schema::hasTable('ss_practitioner')
                ? (Schema::hasColumn('ss_practitioner', 'nik')
                    ? 'nik'
                    : (Schema::hasColumn('ss_practitioner', 'no_id') ? 'no_id' : null))
                : null;

            $doctorsRaw = Schema::hasTable('medical_master_doctor')
                ? DB::table('medical_master_doctor')
                ->orderBy($docNameCol ?: 'id')
                ->get()
                : collect();

            $existingMap = ($ssPrNikCol && Schema::hasTable('ss_practitioner'))
                ? DB::table('ss_practitioner')->get()->keyBy(function ($row) use ($ssPrNikCol) {
                    return preg_replace('/\D+/', '', (string) ($row->{$ssPrNikCol} ?? ''));
                })
                : collect();

            // Halaman langsung terbuka tanpa melakukan lookup massal otomatis saat load
            $tenagaMedis = $doctorsRaw->map(function ($doc) use ($docNikCol, $docNameCol, $docCodeCol, $existingMap) {
                $nikClean     = $docNikCol ? preg_replace('/\D+/', '', (string) ($doc->{$docNikCol} ?? '')) : '';
                $mapped       = $nikClean !== '' ? $existingMap->get($nikClean) : null;
                $ihsId        = !empty($mapped->ihs_practitioner_id ?? '') ? trim($mapped->ihs_practitioner_id) : null;
                $internalCode = trim((string) (($docCodeCol && !empty($doc->{$docCodeCol})) ? $doc->{$docCodeCol} : ''));
                if ($internalCode === '') {
                    $internalCode = !empty($mapped->internal_doctor_code ?? '')
                        ? trim($mapped->internal_doctor_code)
                        : ('DOC-' . ($doc->id ?? ($nikClean !== '' ? substr($nikClean, -6) : '0')));
                }

                return (object) [
                    'id_dokter'            => $doc->id,
                    'internal_doctor_code' => $internalCode,
                    'nama_dokter'          => $docNameCol ? ($doc->{$docNameCol} ?? '-') : '-',
                    'nik'                  => $nikClean,
                    'ihs_practitioner_id'  => $ihsId,
                    'status_ihs'           => !empty($ihsId) ? 'terdaftar' : ($nikClean !== '' ? 'belum_ditemukan' : 'tanpa_nik'),
                    'last_synced_at'       => $mapped->last_synced_at ?? null,
                ];
            });

            $recentLogs = Schema::hasTable('ss_api_log')
                ? DB::table('ss_api_log')
                ->where('resource_type', 'PractitionerLookup')
                ->orderByDesc('id_ss_log')
                ->limit(10)
                ->get()
                : collect();

            $cntTotal    = $tenagaMedis->count();
            $cntFound    = $tenagaMedis->where('status_ihs', 'terdaftar')->count();
            $cntNotFound = $tenagaMedis->where('status_ihs', '!=', 'terdaftar')->count();

            return view('app-satu-sehat.master.tenaga-medis', [
                'akses'        => $akses,
                'code'         => $id,
                'activeConfig' => $cfg,
                'tenagaMedis'  => $tenagaMedis,
                'recentLogs'   => $recentLogs,
                'cntTotal'     => $cntTotal,
                'cntFound'     => $cntFound,
                'cntNotFound'  => $cntNotFound,
            ]);
        }

        return Redirect::to('dashboard/home');
    }
    public function master_satu_sehat_tenaga_medis_lookup_all(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $cfg = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->where('ss_status', 1)->orderBy('id_ss_config')->first()
            : null;

        if (!$cfg) {
            return back()->with('error', 'Konfigurasi ss_config aktif tidak ditemukan.');
        }

        $faskesCode = $cfg->ss_faskes_code ?? 'INNOVENTRA MEDICAL HEALTH';
        $ssService  = app(\App\Services\SatuSehatService::class);

        $docNikCol = Schema::hasColumn('medical_master_doctor', 'nik')
            ? 'nik'
            : (Schema::hasColumn('medical_master_doctor', 'no_id') ? 'no_id' : null);

        $docNameCol = Schema::hasColumn('medical_master_doctor', 'nama_lengkap')
            ? 'nama_lengkap'
            : (Schema::hasColumn('medical_master_doctor', 'nama') ? 'nama' : null);

        $docCodeCol = Schema::hasColumn('medical_master_doctor', 'kode_dokter')
            ? 'kode_dokter'
            : (Schema::hasColumn('medical_master_doctor', 'kode') ? 'kode' : null);

        $ssPrNikCol = Schema::hasTable('ss_practitioner')
            ? (Schema::hasColumn('ss_practitioner', 'nik')
                ? 'nik'
                : (Schema::hasColumn('ss_practitioner', 'no_id') ? 'no_id' : null))
            : null;

        $doctorsRaw = Schema::hasTable('medical_master_doctor')
            ? DB::table('medical_master_doctor')->get()
            : collect();

        $existingMap = ($ssPrNikCol && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->get()->keyBy(function ($row) use ($ssPrNikCol) {
                return preg_replace('/\D+/', '', (string) ($row->{$ssPrNikCol} ?? ''));
            })
            : collect();

        $diproses = 0;
        $ditemukan = 0;

        foreach ($doctorsRaw as $doc) {
            $nikClean = $docNikCol ? preg_replace('/\D+/', '', (string) ($doc->{$docNikCol} ?? '')) : '';
            if (strlen($nikClean) !== 16) {
                continue;
            }

            $mapped = $existingMap->get($nikClean);
            $curIhs = !empty($mapped->ihs_practitioner_id ?? '') ? trim($mapped->ihs_practitioner_id) : '';
            if ($curIhs !== '') {
                continue;
            }

            $foundIhs = $ssService->lookupPractitionerByNik($faskesCode, $nikClean);
            $diproses++;

            if (!empty($foundIhs)) {
                $namaDoc      = $docNameCol ? ($doc->{$docNameCol} ?? 'Practitioner') : 'Practitioner';
                $internalCode = trim((string) (($docCodeCol && !empty($doc->{$docCodeCol})) ? $doc->{$docCodeCol} : ''));
                if ($internalCode === '') {
                    $internalCode = !empty($mapped->internal_doctor_code ?? '')
                        ? trim($mapped->internal_doctor_code)
                        : ('DOC-' . ($doc->id ?? substr($nikClean, -6)));
                }

                $this->simpanHasilPractitionerLookup($faskesCode, $nikClean, $namaDoc, $internalCode, $foundIhs);
                $ditemukan++;
            }
        }

        if ($diproses === 0) {
            return back()->with('success', 'Tidak ada dokter baru dengan NIK 16 digit yang perlu dicari.');
        }

        return back()->with('success', "Pencarian otomatis selesai: {$ditemukan} IHS ID ditemukan dari {$diproses} dokter yang diproses.");
    }

    public function master_satu_sehat_tenaga_medis_lookup(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return Redirect::to('dashboard/home');
        }

        $nikClean     = preg_replace('/\D+/', '', (string) $request->input('nik', ''));
        $namaDokter   = trim((string) $request->input('nama_dokter', 'Practitioner'));
        $internalCode = trim((string) $request->input('internal_doctor_code', ''));

        if (strlen($nikClean) !== 16) {
            return back()->with('error', 'NIK tenaga medis harus 16 digit angka.');
        }

        $cfg = Schema::hasTable('ss_config')
            ? DB::table('ss_config')->where('ss_status', 1)->orderBy('id_ss_config')->first()
            : null;

        if (!$cfg) {
            return back()->with('error', 'Konfigurasi ss_config aktif tidak ditemukan.');
        }

        $faskesCode = $cfg->ss_faskes_code ?? 'INNOVENTRA MEDICAL HEALTH';
        $ssService  = app(\App\Services\SatuSehatService::class);
        $foundIhs   = $ssService->lookupPractitionerByNik($faskesCode, $nikClean);

        if (empty($foundIhs)) {
            return back()->with('error', 'Practitioner dengan NIK ' . $nikClean . ' tidak ditemukan di SATUSEHAT.');
        }

        $foundIhs = trim($foundIhs);
        $this->simpanHasilPractitionerLookup($faskesCode, $nikClean, $namaDokter, $internalCode, $foundIhs);

        return back()->with('success', 'IHS Practitioner ID ditemukan untuk ' . $namaDokter . ' (' . $nikClean . '): ' . $foundIhs);
    }

    // MASTER DATA ICD-10
    public function master_satu_sehat_data_icd10(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $cfg = $this->resolveIcd10TableConfig();

            $totalData   = 0;
            $totalActive = 0;
            if (Schema::hasTable($cfg['table'])) {
                $totalData = DB::table($cfg['table'])->count();
                if ($cfg['is_active']) {
                    $totalActive = DB::table($cfg['table'])->where($cfg['is_active'], 1)->count();
                } else {
                    $totalActive = $totalData;
                }
            }

            return view('app-satu-sehat.master.master-data-icd10', [
                'akses'        => $akses,
                'code'         => $id,
                'table_name'   => $cfg['table'],
                'total_icd10'  => $totalData,
                'active_icd10' => $totalActive,
            ]);
        }

        return Redirect::to('dashboard/home');
    }
    private function resolveIcd10TableConfig(): array
    {
        $table = Schema::hasTable('medical_master_icd10')
            ? 'medical_master_icd10'
            : (Schema::hasTable('master_icd10') ? 'master_icd10' : 'medical_master_icd10');

        $columns = Schema::hasTable($table) ? Schema::getColumnListing($table) : [];
        $hasCol = function (string $col) use ($columns): bool {
            return in_array($col, $columns, true);
        };

        $pk = $hasCol('id_icd10') ? 'id_icd10' : ($hasCol('id') ? 'id' : ($columns[0] ?? 'id_icd10'));
        $code = $hasCol('icd10_code') ? 'icd10_code' : ($hasCol('code') ? 'code' : $pk);
        $display = $hasCol('icd10_display') ? 'icd10_display' : ($hasCol('display') ? 'display' : $code);
        $displayId = $hasCol('icd10_display_id') ? 'icd10_display_id' : ($hasCol('display_id') ? 'display_id' : null);

        // Prioritaskan category_code, lalu fallback ke chapter_code / block_code / category
        $category = null;
        foreach (['category_code', 'chapter_code', 'block_code', 'category'] as $catCol) {
            if ($hasCol($catCol)) {
                $category = $catCol;
                break;
            }
        }

        $isActive = $hasCol('is_active') ? 'is_active' : null;

        return [
            'table'            => $table,
            'pk'               => $pk,
            'code'             => $code,
            'code_nodot'       => $hasCol('icd10_code_nodot') ? 'icd10_code_nodot' : null,
            'display'          => $display,
            'display_id'       => $displayId,
            'category'         => $category,
            'category_code'    => $hasCol('category_code') ? 'category_code' : null,
            'chapter_code'     => $hasCol('chapter_code') ? 'chapter_code' : null,
            'block_code'       => $hasCol('block_code') ? 'block_code' : null,
            'is_billable'      => $hasCol('is_billable') ? 'is_billable' : null,
            'is_active'        => $isActive,
        ];
    }
    public function master_satu_sehat_icd10_list(Request $request)
    {
        $cfg = $this->resolveIcd10TableConfig();

        if (!Schema::hasTable($cfg['table'])) {
            return response()->json([
                'data'  => [],
                'table' => $cfg['table'],
            ]);
        }

        $query = DB::table($cfg['table']);

        if ($request->filled('status') && $cfg['is_active']) {
            if ($request->status === 'active') {
                $query->where($cfg['is_active'], 1);
            } elseif ($request->status === 'inactive') {
                $query->where($cfg['is_active'], 0);
            }
        }

        $rows = $query->orderBy($cfg['code'], 'ASC')->get();

        $formatted = $rows->map(function ($row) use ($cfg) {
            $pkVal = $row->{$cfg['pk']} ?? ($row->{$cfg['code']} ?? '');
            $isActive = $cfg['is_active'] ? (int) ($row->{$cfg['is_active']} ?? 1) : 1;

            $displayIdVal = $cfg['display_id'] ? trim((string) ($row->{$cfg['display_id']} ?? '')) : '';
            $catVal = $cfg['category'] ? trim((string) ($row->{$cfg['category']} ?? '')) : '';

            return [
                'id'           => $pkVal,
                'code'         => (string) ($row->{$cfg['code']} ?? ''),
                'display'      => (string) ($row->{$cfg['display']} ?? ''),
                'display_id'   => $displayIdVal,
                'category'     => $catVal,
                'chapter_code' => $cfg['chapter_code'] ? (string) ($row->{$cfg['chapter_code']} ?? '') : '',
                'block_code'   => $cfg['block_code'] ? (string) ($row->{$cfg['block_code']} ?? '') : '',
                'is_active'    => $isActive,
                'updated_at'   => isset($row->updated_at) && $row->updated_at
                    ? date('d-m-Y H:i', strtotime($row->updated_at))
                    : '-',
            ];
        })->values();

        return response()->json([
            'data'  => $formatted,
            'table' => $cfg['table'],
        ]);
    }
    public function master_satu_sehat_icd10_store(Request $request)
    {
        $request->validate([
            'code'    => 'required|string|max:16',
            'display' => 'required|string|max:255',
        ]);

        $cfg = $this->resolveIcd10TableConfig();

        if (!Schema::hasTable($cfg['table'])) {
            return response()->json([
                'status'  => false,
                'message' => "Tabel {$cfg['table']} belum tersedia.",
            ], 404);
        }

        $idEdit = $request->input('id');
        $codeVal = strtoupper(trim((string) $request->code));
        $codeNoDot = str_replace('.', '', $codeVal);
        $dispVal = trim((string) $request->display);
        $dispIdVal = trim((string) $request->input('display_id', ''));
        $catInput = strtoupper(trim((string) $request->input('category', '')));
        $activeVal = $request->has('is_active') ? (int) $request->boolean('is_active') : 1;

        // Jika kategori tidak diisi manual, ambil prefix 3 karakter pertama dari kode ICD-10 (misal J06 dari J06.9)
        if ($catInput === '' && strlen($codeNoDot) >= 3) {
            $catInput = substr($codeNoDot, 0, 3);
        }

        $dupQuery = DB::table($cfg['table'])->where($cfg['code'], $codeVal);
        if (!empty($idEdit)) {
            $dupQuery->where($cfg['pk'], '!=', $idEdit);
        }
        if ($dupQuery->exists()) {
            return response()->json([
                'status'  => false,
                'message' => "Kode ICD-10 '{$codeVal}' sudah terdaftar di sistem.",
            ], 422);
        }

        $payload = [
            $cfg['code']    => $codeVal,
            $cfg['display'] => $dispVal,
        ];

        if ($cfg['code_nodot']) {
            $payload[$cfg['code_nodot']] = $codeNoDot;
        }
        if ($cfg['display_id']) {
            $payload[$cfg['display_id']] = $dispIdVal !== '' ? $dispIdVal : null;
        }
        if ($cfg['category']) {
            $payload[$cfg['category']] = $catInput !== '' ? $catInput : null;
        }
        if ($cfg['is_billable']) {
            $payload[$cfg['is_billable']] = 1;
        }
        if ($cfg['is_active']) {
            $payload[$cfg['is_active']] = $activeVal;
        }
        if (Schema::hasColumn($cfg['table'], 'updated_at')) {
            $payload['updated_at'] = now();
        }

        if (!empty($idEdit)) {
            DB::table($cfg['table'])->where($cfg['pk'], $idEdit)->update($payload);
            $msg = "Data ICD-10 '{$codeVal}' berhasil diperbarui.";
        } else {
            if (Schema::hasColumn($cfg['table'], 'created_at')) {
                $payload['created_at'] = now();
            }
            DB::table($cfg['table'])->insert($payload);
            $msg = "Data ICD-10 '{$codeVal}' berhasil didaftarkan ke sistem.";
        }

        return response()->json([
            'status'  => true,
            'message' => $msg,
        ]);
    }
    public function master_satu_sehat_icd10_toggle(Request $request)
    {
        $request->validate(['id' => 'required']);
        $cfg = $this->resolveIcd10TableConfig();

        if (!Schema::hasTable($cfg['table'])) {
            return response()->json([
                'status'  => false,
                'message' => "Tabel {$cfg['table']} tidak ditemukan.",
            ], 404);
        }

        if (!$cfg['is_active']) {
            return response()->json([
                'status'  => false,
                'message' => 'Kolom status aktif tidak tersedia pada tabel ini.',
            ], 400);
        }

        $keyCol = $cfg['pk'] ?: $cfg['code'];
        $row = null;

        if ($keyCol && Schema::hasColumn($cfg['table'], $keyCol)) {
            $row = DB::table($cfg['table'])->where($keyCol, $request->id)->first();
        }

        if (!$row && $cfg['code'] && Schema::hasColumn($cfg['table'], $cfg['code'])) {
            $keyCol = $cfg['code'];
            $row = DB::table($cfg['table'])->where($keyCol, $request->id)->first();
        }

        if (!$row) {
            return response()->json([
                'status'  => false,
                'message' => 'Data ICD-10 tidak ditemukan.',
            ], 404);
        }

        $currentStatus = (int) ($row->{$cfg['is_active']} ?? 1);
        $nextStatus    = $currentStatus === 1 ? 0 : 1;
        $targetId      = $row->{$keyCol};

        $update = [$cfg['is_active'] => $nextStatus];
        if (Schema::hasColumn($cfg['table'], 'updated_at')) {
            $update['updated_at'] = now();
        }

        DB::table($cfg['table'])
            ->where($keyCol, $targetId)
            ->update($update);

        return response()->json([
            'status'  => true,
            'message' => $nextStatus === 1 ? 'ICD-10 diaktifkan.' : 'ICD-10 dinonaktifkan.',
        ]);
    }
    public function master_satu_sehat_icd10_destroy(Request $request)
    {
        $request->validate(['id' => 'required']);
        $cfg = $this->resolveIcd10TableConfig();

        DB::table($cfg['table'])->where('id', $request->id)->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data ICD-10 berhasil dihapus dari daftar sistem.',
        ]);
    }
    // MASTER DATA ICD-9
    public function master_satu_sehat_data_icd9(Request $request, $akses, $id)
    {
        if ($this->url_akses_sub($akses, $id) == true) {
            $tableName   = Schema::hasTable('medical_master_icd9') ? 'medical_master_icd9' : 'medical_master_icd9';
            $totalData   = 0;
            $totalActive = 0;

            if (Schema::hasTable($tableName)) {
                $totalData   = DB::table($tableName)->count();
                $totalActive = Schema::hasColumn($tableName, 'is_active')
                    ? DB::table($tableName)->where('is_active', 1)->count()
                    : $totalData;
            }

            return view('app-satu-sehat.master.master-data-icd9', [
                'akses'        => $akses,
                'code'         => $id,
                'table_name'   => $tableName,
                'total_icd9'   => $totalData,
                'active_icd9'  => $totalActive,
            ]);
        }

        return Redirect::to('dashboard/home');
    }

    public function master_satu_sehat_icd9_list(Request $request)
    {
        $table = 'medical_master_icd9';

        if (!Schema::hasTable($table)) {
            return response()->json([
                'data'  => [],
                'table' => $table,
            ]);
        }

        $query = DB::table($table);

        if ($request->filled('status') && Schema::hasColumn($table, 'is_active')) {
            if ($request->status === 'active') {
                $query->where('is_active', 1);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', 0);
            }
        }

        if ($request->filled('category') && Schema::hasColumn($table, 'category')) {
            $query->where('category', $request->category);
        }

        $rows = $query->orderBy('code', 'ASC')->get();

        $formatted = $rows->map(function ($row) use ($table) {
            $isActive = Schema::hasColumn($table, 'is_active') ? (int) ($row->is_active ?? 1) : 1;

            return [
                'id'         => $row->id,
                'code'       => (string) ($row->code ?? ''),
                'display'    => (string) ($row->display ?? ''),
                'display_id' => Schema::hasColumn($table, 'display_id') ? (string) ($row->display_id ?? '') : '',
                'category'   => Schema::hasColumn($table, 'category') ? (string) ($row->category ?? '') : '',
                'is_active'  => $isActive,
                'updated_at' => isset($row->updated_at) && $row->updated_at
                    ? date('d-m-Y H:i', strtotime($row->updated_at))
                    : '-',
            ];
        })->values();

        return response()->json([
            'data'  => $formatted,
            'table' => $table,
        ]);
    }

    public function master_satu_sehat_icd9_store(Request $request)
    {
        $request->validate([
            'code'    => 'required|string|max:20',
            'display' => 'required|string|max:255',
        ]);

        $table = 'medical_master_icd9';

        if (!Schema::hasTable($table)) {
            Schema::create($table, function ($t) {
                $t->id();
                $t->string('code', 20)->unique();
                $t->string('display', 255);
                $t->string('display_id', 255)->nullable();
                $t->string('category', 100)->nullable()->index();
                $t->boolean('is_active')->default(true)->index();
                $t->timestamps();
            });
        }

        $idEdit    = $request->input('id');
        $codeVal   = trim((string) $request->code);
        $dispVal   = trim((string) $request->display);
        $dispIdVal = trim((string) $request->input('display_id', ''));
        $catVal    = trim((string) $request->input('category', ''));
        $activeVal = $request->has('is_active') ? (int) $request->boolean('is_active') : 1;

        $dupQuery = DB::table($table)->where('code', $codeVal);
        if (!empty($idEdit)) {
            $dupQuery->where('id', '!=', $idEdit);
        }
        if ($dupQuery->exists()) {
            return response()->json([
                'status'  => false,
                'message' => "Kode ICD-9-CM '{$codeVal}' sudah terdaftar di sistem.",
            ], 422);
        }

        $payload = [
            'code'    => $codeVal,
            'display' => $dispVal,
        ];

        if (Schema::hasColumn($table, 'display_id')) {
            $payload['display_id'] = $dispIdVal !== '' ? $dispIdVal : null;
        }
        if (Schema::hasColumn($table, 'category')) {
            $payload['category'] = $catVal !== '' ? $catVal : null;
        }
        if (Schema::hasColumn($table, 'is_active')) {
            $payload['is_active'] = $activeVal;
        }
        if (Schema::hasColumn($table, 'updated_at')) {
            $payload['updated_at'] = now();
        }

        if (!empty($idEdit)) {
            DB::table($table)->where('id', $idEdit)->update($payload);
            $msg = "Data ICD-9-CM '{$codeVal}' berhasil diperbarui.";
        } else {
            if (Schema::hasColumn($table, 'created_at')) {
                $payload['created_at'] = now();
            }
            DB::table($table)->insert($payload);
            $msg = "Data ICD-9-CM '{$codeVal}' berhasil didaftarkan ke sistem.";
        }

        return response()->json([
            'status'  => true,
            'message' => $msg,
        ]);
    }

    public function master_satu_sehat_icd9_toggle(Request $request)
    {
        $request->validate(['id' => 'required']);
        $table = 'medical_master_icd9';

        if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'is_active')) {
            return response()->json([
                'status'  => false,
                'message' => 'Kolom status aktif tidak tersedia.',
            ], 400);
        }

        $row = DB::table($table)->where('id', $request->id)->first();
        if (!$row) {
            return response()->json([
                'status'  => false,
                'message' => 'Data ICD-9-CM tidak ditemukan.',
            ], 404);
        }

        $nextStatus = ((int) ($row->is_active ?? 1)) === 1 ? 0 : 1;
        $update = ['is_active' => $nextStatus];
        if (Schema::hasColumn($table, 'updated_at')) {
            $update['updated_at'] = now();
        }

        DB::table($table)->where('id', $request->id)->update($update);

        return response()->json([
            'status'  => true,
            'message' => $nextStatus === 1 ? 'ICD-9-CM diaktifkan.' : 'ICD-9-CM dinonaktifkan.',
        ]);
    }

    public function master_satu_sehat_icd9_destroy(Request $request)
    {
        $request->validate(['id' => 'required']);
        $table = 'medical_master_icd9';

        if (Schema::hasTable($table)) {
            DB::table($table)->where('id', $request->id)->delete();
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data ICD-9-CM berhasil dihapus dari daftar sistem.',
        ]);
    }
}
