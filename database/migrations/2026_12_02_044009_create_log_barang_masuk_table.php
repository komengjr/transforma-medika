<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogBarangMasukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_barang_masuk', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id('id_log_barang_masuk');
            $table->string('no_penerimaan', 60)->unique();
            $table->date('tgl_masuk')->index();
            $table->string('gudang_code', 40)->index();
            $table->string('grn_code', 60)->nullable()->index();
            $table->string('kategori', 40)->default('FARMASI')->index();
            $table->string('sumber_unit', 120)->nullable();
            $table->string('no_referensi', 80)->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedInteger('total_item')->default(0);
            $table->decimal('total_qty', 15, 2)->default(0);
            $table->decimal('total_nilai', 18, 2)->default(0);
            $table->string('status', 30)->default('POSTED');
            $table->string('created_by', 120)->nullable();
            $table->timestamps();
        });
        Schema::create('log_barang_masuk_detail', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id('id_log_barang_masuk_detail');
            $table->unsignedBigInteger('id_log_barang_masuk')->index();
            $table->string('no_penerimaan', 60)->index();
            $table->string('gudang_code', 40)->index();
            $table->string('grn_code', 60)->nullable()->index();
            $table->string('kategori', 40)->default('FARMASI');
            $table->string('item_code', 60)->index();
            $table->string('item_name', 180);
            $table->string('satuan', 30)->default('PCS');
            $table->string('no_batch', 60)->nullable();
            $table->date('tgl_expired')->nullable();
            $table->decimal('qty_grn', 15, 2)->default(0);
            $table->decimal('qty_masuk', 15, 2)->default(0);
            $table->decimal('harga_satuan', 18, 2)->default(0);
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->timestamps();

            $table->foreign('id_log_barang_masuk')
                ->references('id_log_barang_masuk')
                ->on('log_barang_masuk')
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
        Schema::dropIfExists('log_barang_masuk');
        Schema::dropIfExists('log_barang_masuk_detail');
    }
}
