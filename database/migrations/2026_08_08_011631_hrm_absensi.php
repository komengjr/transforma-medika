<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class HrmAbsensi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hrm_absensi', function (Blueprint $table) {
            $table->id('id_hrm_absensi');
            $table->string('hrm_absensi_code', 50)->unique();
            $table->string('hrm_m_pegawai_code', 50);
            $table->date('hrm_absensi_date');

            // Waktu Masuk & Keluar
            $table->dateTime('hrm_absensi_in')->nullable();
            $table->dateTime('hrm_absensi_out')->nullable();
            $table->string('hrm_absensi_shift_code', 50)->nullable();

            // Tracking Lokasi (GPS) & Bukti Foto
            $table->string('hrm_absensi_lat_in', 50)->nullable();
            $table->string('hrm_absensi_long_in', 50)->nullable();
            $table->string('hrm_absensi_photo_in')->nullable();
            $table->string('hrm_absensi_lat_out', 50)->nullable();
            $table->string('hrm_absensi_long_out', 50)->nullable();
            $table->string('hrm_absensi_photo_out')->nullable();

            // Kalkulasi Keterlambatan & Jam Kerja
            $table->unsignedInteger('hrm_absensi_late_minutes')->default(0);
            $table->unsignedInteger('hrm_absensi_early_leave_minutes')->default(0);
            $table->decimal('hrm_absensi_overtime_hours', 4, 2)->default(0.00);
            $table->decimal('hrm_absensi_work_hours', 4, 2)->default(0.00);

            // Status Kehadiran
            $table->enum('hrm_absensi_status', [
                'hadir',
                'terlambat',
                'dinas_luar',
                'izin',
                'sakit',
                'cuti',
                'alpa'
            ])->default('hadir');

            $table->text('hrm_absensi_notes')->nullable();

            $table->timestamps();

            // Indexing agar query cepat
            $table->index(['hrm_m_pegawai_code', 'hrm_absensi_date']);
            $table->index(['hrm_absensi_status', 'hrm_absensi_date']);
        });
        Schema::create('hrm_tasks', function (Blueprint $table) {
            $table->id('id_hrm_tasks');
            $table->string('task_code', 50)->unique();
            $table->string('task_title');
            $table->text('task_description')->nullable();

            // Pengirim & Penerima Tugas
            $table->string('created_by_pegawai_code', 50);
            $table->string('assigned_pegawai_code', 50);
            $table->string('hrm_departemen_code', 50)->nullable();

            // Kategori & Prioritas
            $table->enum('task_category', ['routine', 'project', 'work_order', 'urgent'])->default('routine');
            $table->enum('task_priority', ['low', 'medium', 'high', 'urgent'])->default('medium');

            // Estimasi & Tracking Waktu
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->dateTime('completed_at')->nullable();

            // Progress & Status
            $table->unsignedTinyInteger('task_progress')->default(0); // 0-100%
            $table->enum('status', ['pending', 'in_progress', 'review', 'completed', 'cancelled'])->default('pending');

            // Lampiran & Approval
            $table->string('attachment_file')->nullable();
            $table->string('reviewed_by_pegawai_code', 50)->nullable();
            $table->text('review_notes')->nullable();

            $table->timestamps();

            // Indexing untuk performa fungsi KPI calculateSystemScore
            $table->index(['assigned_pegawai_code', 'status']);
            $table->index(['assigned_pegawai_code', 'completed_at']);
        });
        Schema::create('hrm_m_gaji_pokok', function (Blueprint $table) {
            $table->id();
            $table->string('hrm_m_pegawai_code')->unique(); // Foreign Key
            $table->decimal('gaji_pokok', 15, 2)->default(0);

            // Tunjangan Regular
            $table->decimal('tunjangan_jabatan', 15, 2)->default(0);
            $table->decimal('tunjangan_kehadiran', 15, 2)->default(0);
            $table->decimal('tunjangan_makan_transpor', 15, 2)->default(0);
            $table->decimal('tunjangan_kinerja_kpi', 15, 2)->default(0);
            $table->decimal('tunjangan_keluarga', 15, 2)->default(0);
            $table->decimal('tunjangan_lainnya', 15, 2)->default(0);

            // Potongan Standard
            $table->decimal('potongan_bpjs_ks', 15, 2)->default(0);
            $table->decimal('potongan_bpjs_tk', 15, 2)->default(0);
            $table->decimal('potongan_pph21', 15, 2)->default(0);
            $table->decimal('potongan_pinjaman', 15, 2)->default(0);

            $table->string('nomor_rekening')->nullable();
            $table->string('nama_bank')->nullable();
            $table->timestamps();

            // Relasi ke tabel hrm_master_pegawai
            $table->foreign('hrm_m_pegawai_code')
                ->references('hrm_m_pegawai_code')
                ->on('hrm_master_pegawai')
                ->onDelete('cascade');
        });
        Schema::create('hrm_payroll_slip', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_slip')->unique();
            $table->string('hrm_m_pegawai_code');
            $table->string('periode');

            // Snapshot Penghasilan
            $table->decimal('gaji_pokok', 15, 2);
            $table->decimal('tunjangan_jabatan', 15, 2)->default(0);
            $table->decimal('tunjangan_kehadiran', 15, 2)->default(0);
            $table->decimal('tunjangan_makan_transpor', 15, 2)->default(0);
            $table->decimal('tunjangan_kinerja_kpi', 15, 2)->default(0);
            $table->decimal('tunjangan_keluarga', 15, 2)->default(0);
            $table->decimal('tunjangan_lainnya', 15, 2)->default(0);
            $table->decimal('lembur', 15, 2)->default(0);
            $table->decimal('total_bruto', 15, 2);

            // Snapshot Potongan
            $table->decimal('potongan_bpjs_ks', 15, 2)->default(0);
            $table->decimal('potongan_bpjs_tk', 15, 2)->default(0);
            $table->decimal('potongan_pph21', 15, 2)->default(0);
            $table->decimal('potongan_absensi', 15, 2)->default(0);
            $table->decimal('potongan_pinjaman', 15, 2)->default(0);
            $table->decimal('total_potongan', 15, 2);

            // Take Home Pay
            $table->decimal('gaji_bersih', 15, 2);
            $table->enum('status', ['DRAFT', 'APPROVED', 'PAID'])->default('DRAFT');
            $table->timestamps();

            $table->foreign('hrm_m_pegawai_code')
                ->references('hrm_m_pegawai_code')
                ->on('hrm_master_pegawai')
                ->onDelete('cascade');
        });
        Schema::create('hrm_komponen_gaji', function (Blueprint $table) {
            $table->id('id_komponen');
            $table->string('kode_komponen')->unique(); // contoh: GP, UM, UT, T_KESH
            $table->string('nama_komponen');          // contoh: Gaji Pokok, Uang Makan, Uang Transport
            $table->enum('tipe', ['pendapatan', 'potongan']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('hrm_departemen_komponen', function (Blueprint $table) {
            $table->id();
            $table->string('hrm_departemen_code');
            $table->unsignedBigInteger('id_komponen');
            $table->decimal('nominal_default', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('hrm_departemen_code')
                ->references('hrm_departemen_code')
                ->on('hrm_departemen')
                ->onDelete('cascade');

            $table->foreign('id_komponen')
                ->references('id_komponen')
                ->on('hrm_komponen_gaji')
                ->onDelete('cascade');
        });
        Schema::create('hrm_adjustment_absensi', function (Blueprint $table) {
            $table->id('id_hrm_adjustment_absensi');
            $table->string('hrm_adjustment_code', 50);
            $table->string('hrm_absensi_code', 50)->nullable()->default(null);
            $table->string('hrm_m_pegawai_code', 50);
            $table->date('tanggal_absensi');
            $table->enum('tipe_adjustment', [
                'input_manual',
                'koreksi_jam',
                'ubah_status',
                'lupa_absen_in',
                'lupa_absen_out',
            ])->default('koreksi_jam');
            $table->string('shift_code', 50)->nullable()->default(null);

            // Snapshot sebelum adjustment
            $table->dateTime('old_in')->nullable()->default(null);
            $table->dateTime('old_out')->nullable()->default(null);
            $table->string('old_status', 30)->nullable()->default(null);

            // Nilai baru yang diajukan
            $table->dateTime('new_in')->nullable()->default(null);
            $table->dateTime('new_out')->nullable()->default(null);
            $table->enum('new_status', [
                'hadir',
                'terlambat',
                'dinas_luar',
                'izin',
                'sakit',
                'cuti',
                'alpa',
            ])->default('hadir');
            $table->unsignedInteger('late_minutes')->default(0);
            $table->unsignedInteger('early_leave_minutes')->default(0);
            $table->decimal('overtime_hours', 4, 2)->default(0.00);
            $table->decimal('work_hours', 4, 2)->default(0.00);

            $table->text('alasan');
            $table->string('lampiran_path', 255)->nullable()->default(null);
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled',
            ])->default('pending');
            $table->text('catatan_approver')->nullable()->default(null);
            $table->string('approved_by', 100)->nullable()->default(null);
            $table->dateTime('approved_at')->nullable()->default(null);
            $table->string('created_by', 100)->nullable()->default(null);
            $table->timestamps();

            $table->unique('hrm_adjustment_code', 'uq_hrm_adjustment_code');
            $table->index(['hrm_m_pegawai_code', 'tanggal_absensi'], 'idx_adj_pegawai_tgl');
            $table->index('status', 'idx_adj_status');

            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hrm_absensi');
        Schema::dropIfExists('hrm_tasks');
        Schema::dropIfExists('hrm_m_gaji_pokok');
        Schema::dropIfExists('hrm_payroll_slip');
        Schema::dropIfExists('hrm_komponen_gaji');
        Schema::dropIfExists('hrm_departemen_komponen');
        Schema::dropIfExists('hrm_adjustment_absensi');
    }
}
