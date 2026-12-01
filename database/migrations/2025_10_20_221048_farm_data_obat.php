<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FarmDataObat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('farm_data_obat', function (Blueprint $table) {
            $table->id('id_farm_data_obat');
            $table->string('farm_data_obat_code')->unique();
            $table->string('farm_data_obat_name')->index();
            $table->string('farm_data_obat_generik')->nullable();
            $table->string('farm_data_obat_cat')->nullable();
            $table->string('farm_data_obat_jenis')->nullable();
            $table->string('farm_data_obat_golongan')->nullable();
            $table->string('farm_data_obat_satuan')->nullable();
            $table->string('farm_data_obat_pabrik')->nullable();
            $table->string('farm_data_obat_gambar')->nullable();
            $table->integer('farm_data_obat_stok')->default(0);
            $table->integer('farm_data_obat_stok_minimum')->default(0);
            $table->boolean('is_active')->default(true);
            $table->text('farm_data_obat_keterangan')->nullable();
            $table->timestamps();
        });
        Schema::create('farm_data_obat_sale', function (Blueprint $table) {
            $table->id('id_farm_data_obat_sale');
            $table->string('farm_data_obat_sale_code')->unique();
            $table->string('farm_data_obat_code')->index();
            $table->string('pem_grn_token_code')->nullable();
            $table->unsignedBigInteger('penjamin_id')->nullable()->index();
            $table->unsignedBigInteger('sub_penjamin_id')->nullable()->index();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('farm_data_obat_sale_buy')->default(0);
            $table->integer('farm_data_obat_sale_sell')->default(0);
            $table->date('farm_data_obat_sale_date')->nullable();
            $table->string('farm_data_obat_sale_desc')->nullable();
            $table->timestamps();
        });
        Schema::create('farm_data_obat_exp', function (Blueprint $table) {
            $table->id('id_farm_data_obat_exp');
            $table->string('farm_data_obat_exp_code')->unique();
            $table->string('farm_data_obat_code');
            $table->string('pem_grn_token_code');
            $table->date('data_obat_tanggal_masuk');
            $table->date('data_obat_tanggal_exp');
            $table->integer('data_obat_stok');
            $table->string('data_obat_rak');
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
        Schema::dropIfExists('farm_data_obat');
        Schema::dropIfExists('farm_data_obat_sale');
        Schema::dropIfExists('farm_data_obat_exp');
    }
}
