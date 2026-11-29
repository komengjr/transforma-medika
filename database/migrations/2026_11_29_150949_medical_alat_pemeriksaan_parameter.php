<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MedicalAlatPemeriksaanParameter extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('medical_alat_pemeriksaan_parameter', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('instrument_id');
            $table->unsignedBigInteger('master_pemeriksaan_id');
            $table->unsignedBigInteger('master_parameter_id');
            $table->string('kode_parameter_alat', 60); // Kode channel/test dari alat (misal: HGB, AST, ALT)
            $table->decimal('faktor_kali', 10, 4)->default(1.0000); // Opsional konversi satuan
            $table->boolean('is_auto_sync')->default(true); // Langsung masuk saat alat running
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('instrument_id')
                ->references('instrument_id')
                ->on('medical_master_alat')
                ->onDelete('cascade');

            $table->foreign('master_pemeriksaan_id')
                ->references('id')
                ->on('medical_master_pemeriksaan')
                ->onDelete('cascade');

            $table->foreign('master_parameter_id')
                ->references('id')
                ->on('medical_master_parameter')
                ->onDelete('cascade');

            // Mencegah duplikasi mapping parameter yang sama untuk alat & pemeriksaan yang sama
            $table->unique(
                ['instrument_id', 'master_pemeriksaan_id', 'master_parameter_id'],
                'uq_alat_pemeriksaan_parameter'
            );

            $table->index(['instrument_id', 'kode_parameter_alat'], 'idx_alat_kode_param');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('medical_alat_pemeriksaan_parameter');
    }
}
