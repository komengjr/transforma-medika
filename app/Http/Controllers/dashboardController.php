<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;

class dashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        return view('dashboard', ['akses' => '213']);
        // return view('dashboard.index',['akses'=>'213']);
    }
    public function profile()
    {
        return view('dashboard.profile', ['akses' => 123]);
    }
    public function setting()
    {
        return view('dashboard.setting');
    }
    public function news()
    {
        return view('dashboard.news');
    }
    public function actifity()
    {
        return view('dashboard.actifity');
    }
    public function app_check_menu(Request $request)
    {
        $cek = DB::table('z_menu_super')->where('menu_super_code', $request->code)->first();
        if ($cek) {
            return url('console/' . $request->code . '/dashboard');
        } else {
            return route('dashboard.home');
        }
    }
    public function dashboard_all($id)
    {
        if ($id == 'hrm') {
            return view('app-hrm.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'medical') {
            return view('application.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'accounting') {
            return view('app-accounting.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'inventaris') {
            return view('app-inventaris.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'logistik') {
            return view('app-logistik.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'pembelian') {
            return view('app-pembelian.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'supplier') {
            return view('app-supplier.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'brodcast') {
            return view('app-brodcast.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'farmasi') {
            $today = now()->toDateString();

            $transaksiHariIni = DB::table('farm_order_data')
                ->whereDate('farm_order_data_date', $today)
                ->count();

            $omzetHariIni = (float) DB::table('farm_order_data_list as l')
                ->join('farm_order_data as o', 'o.farm_order_data_code', '=', 'l.farm_order_data_code')
                ->whereDate('o.farm_order_data_date', $today)
                ->sum(DB::raw('(COALESCE(l.farm_order_data_list_price, 0) * COALESCE(l.farm_order_data_list_qty, 0)) + COALESCE(l.farm_order_data_list_jasa, 0)'));

            $belumPostJurnal = DB::table('farm_order_data as o')
                ->leftJoin('farm_jurnal_umum as j', function ($join) {
                    $join->on('j.farm_jurnal_ref_code', '=', 'o.farm_order_data_code')
                        ->where('j.farm_jurnal_tipe', '=', 'PENJUALAN')
                        ->where('j.farm_jurnal_status', '!=', 'VOID');
                })
                ->whereNull('j.id_jurnal')
                ->count();

            $stokAlertList = DB::table('farm_data_obat as o')
                ->leftJoin('farm_gudang_stok as st', function ($join) {
                    $join->on('st.farm_data_obat_code', '=', 'o.farm_data_obat_code')
                        ->where('st.farm_gudang_code', '=', 'GDG-UTAMA');
                })
                ->select('o.farm_data_obat_code', 'o.farm_data_obat_name', DB::raw('COALESCE(SUM(st.farm_stok_qty), 0) as stok_katalog'))
                ->groupBy('o.farm_data_obat_code', 'o.farm_data_obat_name')
                ->havingRaw('COALESCE(SUM(st.farm_stok_qty), 0) <= 10')
                ->orderBy('stok_katalog')
                ->limit(6)
                ->get();

            $recentOrders = DB::table('farm_order_data as o')
                ->orderByDesc('o.farm_order_data_date')
                ->orderByDesc('o.created_at')
                ->limit(5)
                ->get()
                ->map(function ($ord) {
                    $ord->total_nominal = (float) DB::table('farm_order_data_list')
                        ->where('farm_order_data_code', $ord->farm_order_data_code)
                        ->sum(DB::raw('(COALESCE(farm_order_data_list_price, 0) * COALESCE(farm_order_data_list_qty, 0)) + COALESCE(farm_order_data_list_jasa, 0)'));

                    $ord->is_posted_jurnal = DB::table('farm_jurnal_umum')
                        ->where('farm_jurnal_ref_code', $ord->farm_order_data_code)
                        ->where('farm_jurnal_tipe', 'PENJUALAN')
                        ->where('farm_jurnal_status', '!=', 'VOID')
                        ->exists();

                    return $ord;
                });

            $chartLabels = [];
            $chartValues = [];
            for ($i = 6; $i >= 0; $i--) {
                $dt = now()->subDays($i);
                $chartLabels[] = $dt->format('d M');
                $chartValues[] = (float) DB::table('farm_order_data_list as l')
                    ->join('farm_order_data as o', 'o.farm_order_data_code', '=', 'l.farm_order_data_code')
                    ->whereDate('o.farm_order_data_date', $dt->toDateString())
                    ->sum(DB::raw('(COALESCE(l.farm_order_data_list_price, 0) * COALESCE(l.farm_order_data_list_qty, 0)) + COALESCE(l.farm_order_data_list_jasa, 0)'));
            }
            return view('app-farmasi.dashboard', [
                'akses'            => $id,
                'code'             => $id,
                'omzetHariIni'     => $omzetHariIni,
                'transaksiHariIni' => $transaksiHariIni,
                'itemStokMenipis'  => $stokAlertList->count(),
                'belumPostJurnal'  => $belumPostJurnal,
                'recentOrders'     => $recentOrders,
                'stokAlertList'    => $stokAlertList,
                'chartLabels'      => $chartLabels,
                'chartValues'      => $chartValues,
            ]);
        } elseif ($id == 'movie') {
            return view('app-movie.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'news') {
            return view('app-news.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'event') {
            return view('app-event.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'koperasi') {
            return view('app-koperasi.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'photobooth') {
            return view('app-photobooth.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'brain-test') {
            return view('app-brain-test.dashboard', ['akses' => $id, 'code' => $id]);
        } elseif ($id == 'qc-lab') {
            $user = Auth::user();
            $uid  = trim((string) ($user->userid ?? ($user->id ?? '')));

            $labs = collect();
            if (Schema::hasTable('qc_lab_akses') && Schema::hasTable('qc_lab_master')) {
                $labs = DB::table('qc_lab_akses as a')
                    ->join('qc_lab_master as m', 'a.qc_lab_code', '=', 'm.qc_lab_code')
                    ->where('a.userid', $uid)
                    ->where('a.status', 1)
                    ->where('m.qc_lab_status', 1)
                    ->select(
                        'm.id_qc_lab',
                        'm.qc_lab_code',
                        'm.qc_lab_name',
                        'm.qc_lab_region',
                        'm.qc_lab_pic',
                        'a.qc_role_lab',
                        'a.can_input',
                        'a.can_verify'
                    )
                    ->orderBy('m.qc_lab_name')
                    ->get();
            }

            if ($labs->isEmpty() && Schema::hasTable('qc_lab_master')) {
                $labs = DB::table('qc_lab_master')
                    ->where('qc_lab_status', 1)
                    ->select('id_qc_lab', 'qc_lab_code', 'qc_lab_name', 'qc_lab_region', 'qc_lab_pic')
                    ->orderBy('qc_lab_name')
                    ->get();
            }

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?? '')));
            $testDate        = request('test_date') ?: Carbon::now()->format('Y-m-d');
            $trendStart      = Carbon::parse($testDate)->subDays(6)->format('Y-m-d');
            $trendEnd        = Carbon::parse($testDate)->format('Y-m-d');

            $allowedLabCodes = $labs->pluck('qc_lab_code')
                ->map(fn($c) => strtoupper(trim((string)$c)))
                ->filter()
                ->values();

            $targetLabCodes = $selectedLabCode !== ''
                ? collect([$selectedLabCode])
                : $allowedLabCodes;

            $dailyResults = Schema::hasTable('qc_hasil_lab')
                ? DB::table('qc_hasil_lab as h')
                ->leftJoin('qc_lab_master as m', 'h.qc_lab_code', '=', 'm.qc_lab_code')
                ->select('h.*', 'm.qc_lab_name')
                ->whereDate('h.qc_test_date', $testDate)
                ->when($targetLabCodes->isNotEmpty(), function ($q) use ($targetLabCodes) {
                    $q->whereIn(DB::raw('UPPER(TRIM(h.qc_lab_code))'), $targetLabCodes->all());
                })
                ->orderByDesc('h.qc_tested_at')
                ->get()
                : collect();

            $dailyWorklists = Schema::hasTable('qc_worklist')
                ? DB::table('qc_worklist')
                ->whereDate('qc_schedule_date', $testDate)
                ->when($targetLabCodes->isNotEmpty(), function ($q) use ($targetLabCodes) {
                    $q->whereIn(DB::raw('UPPER(TRIM(qc_lab_code))'), $targetLabCodes->all());
                })
                ->get()
                : collect();

            $openInvestigations = Schema::hasTable('qc_investigation')
                ? DB::table('qc_investigation')
                ->where('qc_inv_status', '!=', 'closed')
                ->when($targetLabCodes->isNotEmpty(), function ($q) use ($targetLabCodes) {
                    $q->whereIn(DB::raw('UPPER(TRIM(qc_lab_code))'), $targetLabCodes->all());
                })
                ->count()
                : 0;

            $trendRows = Schema::hasTable('qc_hasil_lab')
                ? DB::table('qc_hasil_lab')
                ->select(
                    'qc_test_date',
                    DB::raw('COUNT(*) as total_cnt'),
                    DB::raw("SUM(CASE WHEN qc_status = 'pass' THEN 1 ELSE 0 END) as pass_cnt")
                )
                ->whereBetween('qc_test_date', [$trendStart, $trendEnd])
                ->when($targetLabCodes->isNotEmpty(), function ($q) use ($targetLabCodes) {
                    $q->whereIn(DB::raw('UPPER(TRIM(qc_lab_code))'), $targetLabCodes->all());
                })
                ->groupBy('qc_test_date')
                ->orderBy('qc_test_date', 'asc')
                ->get()
                ->keyBy('qc_test_date')
                : collect();

            $trendLabels = [];
            $trendCompliance = [];
            for ($i = 6; $i >= 0; $i--) {
                $d = Carbon::parse($testDate)->subDays($i)->format('Y-m-d');
                $trendLabels[] = Carbon::parse($d)->format('d M');
                $row = $trendRows->get($d);
                if ($row && (int)$row->total_cnt > 0) {
                    $trendCompliance[] = round(((int)$row->pass_cnt / (int) $row->total_cnt) * 100, 1);
                } else {
                    $trendCompliance[] = 0;
                }
            }

            $labSummaries = $labs->map(function ($lab) use ($testDate) {
                $code = strtoupper(trim((string)$lab->qc_lab_code));

                $wlTotal = Schema::hasTable('qc_worklist')
                    ? DB::table('qc_worklist')
                    ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$code])
                    ->whereDate('qc_schedule_date', $testDate)
                    ->count()
                    : 0;

                $wlDone = Schema::hasTable('qc_worklist')
                    ? DB::table('qc_worklist')
                    ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$code])
                    ->whereDate('qc_schedule_date', $testDate)
                    ->whereIn('qc_worklist_status', ['completed', 'done', 'verified'])
                    ->count()
                    : 0;

                $resCount = Schema::hasTable('qc_hasil_lab')
                    ? DB::table('qc_hasil_lab')
                    ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$code])
                    ->whereDate('qc_test_date', $testDate)
                    ->count()
                    : 0;

                $hasFail = Schema::hasTable('qc_hasil_lab')
                    ? DB::table('qc_hasil_lab')
                    ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$code])
                    ->whereDate('qc_test_date', $testDate)
                    ->where('qc_status', 'out_of_range')
                    ->exists()
                    : false;

                $hasWarn = Schema::hasTable('qc_hasil_lab')
                    ? DB::table('qc_hasil_lab')
                    ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$code])
                    ->whereDate('qc_test_date', $testDate)
                    ->where('qc_status', 'warning')
                    ->exists()
                    : false;

                return [
                    'qc_lab_code' => $lab->qc_lab_code,
                    'qc_lab_name' => $lab->qc_lab_name,
                    'wl_total'    => $wlTotal,
                    'wl_done'     => $wlDone,
                    'res_count'   => $resCount,
                    'has_fail'    => $hasFail,
                    'has_warn'    => $hasWarn,
                ];
            })->values();

            return view('app-qc-lab.dashboard', [
                'akses'              => $id,
                'code'               => $id,
                'labs'               => $labs,
                'selectedLabCode'    => $selectedLabCode,
                'testDate'           => $testDate,
                'dailyResults'       => $dailyResults->values(),
                'dailyWorklists'     => $dailyWorklists->values(),
                'labSummaries'       => $labSummaries,
                'trendLabels'        => $trendLabels,
                'trendCompliance'    => $trendCompliance,
                'openInvestigations' => $openInvestigations,
            ]);
        } elseif ($id == 'satu-sehat') {
            $today = Carbon::now()->toDateString();

            $activeConfig = Schema::hasTable('ss_config')
                ? DB::table('ss_config')->where('ss_status', 1)->first()
                : null;

            $selectedFaskes = trim((string) (request('faskes_code') ?? ($activeConfig->ss_faskes_code ?? '')));
            $filterDate     = request('tanggal') ?: $today;

            $faskesList = Schema::hasTable('ss_config')
                ? DB::table('ss_config')->where('ss_status', 1)->orderBy('ss_faskes_name')->get()
                : collect();

            $encQuery = Schema::hasTable('ss_encounter')
                ? DB::table('ss_encounter')
                ->whereDate('period_start', $filterDate)
                ->when($selectedFaskes !== '', fn($q) => $q->where('ss_faskes_code', $selectedFaskes))
                : null;

            $totalEncounter   = $encQuery ? (clone $encQuery)->count() : 0;
            $syncedEncounter  = $encQuery ? (clone $encQuery)->where('sync_status', 'success')->count() : 0;
            $pendingEncounter = $encQuery ? (clone $encQuery)->whereIn('sync_status', ['pending', 'queued'])->count() : 0;
            $failedEncounter  = $encQuery ? (clone $encQuery)->where('sync_status', 'failed')->count() : 0;

            $resourceSummary = Schema::hasTable('ss_clinical_resource')
                ? DB::table('ss_clinical_resource')
                ->select(
                    'resource_type',
                    DB::raw('COUNT(*) as total'),
                    DB::raw("SUM(CASE WHEN sync_status = 'success' THEN 1 ELSE 0 END) as sukses"),
                    DB::raw("SUM(CASE WHEN sync_status = 'failed' THEN 1 ELSE 0 END) as gagal"),
                    DB::raw("SUM(CASE WHEN sync_status = 'pending' THEN 1 ELSE 0 END) as pending")
                )
                ->whereDate('created_at', $filterDate)
                ->when($selectedFaskes !== '', fn($q) => $q->where('ss_faskes_code', $selectedFaskes))
                ->groupBy('resource_type')
                ->orderBy('resource_type')
                ->get()
                : collect();

            $recentEncounters = Schema::hasTable('ss_encounter')
                ? DB::table('ss_encounter as e')
                ->leftJoin('ss_patient as p', 'p.no_rm', '=', 'e.no_rm')
                ->leftJoin('ss_practitioner as d', 'd.ihs_practitioner_id', '=', 'e.ihs_practitioner_id')
                ->leftJoin('ss_location as l', 'l.ihs_location_id', '=', 'e.ihs_location_id')
                ->select(
                    'e.*',
                    'p.patient_name',
                    'd.doctor_name',
                    'l.internal_room_name'
                )
                ->whereDate('e.period_start', $filterDate)
                ->when($selectedFaskes !== '', fn($q) => $q->where('e.ss_faskes_code', $selectedFaskes))
                ->orderByDesc('e.period_start')
                ->limit(50)
                ->get()
                : collect();

            $unmappedStats = [
                'org'          => Schema::hasTable('ss_organization') ? DB::table('ss_organization')->where('sync_status', 0)->count() : 0,
                'location'     => Schema::hasTable('ss_location') ? DB::table('ss_location')->where('sync_status', 0)->count() : 0,
                'practitioner' => Schema::hasTable('ss_practitioner') ? DB::table('ss_practitioner')->where('sync_status', 0)->count() : 0,
                'patient'      => Schema::hasTable('ss_patient') ? DB::table('ss_patient')->where('sync_status', 0)->count() : 0,
            ];

            $trendLabels  = [];
            $trendSuccess = [];
            $trendFailed  = [];
            for ($i = 6; $i >= 0; $i--) {
                $dt = Carbon::parse($filterDate)->subDays($i)->toDateString();
                $trendLabels[] = Carbon::parse($dt)->format('d M');

                if (Schema::hasTable('ss_encounter')) {
                    $trendSuccess[] = DB::table('ss_encounter')
                        ->whereDate('period_start', $dt)
                        ->when($selectedFaskes !== '', fn($q) => $q->where('ss_faskes_code', $selectedFaskes))
                        ->where('sync_status', 'success')
                        ->count();

                    $trendFailed[] = DB::table('ss_encounter')
                        ->whereDate('period_start', $dt)
                        ->when($selectedFaskes !== '', fn($q) => $q->where('ss_faskes_code', $selectedFaskes))
                        ->where('sync_status', 'failed')
                        ->count();
                } else {
                    $trendSuccess[] = 0;
                    $trendFailed[]  = 0;
                }
            }

            return view('app-satu-sehat.dashboard', [
                'akses'            => $id,
                'code'             => $id,
                'activeConfig'     => $activeConfig,
                'faskesList'       => $faskesList,
                'selectedFaskes'   => $selectedFaskes,
                'filterDate'       => $filterDate,
                'totalEncounter'   => $totalEncounter,
                'syncedEncounter'  => $syncedEncounter,
                'pendingEncounter' => $pendingEncounter,
                'failedEncounter'  => $failedEncounter,
                'resourceSummary'  => $resourceSummary,
                'recentEncounters' => $recentEncounters,
                'unmappedStats'    => $unmappedStats,
                'trendLabels'      => $trendLabels,
                'trendSuccess'     => $trendSuccess,
                'trendFailed'      => $trendFailed,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function dashboard_medica() {}
}
