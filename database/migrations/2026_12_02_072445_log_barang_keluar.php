<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LogBarangKeluar extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_barang_keluar', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id('id_log_barang_keluar');
            $table->string('no_pengeluaran', 60)->unique();
            $table->date('tgl_keluar')->index();
            $table->string('gudang_code', 40)->index();
            $table->string('jenis_keluar', 40)->default('DISTRIBUSI_UNIT')->index();
            $table->string('unit_tujuan', 120)->nullable()->index();
            $table->string('no_referensi', 80)->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedInteger('total_item')->default(0);
            $table->decimal('total_qty', 15, 2)->default(0);
            $table->decimal('total_nilai', 18, 2)->default(0);
            $table->string('status', 30)->default('POSTED');
            $table->boolean('is_journal_posted')->default(false)->index();
            $table->string('journal_code', 60)->nullable()->index();
            $table->timestamp('journal_posted_at')->nullable();
            $table->string('journal_posted_by', 100)->nullable();
            $table->string('created_by', 120)->nullable();
            $table->timestamps();
        });

        // 2. DETAIL ITEM BARANG KELUAR GUDANG
        Schema::create('log_barang_keluar_detail', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id('id_log_barang_keluar_detail');
            $table->unsignedBigInteger('id_log_barang_keluar')->index();
            $table->string('no_pengeluaran', 60)->index();
            $table->string('gudang_code', 40)->index();
            $table->string('unit_tujuan', 120)->nullable();
            $table->string('kategori', 40)->default('FARMASI');
            $table->string('item_code', 60)->index();
            $table->string('item_name', 180);
            $table->string('satuan', 30)->default('PCS');
            $table->string('no_batch', 60)->nullable();
            $table->decimal('stok_sebelum', 15, 2)->default(0);
            $table->decimal('qty_keluar', 15, 2)->default(0);
            $table->decimal('stok_sesudah', 15, 2)->default(0);
            $table->decimal('harga_satuan', 18, 2)->default(0);
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->timestamps();

            $table->foreign('id_log_barang_keluar')
                ->references('id_log_barang_keluar')
                ->on('log_barang_keluar')
                ->onDelete('cascade');
        });

        // 3. JURNAL MUTASI LOGISTIK (BARANG MASUK & BARANG KELUAR)
        Schema::create('log_jurnal_mutasi', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id('id_jurnal');
            $table->string('journal_code', 60)->unique();
            $table->date('tgl_jurnal')->index();
            $table->string('gudang_code', 40)->index();
            $table->string('jenis_transaksi', 20)->index(); // MASUK | KELUAR | GABUNGAN
            $table->string('no_dokumen_ref', 80)->index();
            $table->string('akun_debit_kode', 30);
            $table->string('akun_debit_nama', 120);
            $table->string('akun_kredit_kode', 30);
            $table->string('akun_kredit_nama', 120);
            $table->decimal('nominal_debit', 18, 2)->default(0);
            $table->decimal('nominal_kredit', 18, 2)->default(0);
            $table->string('status_jurnal', 20)->default('POSTED')->index(); // POSTED | VOID
            $table->text('keterangan')->nullable();
            $table->string('posted_by', 100)->nullable();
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
        Schema::dropIfExists('log_jurnal_mutasi');
        Schema::dropIfExists('log_barang_keluar_detail');
        Schema::dropIfExists('log_barang_keluar');
    }
}
