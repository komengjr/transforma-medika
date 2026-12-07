<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvPeminjamanTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Tabel Header Peminjaman Barang Inventaris
        Schema::create('inv_peminjaman', function (Blueprint $table) {
            $table->id('id_inv_peminjaman');
            $table->string('inv_peminjaman_code')->unique(); // Contoh: PJM-20261203-ABCDE
            $table->string('inv_peminjaman_no')->nullable(); // Nomor surat / registrasi internal jika ada
            $table->string('inv_peminjaman_title'); // Judul / agenda peminjaman
            $table->string('inv_peminjaman_type'); // Operasional, Event/Lapangan, Proyek, Darurat, dll.
            $table->string('inv_peminjaman_peminjam_nama'); // Nama peminjam
            $table->string('inv_peminjaman_peminjam_nik')->nullable(); // NIK / ID pegawai peminjam
            $table->string('inv_peminjaman_peminjam_unit')->nullable(); // Divisi / unit kerja peminjam
            $table->string('inv_peminjaman_peminjam_kontak')->nullable(); // No HP / WA / ekstensi
            $table->string('inv_location_asal_code')->nullable(); // Kode lokasi asal (inv_data_location_code)
            $table->string('inv_location_tujuan_code')->nullable(); // Kode lokasi tujuan (inv_data_location_code)
            $table->string('inv_peminjaman_lokasi_luar')->nullable(); // Jika lokasi di luar cabang/gedung
            $table->date('inv_peminjaman_tgl_pinjam'); // Tanggal mulai pinjam
            $table->time('inv_peminjaman_jam_pinjam')->nullable(); // Jam mulai pinjam
            $table->date('inv_peminjaman_tgl_kembali_rencana'); // Rencana tanggal kembali
            $table->time('inv_peminjaman_jam_kembali_rencana')->nullable(); // Rencana jam kembali
            $table->dateTime('inv_peminjaman_tgl_kembali_aktual')->nullable(); // Waktu pengembalian aktual
            $table->text('inv_peminjaman_keperluan')->nullable(); // Tujuan / keperluan peminjaman
            $table->text('inv_peminjaman_catatan')->nullable(); // Catatan tambahan
            $table->string('inv_peminjaman_status')->default('Diajukan'); // Diajukan, Disetujui, Dipinjam, Sebagian Dikembalikan, Dikembalikan, Ditolak, Dibatalkan
            $table->string('inv_peminjaman_cabang'); // Kode cabang (access_cabang)
            $table->string('inv_peminjaman_created_by')->nullable(); // User pembuat order
            $table->string('inv_peminjaman_approved_by')->nullable(); // User yang menyetujui
            $table->dateTime('inv_peminjaman_approved_at')->nullable(); // Waktu persetujuan
            $table->string('inv_peminjaman_handed_by')->nullable(); // Petugas/PIC yang menyerahkan barang
            $table->string('inv_peminjaman_returned_by')->nullable(); // Petugas/PIC yang menerima pengembalian
            $table->timestamps();

            $table->index(['inv_peminjaman_cabang', 'inv_peminjaman_status'], 'idx_pjm_cabang_status');
            $table->index('inv_peminjaman_tgl_pinjam', 'idx_pjm_tgl_pinjam');
            $table->index('inv_peminjaman_tgl_kembali_rencana', 'idx_pjm_tgl_kembali_rencana');
        });

        // 2. Tabel Detail Item Barang Yang Dipinjam & Dikembalikan
        Schema::create('inv_peminjaman_detail', function (Blueprint $table) {
            $table->id('id_inv_peminjaman_detail');
            $table->string('inv_peminjaman_code'); // Relasi ke inv_peminjaman.inv_peminjaman_code
            $table->string('inv_data_master_code'); // Relasi ke inv_data_master.inv_data_master_code
            $table->string('id_inv_data_class_code')->nullable(); // Snapshot klasifikasi barang
            $table->string('inv_data_location_code')->nullable(); // Snapshot lokasi asal barang
            $table->integer('inv_peminjaman_detail_qty')->default(1); // Jumlah unit
            $table->string('inv_peminjaman_kondisi_keluar')->default('Baik'); // Baik, Perlu Cek, Rusak Ringan
            $table->text('inv_peminjaman_catatan_keluar')->nullable(); // Catatan kondisi saat keluar
            $table->integer('inv_peminjaman_qty_kembali')->default(0); // Jumlah unit yang sudah kembali
            $table->string('inv_peminjaman_kondisi_kembali')->nullable(); // Baik, Perlu Cek, Rusak Ringan, Rusak Berat, Hilang
            $table->text('inv_peminjaman_catatan_kembali')->nullable(); // Catatan kondisi saat kembali
            $table->dateTime('inv_peminjaman_tgl_kembali_item')->nullable(); // Tanggal/jam item dikembalikan
            $table->string('inv_peminjaman_status_item')->default('Dipinjam'); // Menunggu, Dipinjam, Dikembalikan, Hilang/Rusak
            $table->timestamps();

            $table->index('inv_peminjaman_code', 'idx_pjmd_pjm_code');
            $table->index(['inv_data_master_code', 'inv_peminjaman_status_item'], 'idx_pjmd_barang_status');
        });

        // 3. Tabel Log / Riwayat Aktivitas Peminjaman
        Schema::create('inv_peminjaman_log', function (Blueprint $table) {
            $table->id('id_inv_peminjaman_log');
            $table->string('inv_peminjaman_code'); // Relasi ke inv_peminjaman.inv_peminjaman_code
            $table->string('inv_peminjaman_log_aksi'); // CREATE_ORDER, APPROVE, HANDOVER, EXTEND, RETURN_ITEM, RETURN_ALL, REJECT, CANCEL
            $table->string('inv_peminjaman_log_status_lama')->nullable();
            $table->string('inv_peminjaman_log_status_baru')->nullable();
            $table->text('inv_peminjaman_log_keterangan')->nullable();
            $table->string('inv_peminjaman_log_user')->nullable();
            $table->timestamps();

            $table->index('inv_peminjaman_code', 'idx_pjml_pjm_code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inv_peminjaman_log');
        Schema::dropIfExists('inv_peminjaman_detail');
        Schema::dropIfExists('inv_peminjaman');
    }
}
