<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InvMutasiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inv_mutasi_header', function (Blueprint $table) {
            $table->id('id_inv_mutasi');
            $table->string('inv_mutasi_no')->unique();
            $table->date('inv_mutasi_tgl');
            $table->string('inv_mutasi_jenis', 30)->default('MUTASI'); // MUTASI | DISPOSAL
            $table->string('asal_cabang', 100);
            $table->string('tujuan_cabang', 100)->nullable();
            $table->string('asal_location_code', 100);
            $table->string('tujuan_location_code', 100)->nullable();
            $table->string('penanggung_jawab', 150)->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status_mutasi', 30)->default('DRAFT'); // DRAFT | APPROVED | REJECTED
            $table->string('created_by', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('inv_mutasi_detail', function (Blueprint $table) {
            $table->id('id_inv_mutasi_detail');
            $table->unsignedBigInteger('id_inv_mutasi')->index();
            $table->string('inv_data_master_code')->index();
            $table->integer('qty_mutasi')->default(1);
            $table->string('kondisi_aset', 40)->default('BAIK'); // BAIK | RUSAK_RINGAN | RUSAK_BERAT
            $table->text('catatan_item')->nullable();
            $table->timestamps();

            $table->foreign('id_inv_mutasi')
                ->references('id_inv_mutasi')
                ->on('inv_mutasi_header')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_mutasi_detail');
        Schema::dropIfExists('inv_mutasi_header');
    }
}
