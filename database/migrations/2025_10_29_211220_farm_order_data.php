<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FarmOrderData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('farm_order_data', function (Blueprint $table) {
            $table->id('id_farm_order_data');
            $table->string('farm_order_data_code')->unique();
            $table->string('farm_order_data_date');
            $table->string('farm_order_data_type'); // RESEP / NON RESEP
            $table->boolean('is_posted')->default(false);
            $table->string('no_jurnal', 64)->nullable()->index();
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('farm_order_data_list', function (Blueprint $table) {
            $table->id('id_farm_order_data_list');
            $table->string('farm_order_data_list_code')->unique();
            $table->string('farm_order_data_code')->index();
            $table->string('farm_data_obat_code')->nullable()->index(); // nullable karena item RACIKAN tidak terikat ke 1 kode obat master
            $table->string('farm_order_data_list_type', 30)->default('NON_RACIK'); // NON_RACIK / RACIKAN
            $table->string('farm_order_data_list_name')->nullable(); // nama obat atau nama racikan (misal: Racikan Puyer Batuk)
            $table->string('farm_order_data_list_price');
            $table->string('farm_order_data_list_qty');
            $table->decimal('farm_order_data_list_jasa', 15, 2)->default(0); // biaya jasa racik & kemasan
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
        Schema::dropIfExists('farm_order_data');
        Schema::dropIfExists('farm_order_data_list');
    }
}
