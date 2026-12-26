<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class HrmMasterPegawai extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hrm_master_pegawai', function (Blueprint $table) {
            $table->id('id_hrm_m_pegawai');
            $table->string('hrm_m_pegawai_code')->unique();
            $table->string('hrm_m_pegawai_nip')->unique();
            $table->string('hrm_m_pegawai_nik')->unique();
            $table->string('hrm_m_pegawai_name');
            $table->date('hrm_master_pegawai_dob');
            $table->string('hrm_master_pegawai_dop');
            $table->string('hrm_m_pegawai_agama');
            $table->string('hrm_m_pegawai_sex');
            $table->string('hrm_m_pegawai_hp');
            $table->string('hrm_m_pegawai_email');
            $table->string('hrm_m_position_code');
            $table->string('hrm_departemen_code', 50)->nullable()->index();
            $table->string('hrm_m_position_loc');
            $table->string('hrm_m_jam_kerja_code', 50)->nullable();
            $table->text('hrm_m_pegawai_address');
            $table->text('hrm_m_pegawai_img')->nullable();
            $table->string('hrm_m_pegawai_status', 30)->default('Aktif')->index();
            $table->timestamps();
        });

        Schema::create('hrm_master_position', function (Blueprint $table) {
            $table->id('id_hrm_master_position');
            $table->string('hrm_master_position_code')->unique();
            $table->string('hrm_master_position_name');
            $table->string('hrm_master_position_lvl');
            $table->timestamps();
        });

        Schema::create('hrm_jabatan', function (Blueprint $table) {
            $table->id('id_hrm_jabatan');
            $table->string('hrm_jabatan_code')->unique();
            $table->string('hrm_jabatan_name');
            $table->string('hrm_jabatan_level');
            $table->text('hrm_jabatan_desc');
            $table->timestamps();
        });

        Schema::create('hrm_departemen', function (Blueprint $table) {
            $table->id('id_hrm_departemen');
            $table->string('hrm_departemen_code')->unique();
            $table->string('hrm_departemen_name');
            $table->string('hrm_departemen_lokasi');
            $table->string('hrm_departemen_kepala');
            $table->timestamps();
        });
        Schema::create('hrm_pengajuan_cuti_izin', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengajuan', 50)->unique();
            $table->string('hrm_m_pegawai_code', 50)->index();
            $table->enum('jenis_pengajuan', ['cuti', 'izin', 'sakit', 'dinas_luar'])->default('cuti');
            $table->string('kategori_cuti', 80)->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->decimal('jumlah_hari', 5, 1)->default(1);
            $table->text('alasan');
            $table->string('lampiran_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending')->index();
            $table->text('catatan_approver')->nullable();
            $table->string('approved_by', 100)->nullable();
            $table->dateTime('approved_at')->nullable();
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->index(['tanggal_mulai', 'tanggal_selesai']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hrm_master_pegawai');
        Schema::dropIfExists('hrm_master_position');
        Schema::dropIfExists('hrm_jabatan');
        Schema::dropIfExists('hrm_departemen');
        Schema::dropIfExists('hrm_pengajuan_cuti_izin');
    }
}
