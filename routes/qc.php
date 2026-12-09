<?php


use App\Http\Controllers\QC\QcController;
use Illuminate\Support\Facades\Route;

Route::prefix('{akses}/{id}')->group(function () {
    Route::get('menu-qc-lab/hasil-qc', [QcController::class, 'menu_qc_lab_hasil'])->name('menu_qc_lab_hasil');
    Route::get('menu-qc-lab/standar-qc', [QcController::class, 'get_standar_by_lab'])->name('menu_qc_lab_standar');
    Route::post('menu-qc-lab/hasil-qc/store', [QcController::class, 'store_qc_lab_hasil'])->name('menu_qc_lab_hasil_store');

    Route::get('menu-qc-lab/grafik-levey-jennings', [QcController::class, 'menu_qc_grafik_levey_jennings'])->name('menu_qc_grafik_levey_jennings');

    Route::get('menu-qc-lab/control-sampels', [QcController::class, 'menu_qc_control_sampels'])->name('menu_qc_control_sampels');
    Route::post('menu-qc-lab/control-sampels/store', [QcController::class, 'store_qc_control_sample'])->name('menu_qc_control_sample_store');
    Route::post('menu-qc-lab/control-sampels/{sampleId}/update', [QcController::class, 'update_qc_control_sample'])->name('menu_qc_control_sample_update');

    Route::get('menu-qc-lab/qc-worklist', [QcController::class, 'menu_qc_worklist'])->name('menu_qc_worklist');
    Route::post('menu-qc-lab/worklist/generate', [QcController::class, 'generate_qc_worklist'])->name('menu_qc_worklist_generate');
    Route::post('menu-qc-lab/worklist/store', [QcController::class, 'store_qc_worklist'])->name('menu_qc_worklist_store');
    Route::post('menu-qc-lab/worklist/{worklistId}/complete', [QcController::class, 'complete_qc_worklist'])->name('menu_qc_worklist_complete');
    Route::get('menu-qc-lab/hasil-qc/alat-data', [QcController::class, 'menu_qc_lab_alat_hasil'])->name('menu_qc_lab_alat_hasil');
    Route::post('menu-qc-lab/worklist/hasil/store', [QcController::class, 'store_qc_worklist_hasil'])->name('menu_qc_worklist_hasil_store');

    Route::get('menu-qc-lab/westgard-rules', [QcController::class, 'menu_qc_westgard_rules'])->name('menu_qc_westgard_rules');
    Route::post('menu-qc-lab/westgard-rules/store', [QcController::class, 'store_qc_westgard_rule'])->name('menu_qc_westgard_rule_store');
    Route::post('menu-qc-lab/westgard-rules/{ruleId}/update', [QcController::class, 'update_qc_westgard_rule'])->name('menu_qc_westgard_rule_update');

    Route::get('investigation-lab/investigations', [QcController::class, 'investigations_lab'])->name('investigations_lab');
    Route::post('investigation/lab/store', [QcController::class, 'store_qc_investigation'])->name('qc_investigation_store');
    Route::post('investigation/lab/{invId}/update', [QcController::class, 'update_qc_investigation'])->name('qc_investigation_update');

    Route::get('investigation-lab/runs-lab', [QcController::class, 'investigations_lab_runs'])->name('investigations_lab_runs');
    Route::post('investigation-lab/runs-lab/store', [QcController::class, 'store_qc_run'])->name('qc_run_store');
    Route::post('investigation-lab/runs-lab/{runId}/recalculate', [QcController::class, 'recalculate_qc_run'])->name('qc_run_recalculate');
    Route::post('investigation-lab/runs-lab/{runId}/decide', [QcController::class, 'decide_qc_run'])->name('qc_run_decide');

    Route::get('report-qc-lab/reports', [QcController::class, 'report_qc_reports'])->name('report_qc_reports');

    Route::get('master-qc-lab/access-user', [QcController::class, 'master_qc_access_user'])->name('master_qc_access_user');
    Route::post('master-qc-lab/access-user/store', [QcController::class, 'store_qc_access_user'])->name('qc_access_user_store');
    Route::post('master-qc-lab/access-user/{accessId}/update', [QcController::class, 'update_qc_access_user'])->name('qc_access_user_update');

    Route::get('master-qc-lab/master-instrument', [QcController::class, 'master_qc_instrument_alat'])->name('master_qc_instrument_alat');
    Route::post('master-qc-lab/master-instrument/store', [QcController::class, 'store_qc_instrument_alat'])->name('qc_instrument_store');
    Route::post('master-qc-lab/master-instrument/{instId}/update', [QcController::class, 'update_qc_instrument_alat'])->name('qc_instrument_update');
    Route::get('master-qc-lab/master-instrument/lookup', [QcController::class, 'lookup_qc_instruments'])->name('qc_instrument_lookup');
    Route::post('master-qc-lab/master-instrument/{instId}/parameters/store', [QcController::class, 'store_qc_instrument_parameter'])->name('qc_instrument_param_store');
    Route::delete('master-qc-lab/master-instrument/parameters/{paramId}', [QcController::class, 'delete_qc_instrument_parameter'])->name('qc_instrument_param_delete');
    Route::get('master-qc-lab/master-instrument/parameters/lookup', [QcController::class, 'lookup_qc_instrument_parameters'])->name('qc_instrument_param_lookup');

    Route::get('master-qc-lab/data-laboratorium', [QcController::class, 'master_qc_data_laboratorium'])->name('master_qc_data_laboratorium');
    Route::post('master-qc-lab/data-laboratorium/store', [QcController::class, 'store_qc_data_laboratorium'])->name('qc_data_laboratorium_store');
    Route::post('master-qc-lab/data-laboratorium/{labId}/update', [QcController::class, 'update_qc_data_laboratorium'])->name('qc_data_laboratorium_update');
});
