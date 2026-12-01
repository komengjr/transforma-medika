<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFarmasiProcurementTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('farm_supplier', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->string('farm_supplier_code', 30)->unique();
            $table->string('farm_supplier_name', 150);
            $table->string('farm_supplier_npwp', 40)->nullable();
            $table->string('farm_supplier_phone', 30)->nullable();
            $table->string('farm_supplier_email', 100)->nullable();
            $table->text('farm_supplier_address')->nullable();
            $table->boolean('farm_supplier_status')->default(true)->comment('1=Aktif, 0=Nonaktif');
            $table->timestamps();
        });
        // 2. HEADER PURCHASE ORDER (PO)
        Schema::create('farm_purchase_order', function (Blueprint $table) {
            $table->id('id_po');
            $table->string('farm_po_code', 40)->unique()->comment('Nomor PO, misal PO-20261130-001');
            $table->date('farm_po_date')->index();
            $table->string('farm_supplier_code', 30)->nullable();
            $table->string('farm_supplier_name', 150);
            $table->string('farm_po_petugas', 100);
            $table->decimal('farm_po_subtotal', 15, 2)->default(0);
            $table->decimal('farm_po_ppn', 15, 2)->default(0);
            $table->decimal('farm_po_grand_total', 15, 2)->default(0);
            $table->enum('farm_po_status', [
                'DRAFT',
                'APPROVED',
                'PARTIAL_RECEIVED',
                'RECEIVED',
                'CANCELLED'
            ])->default('APPROVED')->index();
            $table->text('farm_po_note')->nullable();
            $table->string('created_by', 50)->nullable();
            $table->timestamps();
        });
        // 3. DETAIL ITEM PURCHASE ORDER (PO)
        Schema::create('farm_purchase_order_detail', function (Blueprint $table) {
            $table->id('id_po_detail');
            $table->string('farm_po_code', 40);
            $table->string('farm_data_obat_code', 50)->index();
            $table->string('farm_data_obat_name', 150);
            $table->integer('farm_po_qty_order')->default(0);
            $table->integer('farm_po_qty_received')->default(0)->comment('Akumulasi qty yang sudah diterima');
            $table->string('farm_po_satuan', 30)->nullable()->default('PCS');
            $table->decimal('farm_po_harga_satuan', 15, 2)->default(0);
            $table->decimal('farm_po_subtotal', 15, 2)->default(0);
            $table->date('farm_po_est_exp_date')->nullable();
            $table->timestamps();

            $table->foreign('farm_po_code', 'fk_pod_po_code')
                ->references('farm_po_code')
                ->on('farm_purchase_order')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
        // 4. HEADER PENERIMAAN BARANG (GOOD RECEIPT / GRN)
        Schema::create('farm_penerimaan_barang', function (Blueprint $table) {
            $table->id('id_penerimaan');
            $table->string('farm_grn_code', 40)->unique()->comment('Nomor Penerimaan, misal GRN-20261130-001');
            $table->string('farm_po_code', 40)->index()->comment('Referensi Nomor PO');
            $table->string('farm_grn_no_faktur', 60)->nullable()->comment('No Faktur / Surat Jalan Supplier');
            $table->date('farm_grn_date')->index();
            $table->string('farm_supplier_name', 150);
            $table->string('farm_grn_penerima', 100);
            $table->string('farm_gudang_code', 30)->default('GDG-UTAMA');
            $table->enum('farm_grn_status', ['POSTED', 'VOID'])->default('POSTED');
            $table->text('farm_grn_note')->nullable();
            $table->string('created_by', 50)->nullable();
            $table->timestamps();
        });
        // 5. DETAIL PENERIMAAN BARANG (PER BATCH & EXPIRED DATE)
        Schema::create('farm_penerimaan_barang_detail', function (Blueprint $table) {
            $table->id('id_grn_detail');
            $table->string('farm_grn_code', 40);
            $table->string('farm_data_obat_code', 50)->index();
            $table->string('farm_data_obat_name', 150);
            $table->string('farm_grn_batch_no', 50)->comment('Nomor Batch Kemasan');
            $table->date('farm_grn_exp_date')->comment('Tanggal Kadaluarsa Aktual');
            $table->integer('farm_grn_qty_po')->default(0);
            $table->integer('farm_grn_qty_terima')->default(0);
            $table->string('farm_grn_satuan', 30)->default('PCS');
            $table->decimal('farm_grn_harga_beli', 15, 2)->default(0);
            $table->decimal('farm_grn_subtotal', 15, 2)->default(0);
            $table->string('farm_grn_kondisi', 100)->nullable()->default('BAIK');
            $table->timestamps();

            $table->foreign('farm_grn_code', 'fk_grnd_code')
                ->references('farm_grn_code')
                ->on('farm_penerimaan_barang')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
        // 6. STOK GUDANG AKTIF PER BATCH (FEFO - First Expired First Out)
        Schema::create('farm_gudang_stok', function (Blueprint $table) {
            $table->id('id_gudang_stok');
            $table->string('farm_gudang_code', 30)->default('GDG-UTAMA');
            $table->string('farm_data_obat_code', 50)->index();
            $table->string('farm_batch_no', 50);
            $table->date('farm_exp_date')->index();
            $table->integer('farm_stok_qty')->default(0);
            $table->decimal('farm_harga_beli_terakhir', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(
                ['farm_gudang_code', 'farm_data_obat_code', 'farm_batch_no', 'farm_exp_date'],
                'uk_gudang_obat_batch_exp'
            );
        });
        // 7. KARTU STOK / MUTASI LOG GUDANG (AUDIT TRAIL)
        Schema::create('farm_gudang_mutasi', function (Blueprint $table) {
            $table->id('id_mutasi');
            $table->string('farm_gudang_code', 30)->default('GDG-UTAMA');
            $table->string('farm_data_obat_code', 50)->index();
            $table->string('farm_batch_no', 50)->nullable();
            $table->date('farm_exp_date')->nullable();
            $table->enum('farm_mutasi_jenis', [
                'MASUK_PO',
                'KELUAR_RESEP',
                'KELUAR_NON_RESEP',
                'RETUR_SUPPLIER',
                'STOK_OPNAME'
            ]);
            $table->string('farm_mutasi_ref_code', 40)->index()->comment('No GRN / No Nota / No Opname');
            $table->integer('farm_stok_awal')->default(0);
            $table->integer('farm_qty_masuk')->default(0);
            $table->integer('farm_qty_keluar')->default(0);
            $table->integer('farm_stok_akhir')->default(0);
            $table->string('farm_mutasi_keterangan', 255)->nullable();
            $table->string('created_by', 50)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
        Schema::create('farm_faktur_pembelian', function (Blueprint $table) {
            $table->id('id_faktur');
            $table->string('farm_faktur_code', 50)->unique()->comment('Nomor Faktur Supplier / Internal');
            $table->string('farm_grn_code', 40)->index()->comment('Referensi Nomor GRN Penerimaan');
            $table->string('farm_po_code', 40)->nullable()->index()->comment('Referensi Nomor PO');
            $table->string('farm_supplier_name', 150)->index();
            $table->date('farm_faktur_date')->index();
            $table->date('farm_faktur_due_date')->nullable()->index()->comment('Tanggal Jatuh Tempo (TOP)');
            $table->integer('farm_faktur_top_days')->default(30)->comment('Termin hari jatuh tempo');
            $table->decimal('farm_faktur_subtotal', 15, 2)->default(0);
            $table->decimal('farm_faktur_diskon', 15, 2)->default(0);
            $table->decimal('farm_faktur_ppn', 15, 2)->default(0);
            $table->decimal('farm_faktur_grand_total', 15, 2)->default(0);
            $table->decimal('farm_faktur_dibayar', 15, 2)->default(0);
            $table->decimal('farm_faktur_sisa', 15, 2)->default(0);
            $table->enum('farm_faktur_status', ['UNPAID', 'PARTIAL_PAID', 'PAID', 'CANCELLED'])->default('UNPAID')->index();
            $table->string('farm_faktur_petugas', 100)->nullable();
            $table->text('farm_faktur_note')->nullable();
            $table->string('created_by', 50)->nullable();
            $table->timestamps();
        });
        // 2. DETAIL ITEM FAKTUR PEMBELIAN
        Schema::create('farm_faktur_pembelian_detail', function (Blueprint $table) {
            $table->id('id_faktur_detail');
            $table->string('farm_faktur_code', 50);
            $table->string('farm_grn_code', 40)->index();
            $table->string('farm_data_obat_code', 50)->index();
            $table->string('farm_data_obat_name', 150);
            $table->string('farm_grn_batch_no', 50)->nullable();
            $table->date('farm_grn_exp_date')->nullable();
            $table->integer('farm_faktur_qty')->default(0);
            $table->string('farm_faktur_satuan', 30)->default('PCS');
            $table->decimal('farm_faktur_harga_satuan', 15, 2)->default(0);
            $table->decimal('farm_faktur_diskon_item', 15, 2)->default(0);
            $table->decimal('farm_faktur_subtotal', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('farm_faktur_code', 'fk_fkd_faktur_code')
                ->references('farm_faktur_code')
                ->on('farm_faktur_pembelian')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
        // 3. HEADER PEMBAYARAN FAKTUR (AP PAYMENT)
        Schema::create('farm_pembayaran_faktur', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->string('farm_bayar_code', 50)->unique()->comment('No Bukti Bayar, misal PAY-20261130-001');
            $table->date('farm_bayar_date')->index();
            $table->string('farm_supplier_name', 150)->index();
            $table->enum('farm_bayar_metode', ['TRANSFER_BANK', 'VIRTUAL_ACCOUNT', 'QRIS', 'CASH', 'GIRO_CEK'])->default('TRANSFER_BANK');
            $table->string('farm_bayar_akun_kas', 100)->nullable()->comment('Rekening / Kas sumber pembayaran');
            $table->string('farm_bayar_ref_no', 100)->nullable()->comment('No Referensi Bank / Bukti Transfer');
            $table->decimal('farm_bayar_total', 15, 2)->default(0);
            $table->string('farm_bayar_petugas', 100)->nullable();
            $table->text('farm_bayar_note')->nullable();
            $table->string('created_by', 50)->nullable();
            $table->timestamps();
        });
        // 4. RINCIAN ALOKASI PEMBAYARAN PER FAKTUR
        Schema::create('farm_pembayaran_faktur_detail', function (Blueprint $table) {
            $table->id('id_bayar_detail');
            $table->string('farm_bayar_code', 50);
            $table->string('farm_faktur_code', 50)->index();
            $table->decimal('farm_nominal_bayar', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('farm_bayar_code', 'fk_byd_bayar_code')
                ->references('farm_bayar_code')
                ->on('farm_pembayaran_faktur')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
        // 1. HEADER JURNAL UMUM KEUANGAN FARMASI
        Schema::create('farm_jurnal_umum', function (Blueprint $table) {
            $table->id('id_jurnal');
            $table->string('farm_jurnal_code', 50)->unique()->comment('No Jurnal, misal JRN-20261130-001');
            $table->date('farm_jurnal_date')->index();
            $table->enum('farm_jurnal_tipe', [
                'FAKTUR_BELI',
                'BAYAR_FAKTUR',
                'GRN_MASUK',
                'PENJUALAN',
                'PENYESUAIAN'
            ])->default('BAYAR_FAKTUR')->index();
            $table->string('farm_jurnal_ref_code', 50)->index()->comment('No Faktur / No Bayar / No GRN');
            $table->string('farm_jurnal_deskripsi', 255);
            $table->decimal('farm_total_debit', 15, 2)->default(0);
            $table->decimal('farm_total_kredit', 15, 2)->default(0);
            $table->enum('farm_jurnal_status', ['POSTED', 'VOID'])->default('POSTED');
            $table->string('created_by', 100)->nullable();
            $table->timestamps();
        });

        // 2. DETAIL BARIS JURNAL (DEBIT & KREDIT)
        Schema::create('farm_jurnal_detail', function (Blueprint $table) {
            $table->id('id_jurnal_detail');
            $table->string('farm_jurnal_code', 50);
            $table->string('farm_akun_code', 40)->index()->comment('Kode Akun COA, misal 2110, 1110');
            $table->string('farm_akun_name', 150);
            $table->enum('farm_posisi', ['DEBIT', 'KREDIT']);
            $table->decimal('farm_nominal', 15, 2)->default(0);
            $table->string('farm_keterangan', 255)->nullable();
            $table->timestamps();

            $table->foreign('farm_jurnal_code', 'fk_jrd_jurnal_code')
                ->references('farm_jurnal_code')
                ->on('farm_jurnal_umum')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
        Schema::create('farm_order_data_racikan_detail', function (Blueprint $table) {
            $table->bigIncrements('id_racikan_detail');
            $table->string('farm_order_data_racikan_detail_code', 64)->unique('uq_fod_racikan_detail_code');
            $table->string('farm_order_data_list_code', 64)->index();
            $table->string('farm_order_data_code', 64)->index();
            $table->string('farm_data_obat_code', 64)->index();
            $table->integer('qty_total')->default(1);
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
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
        Schema::dropIfExists('farm_gudang_mutasi');
        Schema::dropIfExists('farm_gudang_stok');
        Schema::dropIfExists('farm_penerimaan_barang_detail');
        Schema::dropIfExists('farm_penerimaan_barang');
        Schema::dropIfExists('farm_purchase_order_detail');
        Schema::dropIfExists('farm_purchase_order');
        Schema::dropIfExists('farm_supplier');
        Schema::dropIfExists('farm_pembayaran_faktur_detail');
        Schema::dropIfExists('farm_pembayaran_faktur');
        Schema::dropIfExists('farm_faktur_pembelian_detail');
        Schema::dropIfExists('farm_faktur_pembelian');
        Schema::dropIfExists('farm_jurnal_detail');
        Schema::dropIfExists('farm_jurnal_umum');
        Schema::dropIfExists('farm_order_data_racikan_detail');
    }
}
