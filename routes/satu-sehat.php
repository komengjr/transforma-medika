<?php


use App\Http\Controllers\QC\QcController;
use App\Http\Controllers\SatuSehat\SatuSehatController;
use Illuminate\Support\Facades\Route;

Route::prefix('{akses}/{id}')->group(function () {
    Route::get('menu-satu-sehat/encounter', [SatuSehatController::class, 'menu_satu_sehat_encounter'])->name('menu_satu_sehat_encounter');
    Route::post('menu-satu-sehat/encounter/store', [SatuSehatController::class, 'menu_satu_sehat_encounter_store'])->name('menu_satu_sehat_encounter_store');
    Route::post('menu-satu-sehat/encounter/send', [SatuSehatController::class, 'menu_satu_sehat_encounter_send'])->name('menu_satu_sehat_encounter_send');
    Route::post('menu-satu-sehat/encounter/finish', [SatuSehatController::class, 'menu_satu_sehat_encounter_finish'])->name('menu_satu_sehat_encounter_finish');
    Route::post('menu-satu-sehat/encounter/send-batch', [SatuSehatController::class, 'menu_satu_sehat_encounter_send_batch'])->name('menu_satu_sehat_encounter_send_batch');

    Route::get('menu-satu-sehat/diagnosa', [SatuSehatController::class, 'menu_satu_sehat_diagnosa'])->name('menu_satu_sehat_diagnosa');
    Route::post('menu-satu-sehat/diagnosa/store', [SatuSehatController::class, 'menu_satu_sehat_diagnosa_store'])->name('menu_satu_sehat_diagnosa_store');
    Route::post('menu-satu-sehat/diagnosa/send', [SatuSehatController::class, 'menu_satu_sehat_diagnosa_send'])->name('menu_satu_sehat_diagnosa_send');

    Route::get('menu-satu-sehat/obeservasi', [SatuSehatController::class, 'menu_satu_sehat_observasi'])->name('menu_satu_sehat_observasi');
    Route::post('menu-satu-sehat/observasi/store', [SatuSehatController::class, 'menu_satu_sehat_observasi_store'])->name('menu_satu_sehat_observasi_store');
    Route::post('menu-satu-sehat/observasi/send', [SatuSehatController::class, 'menu_satu_sehat_observasi_send'])->name('menu_satu_sehat_observasi_send');
    Route::post('menu-satu-sehat/observasi/send-batch', [SatuSehatController::class, 'menu_satu_sehat_observasi_send_batch'])->name('menu_satu_sehat_observasi_send_batch');

    Route::get('menu-satu-sehat/tindakan-medis', [SatuSehatController::class, 'menu_satu_tindakan_medis'])->name('menu_satu_tindakan_medis');
    Route::post('menu-satu-sehat/tindakan-medis/store', [SatuSehatController::class, 'menu_satu_tindakan_medis_store'])->name('menu_satu_tindakan_medis_store');
    Route::post('menu-satu-sehat/tindakan-medis/send', [SatuSehatController::class, 'menu_satu_tindakan_medis_send'])->name('menu_satu_tindakan_medis_send');
    Route::post('menu-satu-sehat/tindakan-medis/send-batch', [SatuSehatController::class, 'menu_satu_tindakan_medis_send_batch'])->name('menu_satu_tindakan_medis_send_batch');

    Route::get('menu-satu-sehat/service-request', [SatuSehatController::class, 'menu_satu_service_request'])->name('menu_satu_service_request');
    Route::get('menu-satu-sehat/service-request/list', [SatuSehatController::class, 'menu_satu_service_request_list'])->name('menu_satu_service_request_list');
    Route::post('menu-satu-sehat/service-request/save', [SatuSehatController::class, 'menu_satu_service_request_save'])->name('menu_satu_service_request_save');
    Route::post('menu-satu-sehat/service-request/send', [SatuSehatController::class, 'menu_satu_service_request_send'])->name('menu_satu_service_request_send');
    Route::post('menu-satu-sehat/service-request/specimen/send', [SatuSehatController::class, 'menu_satu_service_request_send'])->defaults('resource_mode', 'specimen')->name('menu_satu_service_request_specimen_send');
    Route::post('menu-satu-sehat/service-request/imaging-study/send', [SatuSehatController::class, 'menu_satu_service_request_send'])->defaults('resource_mode', 'imagingstudy')->name('menu_satu_service_request_imaging_study_send');
    Route::post('menu-satu-sehat/service-request/diagnostic-report/send', [SatuSehatController::class, 'menu_satu_service_request_send'])->defaults('resource_mode', 'diagnosticreport')->name('menu_satu_service_request_diagnostic_report_send');

    Route::get('menu-satu-sehat/recep', [SatuSehatController::class, 'menu_satu_resep'])->name('menu_satu_resep');
    Route::get('menu-satu-sehat/recep/list', [SatuSehatController::class, 'menu_satu_resep_list'])->name('menu_satu_resep_list');
    Route::post('menu-satu-sehat/recep/save', [SatuSehatController::class, 'menu_satu_resep_save'])->name('menu_satu_resep_save');
    Route::post('menu-satu-sehat/recep/send', [SatuSehatController::class, 'menu_satu_resep_send'])->name('menu_satu_resep_send');

    Route::get('menu-satu-sehat/EpisodeOfCare', [SatuSehatController::class, 'menu_satu_episode_of_care'])->name('menu_satu_episode_of_care');
    Route::get('menu-satu-sehat/EpisodeOfCare/list', [SatuSehatController::class, 'menu_satu_episode_of_care_list'])->name('menu_satu_episode_of_care_list');
    Route::post('menu-satu-sehat/EpisodeOfCare/save', [SatuSehatController::class, 'menu_satu_episode_of_care_save'])->name('menu_satu_episode_of_care_save');
    Route::post('menu-satu-sehat/EpisodeOfCare/send', [SatuSehatController::class, 'menu_satu_episode_of_care_send'])->name('menu_satu_episode_of_care_send');

    Route::get('menu-satu-sehat/alergi-riwayat-klinik', [SatuSehatController::class, 'menu_satu_alergi_riwayat_klinik'])->name('menu_satu_alergi_riwayat_klinik');
    Route::get('menu-satu-sehat/alergi-riwayat-klinik/list', [SatuSehatController::class, 'menu_satu_alergi_riwayat_klinik_list']);
    Route::post('menu-satu-sehat/alergi-riwayat-klinik/save', [SatuSehatController::class, 'menu_satu_alergi_riwayat_klinik_save']);
    Route::post('menu-satu-sehat/alergi-riwayat-klinik/send', [SatuSehatController::class, 'menu_satu_alergi_riwayat_klinik_send']);
    Route::post('menu-satu-sehat/alergi-riwayat-klinik/send-batch', [SatuSehatController::class, 'menu_satu_alergi_riwayat_klinik_send_batch']);

    Route::get('menu-satu-sehat/asesmen-rencana-klinik', [SatuSehatController::class, 'menu_satu_asesmen_rencana_klinik'])->name('menu_satu_asesmen_rencana_klinik');
    Route::get('menu-satu-sehat/asesmen-rencana-klinik/list', [SatuSehatController::class, 'menu_satu_asesmen_rencana_klinik_list'])->name('menu_satu_asesmen_rencana_klinik_list');
    Route::post('menu-satu-sehat/asesmen-rencana-klinik/save', [SatuSehatController::class, 'menu_satu_asesmen_rencana_klinik_save'])->name('menu_satu_asesmen_rencana_klinik_save');
    Route::post('menu-satu-sehat/asesmen-rencana-klinik/send', [SatuSehatController::class, 'menu_satu_asesmen_rencana_klinik_send'])->name('menu_satu_asesmen_rencana_klinik_send');
    Route::post('menu-satu-sehat/asesmen-rencana-klinik/send-batch', [SatuSehatController::class, 'menu_satu_asesmen_rencana_klinik_send_batch'])->name('menu_satu_asesmen_rencana_klinik_send_batch');

    Route::get('menu-satu-sehat/skrining-imunisasi', [SatuSehatController::class, 'menu_satu_skrining_imunisasi'])->name('menu_satu_skrining_imunisasi');
    Route::get('menu-satu-sehat/skrining-imunisasi/list', [SatuSehatController::class, 'menu_satu_skrining_imunisasi_list'])->name('menu_satu_skrining_imunisasi_list');
    Route::post('menu-satu-sehat/skrining-imunisasi/save', [SatuSehatController::class, 'menu_satu_skrining_imunisasi_save'])->name('menu_satu_skrining_imunisasi_save');
    Route::post('menu-satu-sehat/skrining-imunisasi/send', [SatuSehatController::class, 'menu_satu_skrining_imunisasi_send'])->name('menu_satu_skrining_imunisasi_send');
    Route::post('menu-satu-sehat/skrining-imunisasi/send-batch', [SatuSehatController::class, 'menu_satu_skrining_imunisasi_send_batch'])->name('menu_satu_skrining_imunisasi_send_batch');

    Route::get('menu-satu-sehat/resume-medis', [SatuSehatController::class, 'menu_satu_resume_medis'])->name('menu_satu_resume_medis');
    Route::get('menu-satu-sehat/resume-medis/list', [SatuSehatController::class, 'menu_satu_resume_medis_list'])->name('menu_satu_resume_medis_list');
    Route::post('menu-satu-sehat/resume-medis/save', [SatuSehatController::class, 'menu_satu_resume_medis_save'])->name('menu_satu_resume_medis_save');
    Route::post('menu-satu-sehat/resume-medis/send', [SatuSehatController::class, 'menu_satu_resume_medis_send'])->name('menu_satu_resume_medis_send');
    Route::post('menu-satu-sehat/resume-medis/send-batch', [SatuSehatController::class, 'menu_satu_resume_medis_send_batch'])->name('menu_satu_resume_medis_send_batch');
});
Route::prefix('{akses}/{id}')->group(function () {
    Route::get('master-satu-sehat/setup', [SatuSehatController::class, 'master_satu_sehat_setup'])->name('master_satu_sehat_setup');
    Route::post('master-satu-sehat/setup/save', [SatuSehatController::class, 'master_satu_sehat_setup_save'])->name('master_satu_sehat_setup_save');
    Route::post('master-satu-sehat/setup/token', [SatuSehatController::class, 'master_satu_sehat_token'])->name('master_satu_sehat_token');
    Route::post('master-satu-sehat/setup/test-koneksi', [SatuSehatController::class, 'master_satu_sehat_test_koneksi'])->name('master_satu_sehat_test_koneksi');

    Route::get('master-satu-sehat/location-satu-sehat', [SatuSehatController::class, 'master_satu_sehat_location'])->name('master_satu_sehat_location');
    Route::post('master-satu-sehat/location/save', [SatuSehatController::class, 'master_satu_sehat_location_save'])->name('master_satu_sehat_location_save');
    Route::post('master-satu-sehat/location/register', [SatuSehatController::class, 'master_satu_sehat_location_register'])->name('master_satu_sehat_location_register');

    Route::get('master-satu-sehat/tenaga-medis', [SatuSehatController::class, 'master_satu_sehat_tenaga_medis'])->name('master_satu_sehat_tenaga_medis');
    Route::post('master-satu-sehat/tenaga-medis/lookup', [SatuSehatController::class, 'master_satu_sehat_tenaga_medis_lookup'])->name('master_satu_sehat_tenaga_medis_lookup');
    Route::post('satu-sehat/master/tenaga-medis/lookup-all', [SatuSehatController::class, 'master_satu_sehat_tenaga_medis_lookup_all'])->name('master_satu_sehat_tenaga_medis_lookup_all');

    Route::get('master-satu-sehat/master-data-icd10', [SatuSehatController::class, 'master_satu_sehat_data_icd10'])->name('master_satu_sehat_data_icd10');
    Route::get('master-satu-sehat/master-data-icd10/list', [SatuSehatController::class, 'master_satu_sehat_icd10_list'])->name('master_satu_sehat_icd10_list');
    Route::post('master-satu-sehat/master-data-icd10/store', [SatuSehatController::class, 'master_satu_sehat_icd10_store'])->name('master_satu_sehat_icd10_store');
    Route::post('master-satu-sehat/master-data-icd10/toggle', [SatuSehatController::class, 'master_satu_sehat_icd10_toggle'])->name('master_satu_sehat_icd10_toggle');
    Route::post('master-satu-sehat/master-data-icd10/destroy', [SatuSehatController::class, 'master_satu_sehat_icd10_destroy'])->name('master_satu_sehat_icd10_destroy');

    Route::get('master-satu-sehat/master-data-icd9', [SatuSehatController::class, 'master_satu_sehat_data_icd9'])->name('master_satu_sehat_data_icd9');
    Route::get('master-satu-sehat/master-data-icd9/list', [SatuSehatController::class, 'master_satu_sehat_icd9_list'])->name('master_satu_sehat_icd9_list');
    Route::post('master-satu-sehat/master-data-icd9/store', [SatuSehatController::class, 'master_satu_sehat_icd9_store'])->name('master_satu_sehat_icd9_store');
    Route::post('master-satu-sehat/master-data-icd9/toggle', [SatuSehatController::class, 'master_satu_sehat_icd9_toggle'])->name('master_satu_sehat_icd9_toggle');
    Route::post('master-satu-sehat/master-data-icd9/destroy', [SatuSehatController::class, 'master_satu_sehat_icd9_destroy'])->name('master_satu_sehat_icd9_destroy');
});
