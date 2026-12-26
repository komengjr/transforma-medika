<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class HrmPegawaiRiwayatTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hrm_pegawai_pengalaman', function (Blueprint $table) {
            $table->id('id_hrm_pegawai_pengalaman');
            $table->string('hrm_m_pegawai_code', 50)->index('idx_exp_pegawai');
            $table->string('posisi', 150);
            $table->string('perusahaan', 150);
            $table->string('lokasi', 120)->nullable();
            $table->string('tahun_mulai', 10);
            $table->string('tahun_selesai', 20)->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('hrm_pegawai_pendidikan', function (Blueprint $table) {
            $table->id('id_hrm_pegawai_pendidikan');
            $table->string('hrm_m_pegawai_code', 50)->index('idx_edu_pegawai');
            $table->string('institusi', 150);
            $table->string('jenjang_jurusan', 150);
            $table->string('tahun_mulai', 10);
            $table->string('tahun_selesai', 20)->nullable();
            $table->string('nilai_ipk', 20)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hrm_pegawai_pendidikan');
        Schema::dropIfExists('hrm_pegawai_pengalaman');
    }
}
