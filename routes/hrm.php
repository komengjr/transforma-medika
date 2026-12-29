<?php

use App\Http\Controllers\Hrm\HrmController;
use Illuminate\Support\Facades\Route;

Route::prefix('{akses}/{id}')->group(function (): void {
    // HRM
    Route::get('dashboard/personal-data', [HrmController::class, 'personal_data'])->name('personal_data');
    Route::post('dashboard/personal-data/update-desc', [HrmController::class, 'personal_data_update_desc'])->name('personal_data_update_desc');
    Route::post('dashboard/personal-data/update-profil', [HrmController::class, 'updateProfil'])->name('personal_data_save_profil');
    Route::post('dashboard/personal-data/pengalaman/store', [HrmController::class, 'personal_pengalaman_store'])->name('personal_pengalaman_store');
    Route::post('dashboard/personal-data/pengalaman/delete', [HrmController::class, 'personal_pengalaman_delete'])->name('personal_pengalaman_delete');
    Route::post('dashboard/personal-data/pendidikan/store', [HrmController::class, 'personal_pendidikan_store'])->name('personal_pendidikan_store');
    Route::post('dashboard/personal-data/pendidikan/delete', [HrmController::class, 'personal_pendidikan_delete'])->name('personal_pendidikan_delete');

    // Riwayat Pendidikan Pegawai
    Route::post('dashboard/personal-data/pendidikan/store', [HrmController::class, 'personal_pendidikan_store'])
        ->name('personal_pendidikan_store');
    Route::post('dashboard/personal-data/pendidikan/delete', [HrmController::class, 'personal_pendidikan_delete'])
        ->name('personal_pendidikan_delete');

    Route::get('data-kehadiran/rekap-kehadiran', [HrmController::class, 'hrm_data_kehadiran_rekap'])->name('hrm_data_kehadiran_rekap');

    Route::get('data-kehadiran/cuti-dan-izin', [HrmController::class, 'hrm_data_kehadiran_cuti_izin'])->name('hrm_data_kehadiran_cuti_izin');
    Route::get('data-kehadiran/cuti-dan-izin/data', [HrmController::class, 'hrm_cuti_izin_data'])->name('hrm_cuti_izin_data');
    Route::post('data-kehadiran/cuti-dan-izin/store', [HrmController::class, 'hrm_cuti_izin_store'])->name('hrm_cuti_izin_store');
    Route::post('data-kehadiran/cuti-dan-izin/detail', [HrmController::class, 'hrm_cuti_izin_detail'])->name('hrm_cuti_izin_detail');
    Route::post('data-kehadiran/cuti-dan-izin/approve', [HrmController::class, 'hrm_cuti_izin_approve'])->name('hrm_cuti_izin_approve');
    Route::post('data-kehadiran/cuti-dan-izin/cancel', [HrmController::class, 'hrm_cuti_izin_cancel'])->name('hrm_cuti_izin_cancel');

    Route::get('data-kehadiran/lembur', [HrmController::class, 'hrm_data_kehadiran_lembur'])->name('hrm_data_kehadiran_lembur');
    Route::get('data-kehadiran/lembur/data', [HrmController::class, 'hrm_lembur_data'])->name('hrm_lembur_data');
    Route::post('data-kehadiran/lembur/store', [HrmController::class, 'hrm_lembur_store'])->name('hrm_lembur_store');
    Route::post('data-kehadiran/lembur/detail', [HrmController::class, 'hrm_lembur_detail'])->name('hrm_lembur_detail');
    Route::post('data-kehadiran/lembur/approve', [HrmController::class, 'hrm_lembur_approve'])->name('hrm_lembur_approve');
    Route::post('data-kehadiran/lembur/cancel', [HrmController::class, 'hrm_lembur_cancel'])->name('hrm_lembur_cancel');

    Route::get('data-kehadiran/adjustment-absensi', [HrmController::class, 'hrm_adjustment_absesnsi'])->name('hrm_adjustment_absesnsi');
    Route::get('data-kehadiran/adjustment-absensi/data', [HrmController::class, 'hrm_adjustment_absensi_data'])->name('hrm_adjustment_absensi_data');
    Route::post('data-kehadiran/adjustment-absensi/store', [HrmController::class, 'hrm_adjustment_absensi_store'])->name('hrm_adjustment_absensi_store');
    Route::post('data-kehadiran/adjustment-absensi/detail', [HrmController::class, 'hrm_adjustment_absensi_detail'])->name('hrm_adjustment_absensi_detail');
    Route::post('data-kehadiran/adjustment-absensi/approve', [HrmController::class, 'hrm_adjustment_absensi_approve'])->name('hrm_adjustment_absensi_approve');
    Route::post('data-kehadiran/adjustment-absensi/cancel', [HrmController::class, 'hrm_adjustment_absensi_cancel'])->name('hrm_adjustment_absensi_cancel');

    Route::get('payroll/data-gaji', [HrmController::class, 'payroll_data_gaji'])->name('payroll_data_gaji');
    Route::get('payroll/slip-gaji', [HrmController::class, 'payroll_slip_gaji'])->name('payroll_slip_gaji');
    Route::get('payroll/pajak-and-bpjs', [HrmController::class, 'payroll_pajak_bpjs'])->name('payroll_pajak_bpjs');
    Route::get('manajemen/kpi-dan-target', [HrmController::class, 'manajemen_kpi_target'])->name('manajemen_kpi_target');
    Route::get('pelatihan-pegawai/jadwal-pelatihan', [HrmController::class, 'pelatihan_pegawai_jadwal'])->name('pelatihan_pegawai_jadwal');
    Route::get('master-data/data-pegawai', [HrmController::class, 'master_data_pegawai'])->name('master_data_pegawai');

    Route::get('master-data/data-jabatan', [HrmController::class, 'master_data_jabatan'])->name('master_data_jabatan');
    Route::post('master-data/data-jabatan/data', [HrmController::class, 'master_data_jabatan_data'])->name('master_data_jabatan_data');
    Route::post('master-data/data-jabatan/store', [HrmController::class, 'master_data_jabatan_store'])->name('master_data_jabatan_store');
    Route::post('master-data/data-jabatan/update', [HrmController::class, 'master_data_jabatan_update'])->name('master_data_jabatan_update');
    Route::post('master-data/data-jabatan/delete', [HrmController::class, 'master_data_jabatan_delete'])->name('master_data_jabatan_delete');

    Route::get('master-data/data-departemen', [HrmController::class, 'master_data_departemen'])->name('master_data_departemen');
    Route::post('master-data/data-departemen/data', [HrmController::class, 'master_data_departemen_data'])->name('master_data_departemen_data');
    Route::post('master-data/data-departemen/store', [HrmController::class, 'master_data_departemen_store'])->name('master_data_departemen_store');
    Route::post('master-data/data-departemen/update', [HrmController::class, 'master_data_departemen_update'])->name('master_data_departemen_update');
    Route::post('master-data/data-departemen/delete', [HrmController::class, 'master_data_departemen_delete'])->name('master_data_departemen_delete');

    Route::get('master-kpi/master-kpi', [HrmController::class, 'master_data_kpi'])->name('master_data_kpi');
    Route::get('master-kpi/master-kpi-pegawai', [HrmController::class, 'master_data_kpi_pegawai'])->name('master_data_kpi_pegawai');
    Route::get('master-kpi/master-kpi-rekap', [HrmController::class, 'master_data_kpi_rekap'])->name('master_data_kpi_rekap');
    Route::get('accounting-hrm/payroll-payment', [HrmController::class, 'accounting_hrm_payroll_payment'])->name('accounting_hrm_payroll_payment');
});
Route::prefix('{akses}/{id}')->group(function (): void {

    Route::get('setting-jadwal/request-jadwal', [HrmController::class, 'setting_jadwal_request'])->name('setting_jadwal_request');
    Route::get('setting-jadwal/request-jadwal/export-excel', [HrmController::class, 'setting_jadwal_request_export_excel'])->name('setting_jadwal_request.export_excel');
    Route::post('setting-jadwal/request-jadwal/setting', [HrmController::class, 'setting_jadwal_request_save_setting'])->name('setting_jadwal_request.setting');
    Route::post('setting-jadwal/request-jadwal/submit', [HrmController::class, 'setting_jadwal_request_submit'])->name('setting_jadwal_request.submit');
    Route::post('setting-jadwal/request-jadwal/{requestId}/review', [HrmController::class, 'setting_jadwal_request_review'])->name('setting_jadwal_request.review');
    Route::post('setting-jadwal/request-jadwal/apply', [HrmController::class, 'setting_jadwal_request_apply'])->name('setting_jadwal_request.apply');
    Route::post('setting-jadwal/request-jadwal/auto-fill', [HrmController::class, 'setting_jadwal_request_auto_fill'])->name('setting_jadwal_request.auto_fill');
    Route::post('setting-jadwal/request-jadwal/quick-update', [HrmController::class, 'setting_jadwal_request_quick_update'])->name('setting_jadwal_request.quick_update');

    Route::get('setting-jadwal/setting-jam', [HrmController::class, 'setting_jadwal_jam'])->name('setting_jadwal_jam');
    Route::post('setting-jadwal/setting-jam/store', [HrmController::class, 'setting_jadwal_jam_store'])->name('setting_jadwal_jam.store');
    Route::post('setting-jadwal/setting-jam/{shiftId}/update', [HrmController::class, 'setting_jadwal_jam_update'])->name('setting_jadwal_jam.update');
    Route::delete('setting-jadwal/setting-jam/{shiftId}', [HrmController::class, 'setting_jadwal_jam_destroy'])->name('setting_jadwal_jam.destroy');
});
Route::prefix('hrm/')->group(function (): void {
    Route::get('manajemen/kpi-dan-target/getKpiByDept/{deptCode}', [HrmController::class, 'getKpiByDept'])->name('getKpiByDept');
    Route::post('manajemen/kpi-dan-target/store', [HrmController::class, 'store'])->name('kpi.penilaian.store');
    Route::get('manajemen/kpi-dan-target/getDetailAjax/{pegawaiCode}/{periode}', [HrmController::class, 'show'])->name('kpi.penilaian.show');

    Route::get('payroll/data-gaji/get-data', [HrmController::class, 'payroll_data_gaji_get_data'])->name('payroll_data_gaji_get_data');
    Route::get('payroll/data-gaji/get-detail/{pegawaiCode}', [HrmController::class, 'payroll_data_gaji_get_detail'])->name('payroll_data_gaji_get_detail');
    Route::post('payroll/data-gaji/store', [HrmController::class, 'payroll_data_gaji_store'])->name('payroll_data_gaji_store');
    Route::get('payroll/data-gaji/export-excel', [HrmController::class, 'payroll_data_gaji_export_excel'])->name('payroll_data_gaji_export_excel');
    Route::get('payroll/data-gaji/print-pdf/{pegawaiCode}', [HrmController::class, 'payroll_data_gaji_print'])->name('payroll_data_gaji_print');
    Route::get('payroll/data-gaji/get-status/{pegawaiCode}', [HrmController::class, 'payroll_data_gaji_get_status'])->name('payroll_data_gaji_get_status');
    Route::get('payroll/data-gaji/preview-html/{pegawaiCode}', [HrmController::class, 'payroll_data_gaji_preview_html'])->name('payroll_data_gaji_preview_html');

    Route::get('master-kpi/master-kpi-rekap/get-rekap', [HrmController::class, 'master_data_kpi_rekap_get'])->name('master_data_kpi_rekap_get');
});
// HUMAN RESOURCE
Route::prefix('hrm/')->group(function (): void {

    Route::post('data-kehadiran/absensi/search', [HrmController::class, 'data_kehadiran_search'])->name('data_kehadiran_search');

    Route::get('master-data/data-pegawai/data', [HrmController::class, 'master_data_pegawai_data'])->name('master_data_pegawai_data');
    Route::post('master-data/data-pegawai/create-login', [HrmController::class, 'master_data_pegawai_create_login'])->name('master_data_pegawai_create_login');
    Route::post('master-data/data-pegawai/save-login', [HrmController::class, 'master_data_pegawai_save_login'])->name('master_data_pegawai_save_login');
    Route::post('master-data/data-pegawai/reset-password', [HrmController::class, 'master_data_pegawai_reset_password'])->name('master_data_pegawai_reset_password');
    Route::post('master-data/data-pegawai/add', [HrmController::class, 'master_data_pegawai_add'])->name('master_data_pegawai_add');
    Route::post('master-data/data-pegawai/save', [HrmController::class, 'master_data_pegawai_save'])->name('master_data_pegawai_save');
    Route::post('master-data/data-pegawai/update', [HrmController::class, 'master_data_pegawai_update'])->name('master_data_pegawai_update');
    Route::post('master-data/data-pegawai/update-store', [HrmController::class, 'master_data_pegawai_update_store'])->name('master_data_pegawai_update_store');
    Route::post('master-data/data-pegawai/detail', [HrmController::class, 'master_data_pegawai_detail'])->name('master_data_pegawai_detail');
    Route::post('master-data/data-pegawai/upload_profile', [HrmController::class, 'master_data_pegawai_upload_profile'])->name('master_data_pegawai_upload_profile');

    Route::post('master-kpi/master-kpi/add', [HrmController::class, 'master_data_kpi_add'])->name('master_data_kpi_add');
    Route::post('master-kpi/master-kpi/save', [HrmController::class, 'master_data_kpi_save'])->name('master_data_kpi_save');
});
Route::prefix('/hrm/payroll')->group(function () {
    // ==========================================
    // ENDPOINT AJAX: GET DATA
    // ==========================================
    // Ambil daftar pegawai beserta perhitungan BPJS Kes, BPJS TK & PPh 21 (bisa difilter periode/divisi/jabatan/ptkp)
    Route::get('/bpjs-pajak/data', [HrmController::class, 'get_data_potongan_pegawai'])
        ->name('hrm.payroll.bpjs-pajak.data');

    // Ambil detail pengaturan & rincian potongan satu pegawai berdasarkan hrm_m_pegawai_code
    Route::get('/bpjs-pajak/detail/{pegawai_code}', [HrmController::class, 'get_detail_potongan_pegawai'])
        ->name('hrm.payroll.bpjs-pajak.detail');

    // Ambil data master referensi (PTKP, TER, Konfigurasi BPJS, Departemen, Jabatan)
    Route::get('/bpjs-pajak/master-referensi', [HrmController::class, 'get_master_referensi_pajak'])
        ->name('hrm.payroll.bpjs-pajak.master-referensi');

    // Ambil arsip/rekap potongan bulanan dari hrm_transaksi_potongan_bulanan berdasarkan periode (YYYY-MM)
    Route::get('/bpjs-pajak/rekap-periode', [HrmController::class, 'get_rekap_potongan_periode'])
        ->name('hrm.payroll.bpjs-pajak.rekap-periode');

    // ==========================================
    // ENDPOINT AJAX: SIMPAN DATA
    // ==========================================
    // Simpan pengaturan per pegawai ke hrm_pegawai_pajak_bpjs
    Route::post('/bpjs-pajak/simpan-pegawai', [HrmController::class, 'simpan_skema_potongan_pegawai'])
        ->name('hrm.payroll.bpjs-pajak.simpan-pegawai');

    // Simpan pengaturan massal (Semua / Divisi / Jabatan)
    Route::post('/bpjs-pajak/simpan-massal', [HrmController::class, 'simpan_skema_potongan_massal'])
        ->name('hrm.payroll.bpjs-pajak.simpan-massal');

    // Simpan parameter tarif baku BPJS ke hrm_master_bpjs_config
    Route::post('/bpjs-pajak/simpan-tarif', [HrmController::class, 'simpan_master_tarif'])
        ->name('hrm.payroll.bpjs-pajak.simpan-tarif');

    // Hitung & simpan potongan bulanan ke hrm_transaksi_potongan_bulanan
    Route::post('/bpjs-pajak/simpan-periode', [HrmController::class, 'simpan_potongan_periode'])
        ->name('hrm.payroll.bpjs-pajak.simpan-periode');

    // Update status posting (DRAFT -> FINAL) pada hrm_transaksi_potongan_bulanan
    Route::post('/bpjs-pajak/posting-periode', [HrmController::class, 'posting_potongan_periode'])
        ->name('hrm.payroll.bpjs-pajak.posting-periode');
});

Route::prefix('hrm/accounting/payroll-payment')->group(function () {
    // API / AJAX endpoints
    Route::get('/data', [HrmController::class, 'payroll_payment_get_data'])
        ->name('accounting_hrm_payroll_payment_data');

    Route::get('/detail/{pegawaiCode}', [HrmController::class, 'payroll_payment_get_detail'])
        ->name('accounting_hrm_payroll_payment_detail');

    Route::post('/pay', [HrmController::class, 'payroll_payment_pay'])
        ->name('accounting_hrm_payroll_payment_pay');

    Route::post('/pay-bulk', [HrmController::class, 'payroll_payment_pay_bulk'])
        ->name('accounting_hrm_payroll_payment_pay_bulk');

    Route::get('/export-excel', [HrmController::class, 'payroll_payment_export_excel'])
        ->name('accounting_hrm_payroll_payment_export_excel');
});
