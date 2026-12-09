<?php

namespace App\Http\Controllers\QC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class QcController extends Controller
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
    private function getAllowedLabs($user)
    {
        $isFullAccess = in_array(strtolower((string) ($user->access_code ?? '')), ['master', 'superadmin', 'qc_lead']);

        if ($isFullAccess) {
            return DB::table('qc_lab_master')
                ->where('qc_lab_status', 1)
                ->orderBy('qc_lab_code')
                ->get();
        }

        return DB::table('qc_lab_akses as a')
            ->join('qc_lab_master as m', 'a.qc_lab_code', '=', 'm.qc_lab_code')
            ->whereRaw('UPPER(TRIM(a.userid)) = ?', [strtoupper(trim((string) ($user->userid ?? '')))])
            ->where('a.status', 1)
            ->where('m.qc_lab_status', 1)
            ->select(
                'm.*',
                'a.qc_role_lab',
                'a.can_input',
                'a.can_verify'
            )
            ->orderBy('m.qc_lab_code')
            ->get();
    }

    public function menu_qc_lab_hasil($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $user = Auth::user();
            $labs = $this->getAllowedQcLabs($user);

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?: ($labs->first()->qc_lab_code ?? ''))));
            $testDate        = request('test_date') ?: Carbon::now()->format('Y-m-d');
            $monthStart      = Carbon::parse($testDate)->subDays(29)->format('Y-m-d');
            $monthEnd        = Carbon::parse($testDate)->format('Y-m-d');

            // Riwayat untuk grafik Levey-Jennings & rekap 1 bulan (30 hari terakhir s/d test_date)
            $monthlyResults = DB::table('qc_hasil_lab as h')
                ->leftJoin('qc_lab_master as m', 'h.qc_lab_code', '=', 'm.qc_lab_code')
                ->select('h.*', 'm.qc_lab_name')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(h.qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->whereBetween('h.qc_test_date', [$monthStart, $monthEnd])
                ->orderBy('h.qc_tested_at', 'asc')
                ->get();

            // Daftar tampil tabel riwayat (urut terbaru di atas)
            $results = $monthlyResults->sortByDesc('qc_tested_at')->values();

            // Data raw dari alat (sync_status = pending) untuk lab terpilih
            $rawAlatResults = Schema::hasTable('qc_alat_hasil_raw')
                ? DB::table('qc_alat_hasil_raw')
                ->whereRaw("LOWER(TRIM(COALESCE(sync_status, 'pending'))) = 'pending'")
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->orderBy('measured_at', 'desc')
                ->orderBy('id_alat_hasil', 'desc')
                ->limit(150)
                ->get()
                : collect();

            $standards = DB::table('qc_standar_kontrol')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->orderBy('qc_parameter_name')
                ->get();

            $instruments = Schema::hasTable('qc_instrument_master')
                ? DB::table('qc_instrument_master')
                ->where('instrument_status', 1)
                ->orderBy('qc_lab_code')
                ->orderBy('instrument_name')
                ->get()
                : collect();

            $instParamsMap = Schema::hasTable('qc_instrument_parameter')
                ? DB::table('qc_instrument_parameter')
                ->where('is_active', 1)
                ->orderBy('qc_parameter_code')
                ->orderBy('qc_level')
                ->get()
                ->groupBy('id_qc_instrument')
                : collect();

            foreach ($instruments as $inst) {
                $inst->parameters = $instParamsMap->get($inst->id_qc_instrument, collect())->values();
            }

            return view('app-qc-lab.menu-qc.hasil-qc-lab', [
                'akses'           => $akses,
                'code'            => $id,
                'labs'            => $labs,
                'selectedLabCode' => $selectedLabCode,
                'testDate'        => $testDate,
                'monthStart'      => $monthStart,
                'monthEnd'        => $monthEnd,
                'results'         => $results,
                'monthlyResults'  => $monthlyResults->values(),
                'rawAlatResults'  => $rawAlatResults->values(),
                'standards'       => $standards,
                'instruments'     => $instruments,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function menu_qc_lab_alat_hasil($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $labCode    = strtoupper(trim((string) request('lab_code')));
            $paramCode  = strtoupper(trim((string) request('parameter_code')));
            $lotNumber  = trim((string) request('lot_number'));
            $filterDate = trim((string) request('filter_date')); // opsional, kosongkan agar semua tanggal pending tampil

            $rows = DB::table('qc_alat_hasil_raw')
                ->whereRaw("LOWER(TRIM(COALESCE(sync_status, 'pending'))) = 'pending'")
                ->when($labCode !== '', function ($q) use ($labCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$labCode]);
                })
                ->when($paramCode !== '', function ($q) use ($paramCode) {
                    $q->whereRaw('UPPER(TRIM(parameter_code)) = ?', [$paramCode]);
                })
                ->when($lotNumber !== '', function ($q) use ($lotNumber) {
                    $q->whereRaw('TRIM(lot_number) = ?', [$lotNumber]);
                })
                ->when($filterDate !== '', function ($q) use ($filterDate) {
                    $q->whereDate('measured_at', $filterDate);
                })
                ->orderBy('measured_at', 'desc')
                ->orderBy('id_alat_hasil', 'desc')
                ->limit(150)
                ->get();

            return response()->json([
                'status' => true,
                'data'   => $rows,
            ]);
        }

        return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
    }
    public function get_standar_by_lab(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => false,
                'message' => 'Akses ditolak: validasi akses menu tidak sesuai.',
                'data'    => [],
            ], 403);
        }

        $labCode = strtoupper(trim((string) $request->query('lab_code')));
        $standards = DB::table('qc_standar_kontrol')
            ->where('qc_standar_status', 1)
            ->when($labCode, function ($q) use ($labCode) {
                $q->where('qc_lab_code', $labCode);
            })
            ->orderBy('qc_parameter_name')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $standards,
        ]);
    }

    public function menu_qc_grafik_levey_jennings($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $user = Auth::user();
            $isFullAccess = in_array(strtolower((string) ($user->access_code ?? '')), ['master', 'superadmin', 'qc_lead']);

            if ($isFullAccess) {
                $labs = DB::table('qc_lab_master')
                    ->where('qc_lab_status', 1)
                    ->orderBy('qc_lab_code')
                    ->get();
            } else {
                $labs = DB::table('qc_lab_akses as a')
                    ->join('qc_lab_master as m', 'a.qc_lab_code', '=', 'm.qc_lab_code')
                    ->where('a.userid', $user->userid)
                    ->where('a.status', 1)
                    ->where('m.qc_lab_status', 1)
                    ->select('m.*')
                    ->orderBy('m.qc_lab_code')
                    ->get();
            }

            $selectedLabCode = request('lab_code') ?: ($labs->first()->qc_lab_code ?? '');
            $daysRange       = (int) (request('days_range') ?: 30);
            if (!in_array($daysRange, [7, 14, 30, 60, 90])) {
                $daysRange = 30;
            }

            $standards = DB::table('qc_standar_kontrol')
                ->where('qc_standar_status', 1)
                ->when($selectedLabCode, function ($q) use ($selectedLabCode) {
                    $q->where('qc_lab_code', $selectedLabCode);
                })
                ->orderBy('qc_parameter_name')
                ->get();

            $selectedParamCode = request('parameter_code') ?: ($standards->first()->qc_parameter_code ?? '');
            $selectedLot       = request('lot_number') ?: ($standards->first()->qc_lot_number ?? '');

            $startDate = Carbon::now()->subDays($daysRange)->startOfDay();

            $qcRows = DB::table('qc_hasil_lab as h')
                ->leftJoin('qc_lab_master as m', 'h.qc_lab_code', '=', 'm.qc_lab_code')
                ->select('h.*', 'm.qc_lab_name')
                ->when($selectedLabCode, function ($q) use ($selectedLabCode) {
                    $q->where('h.qc_lab_code', $selectedLabCode);
                })
                ->when($selectedParamCode, function ($q) use ($selectedParamCode) {
                    $q->where('h.qc_parameter_code', $selectedParamCode);
                })
                ->when($selectedLot, function ($q) use ($selectedLot) {
                    $q->where('h.qc_lot_number', $selectedLot);
                })
                ->where('h.qc_tested_at', '>=', $startDate)
                ->orderBy('h.qc_tested_at', 'asc')
                ->get();

            $activeStandard = $standards->first(function ($item) use ($selectedParamCode, $selectedLot) {
                $matchParam = empty($selectedParamCode) || $item->qc_parameter_code === $selectedParamCode;
                $matchLot   = empty($selectedLot) || $item->qc_lot_number === $selectedLot;
                return $matchParam && $matchLot;
            });

            return view('app-qc-lab.menu-qc.grafik-levey-jennings', [
                'akses'             => $akses,
                'code'              => $id,
                'labs'              => $labs,
                'standards'         => $standards,
                'activeStandard'    => $activeStandard,
                'selectedLabCode'   => $selectedLabCode,
                'selectedParamCode' => $selectedParamCode,
                'selectedLot'       => $selectedLot,
                'daysRange'         => $daysRange,
                'qcRows'            => $qcRows,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    private function getAllowedQcLabs($user)
    {
        $isFullAccess = in_array(strtolower((string) ($user->access_code ?? '')), ['master', 'superadmin', 'qc_lead']);

        if ($isFullAccess) {
            return DB::table('qc_lab_master')
                ->where('qc_lab_status', 1)
                ->orderBy('qc_lab_code')
                ->get();
        }

        return DB::table('qc_lab_akses as a')
            ->join('qc_lab_master as m', 'a.qc_lab_code', '=', 'm.qc_lab_code')
            ->whereRaw('UPPER(TRIM(a.userid)) = ?', [strtoupper(trim((string) ($user->userid ?? '')))])
            ->where('a.status', 1)
            ->where('m.qc_lab_status', 1)
            ->select(
                'm.*',
                'a.qc_role_lab',
                'a.can_input',
                'a.can_verify'
            )
            ->orderBy('m.qc_lab_code')
            ->get();
    }

    private function resolveSampleStatus($expiredAt, $manualStatus = 'active')
    {
        if (strtolower((string) $manualStatus) === 'inactive') {
            return 'inactive';
        }

        $today = Carbon::today();
        $expDate = Carbon::parse($expiredAt)->startOfDay();

        if ($expDate->lt($today)) {
            return 'expired';
        }

        if ($expDate->diffInDays($today) <= 14) {
            return 'expiring_soon';
        }

        return 'active';
    }

    public function menu_qc_control_sampels($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $user = Auth::user();
            $labs = $this->getAllowedLabs($user);

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?: ($labs->first()->qc_lab_code ?? ''))));
            $levelFilter     = trim((string) (request('level_filter') ?: ''));
            $statusFilter    = trim((string) (request('status_filter') ?: ''));

            $samples = DB::table('qc_control_sample as c')
                ->leftJoin('qc_lab_master as m', 'c.qc_lab_code', '=', 'm.qc_lab_code')
                ->select('c.*', 'm.qc_lab_name')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(c.qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($levelFilter !== '', function ($q) use ($levelFilter) {
                    $q->where('c.qc_level', $levelFilter);
                })
                ->when($statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('c.qc_sample_status', $statusFilter);
                })
                ->orderByDesc('c.id_qc_control_sample')
                ->get();

            $instRows = Schema::hasTable('qc_instrument_master')
                ? DB::table('qc_instrument_master')
                ->where('instrument_status', 1)
                ->orderBy('qc_lab_code')
                ->orderBy('instrument_name')
                ->get()
                : collect();

            $paramMap = Schema::hasTable('qc_instrument_parameter')
                ? DB::table('qc_instrument_parameter')
                ->where('is_active', 1)
                ->orderBy('qc_parameter_code')
                ->orderBy('qc_level')
                ->get()
                ->groupBy('id_qc_instrument')
                : collect();

            foreach ($instRows as $inst) {
                $inst->parameters = $paramMap->get($inst->id_qc_instrument, collect())->values();
            }

            return view('app-qc-lab.menu-qc.control-sampels', [
                'akses'           => $akses,
                'code'            => $id,
                'labs'            => $labs,
                'samples'         => $samples,
                'instruments'     => $instRows,
                'selectedLabCode' => $selectedLabCode,
                'levelFilter'     => $levelFilter,
                'statusFilter'    => $statusFilter,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function store_qc_control_sample(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => false,
                'message' => 'Akses ditolak: validasi akses menu tidak sesuai.',
            ], 403);
        }

        $validated = $request->validate([
            'qc_lab_code'        => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'qc_sample_name'     => 'required|string|max:150',
            'qc_parameter_code'  => 'required|string|max:40',
            'qc_parameter_name'  => 'required|string|max:150',
            'qc_level'           => 'required|string|max:30',
            'qc_lot_number'      => 'required|string|max:60',
            'qc_manufacturer'    => 'nullable|string|max:120',
            'qc_instrument_name' => 'nullable|string|max:120',
            'qc_unit'            => 'nullable|string|max:30',
            'qc_target_mean'     => 'required|numeric',
            'qc_sd_value'        => 'nullable|numeric',
            'qc_min_limit'       => 'required|numeric',
            'qc_max_limit'       => 'required|numeric',
            'qc_stock_qty'       => 'required|integer|min:0',
            'qc_stock_unit'      => 'required|string|max:30',
            'qc_min_stock_alert' => 'nullable|integer|min:0',
            'qc_received_at'     => 'nullable|date',
            'qc_expired_at'      => 'required|date',
            'qc_storage_temp'    => 'nullable|string|max:50',
            'qc_sample_status'   => 'nullable|string|max:30',
            'qc_notes'           => 'nullable|string',
        ]);

        $user = Auth::user();
        $labCodeClean = strtoupper(trim((string) $validated['qc_lab_code']));
        $allowedLabCodes = $this->getAllowedQcLabs($user)
            ->pluck('qc_lab_code')
            ->map(function ($c) {
                return strtoupper(trim((string) $c));
            })
            ->toArray();

        if (!in_array($labCodeClean, $allowedLabCodes, true)) {
            return response()->json([
                'status'  => false,
                'message' => "Anda tidak memiliki akses kelola Control Sample untuk lab {$labCodeClean}.",
            ], 403);
        }

        $mean = (float) $validated['qc_target_mean'];
        $sd   = isset($validated['qc_sd_value']) && is_numeric($validated['qc_sd_value']) ? (float) $validated['qc_sd_value'] : null;
        $cv   = ($sd !== null && $mean != 0) ? round(($sd / $mean) * 100, 4) : null;

        $computedStatus = $this->resolveSampleStatus(
            $validated['qc_expired_at'],
            $validated['qc_sample_status'] ?? 'active'
        );

        $sampleCode = 'QCS-' . $labCodeClean . '-' . date('ymdHis') . '-' . strtoupper(Str::random(3));
        $uid = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));

        DB::table('qc_control_sample')->insert([
            'qc_sample_code'     => $sampleCode,
            'qc_lab_code'        => $labCodeClean,
            'qc_sample_name'     => trim((string) $validated['qc_sample_name']),
            'qc_parameter_code'  => strtoupper(trim((string) $validated['qc_parameter_code'])),
            'qc_parameter_name'  => trim((string) $validated['qc_parameter_name']),
            'qc_level'           => trim((string) $validated['qc_level']),
            'qc_lot_number'      => strtoupper(trim((string) $validated['qc_lot_number'])),
            'qc_manufacturer'    => isset($validated['qc_manufacturer']) ? trim((string) $validated['qc_manufacturer']) : null,
            'qc_instrument_name' => isset($validated['qc_instrument_name']) ? trim((string) $validated['qc_instrument_name']) : null,
            'qc_unit'            => isset($validated['qc_unit']) ? trim((string) $validated['qc_unit']) : null,
            'qc_target_mean'     => $mean,
            'qc_sd_value'        => $sd,
            'qc_cv_target'       => $cv,
            'qc_min_limit'       => (float) $validated['qc_min_limit'],
            'qc_max_limit'       => (float) $validated['qc_max_limit'],
            'qc_stock_qty'       => (int) $validated['qc_stock_qty'],
            'qc_stock_unit'      => trim((string) $validated['qc_stock_unit']),
            'qc_min_stock_alert' => (int) ($validated['qc_min_stock_alert'] ?? 2),
            'qc_received_at'     => $validated['qc_received_at'] ?? null,
            'qc_expired_at'      => $validated['qc_expired_at'],
            'qc_storage_temp'    => isset($validated['qc_storage_temp']) ? trim((string) $validated['qc_storage_temp']) : null,
            'qc_sample_status'   => $computedStatus,
            'qc_notes'           => isset($validated['qc_notes']) ? trim((string) $validated['qc_notes']) : null,
            'qc_created_by'      => $uid,
            'qc_updated_by'      => $uid,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        return response()->json([
            'status'         => true,
            'message'        => 'Control Sample berhasil ditambahkan.',
            'qc_sample_code' => $sampleCode,
        ]);
    }
    public function update_qc_control_sample(Request $request, $akses, $id, $sampleId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => false,
                'message' => 'Akses ditolak: validasi akses menu tidak sesuai.',
            ], 403);
        }

        $sample = DB::table('qc_control_sample')->where('id_qc_control_sample', (int) $sampleId)->first();
        if (!$sample) {
            return response()->json([
                'status'  => false,
                'message' => 'Data control sample tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'qc_sample_name'     => 'required|string|max:150',
            'qc_lot_number'      => 'required|string|max:60',
            'qc_level'           => 'required|string|max:30',
            'qc_unit'            => 'nullable|string|max:30',
            'qc_target_mean'     => 'required|numeric',
            'qc_sd_value'        => 'nullable|numeric',
            'qc_min_limit'       => 'required|numeric',
            'qc_max_limit'       => 'required|numeric',
            'qc_stock_qty'       => 'required|integer|min:0',
            'qc_stock_unit'      => 'required|string|max:30',
            'qc_expired_at'      => 'required|date',
            'qc_instrument_name' => 'nullable|string|max:120',
            'qc_sample_status'   => 'nullable|string|max:30',
            'qc_notes'           => 'nullable|string',
        ]);

        $user = Auth::user();
        $allowedLabCodes = $this->getAllowedQcLabs($user)
            ->pluck('qc_lab_code')
            ->map(function ($c) {
                return strtoupper(trim((string) $c));
            })
            ->toArray();

        if (!in_array(strtoupper(trim((string) $sample->qc_lab_code)), $allowedLabCodes, true)) {
            return response()->json([
                'status'  => false,
                'message' => 'Anda tidak berhak mengubah control sample milik lab lain.',
            ], 403);
        }

        $mean = (float) $validated['qc_target_mean'];
        $sd   = isset($validated['qc_sd_value']) && is_numeric($validated['qc_sd_value']) ? (float) $validated['qc_sd_value'] : null;
        $cv   = ($sd !== null && $mean != 0) ? round(($sd / $mean) * 100, 4) : null;

        $computedStatus = $this->resolveSampleStatus(
            $validated['qc_expired_at'],
            $validated['qc_sample_status'] ?? $sample->qc_sample_status
        );

        $uid = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));

        DB::table('qc_control_sample')
            ->where('id_qc_control_sample', (int) $sampleId)
            ->update([
                'qc_sample_name'     => trim((string) $validated['qc_sample_name']),
                'qc_lot_number'      => strtoupper(trim((string) $validated['qc_lot_number'])),
                'qc_level'           => trim((string) $validated['qc_level']),
                'qc_unit'            => isset($validated['qc_unit']) ? trim((string) $validated['qc_unit']) : null,
                'qc_target_mean'     => $mean,
                'qc_sd_value'        => $sd,
                'qc_cv_target'       => $cv,
                'qc_min_limit'       => (float) $validated['qc_min_limit'],
                'qc_max_limit'       => (float) $validated['qc_max_limit'],
                'qc_stock_qty'       => (int) $validated['qc_stock_qty'],
                'qc_stock_unit'      => trim((string) $validated['qc_stock_unit']),
                'qc_expired_at'      => $validated['qc_expired_at'],
                'qc_instrument_name' => isset($validated['qc_instrument_name']) ? trim((string) $validated['qc_instrument_name']) : null,
                'qc_sample_status'   => $computedStatus,
                'qc_notes'           => isset($validated['qc_notes']) ? trim((string) $validated['qc_notes']) : null,
                'qc_updated_by'      => $uid,
                'updated_at'         => now(),
            ]);

        return response()->json([
            'status'  => true,
            'message' => 'Data Control Sample berhasil diperbarui.',
        ]);
    }
    public function menu_qc_worklist($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $user = Auth::user();
            $labs = $this->getAllowedQcLabs($user);

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?: ($labs->first()->qc_lab_code ?? ''))));
            $scheduleDate    = request('schedule_date') ?: Carbon::now()->format('Y-m-d');
            $shiftFilter     = trim((string) (request('shift_filter') ?: ''));
            $statusFilter    = trim((string) (request('status_filter') ?: ''));

            $worklists = DB::table('qc_worklist as w')
                ->leftJoin('qc_lab_master as m', 'w.qc_lab_code', '=', 'm.qc_lab_code')
                ->select('w.*', 'm.qc_lab_name')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(w.qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($scheduleDate !== '', function ($q) use ($scheduleDate) {
                    $q->whereDate('w.qc_schedule_date', $scheduleDate);
                })
                ->when($shiftFilter !== '', function ($q) use ($shiftFilter) {
                    $q->where('w.qc_shift', $shiftFilter);
                })
                ->when($statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('w.qc_worklist_status', $statusFilter);
                })
                ->orderByRaw("FIELD(w.qc_worklist_status, 'overdue', 'pending', 'in_progress', 'completed', 'skipped')")
                ->orderBy('w.qc_due_time', 'asc')
                ->orderBy('w.qc_parameter_name', 'asc')
                ->get();

            $activeSamples = DB::table('qc_control_sample')
                ->whereIn('qc_sample_status', ['active', 'expiring_soon'])
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->orderBy('qc_parameter_name')
                ->get();

            $instruments = Schema::hasTable('qc_instrument_master')
                ? DB::table('qc_instrument_master')
                ->where('instrument_status', 1)
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->orderBy('instrument_name')
                ->get()
                : collect();

            return view('app-qc-lab.menu-qc.qc-worklist', [
                'akses'           => $akses,
                'code'            => $id,
                'labs'            => $labs,
                'selectedLabCode' => $selectedLabCode,
                'scheduleDate'    => $scheduleDate,
                'shiftFilter'     => $shiftFilter,
                'statusFilter'    => $statusFilter,
                'worklists'       => $worklists,
                'activeSamples'   => $activeSamples,
                'instruments'     => $instruments,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function store_qc_worklist_hasil(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $inputMode = $request->input('input_mode', 'manual');

        $validated = $request->validate([
            'id_qc_worklist'       => 'required|integer|exists:qc_worklist,id_qc_worklist',
            'qc_lab_code'          => 'required|string|max:30',
            'id_qc_control_sample' => 'nullable|integer',
            'id_qc_instrument'     => 'nullable|integer',
            'qc_instrument_code'   => 'nullable|string|max:50',
            'qc_parameter_code'    => 'required|string|max:40',
            'qc_parameter_name'    => 'required|string|max:150',
            'qc_level'             => 'required|string|max:30',
            'qc_lot_number'        => 'required|string|max:60',
            'qc_unit'              => 'nullable|string|max:30',
            'qc_target_mean'       => 'nullable|numeric',
            'qc_sd_value'          => 'nullable|numeric',
            'qc_min_limit'         => 'nullable|numeric',
            'qc_max_limit'         => 'nullable|numeric',
            'qc_result_value'      => ($inputMode === 'auto_alat' ? 'nullable' : 'required') . '|numeric',
            'qc_tested_at'         => ($inputMode === 'auto_alat' ? 'nullable' : 'required') . '|date',
            'qc_instrument_name'   => 'nullable|string|max:120',
            'qc_corrective_action' => 'nullable|string',
            'qc_notes'             => 'nullable|string',
            'id_alat_hasil'        => 'nullable|integer',
        ]);

        $worklist = DB::table('qc_worklist')->where('id_qc_worklist', (int) $validated['id_qc_worklist'])->first();
        if (!$worklist) {
            return response()->json(['status' => false, 'message' => 'Worklist tidak ditemukan.'], 404);
        }

        $user   = Auth::user();
        $uid    = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));
        $uname  = trim((string) ($user->name ?? ($user->nama ?? $uid)));
        $labKey = strtoupper(trim((string) $validated['qc_lab_code']));

        $resultVal = isset($validated['qc_result_value']) && $validated['qc_result_value'] !== '' ? (float) $validated['qc_result_value'] : null;
        $testedAt  = !empty($validated['qc_tested_at']) ? Carbon::parse($validated['qc_tested_at']) : Carbon::now();
        $instName  = trim((string) ($validated['qc_instrument_name'] ?? ($worklist->qc_instrument_name ?? '')));
        $alatRow   = null;

        if ($inputMode === 'auto_alat' && !empty($validated['id_alat_hasil'])) {
            $alatRow = DB::table('qc_alat_hasil_raw')
                ->where('id_alat_hasil', (int) $validated['id_alat_hasil'])
                ->where('sync_status', 'pending')
                ->first();

            if (!$alatRow) {
                return response()->json(['status' => false, 'message' => 'Data hasil alat tidak ditemukan atau sudah diimpor.'], 422);
            }

            $resultVal = (float) $alatRow->result_value;
            $testedAt  = Carbon::parse($alatRow->measured_at);
            $instName  = trim((string) ($alatRow->instrument_name ?: $instName));
        }

        if ($resultVal === null) {
            return response()->json(['status' => false, 'message' => 'Nilai hasil QC wajib diisi atau dipilih dari alat.'], 422);
        }

        $targetMean = isset($validated['qc_target_mean']) && $validated['qc_target_mean'] !== '' ? (float) $validated['qc_target_mean'] : null;
        $sdValue    = isset($validated['qc_sd_value']) && $validated['qc_sd_value'] !== '' ? (float) $validated['qc_sd_value'] : null;
        $minLimit   = isset($validated['qc_min_limit']) && $validated['qc_min_limit'] !== '' ? (float) $validated['qc_min_limit'] : null;
        $maxLimit   = isset($validated['qc_max_limit']) && $validated['qc_max_limit'] !== '' ? (float) $validated['qc_max_limit'] : null;

        $deviation = $targetMean !== null ? round($resultVal - $targetMean, 4) : null;
        $zScore    = ($deviation !== null && $sdValue !== null && $sdValue != 0) ? round($deviation / $sdValue, 4) : null;

        $qcStatus = 'pass';
        if ($minLimit !== null && $maxLimit !== null && ($resultVal < $minLimit || $resultVal > $maxLimit)) {
            $qcStatus = 'out_of_range';
        } elseif ($zScore !== null && abs($zScore) >= 2.0) {
            $qcStatus = 'warning';
        }

        if ($qcStatus === 'out_of_range' && trim((string) ($validated['qc_corrective_action'] ?? '')) === '') {
            return response()->json(['status' => false, 'message' => 'Tindakan korektif wajib diisi untuk hasil Out of Range.'], 422);
        }

        $hasilCode = 'QCH-' . $labKey . '-' . $testedAt->format('YmdHis') . '-' . rand(100, 999);

        DB::beginTransaction();
        try {
            DB::table('qc_hasil_lab')->insert([
                'qc_hasil_code'        => $hasilCode,
                'qc_lab_code'          => $labKey,
                'qc_run_code'          => null,
                'id_qc_standar'        => null,
                'qc_parameter_code'    => strtoupper(trim((string) $validated['qc_parameter_code'])),
                'qc_parameter_name'    => trim((string) $validated['qc_parameter_name']),
                'qc_level'             => trim((string) $validated['qc_level']),
                'qc_lot_number'        => trim((string) $validated['qc_lot_number']),
                'qc_unit'              => !empty($validated['qc_unit']) ? trim((string) $validated['qc_unit']) : null,
                'qc_target_mean'       => $targetMean,
                'qc_min_limit'         => $minLimit,
                'qc_max_limit'         => $maxLimit,
                'qc_result_value'      => $resultVal,
                'qc_deviation'         => $deviation,
                'qc_z_score'           => $zScore,
                'qc_status'            => $qcStatus,
                'qc_instrument_name'   => $instName ?: null,
                'qc_corrective_action' => !empty($validated['qc_corrective_action']) ? trim((string) $validated['qc_corrective_action']) : null,
                'qc_notes'             => !empty($validated['qc_notes']) ? trim((string) $validated['qc_notes']) : 'Input dari Worklist ' . $worklist->qc_worklist_code,
                'qc_test_date'         => $testedAt->format('Y-m-d'),
                'qc_tested_at'         => $testedAt->format('Y-m-d H:i:s'),
                'qc_input_by_userid'   => $uid,
                'qc_input_by_name'     => $uname,
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);

            if ($alatRow) {
                DB::table('qc_alat_hasil_raw')
                    ->where('id_alat_hasil', (int) $alatRow->id_alat_hasil)
                    ->update([
                        'sync_status'  => 'imported',
                        'qc_hasil_code' => $hasilCode,
                        'imported_at'  => now(),
                        'imported_by'  => $uid,
                        'updated_at'   => now(),
                    ]);
            }

            DB::table('qc_worklist')
                ->where('id_qc_worklist', (int) $worklist->id_qc_worklist)
                ->update([
                    'qc_worklist_status' => 'completed',
                    'qc_hasil_code'      => $hasilCode,
                    'qc_result_value'    => $resultVal,
                    'qc_result_status'   => $qcStatus,
                    'qc_completed_at'    => Carbon::now()->format('Y-m-d H:i:s'),
                    'qc_completed_by'    => $uid,
                    'qc_notes'           => !empty($validated['qc_notes']) ? trim((string) $validated['qc_notes']) : $worklist->qc_notes,
                    'updated_at'         => now(),
                ]);

            DB::commit();

            return response()->json([
                'status'         => true,
                'message'        => 'Hasil QC worklist berhasil disimpan.',
                'qc_hasil_code'  => $hasilCode,
                'qc_status'      => $qcStatus,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Gagal menyimpan hasil: ' . $e->getMessage()], 500);
        }
    }
    public function generate_qc_worklist(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'qc_lab_code'      => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'qc_schedule_date' => 'required|date',
            'qc_shift'         => 'required|string|max:30',
            'qc_due_time'      => 'nullable|string|max:10',
        ]);

        $user = Auth::user();
        $labCodeClean = strtoupper(trim((string)$validated['qc_lab_code']));
        $allowedLabs = $this->getAllowedQcLabs($user)->pluck('qc_lab_code')->map(function ($c) {
            return strtoupper(trim((string) $c));
        })->toArray();

        if (!in_array($labCodeClean, $allowedLabs, true)) {
            return response()->json(['status' => false, 'message' => 'Tidak memiliki akses ke laboratorium ini.'], 403);
        }

        $samples = DB::table('qc_control_sample')
            ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$labCodeClean])
            ->whereIn('qc_sample_status', ['active', 'expiring_soon'])
            ->whereDate('qc_expired_at', '>=', $validated['qc_schedule_date'])
            ->get();

        if ($samples->isEmpty()) {
            return response()->json([
                'status'  => false,
                'message' => 'Tidak ditemukan Control Sample aktif untuk digenerate pada lab ini.',
            ], 422);
        }

        $uid = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));
        $createdCount = 0;

        foreach ($samples as $smp) {
            $exists = DB::table('qc_worklist')
                ->where('id_qc_control_sample', $smp->id_qc_control_sample)
                ->whereDate('qc_schedule_date', $validated['qc_schedule_date'])
                ->where('qc_shift', $validated['qc_shift'])
                ->exists();

            if ($exists) {
                continue;
            }

            $wlCode = 'QCW-' . $labCodeClean . '-' . Carbon::parse($validated['qc_schedule_date'])->format('ymd') . '-' . strtoupper(Str::random(4));

            DB::table('qc_worklist')->insert([
                'qc_worklist_code'     => $wlCode,
                'qc_lab_code'          => $labCodeClean,
                'id_qc_control_sample' => $smp->id_qc_control_sample,
                'qc_parameter_code'    => $smp->qc_parameter_code,
                'qc_parameter_name'    => $smp->qc_parameter_name,
                'qc_level'             => $smp->qc_level,
                'qc_lot_number'        => $smp->qc_lot_number,
                'qc_instrument_name'   => $smp->qc_instrument_name,
                'qc_unit'              => $smp->qc_unit,
                'qc_target_mean'       => $smp->qc_target_mean,
                'qc_sd_value'          => $smp->qc_sd_value,
                'qc_min_limit'         => $smp->qc_min_limit,
                'qc_max_limit'         => $smp->qc_max_limit,
                'qc_schedule_date'     => $validated['qc_schedule_date'],
                'qc_shift'             => $validated['qc_shift'],
                'qc_due_time'          => $validated['qc_due_time'] ?: '08:30:00',
                'qc_priority'          => $smp->qc_sample_status === 'expiring_soon' ? 'high' : 'normal',
                'qc_worklist_status'   => 'pending',
                'qc_assigned_userid'   => $uid,
                'qc_assigned_name'     => $user->fullname ?? ($user->name ?? $uid),
                'qc_created_by'        => $uid,
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);
            $createdCount++;
        }

        return response()->json([
            'status'  => true,
            'message' => $createdCount > 0
                ? "Berhasil membuat {$createdCount} item QC Worklist baru."
                : 'Semua item Control Sample aktif sudah terdaftar pada worklist tanggal & shift ini.',
        ]);
    }
    public function store_qc_worklist(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'qc_lab_code'          => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'id_qc_control_sample' => 'nullable|integer',
            'qc_parameter_code'    => 'required|string|max:40',
            'qc_parameter_name'    => 'required|string|max:150',
            'qc_level'             => 'required|string|max:30',
            'qc_lot_number'        => 'required|string|max:60',
            'qc_instrument_name'   => 'nullable|string|max:120',
            'qc_unit'              => 'nullable|string|max:30',
            'qc_target_mean'       => 'nullable|numeric',
            'qc_sd_value'          => 'nullable|numeric',
            'qc_min_limit'         => 'nullable|numeric',
            'qc_max_limit'         => 'nullable|numeric',
            'qc_schedule_date'     => 'required|date',
            'qc_shift'             => 'required|string|max:30',
            'qc_due_time'          => 'nullable|string|max:10',
            'qc_priority'          => 'required|string|max:20',
            'qc_notes'             => 'nullable|string',
        ]);

        $user = Auth::user();
        $labCodeClean = strtoupper(trim((string) $validated['qc_lab_code']));
        $uid = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));

        $wlCode = 'QCW-' . $labCodeClean . '-' . Carbon::parse($validated['qc_schedule_date'])->format('ymd') . '-' . strtoupper(Str::random(4));

        DB::table('qc_worklist')->insert([
            'qc_worklist_code'     => $wlCode,
            'qc_lab_code'          => $labCodeClean,
            'id_qc_control_sample' => $validated['id_qc_control_sample'] ?? null,
            'qc_parameter_code'    => strtoupper(trim((string) $validated['qc_parameter_code'])),
            'qc_parameter_name'    => trim((string) $validated['qc_parameter_name']),
            'qc_level'             => trim((string) $validated['qc_level']),
            'qc_lot_number'        => strtoupper(trim((string) $validated['qc_lot_number'])),
            'qc_instrument_name'   => $validated['qc_instrument_name'] ?? null,
            'qc_unit'              => $validated['qc_unit'] ?? null,
            'qc_target_mean'       => $validated['qc_target_mean'] ?? null,
            'qc_sd_value'          => $validated['qc_sd_value'] ?? null,
            'qc_min_limit'         => $validated['qc_min_limit'] ?? null,
            'qc_max_limit'         => $validated['qc_max_limit'] ?? null,
            'qc_schedule_date'     => $validated['qc_schedule_date'],
            'qc_shift'             => $validated['qc_shift'],
            'qc_due_time'          => $validated['qc_due_time'] ?? null,
            'qc_priority'          => $validated['qc_priority'],
            'qc_worklist_status'   => 'pending',
            'qc_assigned_userid'   => $uid,
            'qc_assigned_name'     => $user->fullname ?? ($user->name ?? $uid),
            'qc_notes'             => $validated['qc_notes'] ?? null,
            'qc_created_by'        => $uid,
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Jadwal QC Worklist berhasil ditambahkan.',
        ]);
    }
    public function complete_qc_worklist(Request $request, $akses, $id, $worklistId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $wl = DB::table('qc_worklist')->where('id_qc_worklist', (int)$worklistId)->first();
        if (!$wl) {
            return response()->json(['status' => false, 'message' => 'Item worklist tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'qc_result_value'      => 'required|numeric',
            'qc_tested_at'         => 'required|date',
            'qc_corrective_action' => 'nullable|string',
            'qc_notes'             => 'nullable|string',
        ]);

        $resultVal = (float) $validated['qc_result_value'];
        $mean      = is_numeric($wl->qc_target_mean) ? (float)$wl->qc_target_mean : null;
        $sd        = (is_numeric($wl->qc_sd_value) && (float) $wl->qc_sd_value != 0) ? (float)$wl->qc_sd_value : null;
        $min       = is_numeric($wl->qc_min_limit) ? (float)$wl->qc_min_limit : null;
        $max       = is_numeric($wl->qc_max_limit) ? (float)$wl->qc_max_limit : null;

        $deviation = !is_null($mean) ? round($resultVal - $mean, 4) : null;
        $zScore    = (!is_null($mean) && !is_null($sd)) ? round(($resultVal - $mean) / $sd, 4) : null;

        $status = 'pass';
        if (!is_null($min) && !is_null($max)) {
            if ($resultVal < $min || $resultVal > $max) {
                $status = 'out_of_range';
            } elseif (!is_null($zScore) && abs($zScore) >= 2) {
                $status = 'warning';
            }
        }

        if ($status === 'out_of_range' && empty(trim((string) ($validated['qc_corrective_action'] ?? '')))) {
            return response()->json([
                'status'  => false,
                'message' => 'Hasil Out of Range. Wajib mengisi Tindakan Korektif.',
            ], 422);
        }

        $user     = Auth::user();
        $uid      = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));
        $testedAt = Carbon::parse($validated['qc_tested_at']);
        $codeHasil = 'QCH-' . $wl->qc_lab_code . '-' . $testedAt->format('ymdHis') . '-' . strtoupper(Str::random(3));

        DB::transaction(function () use ($wl, $validated, $resultVal, $deviation, $zScore, $status, $user, $uid, $testedAt, $codeHasil, $worklistId) {
            DB::table('qc_hasil_lab')->insert([
                'qc_hasil_code'        => $codeHasil,
                'qc_lab_code'          => $wl->qc_lab_code,
                'id_qc_standar'        => null,
                'qc_parameter_code'    => $wl->qc_parameter_code,
                'qc_parameter_name'    => $wl->qc_parameter_name,
                'qc_level'             => $wl->qc_level,
                'qc_lot_number'        => $wl->qc_lot_number,
                'qc_unit'              => $wl->qc_unit,
                'qc_target_mean'       => $wl->qc_target_mean,
                'qc_min_limit'         => $wl->qc_min_limit,
                'qc_max_limit'         => $wl->qc_max_limit,
                'qc_result_value'      => $resultVal,
                'qc_deviation'         => $deviation,
                'qc_z_score'           => $zScore,
                'qc_status'            => $status,
                'qc_instrument_name'   => $wl->qc_instrument_name,
                'qc_corrective_action' => $validated['qc_corrective_action'] ?? null,
                'qc_notes'             => $validated['qc_notes'] ?? null,
                'qc_test_date'         => $testedAt->format('Y-m-d'),
                'qc_tested_at'         => $testedAt->format('Y-m-d H:i:s'),
                'qc_input_by_userid'   => $uid,
                'qc_input_by_name'     => $user->fullname ?? ($user->name ?? 'Petugas Lab'),
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);

            DB::table('qc_worklist')
                ->where('id_qc_worklist', (int) $worklistId)
                ->update([
                    'qc_worklist_status' => 'completed',
                    'qc_hasil_code'      => $codeHasil,
                    'qc_result_value'    => $resultVal,
                    'qc_result_status'   => $status,
                    'qc_completed_at'    => now(),
                    'qc_completed_by'    => $uid,
                    'qc_notes'           => $validated['qc_notes'] ?? $wl->qc_notes,
                    'updated_at'         => now(),
                ]);

            if (!empty($wl->id_qc_control_sample)) {
                DB::table('qc_control_sample')
                    ->where('id_qc_control_sample', (int) $wl->id_qc_control_sample)
                    ->where('qc_stock_qty', '>', 0)
                    ->decrement('qc_stock_qty', 1);
            }
        });

        return response()->json([
            'status'        => true,
            'message'       => "Worklist selesai & hasil QC tersimpan ({$codeHasil}).",
            'qc_hasil_code' => $codeHasil,
            'qc_status'     => $status,
        ]);
    }
    public function fetch_qc_alat_hasil(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => false,
                'message' => 'Akses ditolak: validasi akses menu tidak sesuai.',
                'data'    => [],
            ], 403);
        }

        $labCode   = strtoupper(trim((string) $request->query('lab_code')));
        $paramCode = strtoupper(trim((string) $request->query('parameter_code')));
        $lotNumber = strtoupper(trim((string) $request->query('lot_number')));
        $testDate  = trim((string) ($request->query('test_date') ?: Carbon::now()->format('Y-m-d')));

        $user = Auth::user();
        $allowedLabCodes = $this->getAllowedLabs($user)
            ->pluck('qc_lab_code')
            ->map(function ($c) {
                return strtoupper(trim((string) $c));
            })
            ->toArray();

        if ($labCode !== '' && !in_array($labCode, $allowedLabCodes, true)) {
            return response()->json([
                'status'  => false,
                'message' => "Tidak memiliki akses ke laboratorium {$labCode}.",
                'data'    => [],
            ], 403);
        }

        $rows = DB::table('qc_alat_hasil_raw')
            ->where('sync_status', 'pending')
            ->when($labCode !== '', function ($q) use ($labCode) {
                $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$labCode]);
            })
            ->when($paramCode !== '', function ($q) use ($paramCode) {
                $q->whereRaw('UPPER(TRIM(parameter_code)) = ?', [$paramCode]);
            })
            ->when($lotNumber !== '', function ($q) use ($lotNumber) {
                $q->whereRaw('UPPER(TRIM(lot_number)) = ?', [$lotNumber]);
            })
            ->when($testDate !== '', function ($q) use ($testDate) {
                $q->whereDate('measured_at', $testDate);
            })
            ->orderByDesc('measured_at')
            ->limit(50)
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $rows,
        ]);
    }
    public function store_qc_lab_hasil(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json([
                'status'  => false,
                'message' => 'Akses ditolak: validasi akses menu tidak sesuai.',
            ], 403);
        }

        $inputMode = strtolower(trim((string) ($request->input('input_mode') ?: 'manual')));
        if (!in_array($inputMode, ['manual', 'auto_alat'], true)) {
            $inputMode = 'manual';
        }

        $rules = [
            'input_mode'           => 'nullable|string|in:manual,auto_alat',
            'qc_lab_code'          => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'id_qc_standar'        => 'nullable|integer',
            'qc_parameter_code'    => 'required|string|max:40',
            'qc_parameter_name'    => 'required|string|max:150',
            'qc_level'             => 'required|string|max:30',
            'qc_lot_number'        => 'required|string|max:60',
            'qc_unit'              => 'nullable|string|max:30',
            'qc_target_mean'       => 'nullable|numeric',
            'qc_min_limit'         => 'nullable|numeric',
            'qc_max_limit'         => 'nullable|numeric',
            'qc_instrument_name'   => 'nullable|string|max:120',
            'qc_corrective_action' => 'nullable|string',
            'qc_notes'             => 'nullable|string',
        ];

        if ($inputMode === 'auto_alat') {
            $rules['id_alat_hasil'] = 'nullable|integer';
            $rules['qc_result_value'] = 'nullable|numeric';
            $rules['qc_tested_at']    = 'nullable|date';
        } else {
            $rules['qc_result_value'] = 'required|numeric';
            $rules['qc_tested_at']    = 'required|date';
        }

        $validated = $request->validate($rules);

        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'Sesi login tidak ditemukan.',
            ], 401);
        }

        $userIdClean  = strtoupper(trim((string) ($user->userid ?? '')));
        $labCodeClean = strtoupper(trim((string) $validated['qc_lab_code']));
        $paramClean   = strtoupper(trim((string) $validated['qc_parameter_code']));
        $lotClean     = strtoupper(trim((string) $validated['qc_lot_number']));

        $allowedLabCodes = $this->getAllowedLabs($user)
            ->pluck('qc_lab_code')
            ->map(function ($code) {
                return strtoupper(trim((string) $code));
            })
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        if (!in_array($labCodeClean, $allowedLabCodes, true)) {
            return response()->json([
                'status'  => false,
                'message' => "Akses ditolak: userid ({$userIdClean}) tidak memiliki hak input aktif untuk lab {$labCodeClean}.",
            ], 403);
        }

        $alatRow = null;
        $resultVal = null;
        $testedAtRaw = $validated['qc_tested_at'] ?? now()->format('Y-m-d H:i:s');
        $instrumentName = $validated['qc_instrument_name'] ?? null;
        $unitVal = $validated['qc_unit'] ?? null;

        if ($inputMode === 'auto_alat') {
            if (!empty($validated['id_alat_hasil'])) {
                $alatRow = DB::table('qc_alat_hasil_raw')
                    ->where('id_alat_hasil', (int) $validated['id_alat_hasil'])
                    ->where('sync_status', 'pending')
                    ->first();
            } else {
                $alatRow = DB::table('qc_alat_hasil_raw')
                    ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$labCodeClean])
                    ->whereRaw('UPPER(TRIM(parameter_code)) = ?', [$paramClean])
                    ->when($lotClean !== '', function ($q) use ($lotClean) {
                        $q->whereRaw('UPPER(TRIM(lot_number)) = ?', [$lotClean]);
                    })
                    ->where('sync_status', 'pending')
                    ->orderByDesc('measured_at')
                    ->first();
            }

            if (!$alatRow) {
                return response()->json([
                    'status'  => false,
                    'message' => "Tidak ditemukan data hasil alat berstatus pending untuk lab {$labCodeClean} / parameter {$paramClean} / lot {$lotClean}.",
                ], 404);
            }

            $resultVal      = (float) $alatRow->result_value;
            $testedAtRaw    = $alatRow->measured_at;
            $instrumentName = $instrumentName ?: ($alatRow->instrument_name ?? null);
            $unitVal        = $unitVal ?: ($alatRow->unit ?? null);
        } else {
            $resultVal = (float) $validated['qc_result_value'];
        }

        $standar = null;
        if (!empty($validated['id_qc_standar'])) {
            $standar = DB::table('qc_standar_kontrol')
                ->where('id_qc_standar', (int) $validated['id_qc_standar'])
                ->first();
        }

        $targetMean = is_numeric($validated['qc_target_mean'] ?? null)
            ? (float) $validated['qc_target_mean']
            : (isset($standar->qc_target_mean) && is_numeric($standar->qc_target_mean) ? (float) $standar->qc_target_mean : null);

        $minLimit = is_numeric($validated['qc_min_limit'] ?? null)
            ? (float) $validated['qc_min_limit']
            : (isset($standar->qc_min_limit) && is_numeric($standar->qc_min_limit) ? (float) $standar->qc_min_limit : null);

        $maxLimit = is_numeric($validated['qc_max_limit'] ?? null)
            ? (float) $validated['qc_max_limit']
            : (isset($standar->qc_max_limit) && is_numeric($standar->qc_max_limit) ? (float) $standar->qc_max_limit : null);

        $sdValue = (isset($standar->qc_sd_value) && is_numeric($standar->qc_sd_value) && (float) $standar->qc_sd_value != 0)
            ? (float) $standar->qc_sd_value
            : null;

        $deviation = !is_null($targetMean) ? round($resultVal - $targetMean, 4) : null;
        $zScore    = (!is_null($targetMean) && !is_null($sdValue))
            ? round(($resultVal - $targetMean) / $sdValue, 4)
            : null;

        $status = 'pass';
        if (!is_null($minLimit) && !is_null($maxLimit)) {
            if ($resultVal < $minLimit || $resultVal > $maxLimit) {
                $status = 'out_of_range';
            } elseif (!is_null($zScore) && abs($zScore) >= 2) {
                $status = 'warning';
            }
        } elseif (!is_null($zScore)) {
            if (abs($zScore) > 3) {
                $status = 'out_of_range';
            } elseif (abs($zScore) >= 2) {
                $status = 'warning';
            }
        }

        if ($status === 'out_of_range' && empty(trim((string) ($validated['qc_corrective_action'] ?? '')))) {
            return response()->json([
                'status'  => false,
                'message' => 'Nilai berada di luar rentang (Out of Range). Wajib mengisi Tindakan Korektif.',
            ], 422);
        }

        $testedAt   = Carbon::parse($testedAtRaw);
        $codeHasil  = 'QCH-' . $labCodeClean . '-' . $testedAt->format('ymdHis') . '-' . strtoupper(Str::random(3));
        $inputByUid = $userIdClean !== '' ? $userIdClean : (string) ($user->id ?? 'SYSTEM');
        $noteFinal  = isset($validated['qc_notes']) && trim((string) $validated['qc_notes']) !== ''
            ? trim((string) $validated['qc_notes'])
            : ($alatRow ? "Otomatis dari alat: {$alatRow->instrument_name} (#{$alatRow->id_alat_hasil})" : null);

        DB::transaction(function () use (
            $codeHasil,
            $labCodeClean,
            $standar,
            $paramClean,
            $validated,
            $lotClean,
            $unitVal,
            $targetMean,
            $minLimit,
            $maxLimit,
            $resultVal,
            $deviation,
            $zScore,
            $status,
            $instrumentName,
            $noteFinal,
            $testedAt,
            $inputByUid,
            $user,
            $alatRow
        ) {
            DB::table('qc_hasil_lab')->insert([
                'qc_hasil_code'        => $codeHasil,
                'qc_lab_code'          => $labCodeClean,
                'id_qc_standar'        => $standar->id_qc_standar ?? null,
                'qc_parameter_code'    => $paramClean,
                'qc_parameter_name'    => trim((string) $validated['qc_parameter_name']),
                'qc_level'             => trim((string) $validated['qc_level']),
                'qc_lot_number'        => $lotClean,
                'qc_unit'              => $unitVal ?? ($standar->qc_unit ?? null),
                'qc_target_mean'       => $targetMean,
                'qc_min_limit'         => $minLimit,
                'qc_max_limit'         => $maxLimit,
                'qc_result_value'      => $resultVal,
                'qc_deviation'         => $deviation,
                'qc_z_score'           => $zScore,
                'qc_status'            => $status,
                'qc_instrument_name'   => $instrumentName ?? ($standar->qc_instrument_name ?? null),
                'qc_corrective_action' => isset($validated['qc_corrective_action']) ? trim((string) $validated['qc_corrective_action']) : null,
                'qc_notes'             => $noteFinal,
                'qc_test_date'         => $testedAt->format('Y-m-d'),
                'qc_tested_at'         => $testedAt->format('Y-m-d H:i:s'),
                'qc_input_by_userid'   => $inputByUid,
                'qc_input_by_name'     => $user->fullname ?? ($user->name ?? 'Petugas Lab'),
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);

            if ($alatRow) {
                DB::table('qc_alat_hasil_raw')
                    ->where('id_alat_hasil', $alatRow->id_alat_hasil)
                    ->update([
                        'sync_status'   => 'imported',
                        'qc_hasil_code' => $codeHasil,
                        'imported_at'   => now(),
                        'imported_by'   => $inputByUid,
                        'updated_at'    => now(),
                    ]);
            }
        });

        return response()->json([
            'status'        => true,
            'message'       => $inputMode === 'auto_alat'
                ? 'Hasil QC otomatis dari alat berhasil ditarik & disimpan.'
                : 'Hasil Quality Control manual berhasil disimpan.',
            'qc_hasil_code' => $codeHasil,
            'qc_status'     => $status,
            'result_value'  => $resultVal,
        ]);
    }
    private function defaultWestgardDefinitions()
    {
        return [
            [
                'qc_rule_code'        => '1_2s',
                'qc_rule_label'       => '1-2s',
                'qc_rule_name'        => 'Warning Rule (±2 SD)',
                'qc_error_type'       => 'random',
                'qc_action_type'      => 'warning',
                'qc_sd_threshold'     => 2.00,
                'qc_consecutive_runs' => 1,
                'qc_description'      => '1 titik kontrol melewati batas ±2 SD (masih di dalam ±3 SD). Berfungsi sebagai peringatan awal untuk mengecek aturan penolakan lain.',
                'qc_sop_instruction'  => 'Periksa aturan 1-3s, 2-2s, R-4s, 4-1s, dan 10-x. Jika tidak ada pelanggaran lain, hasil pasien masih dapat diterima dengan pemantauan.',
            ],
            [
                'qc_rule_code'        => '1_3s',
                'qc_rule_label'       => '1-3s',
                'qc_rule_name'        => 'Random Error Rejection (±3 SD)',
                'qc_error_type'       => 'random',
                'qc_action_type'      => 'reject',
                'qc_sd_threshold'     => 3.00,
                'qc_consecutive_runs' => 1,
                'qc_description'      => '1 titik kontrol melewati batas ±3 SD. Menandakan kesalahan acak besar atau gangguan analitik serius.',
                'qc_sop_instruction'  => 'Hentikan validasi/pelaporan hasil pasien. Periksa reagen, gelembung udara, sampel kontrol baru, kalibrasi, dan ulangi running QC.',
            ],
            [
                'qc_rule_code'        => '2_2s',
                'qc_rule_label'       => '2-2s',
                'qc_rule_name'        => 'Systematic Error (2 Consecutive > ±2 SD)',
                'qc_error_type'       => 'systematic',
                'qc_action_type'      => 'reject',
                'qc_sd_threshold'     => 2.00,
                'qc_consecutive_runs' => 2,
                'qc_description'      => '2 titik kontrol berturut-turut melewati batas ±2 SD pada sisi Mean yang sama (keduanya > +2 SD atau keduanya < -2 SD).',
                'qc_sop_instruction'  => 'Tolak run QC. Lakukan kalibrasi ulang parameter, cek stabilitas suhu reagen, dan evaluasi lot kontrol.',
            ],
            [
                'qc_rule_code'        => 'R_4s',
                'qc_rule_label'       => 'R-4s',
                'qc_rule_name'        => 'Range Difference (> 4 SD)',
                'qc_error_type'       => 'random',
                'qc_action_type'      => 'reject',
                'qc_sd_threshold'     => 4.00,
                'qc_consecutive_runs' => 2,
                'qc_description'      => 'Selisih z-score antara 2 titik kontrol dalam run atau berturut-turut melebihi 4 SD (misalnya satu titik > +2 SD dan lainnya < -2 SD).',
                'qc_sop_instruction'  => 'Tolak run QC karena presisi alat menurun. Periksa sistem pipetting/aspirasi alat dan ulangi pemeriksaan kontrol.',
            ],
            [
                'qc_rule_code'        => '4_1s',
                'qc_rule_label'       => '4-1s',
                'qc_rule_name'        => 'Systematic Shift (4 Consecutive > ±1 SD)',
                'qc_error_type'       => 'shift',
                'qc_action_type'      => 'reject',
                'qc_sd_threshold'     => 1.00,
                'qc_consecutive_runs' => 4,
                'qc_description'      => '4 titik kontrol berturut-turut melewati batas ±1 SD pada sisi Mean yang sama (semua > +1 SD atau semua < -1 SD).',
                'qc_sop_instruction'  => 'Evaluasi pergeseran kalibrasi atau degradasi reagen. Lakukan maintenance ringan/kalibrasi sebelum run berikutnya.',
            ],
            [
                'qc_rule_code'        => '10_x',
                'qc_rule_label'       => '10-x̄',
                'qc_rule_name'        => 'Mean Bias Trend (10 Consecutive One Side)',
                'qc_error_type'       => 'shift',
                'qc_action_type'      => 'warning',
                'qc_sd_threshold'     => 0.00,
                'qc_consecutive_runs' => 10,
                'qc_description'      => '10 titik kontrol berturut-turut berada pada satu sisi yang sama dari garis Mean (semua di atas Mean atau semua di bawah Mean).',
                'qc_sop_instruction'  => 'Tinjau bias sistematis pada grafik Levey-Jennings, cek faktor kalibrasi, dan lakukan penyesuaian bila diperlukan.',
            ],
        ];
    }
    private function ensureDefaultWestgardRules($labCode, $uid = 'SYSTEM')
    {
        $labCodeClean = strtoupper(trim((string) $labCode));
        if ($labCodeClean === '') {
            return;
        }

        $existingCodes = DB::table('qc_westgard_rule')
            ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$labCodeClean])
            ->pluck('qc_rule_code')
            ->map(function ($c) {
                return strtolower(trim((string) $c));
            })
            ->toArray();

        foreach ($this->defaultWestgardDefinitions() as $def) {
            if (!in_array(strtolower($def['qc_rule_code']), $existingCodes, true)) {
                DB::table('qc_westgard_rule')->insert([
                    'qc_rule_code'        => $def['qc_rule_code'],
                    'qc_rule_label'       => $def['qc_rule_label'],
                    'qc_lab_code'         => $labCodeClean,
                    'qc_rule_name'        => $def['qc_rule_name'],
                    'qc_error_type'       => $def['qc_error_type'],
                    'qc_action_type'      => $def['qc_action_type'],
                    'qc_sd_threshold'     => $def['qc_sd_threshold'],
                    'qc_consecutive_runs' => $def['qc_consecutive_runs'],
                    'qc_description'      => $def['qc_description'],
                    'qc_sop_instruction'  => $def['qc_sop_instruction'],
                    'qc_rule_status'      => 1,
                    'qc_updated_by'       => $uid,
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]);
            }
        }
    }
    private function evaluateWestgardViolations($labCode, $startDate, $endDate, $activeRuleCodes)
    {
        $rows = DB::table('qc_hasil_lab')
            ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [strtoupper(trim((string) $labCode))])
            ->whereDate('qc_test_date', '>=', $startDate)
            ->whereDate('qc_test_date', '<=', $endDate)
            ->whereNotNull('qc_z_score')
            ->orderBy('qc_parameter_code')
            ->orderBy('qc_level')
            ->orderBy('qc_tested_at', 'asc')
            ->get();

        $grouped = $rows->groupBy(function ($item) {
            return strtoupper(trim((string) $item->qc_parameter_code)) . '|' . trim((string) $item->qc_level);
        });

        $violations = [];

        foreach ($grouped as $series) {
            $items = $series->values();
            $count = $items->count();

            for ($i = 0; $i < $count; $i++) {
                $curr = $items[$i];
                $z0   = (float) $curr->qc_z_score;
                $triggered = [];

                // 1-3s: |z| > 3
                if (in_array('1_3s', $activeRuleCodes, true) && abs($z0) > 3.0) {
                    $triggered[] = ['rule' => '1-3s', 'severity' => 'reject', 'detail' => "Z-Score {$z0} melewati ±3 SD"];
                } elseif (in_array('1_2s', $activeRuleCodes, true) && abs($z0) > 2.0) {
                    // 1-2s: |z| > 2 (dan <= 3)
                    $triggered[] = ['rule' => '1-2s', 'severity' => 'warning', 'detail' => "Z-Score {$z0} melewati ±2 SD"];
                }

                // 2-2s & R-4s (butuh minimal 2 titik berurutan)
                if ($i >= 1) {
                    $prev = $items[$i - 1];
                    $z1   = (float) $prev->qc_z_score;

                    if (in_array('2_2s', $activeRuleCodes, true)) {
                        if (($z0 > 2.0 && $z1 > 2.0) || ($z0 < -2.0 && $z1 < -2.0)) {
                            $triggered[] = ['rule' => '2-2s', 'severity' => 'reject', 'detail' => "2 run berturut-turut ({$z1}, {$z0}) melewati ±2 SD pada sisi sama"];
                        }
                    }

                    if (in_array('R_4s', $activeRuleCodes, true)) {
                        if (abs($z0 - $z1) > 4.0) {
                            $diff = round(abs($z0 - $z1), 2);
                            $triggered[] = ['rule' => 'R-4s', 'severity' => 'reject', 'detail' => "Selisih range antar run ({$z1} vs {$z0}) = {$diff} SD (> 4 SD)"];
                        }
                    }
                }

                // 4-1s (4 titik berturut-turut > +1 SD atau < -1 SD)
                if ($i >= 3 && in_array('4_1s', $activeRuleCodes, true)) {
                    $slice4 = [
                        (float) $items[$i - 3]->qc_z_score,
                        (float) $items[$i - 2]->qc_z_score,
                        (float) $items[$i - 1]->qc_z_score,
                        $z0,
                    ];
                    $allAbove1 = collect($slice4)->every(fn($v) => $v > 1.0);
                    $allBelow1 = collect($slice4)->every(fn($v) => $v < -1.0);
                    if ($allAbove1 || $allBelow1) {
                        $triggered[] = ['rule' => '4-1s', 'severity' => 'reject', 'detail' => '4 run berturut-turut melewati ±1 SD pada sisi Mean yang sama'];
                    }
                }

                // 10-x (10 titik berturut-turut di satu sisi Mean)
                if ($i >= 9 && in_array('10_x', $activeRuleCodes, true)) {
                    $slice10 = [];
                    for ($k = $i - 9; $k <= $i; $k++) {
                        $slice10[] = (float) $items[$k]->qc_z_score;
                    }
                    $allPos = collect($slice10)->every(fn($v) => $v > 0);
                    $allNeg = collect($slice10)->every(fn($v) => $v < 0);
                    if ($allPos || $allNeg) {
                        $triggered[] = ['rule' => '10-x̄', 'severity' => 'warning', 'detail' => '10 run berturut-turut berada pada satu sisi garis Mean'];
                    }
                }

                foreach ($triggered as $t) {
                    $violations[] = (object) [
                        'qc_hasil_code'        => $curr->qc_hasil_code,
                        'qc_tested_at'         => $curr->qc_tested_at,
                        'qc_parameter_code'    => $curr->qc_parameter_code,
                        'qc_parameter_name'    => $curr->qc_parameter_name,
                        'qc_level'             => $curr->qc_level,
                        'qc_lot_number'        => $curr->qc_lot_number,
                        'qc_result_value'      => $curr->qc_result_value,
                        'qc_unit'              => $curr->qc_unit,
                        'qc_z_score'           => $curr->qc_z_score,
                        'rule_label'           => $t['rule'],
                        'severity'             => $t['severity'],
                        'detail'               => $t['detail'],
                        'qc_corrective_action' => $curr->qc_corrective_action,
                    ];
                }
            }
        }

        return collect($violations)->sortByDesc('qc_tested_at')->values();
    }
    public function menu_qc_westgard_rules($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $user = Auth::user();
            $labs = $this->getAllowedLabs($user);

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?: ($labs->first()->qc_lab_code ?? ''))));
            $startDate       = request('start_date') ?: Carbon::now()->subDays(14)->format('Y-m-d');
            $endDate         = request('end_date') ?: Carbon::now()->format('Y-m-d');

            $uid = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));
            if ($selectedLabCode !== '') {
                $this->ensureDefaultWestgardRules($selectedLabCode, $uid);
            }

            $rules = DB::table('qc_westgard_rule')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->orderBy('id_westgard_rule', 'asc')
                ->get();

            $activeRuleCodes = $rules->where('qc_rule_status', 1)
                ->pluck('qc_rule_code')
                ->map(fn($c) => trim((string)$c))
                ->toArray();

            $violations = $selectedLabCode !== ''
                ? $this->evaluateWestgardViolations($selectedLabCode, $startDate, $endDate, $activeRuleCodes)
                : collect();

            $violationByQcCode = collect($violations)->keyBy('qc_hasil_code');

            $rawSeries = $selectedLabCode !== ''
                ? DB::table('qc_hasil_lab')
                ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode])
                ->whereBetween('qc_test_date', [$startDate, $endDate])
                ->orderBy('qc_tested_at', 'asc')
                ->orderBy('id_qc_hasil', 'asc')
                ->get()
                : collect();

            $qcSeries = $rawSeries->map(function ($row) use ($violationByQcCode) {
                $val  = (float)$row->qc_result_value;
                $mean = $row->qc_target_mean !== null && $row->qc_target_mean !== '' ? (float)$row->qc_target_mean : null;
                $min  = $row->qc_min_limit !== null && $row->qc_min_limit !== '' ? (float)$row->qc_min_limit : null;
                $max  = $row->qc_max_limit !== null && $row->qc_max_limit !== '' ? (float)$row->qc_max_limit : null;

                $zScore = null;
                if ($mean !== null && $max !== null && $max > $mean) {
                    $sd = ($max - $mean) / 2.0;
                    $zScore = $sd > 0 ? round(($val - $mean) / $sd, 2) : 0.0;
                } elseif ($mean !== null && $min !== null && $mean > $min) {
                    $sd = ($mean - $min) / 2.0;
                    $zScore = $sd > 0 ? round(($val - $mean) / $sd, 2) : 0.0;
                }

                $viol = $violationByQcCode->get($row->qc_hasil_code);

                return [
                    'qc_hasil_code'      => $row->qc_hasil_code,
                    'qc_parameter_code'  => $row->qc_parameter_code,
                    'qc_parameter_name'  => $row->qc_parameter_name,
                    'qc_level'           => $row->qc_level ?: 'Level 1',
                    'qc_lot_number'      => $row->qc_lot_number,
                    'qc_result_value'    => $val,
                    'qc_unit'            => $row->qc_unit,
                    'qc_test_date'       => $row->qc_test_date,
                    'qc_tested_at'       => $row->qc_tested_at,
                    'z_score'            => $zScore ?? ($viol->qc_z_score ?? $val),
                    'rule_label'         => $viol->rule_label ?? null,
                    'severity'           => $viol->severity ?? null,
                    'detail'             => $viol->detail ?? null,
                ];
            })->values();

            return view('app-qc-lab.menu-qc.westgard-rules', [
                'akses'           => $akses,
                'code'            => $id,
                'labs'            => $labs,
                'selectedLabCode' => $selectedLabCode,
                'startDate'       => $startDate,
                'endDate'         => $endDate,
                'rules'           => $rules,
                'violations'      => $violations,
                'qcSeries'        => $qcSeries,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function store_qc_westgard_rule(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'qc_lab_code'         => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'qc_rule_code'        => 'required|string|max:30',
            'qc_rule_label'       => 'required|string|max:50',
            'qc_rule_name'        => 'required|string|max:120',
            'qc_error_type'       => 'required|string|in:random,systematic,shift',
            'qc_action_type'      => 'required|string|in:warning,reject',
            'qc_sd_threshold'     => 'required|numeric|min:0',
            'qc_consecutive_runs' => 'required|integer|min:1',
            'qc_description'      => 'required|string',
            'qc_sop_instruction'  => 'nullable|string',
        ]);

        $user = Auth::user();
        $labCodeClean = strtoupper(trim((string) $validated['qc_lab_code']));
        $ruleCodeClean = trim((string) $validated['qc_rule_code']);
        $uid = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));

        $exists = DB::table('qc_westgard_rule')
            ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$labCodeClean])
            ->where('qc_rule_code', $ruleCodeClean)
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => "Kode aturan {$ruleCodeClean} sudah terdaftar pada lab {$labCodeClean}.",
            ], 422);
        }

        DB::table('qc_westgard_rule')->insert([
            'qc_rule_code'        => $ruleCodeClean,
            'qc_rule_label'       => trim((string) $validated['qc_rule_label']),
            'qc_lab_code'         => $labCodeClean,
            'qc_rule_name'        => trim((string) $validated['qc_rule_name']),
            'qc_error_type'       => $validated['qc_error_type'],
            'qc_action_type'      => $validated['qc_action_type'],
            'qc_sd_threshold'     => (float) $validated['qc_sd_threshold'],
            'qc_consecutive_runs' => (int) $validated['qc_consecutive_runs'],
            'qc_description'      => trim((string) $validated['qc_description']),
            'qc_sop_instruction'  => $validated['qc_sop_instruction'] ?? null,
            'qc_rule_status'      => 1,
            'qc_updated_by'       => $uid,
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Aturan Westgard berhasil ditambahkan.',
        ]);
    }
    public function update_qc_westgard_rule(Request $request, $akses, $id, $ruleId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $rule = DB::table('qc_westgard_rule')->where('id_westgard_rule', (int) $ruleId)->first();
        if (!$rule) {
            return response()->json(['status' => false, 'message' => 'Aturan Westgard tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'qc_rule_name'       => 'required|string|max:120',
            'qc_error_type'      => 'required|string|in:random,systematic,shift',
            'qc_action_type'     => 'required|string|in:warning,reject',
            'qc_rule_status'     => 'required|integer|in:0,1',
            'qc_description'     => 'required|string',
            'qc_sop_instruction' => 'nullable|string',
        ]);

        $user = Auth::user();
        $uid  = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));

        DB::table('qc_westgard_rule')
            ->where('id_westgard_rule', (int) $ruleId)
            ->update([
                'qc_rule_name'       => trim((string) $validated['qc_rule_name']),
                'qc_error_type'      => $validated['qc_error_type'],
                'qc_action_type'     => $validated['qc_action_type'],
                'qc_rule_status'     => (int) $validated['qc_rule_status'],
                'qc_description'     => trim((string) $validated['qc_description']),
                'qc_sop_instruction' => $validated['qc_sop_instruction'] ?? null,
                'qc_updated_by'      => $uid,
                'updated_at'         => now(),
            ]);

        return response()->json([
            'status'  => true,
            'message' => 'Konfigurasi aturan Westgard berhasil diperbarui.',
        ]);
    }
    public function investigations_lab($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $user = Auth::user();
            $labs = $this->getAllowedQcLabs($user);

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?: ($labs->first()->qc_lab_code ?? ''))));
            $statusFilter    = trim((string) (request('status_filter') ?: ''));
            $severityFilter  = trim((string) (request('severity_filter') ?: ''));

            $investigations = DB::table('qc_investigation as inv')
                ->leftJoin('qc_lab_master as m', 'inv.qc_lab_code', '=', 'm.qc_lab_code')
                ->select('inv.*', 'm.qc_lab_name')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(inv.qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('inv.qc_inv_status', $statusFilter);
                })
                ->when($severityFilter !== '', function ($q) use ($severityFilter) {
                    $q->where('inv.qc_severity', $severityFilter);
                })
                ->orderByRaw("FIELD(inv.qc_inv_status, 'open', 'in_progress', 'pending_verification', 'closed')")
                ->orderByDesc('inv.created_at')
                ->get();

            // Hasil QC bermasalah (out_of_range / warning) yang belum punya tiket investigasi aktif
            $existingHasilCodes = DB::table('qc_investigation')
                ->whereNotNull('qc_hasil_code')
                ->pluck('qc_hasil_code')
                ->toArray();

            $flaggedResults = DB::table('qc_hasil_lab')
                ->whereIn('qc_status', ['out_of_range', 'warning'])
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when(!empty($existingHasilCodes), function ($q) use ($existingHasilCodes) {
                    $q->whereNotIn('qc_hasil_code', $existingHasilCodes);
                })
                ->orderByDesc('qc_tested_at')
                ->limit(40)
                ->get();

            return view('app-qc-lab.investigation.investigations', [
                'akses'           => $akses,
                'code'            => $id,
                'labs'            => $labs,
                'selectedLabCode' => $selectedLabCode,
                'statusFilter'    => $statusFilter,
                'severityFilter'  => $severityFilter,
                'investigations'  => $investigations,
                'flaggedResults'  => $flaggedResults,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function store_qc_investigation(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'qc_lab_code'            => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'qc_hasil_code'          => 'nullable|string|max:50',
            'qc_parameter_code'      => 'required|string|max:40',
            'qc_parameter_name'      => 'required|string|max:150',
            'qc_level'               => 'required|string|max:30',
            'qc_lot_number'          => 'nullable|string|max:60',
            'qc_instrument_name'     => 'nullable|string|max:120',
            'qc_result_value'        => 'nullable|numeric',
            'qc_unit'                => 'nullable|string|max:30',
            'qc_triggered_rule'      => 'nullable|string|max:50',
            'qc_severity'            => 'required|string|in:medium,high,critical',
            'qc_root_cause_category' => 'nullable|string|max:50',
            'qc_root_cause_detail'   => 'nullable|string',
            'qc_corrective_action'   => 'nullable|string',
        ]);

        $user = Auth::user();
        $labCodeClean = strtoupper(trim((string) $validated['qc_lab_code']));
        $allowedLabs = $this->getAllowedQcLabs($user)->pluck('qc_lab_code')->map(function ($c) {
            return strtoupper(trim((string) $c));
        })->toArray();

        if (!in_array($labCodeClean, $allowedLabs, true)) {
            return response()->json(['status' => false, 'message' => 'Tidak memiliki akses investigasi untuk lab ini.'], 403);
        }

        $uid = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));
        $invCode = 'QCI-' . $labCodeClean . '-' . date('ymdHis') . '-' . strtoupper(Str::random(3));

        $initialStatus = (!empty($validated['qc_corrective_action']) || !empty($validated['qc_root_cause_detail']))
            ? 'in_progress'
            : 'open';

        DB::table('qc_investigation')->insert([
            'qc_inv_code'            => $invCode,
            'qc_lab_code'            => $labCodeClean,
            'qc_hasil_code'          => $validated['qc_hasil_code'] ?? null,
            'qc_parameter_code'      => strtoupper(trim((string) $validated['qc_parameter_code'])),
            'qc_parameter_name'      => trim((string) $validated['qc_parameter_name']),
            'qc_level'               => trim((string) $validated['qc_level']),
            'qc_lot_number'          => isset($validated['qc_lot_number']) ? strtoupper(trim((string) $validated['qc_lot_number'])) : null,
            'qc_instrument_name'     => $validated['qc_instrument_name'] ?? null,
            'qc_result_value'        => $validated['qc_result_value'] ?? null,
            'qc_unit'                => $validated['qc_unit'] ?? null,
            'qc_triggered_rule'      => $validated['qc_triggered_rule'] ?? 'Out of Range',
            'qc_severity'            => $validated['qc_severity'],
            'qc_root_cause_category' => $validated['qc_root_cause_category'] ?? null,
            'qc_root_cause_detail'   => $validated['qc_root_cause_detail'] ?? null,
            'qc_corrective_action'   => $validated['qc_corrective_action'] ?? null,
            'qc_inv_status'          => $initialStatus,
            'qc_reported_by_userid'  => $uid,
            'qc_reported_by_name'    => $user->fullname ?? ($user->name ?? $uid),
            'created_at'             => now(),
            'updated_at'             => now(),
        ]);

        // Sinkronkan tindakan korektif ke qc_hasil_lab jika berasal dari kode hasil QC tertentu
        if (!empty($validated['qc_hasil_code']) && !empty($validated['qc_corrective_action'])) {
            DB::table('qc_hasil_lab')
                ->where('qc_hasil_code', $validated['qc_hasil_code'])
                ->update([
                    'qc_corrective_action' => trim((string) $validated['qc_corrective_action']),
                    'updated_at'           => now(),
                ]);
        }

        return response()->json([
            'status'       => true,
            'message'      => 'Tiket Investigasi QC berhasil dibuka.',
            'qc_inv_code'  => $invCode,
        ]);
    }
    public function update_qc_investigation(Request $request, $akses, $id, $invId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $inv = DB::table('qc_investigation')->where('id_qc_investigation', (int) $invId)->first();
        if (!$inv) {
            return response()->json(['status' => false, 'message' => 'Data investigasi tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'qc_root_cause_category' => 'nullable|string|max:50',
            'qc_root_cause_detail'   => 'nullable|string',
            'qc_corrective_action'   => 'nullable|string',
            'qc_preventive_action'   => 'nullable|string',
            'qc_retest_result'       => 'nullable|numeric',
            'qc_retest_status'       => 'nullable|string|in:pass,warning,out_of_range',
            'qc_inv_status'          => 'required|string|in:open,in_progress,pending_verification,closed',
        ]);

        // Validasi prosedur: sebelum ditutup (closed), wajib ada tindakan korektif & root cause
        if ($validated['qc_inv_status'] === 'closed') {
            $rcDetail = trim((string) ($validated['qc_root_cause_detail'] ?? $inv->qc_root_cause_detail));
            $caDetail = trim((string) ($validated['qc_corrective_action'] ?? $inv->qc_corrective_action));
            if ($rcDetail === '' || $caDetail === '') {
                return response()->json([
                    'status'  => false,
                    'message' => 'Prosedur penutupan mewajibkan pengisian Root Cause Analysis dan Tindakan Korektif.',
                ], 422);
            }
        }

        $user = Auth::user();
        $uid  = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));
        $isClosing = $validated['qc_inv_status'] === 'closed';

        DB::table('qc_investigation')
            ->where('id_qc_investigation', (int) $invId)
            ->update([
                'qc_root_cause_category' => $validated['qc_root_cause_category'] ?? $inv->qc_root_cause_category,
                'qc_root_cause_detail'   => $validated['qc_root_cause_detail'] ?? $inv->qc_root_cause_detail,
                'qc_corrective_action'   => $validated['qc_corrective_action'] ?? $inv->qc_corrective_action,
                'qc_preventive_action'   => $validated['qc_preventive_action'] ?? $inv->qc_preventive_action,
                'qc_retest_result'       => $validated['qc_retest_result'] ?? $inv->qc_retest_result,
                'qc_retest_status'       => $validated['qc_retest_status'] ?? $inv->qc_retest_status,
                'qc_inv_status'          => $validated['qc_inv_status'],
                'qc_verified_by_userid'  => $isClosing ? $uid : $inv->qc_verified_by_userid,
                'qc_verified_by_name'    => $isClosing ? ($user->fullname ?? ($user->name ?? $uid)) : $inv->qc_verified_by_name,
                'qc_closed_at'           => $isClosing ? ($inv->qc_closed_at ?: now()) : null,
                'updated_at'             => now(),
            ]);

        if (!empty($inv->qc_hasil_code) && !empty($validated['qc_corrective_action'])) {
            DB::table('qc_hasil_lab')
                ->where('qc_hasil_code', $inv->qc_hasil_code)
                ->update([
                    'qc_corrective_action' => trim((string) $validated['qc_corrective_action']),
                    'updated_at'           => now(),
                ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Prosedur investigasi QC berhasil diperbarui.',
        ]);
    }
    private function syncRunMetricsFromHasil($runId)
    {
        $run = DB::table('qc_run')->where('id_qc_run', (int) $runId)->first();
        if (!$run) {
            return null;
        }

        $query = DB::table('qc_hasil_lab')
            ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [strtoupper(trim((string) $run->qc_lab_code))])
            ->whereDate('qc_test_date', $run->qc_run_date);

        if (!empty($run->qc_instrument_name)) {
            $instClean = strtolower(trim((string) $run->qc_instrument_name));
            $filtered = (clone $query)
                ->whereRaw('LOWER(TRIM(COALESCE(qc_instrument_name, ""))) = ?', [$instClean])
                ->get();

            // Jika belum ada hasil QC yang mencantumkan nama alat persis sama, fallback ke seluruh hasil lab di tanggal tersebut
            $rows = $filtered->isNotEmpty() ? $filtered : $query->get();
        } else {
            $rows = $query->get();
        }

        $total   = $rows->count();
        $pass    = $rows->where('qc_status', 'pass')->count();
        $warning = $rows->where('qc_status', 'warning')->count();
        $fail    = $rows->where('qc_status', 'out_of_range')->count();

        $computedStatus = $run->qc_run_status;
        if (!in_array(strtolower((string) $run->qc_run_status), ['accepted', 'rejected'], true)) {
            if ($total === 0) {
                $computedStatus = 'open';
            } elseif ($fail > 0) {
                $computedStatus = 'rejected';
            } elseif ($warning > 0) {
                $computedStatus = 'warning';
            } else {
                $computedStatus = 'accepted';
            }
        }

        DB::table('qc_run')
            ->where('id_qc_run', (int) $runId)
            ->update([
                'qc_total_tests'   => $total,
                'qc_pass_count'    => $pass,
                'qc_warning_count' => $warning,
                'qc_fail_count'    => $fail,
                'qc_run_status'    => $computedStatus,
                'updated_at'       => now(),
            ]);

        return DB::table('qc_run')->where('id_qc_run', (int) $runId)->first();
    }
    public function investigations_lab_runs($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $user = Auth::user();
            $labs = $this->getAllowedLabs($user);

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?: ($labs->first()->qc_lab_code ?? ''))));
            $runDate         = request('run_date') ?: Carbon::now()->format('Y-m-d');
            $shiftFilter     = trim((string) (request('shift_filter') ?: ''));
            $statusFilter    = trim((string) (request('status_filter') ?: ''));

            $rawRuns = DB::table('qc_run as r')
                ->leftJoin('qc_lab_master as m', 'r.qc_lab_code', '=', 'm.qc_lab_code')
                ->select('r.*', 'm.qc_lab_name')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(r.qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($runDate !== '', function ($q) use ($runDate) {
                    $q->whereDate('r.qc_run_date', $runDate);
                })
                ->when($shiftFilter !== '', function ($q) use ($shiftFilter) {
                    $q->where('r.qc_run_shift', $shiftFilter);
                })
                ->when($statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('r.qc_run_status', $statusFilter);
                })
                ->orderByDesc('r.qc_run_date')
                ->orderByDesc('r.qc_run_number')
                ->get();

            foreach ($rawRuns as $item) {
                $this->syncRunMetricsFromHasil($item->id_qc_run);
            }

            $runs = DB::table('qc_run as r')
                ->leftJoin('qc_lab_master as m', 'r.qc_lab_code', '=', 'm.qc_lab_code')
                ->select('r.*', 'm.qc_lab_name')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(r.qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($runDate !== '', function ($q) use ($runDate) {
                    $q->whereDate('r.qc_run_date', $runDate);
                })
                ->when($shiftFilter !== '', function ($q) use ($shiftFilter) {
                    $q->where('r.qc_run_shift', $shiftFilter);
                })
                ->when($statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('r.qc_run_status', $statusFilter);
                })
                ->orderByDesc('r.qc_run_date')
                ->orderByDesc('r.qc_run_number')
                ->get();

            $runResults = DB::table('qc_hasil_lab')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($runDate !== '', function ($q) use ($runDate) {
                    $q->whereDate('qc_test_date', $runDate);
                })
                ->orderByDesc('qc_tested_at')
                ->get();

            return view('app-qc-lab.investigation.runs', [
                'akses'           => $akses,
                'code'            => $id,
                'labs'            => $labs,
                'selectedLabCode' => $selectedLabCode,
                'runDate'         => $runDate,
                'shiftFilter'     => $shiftFilter,
                'statusFilter'    => $statusFilter,
                'runs'            => $runs,
                'runResults'      => $runResults,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function store_qc_run(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'qc_lab_code'        => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'qc_run_date'        => 'required|date',
            'qc_run_shift'       => 'required|string|max:30',
            'qc_run_number'      => 'required|integer|min:1',
            'qc_instrument_name' => 'required|string|max:120',
            'qc_decision_notes'  => 'nullable|string',
        ]);

        $user = Auth::user();
        $labCodeClean = strtoupper(trim((string) $validated['qc_lab_code']));
        $allowedLabs = $this->getAllowedLabs($user)->pluck('qc_lab_code')->map(function ($c) {
            return strtoupper(trim((string) $c));
        })->toArray();

        if (!in_array($labCodeClean, $allowedLabs, true)) {
            return response()->json(['status' => false, 'message' => 'Tidak memiliki akses untuk lab ini.'], 403);
        }

        $uid = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));
        $runCode = 'QCR-' . $labCodeClean . '-' . Carbon::parse($validated['qc_run_date'])->format('ymd') . '-#' . (int) $validated['qc_run_number'] . '-' . strtoupper(Str::random(2));

        $runId = DB::table('qc_run')->insertGetId([
            'qc_run_code'        => $runCode,
            'qc_lab_code'        => $labCodeClean,
            'qc_run_date'        => $validated['qc_run_date'],
            'qc_run_shift'       => trim((string) $validated['qc_run_shift']),
            'qc_run_number'      => (int) $validated['qc_run_number'],
            'qc_instrument_name' => trim((string) $validated['qc_instrument_name']),
            'qc_operator_userid' => $uid,
            'qc_operator_name'   => $user->fullname ?? ($user->name ?? $uid),
            'qc_run_status'      => 'open',
            'qc_decision_notes'  => $validated['qc_decision_notes'] ?? null,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        $this->syncRunMetricsFromHasil($runId);

        return response()->json([
            'status'       => true,
            'message'      => 'Sesi QC Run berhasil dibuka & disinkronkan.',
            'qc_run_code'  => $runCode,
        ]);
    }
    public function recalculate_qc_run(Request $request, $akses, $id, $runId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $updated = $this->syncRunMetricsFromHasil($runId);
        if (!$updated) {
            return response()->json(['status' => false, 'message' => 'Data run tidak ditemukan.'], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => "Metrik run {$updated->qc_run_code} berhasil disinkronkan ulang ({$updated->qc_total_tests} tes).",
        ]);
    }
    public function decide_qc_run(Request $request, $akses, $id, $runId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $run = DB::table('qc_run')->where('id_qc_run', (int) $runId)->first();
        if (!$run) {
            return response()->json(['status' => false, 'message' => 'Data run tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'qc_run_status'     => 'required|string|in:accepted,warning,rejected,open',
            'qc_decision_notes' => 'nullable|string',
        ]);

        if ($validated['qc_run_status'] === 'rejected' && empty(trim((string) ($validated['qc_decision_notes'] ?? '')))) {
            return response()->json([
                'status'  => false,
                'message' => 'Wajib mengisi alasan/catatan saat menolak (Reject) sebuah QC Run.',
            ], 422);
        }

        $user = Auth::user();
        $uid  = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));

        DB::table('qc_run')
            ->where('id_qc_run', (int) $runId)
            ->update([
                'qc_run_status'         => $validated['qc_run_status'],
                'qc_decision_notes'     => isset($validated['qc_decision_notes']) ? trim((string) $validated['qc_decision_notes']) : $run->qc_decision_notes,
                'qc_reviewed_by_userid' => $uid,
                'qc_reviewed_by_name'   => $user->fullname ?? ($user->name ?? $uid),
                'qc_reviewed_at'        => now(),
                'updated_at'            => now(),
            ]);

        return response()->json([
            'status'  => true,
            'message' => 'Keputusan evaluasi QC Run berhasil disimpan.',
        ]);
    }
    public function report_qc_reports($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $user = Auth::user();
            $labs = $this->getAllowedLabs($user);

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?: ($labs->first()->qc_lab_code ?? ''))));
            $startDate       = request('start_date') ?: Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate         = request('end_date') ?: Carbon::now()->format('Y-m-d');
            $statusFilter    = trim((string) (request('status_filter') ?: ''));
            $paramFilter     = trim((string) (request('parameter_code') ?: ''));
            $exportMode      = strtolower(trim((string) (request('export') ?: '')));

            $baseQuery = DB::table('qc_hasil_lab as h')
                ->leftJoin('qc_lab_master as m', 'h.qc_lab_code', '=', 'm.qc_lab_code')
                ->leftJoin('qc_investigation as inv', 'h.qc_hasil_code', '=', 'inv.qc_hasil_code')
                ->select(
                    'h.*',
                    'm.qc_lab_name',
                    'inv.qc_inv_code',
                    'inv.qc_inv_status',
                    'inv.qc_root_cause_category'
                )
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(h.qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($startDate !== '', function ($q) use ($startDate) {
                    $q->whereDate('h.qc_test_date', '>=', $startDate);
                })
                ->when($endDate !== '', function ($q) use ($endDate) {
                    $q->whereDate('h.qc_test_date', '<=', $endDate);
                })
                ->when($statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('h.qc_status', $statusFilter);
                })
                ->when($paramFilter !== '', function ($q) use ($paramFilter) {
                    $q->whereRaw('UPPER(TRIM(h.qc_parameter_code)) = ?', [strtoupper($paramFilter)]);
                })
                ->orderByDesc('h.qc_tested_at');

            $reportRows = $baseQuery->get();

            // Jika diminta export CSV
            if ($exportMode === 'csv') {
                $fileName = 'laporan-qc-' . ($selectedLabCode ?: 'ALL') . '-' . $startDate . '-sd-' . $endDate . '.csv';
                $headers = [
                    'Content-Type'        => 'text/csv; charset=UTF-8',
                    'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
                ];

                $callback = function () use ($reportRows) {
                    $out = fopen('php://output', 'w');
                    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM untuk Excel
                    fputcsv($out, [
                        'Kode QC',
                        'Waktu Pemeriksaan',
                        'Kode Lab',
                        'Nama Lab',
                        'Kode Parameter',
                        'Nama Parameter',
                        'Level',
                        'No Lot',
                        'Alat',
                        'Target Mean',
                        'Min Limit',
                        'Max Limit',
                        'Hasil QC',
                        'Satuan',
                        'Z-Score',
                        'Status',
                        'Tindakan Korektif',
                        'Kode Investigasi',
                        'Status Investigasi',
                        'Petugas',
                    ]);

                    foreach ($reportRows as $row) {
                        fputcsv($out, [
                            $row->qc_hasil_code,
                            $row->qc_tested_at,
                            $row->qc_lab_code,
                            $row->qc_lab_name,
                            $row->qc_parameter_code,
                            $row->qc_parameter_name,
                            $row->qc_level,
                            $row->qc_lot_number,
                            $row->qc_instrument_name,
                            $row->qc_target_mean,
                            $row->qc_min_limit,
                            $row->qc_max_limit,
                            $row->qc_result_value,
                            $row->qc_unit,
                            $row->qc_z_score,
                            $row->qc_status,
                            $row->qc_corrective_action,
                            $row->qc_inv_code,
                            $row->qc_inv_status,
                            $row->qc_input_by_name ?? $row->qc_input_by_userid,
                        ]);
                    }
                    fclose($out);
                };

                return response()->stream($callback, 200, $headers);
            }

            // Hitung statistik rekapitulasi per Parameter + Level + Lot
            $parameterSummary = $reportRows
                ->groupBy(function ($item) {
                    return strtoupper(trim((string) $item->qc_parameter_code))
                        . '|' . trim((string) $item->qc_level)
                        . '|' . strtoupper(trim((string) $item->qc_lot_number));
                })
                ->map(function ($grp) {
                    $first = $grp->first();
                    $vals  = $grp->pluck('qc_result_value')->map(fn($v) => (float) $v)->filter(fn($v) => !is_nan($v));
                    $n     = $vals->count();
                    $mean  = $n > 0 ? $vals->avg() : 0.0;
                    $sd    = 0.0;
                    if ($n > 1) {
                        $variance = $vals->map(fn($x) => pow($x - $mean, 2))->sum() / ($n - 1);
                        $sd = sqrt($variance);
                    }
                    $cv = ($mean != 0) ? (($sd / abs($mean)) * 100.0) : 0.0;

                    return (object) [
                        'qc_parameter_code' => $first->qc_parameter_code,
                        'qc_parameter_name' => $first->qc_parameter_name,
                        'qc_level'          => $first->qc_level,
                        'qc_lot_number'     => $first->qc_lot_number,
                        'qc_unit'           => $first->qc_unit,
                        'total_n'           => $n,
                        'pass_n'            => $grp->where('qc_status', 'pass')->count(),
                        'warning_n'         => $grp->where('qc_status', 'warning')->count(),
                        'fail_n'            => $grp->where('qc_status', 'out_of_range')->count(),
                        'obs_mean'          => round($mean, 4),
                        'obs_sd'            => round($sd, 4),
                        'obs_cv'            => round($cv, 2),
                        'min_val'           => $n > 0 ? round($vals->min(), 4) : 0,
                        'max_val'           => $n > 0 ? round($vals->max(), 4) : 0,
                    ];
                })
                ->values();

            // Daftar parameter untuk dropdown filter
            $parameterOptions = DB::table('qc_hasil_lab')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->select('qc_parameter_code', 'qc_parameter_name')
                ->distinct()
                ->orderBy('qc_parameter_name')
                ->get();

            // Ringkasan sesi QC Runs pada periode laporan
            $runsSummary = DB::table('qc_run')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($startDate !== '', function ($q) use ($startDate) {
                    $q->whereDate('qc_run_date', '>=', $startDate);
                })
                ->when($endDate !== '', function ($q) use ($endDate) {
                    $q->whereDate('qc_run_date', '<=', $endDate);
                })
                ->orderByDesc('qc_run_date')
                ->limit(25)
                ->get();

            return view('app-qc-lab.report.reports', [
                'akses'            => $akses,
                'code'             => $id,
                'labs'             => $labs,
                'selectedLabCode'  => $selectedLabCode,
                'startDate'        => $startDate,
                'endDate'          => $endDate,
                'statusFilter'     => $statusFilter,
                'paramFilter'      => $paramFilter,
                'parameterOptions' => $parameterOptions,
                'reportRows'       => $reportRows,
                'parameterSummary' => $parameterSummary,
                'runsSummary'      => $runsSummary,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function master_qc_access_user($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $loginUser    = Auth::user();
            $isMasterLogin = strtolower(trim((string) ($loginUser->access_code ?? ''))) === 'master';

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?: '')));
            $statusFilter    = request('status_filter');

            $labs = DB::table('qc_lab_master')
                ->where('qc_lab_status', 1)
                ->orderBy('qc_lab_code')
                ->get();

            // Ambil daftar user dari user_mains sesuai access_code user login
            $userOptions = DB::table('user_mains')
                ->where('access_status', 1)
                ->when(!$isMasterLogin, function ($q) {
                    $q->whereRaw("LOWER(TRIM(COALESCE(access_code, ''))) != 'master'");
                })
                ->select('userid', 'fullname', 'access_code', 'access_cabang')
                ->orderBy('fullname')
                ->get();

            // Map userid -> info user_mains untuk menyaring & menampilkan fullname
            $usersById = $userOptions->keyBy(function ($u) {
                return strtoupper(trim((string) $u->userid));
            });

            $rawAccessList = DB::table('qc_lab_akses as a')
                ->leftJoin('qc_lab_master as m', 'a.qc_lab_code', '=', 'm.qc_lab_code')
                ->select(
                    'a.*',
                    'm.qc_lab_name'
                )
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(a.qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($statusFilter !== null && $statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('a.status', (int)$statusFilter);
                })
                ->orderBy('a.qc_lab_code')
                ->orderBy('a.userid')
                ->get();

            $accessList = $rawAccessList->filter(function ($row) use ($isMasterLogin, $usersById) {
                $uidKey = strtoupper(trim((string) $row->userid));
                $uInfo  = $usersById->get($uidKey);

                if (!$isMasterLogin) {
                    // Jika login bukan master, sembunyikan akses milik user dengan access_code = master
                    if ($uInfo && strtolower(trim((string) ($uInfo->access_code ?? ''))) === 'master') {
                        return false;
                    }
                }

                $row->user_fullname      = $uInfo->fullname ?? ($row->userid ?? '-');
                $row->user_access_code   = $uInfo->access_code ?? null;
                $row->user_access_cabang = $uInfo->access_cabang ?? null;
                return true;
            })->values();

            return view('app-qc-lab.master.access-user', [
                'akses'           => $akses,
                'code'            => $id,
                'labs'            => $labs,
                'userOptions'     => $userOptions,
                'accessList'      => $accessList,
                'selectedLabCode' => $selectedLabCode,
                'statusFilter'    => $statusFilter,
                'isMasterLogin'   => $isMasterLogin,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function store_qc_access_user(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $loginUser     = Auth::user();
        $isMasterLogin = strtolower(trim((string) ($loginUser->access_code ?? ''))) === 'master';

        $validated = $request->validate([
            'userid'      => 'required|string|max:60',
            'qc_lab_code' => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'qc_role_lab' => 'required|string|in:operator,verifier,admin,analyst,supervisor,qc_lead,viewer',
            'can_input'   => 'nullable|integer|in:0,1',
            'can_verify'  => 'nullable|integer|in:0,1',
            'status'      => 'required|integer|in:0,1',
        ]);

        $useridClean  = strtoupper(trim((string)$validated['userid']));
        $labCodeClean = strtoupper(trim((string)$validated['qc_lab_code']));

        $targetUser = DB::table('user_mains')
            ->whereRaw('UPPER(TRIM(userid)) = ?', [$useridClean])
            ->first();

        if (!$targetUser) {
            return response()->json([
                'status'  => false,
                'message' => 'Data user tidak ditemukan pada user_mains.',
            ], 422);
        }

        if (!$isMasterLogin && strtolower(trim((string) ($targetUser->access_code ?? ''))) === 'master') {
            return response()->json([
                'status'  => false,
                'message' => 'Anda tidak memiliki izin mengelola akses untuk user master.',
            ], 403);
        }

        $exists = DB::table('qc_lab_akses')
            ->whereRaw('UPPER(TRIM(userid)) = ?', [$useridClean])
            ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$labCodeClean])
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => "Akses untuk {$targetUser->fullname} pada laboratorium {$labCodeClean} sudah terdaftar. Gunakan menu Edit untuk mengubahnya.",
            ], 422);
        }

        DB::table('qc_lab_akses')->insert([
            'userid'      => $useridClean,
            'qc_lab_code' => $labCodeClean,
            'qc_role_lab' => $validated['qc_role_lab'],
            'can_input'   => (int) ($validated['can_input'] ?? 0),
            'can_verify'  => (int) ($validated['can_verify'] ?? 0),
            'status'      => (int)$validated['status'],
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => "Akses {$targetUser->fullname} untuk lab {$labCodeClean} berhasil ditambahkan.",
        ]);
    }

    public function update_qc_access_user(Request $request, $akses, $id, $accessId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $loginUser     = Auth::user();
        $isMasterLogin = strtolower(trim((string) ($loginUser->access_code ?? ''))) === 'master';

        $record = DB::table('qc_lab_akses')->where('id_qc_lab_akses', (int)$accessId)->first();
        if (!$record) {
            return response()->json(['status' => false, 'message' => 'Data akses user tidak ditemukan.'], 404);
        }

        $targetUser = DB::table('user_mains')
            ->whereRaw('UPPER(TRIM(userid)) = ?', [strtoupper(trim((string) $record->userid))])
            ->first();

        if (!$isMasterLogin && $targetUser && strtolower(trim((string) ($targetUser->access_code ?? ''))) === 'master') {
            return response()->json([
                'status'  => false,
                'message' => 'Anda tidak memiliki izin mengubah akses user master.',
            ], 403);
        }

        $validated = $request->validate([
            'qc_role_lab' => 'required|string|in:operator,verifier,admin,analyst,supervisor,qc_lead,viewer',
            'can_input'   => 'nullable|integer|in:0,1',
            'can_verify'  => 'nullable|integer|in:0,1',
            'status'      => 'required|integer|in:0,1',
        ]);

        DB::table('qc_lab_akses')
            ->where('id_qc_lab_akses', (int) $accessId)
            ->update([
                'qc_role_lab' => $validated['qc_role_lab'],
                'can_input'   => (int) ($validated['can_input'] ?? 0),
                'can_verify'  => (int) ($validated['can_verify'] ?? 0),
                'status'      => (int)$validated['status'],
                'updated_at'  => now(),
            ]);

        return response()->json([
            'status'  => true,
            'message' => 'Hak akses user pada laboratorium berhasil diperbarui.',
        ]);
    }
    public function master_qc_instrument_alat($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $user = Auth::user();
            $labs = $this->getAllowedLabs($user);

            $selectedLabCode = strtoupper(trim((string) (request('lab_code') ?: '')));
            $statusFilter    = request('status_filter');

            $instruments = DB::table('qc_instrument_master as i')
                ->leftJoin('qc_lab_master as m', 'i.qc_lab_code', '=', 'm.qc_lab_code')
                ->select('i.*', 'm.qc_lab_name')
                ->when($selectedLabCode !== '', function ($q) use ($selectedLabCode) {
                    $q->whereRaw('UPPER(TRIM(i.qc_lab_code)) = ?', [$selectedLabCode]);
                })
                ->when($statusFilter !== null && $statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('i.instrument_status', (int) $statusFilter);
                })
                ->orderBy('i.qc_lab_code')
                ->orderBy('i.instrument_name')
                ->get();

            $instParamsMap = collect();
            if (Schema::hasTable('qc_instrument_parameter')) {
                $instParamsMap = DB::table('qc_instrument_parameter')
                    ->orderBy('qc_parameter_code')
                    ->orderBy('qc_level')
                    ->get()
                    ->groupBy('id_qc_instrument');
            }

            foreach ($instruments as $inst) {
                $params = $instParamsMap->get($inst->id_qc_instrument, collect());
                $inst->parameters = $params->values();
                $inst->parameter_count = $params->where('is_active', 1)->count();
            }

            return view('app-qc-lab.master.master-instrumen', [
                'akses'           => $akses,
                'code'            => $id,
                'labs'            => $labs,
                'instruments'     => $instruments,
                'selectedLabCode' => $selectedLabCode,
                'statusFilter'    => $statusFilter,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }
    public function store_qc_instrument_alat(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'instrument_code'      => 'required|string|max:50',
            'qc_lab_code'          => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'instrument_name'      => 'required|string|max:120',
            'instrument_brand'     => 'nullable|string|max:100',
            'instrument_model'     => 'nullable|string|max:100',
            'serial_number'        => 'nullable|string|max:100',
            'default_shift'        => 'required|string|in:Pagi,Siang,Malam',
            'default_due_time'     => 'nullable|string|max:20',
            'supported_parameters' => 'nullable|string',
            'instrument_status'    => 'required|integer|in:0,1',
            'qc_notes'             => 'nullable|string',
        ]);

        $codeClean    = strtoupper(trim((string) $validated['instrument_code']));
        $labCodeClean = strtoupper(trim((string) $validated['qc_lab_code']));
        $user         = Auth::user();
        $uid          = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));

        if (DB::table('qc_instrument_master')->whereRaw('UPPER(TRIM(instrument_code)) = ?', [$codeClean])->exists()) {
            return response()->json([
                'status'  => false,
                'message' => "Kode instrumen {$codeClean} sudah digunakan.",
            ], 422);
        }

        DB::table('qc_instrument_master')->insert([
            'instrument_code'      => $codeClean,
            'qc_lab_code'          => $labCodeClean,
            'instrument_name'      => trim((string) $validated['instrument_name']),
            'instrument_brand'     => $validated['instrument_brand'] ?? null,
            'instrument_model'     => $validated['instrument_model'] ?? null,
            'serial_number'        => $validated['serial_number'] ?? null,
            'default_shift'        => $validated['default_shift'],
            'default_due_time'     => !empty($validated['default_due_time']) ? $validated['default_due_time'] : '08:00:00',
            'supported_parameters' => $validated['supported_parameters'] ?? null,
            'instrument_status'    => (int) $validated['instrument_status'],
            'qc_notes'             => $validated['qc_notes'] ?? null,
            'created_by'           => $uid,
            'updated_by'           => $uid,
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => "Instrumen alat {$codeClean} berhasil ditambahkan.",
        ]);
    }

    public function update_qc_instrument_alat(Request $request, $akses, $id, $instId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $inst = DB::table('qc_instrument_master')->where('id_qc_instrument', (int) $instId)->first();
        if (!$inst) {
            return response()->json(['status' => false, 'message' => 'Data instrumen tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'qc_lab_code'          => 'required|string|max:30|exists:qc_lab_master,qc_lab_code',
            'instrument_name'      => 'required|string|max:120',
            'instrument_brand'     => 'nullable|string|max:100',
            'instrument_model'     => 'nullable|string|max:100',
            'serial_number'        => 'nullable|string|max:100',
            'default_shift'        => 'required|string|in:Pagi,Siang,Malam',
            'default_due_time'     => 'nullable|string|max:20',
            'supported_parameters' => 'nullable|string',
            'instrument_status'    => 'required|integer|in:0,1',
            'qc_notes'             => 'nullable|string',
        ]);

        $labCodeClean = strtoupper(trim((string) $validated['qc_lab_code']));
        $newNameClean = trim((string) $validated['instrument_name']);
        $user         = Auth::user();
        $uid          = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));

        DB::table('qc_instrument_master')
            ->where('id_qc_instrument', (int) $instId)
            ->update([
                'qc_lab_code'          => $labCodeClean,
                'instrument_name'      => $newNameClean,
                'instrument_brand'     => $validated['instrument_brand'] ?? null,
                'instrument_model'     => $validated['instrument_model'] ?? null,
                'serial_number'        => $validated['serial_number'] ?? null,
                'default_shift'        => $validated['default_shift'],
                'default_due_time'     => !empty($validated['default_due_time']) ? $validated['default_due_time'] : '08:00:00',
                'supported_parameters' => $validated['supported_parameters'] ?? null,
                'instrument_status'    => (int) $validated['instrument_status'],
                'qc_notes'             => $validated['qc_notes'] ?? null,
                'updated_by'           => $uid,
                'updated_at'           => now(),
            ]);

        // Sinkronkan nama instrumen pada worklist yang belum selesai jika id_qc_instrument cocok
        if (Schema::hasColumn('qc_worklist', 'id_qc_instrument')) {
            DB::table('qc_worklist')
                ->where('id_qc_instrument', (int) $instId)
                ->where('qc_worklist_status', 'pending')
                ->update([
                    'qc_instrument_name' => $newNameClean,
                    'updated_at'         => now(),
                ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data instrumen alat berhasil diperbarui dan disinkronkan.',
        ]);
    }
    public function store_qc_instrument_parameter(Request $request, $akses, $id, $instId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $inst = DB::table('qc_instrument_master')->where('id_qc_instrument', (int) $instId)->first();
        if (!$inst) {
            return response()->json(['status' => false, 'message' => 'Instrumen tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'qc_parameter_code' => 'required|string|max:40',
            'qc_parameter_name' => 'required|string|max:150',
            'qc_level'          => 'required|string|max:30',
            'qc_unit'           => 'nullable|string|max:30',
            'qc_target_mean'    => 'nullable|numeric',
            'qc_sd_value'       => 'nullable|numeric',
            'qc_min_limit'      => 'nullable|numeric',
            'qc_max_limit'      => 'nullable|numeric',
            'qc_stock_unit'     => 'nullable|string|max:30',
            'qc_storage_temp'   => 'nullable|string|max:50',
            'is_active'         => 'required|integer|in:0,1',
        ]);

        $paramCodeClean = strtoupper(trim((string) $validated['qc_parameter_code']));
        $levelClean     = trim((string) $validated['qc_level']);
        $user           = Auth::user();
        $uid            = strtoupper(trim((string) ($user->userid ?? ($user->id ?? 'SYSTEM'))));

        // Otomatis hitung min/max jika target_mean & sd tersedia dan min/max dikosongkan
        $targetMean = isset($validated['qc_target_mean']) && $validated['qc_target_mean'] !== '' ? (float) $validated['qc_target_mean'] : null;
        $sdValue    = isset($validated['qc_sd_value']) && $validated['qc_sd_value'] !== '' ? (float) $validated['qc_sd_value'] : null;
        $minLimit   = isset($validated['qc_min_limit']) && $validated['qc_min_limit'] !== '' ? (float) $validated['qc_min_limit'] : null;
        $maxLimit   = isset($validated['qc_max_limit']) && $validated['qc_max_limit'] !== '' ? (float) $validated['qc_max_limit'] : null;

        if ($minLimit === null && $targetMean !== null && $sdValue !== null) {
            $minLimit = round($targetMean - (2 * $sdValue), 4);
        }
        if ($maxLimit === null && $targetMean !== null && $sdValue !== null) {
            $maxLimit = round($targetMean + (2 * $sdValue), 4);
        }

        DB::table('qc_instrument_parameter')->updateOrInsert(
            [
                'id_qc_instrument'  => (int) $instId,
                'qc_parameter_code' => $paramCodeClean,
                'qc_level'          => $levelClean,
            ],
            [
                'instrument_code'   => $inst->instrument_code,
                'qc_lab_code'       => $inst->qc_lab_code,
                'qc_parameter_name' => trim((string) $validated['qc_parameter_name']),
                'qc_unit'           => !empty($validated['qc_unit']) ? trim((string) $validated['qc_unit']) : null,
                'qc_target_mean'    => $targetMean,
                'qc_sd_value'       => $sdValue,
                'qc_min_limit'      => $minLimit,
                'qc_max_limit'      => $maxLimit,
                'qc_stock_unit'     => !empty($validated['qc_stock_unit']) ? trim((string) $validated['qc_stock_unit']) : 'Vial',
                'qc_storage_temp'   => !empty($validated['qc_storage_temp']) ? trim((string) $validated['qc_storage_temp']) : '2°C - 8°C',
                'is_active'         => (int) $validated['is_active'],
                'updated_by'        => $uid,
                'updated_at'        => now(),
                'created_by'        => $uid,
                'created_at'        => now(),
            ]
        );

        // Sinkronkan ringkasan supported_parameters di qc_instrument_master
        $activeCodes = DB::table('qc_instrument_parameter')
            ->where('id_qc_instrument', (int) $instId)
            ->where('is_active', 1)
            ->pluck('qc_parameter_code')
            ->unique()
            ->implode(', ');

        DB::table('qc_instrument_master')
            ->where('id_qc_instrument', (int) $instId)
            ->update([
                'supported_parameters' => $activeCodes ?: null,
                'updated_by'           => $uid,
                'updated_at'           => now(),
            ]);

        return response()->json([
            'status'  => true,
            'message' => "Seting parameter {$paramCodeClean} ({$levelClean}) untuk {$inst->instrument_name} berhasil disimpan.",
        ]);
    }
    public function delete_qc_instrument_parameter($akses, $id, $paramId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $param = DB::table('qc_instrument_parameter')->where('id_qc_inst_param', (int) $paramId)->first();
        if (!$param) {
            return response()->json(['status' => false, 'message' => 'Parameter tidak ditemukan.'], 404);
        }

        DB::table('qc_instrument_parameter')->where('id_qc_inst_param', (int) $paramId)->delete();

        $activeCodes = DB::table('qc_instrument_parameter')
            ->where('id_qc_instrument', (int) $param->id_qc_instrument)
            ->where('is_active', 1)
            ->pluck('qc_parameter_code')
            ->unique()
            ->implode(', ');

        DB::table('qc_instrument_master')
            ->where('id_qc_instrument', (int) $param->id_qc_instrument)
            ->update([
                'supported_parameters' => $activeCodes ?: null,
                'updated_at'           => now(),
            ]);

        return response()->json([
            'status'  => true,
            'message' => 'Seting parameter berhasil dihapus.',
        ]);
    }

    // Endpoint lookup untuk form Control Sample agar langsung terisi otomatis
    public function lookup_qc_instrument_parameters(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'data' => []], 403);
        }

        $instId = (int) $request->query('id_qc_instrument');
        $rows   = DB::table('qc_instrument_parameter')
            ->where('id_qc_instrument', $instId)
            ->where('is_active', 1)
            ->orderBy('qc_parameter_code')
            ->orderBy('qc_level')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $rows,
        ]);
    }
    public function lookup_qc_instruments(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'data' => []], 403);
        }

        $labCode = strtoupper(trim((string) $request->query('lab_code')));
        $rows = DB::table('qc_instrument_master')
            ->where('instrument_status', 1)
            ->when($labCode !== '', function ($q) use ($labCode) {
                $q->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$labCode]);
            })
            ->orderBy('instrument_name')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $rows,
        ]);
    }
    public function master_qc_data_laboratorium($akses, $id)
    {
        if ($this->url_akses($akses, $id) == true) {
            $regionFilter = trim((string) (request('region_filter') ?: ''));
            $statusFilter = request('status_filter');

            $labs = DB::table('qc_lab_master')
                ->when($regionFilter !== '', function ($q) use ($regionFilter) {
                    $q->whereRaw('LOWER(TRIM(COALESCE(qc_lab_region, ""))) = ?', [strtolower($regionFilter)]);
                })
                ->when($statusFilter !== null && $statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('qc_lab_status', (int) $statusFilter);
                })
                ->orderBy('qc_lab_code')
                ->get();

            $instRows = Schema::hasTable('qc_instrument_master')
                ? DB::table('qc_instrument_master')
                ->orderBy('instrument_name')
                ->get()
                : collect();

            $instByLab = $instRows->groupBy(function ($item) {
                return strtoupper(trim((string) $item->qc_lab_code));
            });

            $userCounts = Schema::hasTable('qc_lab_akses')
                ? DB::table('qc_lab_akses')
                ->where('status', 1)
                ->selectRaw('UPPER(TRIM(qc_lab_code)) as lab_key, COUNT(*) as total_user')
                ->groupBy('lab_key')
                ->pluck('total_user', 'lab_key')
                ->toArray()
                : [];

            foreach ($labs as $lab) {
                $key = strtoupper(trim((string) $lab->qc_lab_code));
                $labInst = $instByLab->get($key, collect());
                $lab->active_instrument_count = $labInst->where('instrument_status', 1)->count();
                $lab->total_instrument_count  = $labInst->count();
                $lab->instrument_names        = $labInst->where('instrument_status', 1)->pluck('instrument_name')->implode(', ');
                $lab->active_user_count       = (int) ($userCounts[$key] ?? 0);
            }

            $regionOptions = DB::table('qc_lab_master')
                ->whereNotNull('qc_lab_region')
                ->where('qc_lab_region', '!=', '')
                ->select('qc_lab_region')
                ->distinct()
                ->orderBy('qc_lab_region')
                ->pluck('qc_lab_region');

            return view('app-qc-lab.master.data-laboratorium', [
                'akses'         => $akses,
                'code'          => $id,
                'labs'          => $labs,
                'regionOptions' => $regionOptions,
                'regionFilter'  => $regionFilter,
                'statusFilter'  => $statusFilter,
            ]);
        } else {
            return Redirect::to('dashboard/home');
        }
    }

    public function store_qc_data_laboratorium(Request $request, $akses, $id)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'qc_lab_code'    => 'required|string|max:30',
            'qc_lab_name'    => 'required|string|max:150',
            'qc_lab_region'  => 'nullable|string|max:100',
            'qc_lab_address' => 'nullable|string|max:255',
            'qc_lab_pic'     => 'nullable|string|max:120',
            'qc_lab_phone'   => 'nullable|string|max:30',
            'qc_lab_status'  => 'required|integer|in:0,1',
        ]);

        $codeClean = strtoupper(trim((string)$validated['qc_lab_code']));

        $exists = DB::table('qc_lab_master')
            ->whereRaw('UPPER(TRIM(qc_lab_code)) = ?', [$codeClean])
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => "Kode laboratorium {$codeClean} sudah terdaftar.",
            ], 422);
        }

        DB::table('qc_lab_master')->insert([
            'qc_lab_code'    => $codeClean,
            'qc_lab_name'    => trim((string) $validated['qc_lab_name']),
            'qc_lab_region'  => !empty($validated['qc_lab_region']) ? trim((string) $validated['qc_lab_region']) : null,
            'qc_lab_address' => !empty($validated['qc_lab_address']) ? trim((string) $validated['qc_lab_address']) : null,
            'qc_lab_pic'     => !empty($validated['qc_lab_pic']) ? trim((string) $validated['qc_lab_pic']) : null,
            'qc_lab_phone'   => !empty($validated['qc_lab_phone']) ? trim((string) $validated['qc_lab_phone']) : null,
            'qc_lab_status'  => (int) $validated['qc_lab_status'],
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => "Laboratorium {$codeClean} berhasil ditambahkan.",
        ]);
    }

    public function update_qc_data_laboratorium(Request $request, $akses, $id, $labId)
    {
        if ($this->url_akses($akses, $id) != true) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $lab = DB::table('qc_lab_master')->where('id_qc_lab', (int)$labId)->first();
        if (!$lab) {
            return response()->json(['status' => false, 'message' => 'Data laboratorium tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'qc_lab_name'    => 'required|string|max:150',
            'qc_lab_region'  => 'nullable|string|max:100',
            'qc_lab_address' => 'nullable|string|max:255',
            'qc_lab_pic'     => 'nullable|string|max:120',
            'qc_lab_phone'   => 'nullable|string|max:30',
            'qc_lab_status'  => 'required|integer|in:0,1',
        ]);

        DB::table('qc_lab_master')
            ->where('id_qc_lab', (int) $labId)
            ->update([
                'qc_lab_name'    => trim((string) $validated['qc_lab_name']),
                'qc_lab_region'  => !empty($validated['qc_lab_region']) ? trim((string) $validated['qc_lab_region']) : null,
                'qc_lab_address' => !empty($validated['qc_lab_address']) ? trim((string) $validated['qc_lab_address']) : null,
                'qc_lab_pic'     => !empty($validated['qc_lab_pic']) ? trim((string) $validated['qc_lab_pic']) : null,
                'qc_lab_phone'   => !empty($validated['qc_lab_phone']) ? trim((string) $validated['qc_lab_phone']) : null,
                'qc_lab_status'  => (int) $validated['qc_lab_status'],
                'updated_at'     => now(),
            ]);

        return response()->json([
            'status'  => true,
            'message' => "Data laboratorium {$lab->qc_lab_code} berhasil diperbarui.",
        ]);
    }
}
