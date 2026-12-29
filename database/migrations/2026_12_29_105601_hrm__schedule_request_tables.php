<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class HrmScheduleRequestTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hrm_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_hrm_m_pegawai')->nullable()->index();
            $table->string('hrm_m_pegawai_code', 50)->index();
            $table->string('hrm_departemen_code', 50)->nullable()->index();
            $table->char('schedule_period', 7);
            $table->date('schedule_date');
            $table->string('shift_code', 20);
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->boolean('is_off')->default(false);
            $table->enum('source', ['manual', 'import', 'request_jadwal', 'cuti_izin', 'auto_pattern'])->default('manual');
            $table->unsignedBigInteger('request_id')->nullable()->index();
            $table->string('notes', 255)->nullable();
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->timestamps();

            $table->unique(['hrm_m_pegawai_code', 'schedule_date'], 'hrm_schedules_pegawai_date_unique');
            $table->index(['schedule_period', 'schedule_date'], 'hrm_schedules_period_date_idx');
            $table->index(['schedule_period', 'hrm_departemen_code'], 'hrm_schedules_period_dept_idx');
            $table->index('shift_code', 'hrm_schedules_shift_idx');

            $table->foreign('id_hrm_m_pegawai', 'fk_hrm_schedules_pegawai_id')
                ->references('id_hrm_m_pegawai')
                ->on('hrm_master_pegawai')
                ->nullOnDelete();
        });

        Schema::create('hrm_schedule_request_settings', function (Blueprint $table) {
            $table->id();
            $table->char('target_period', 7);
            $table->dateTime('cutoff_at')->nullable();
            $table->boolean('allow_overtime_request')->default(false);
            $table->unsignedTinyInteger('max_off_days')->default(4);
            $table->boolean('is_open')->default(true);
            $table->string('notes', 255)->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique('target_period', 'hrm_req_settings_period_unique');
        });

        Schema::create('hrm_schedule_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->nullable()->index();
            $table->string('hrm_m_pegawai_code', 50)->index();
            $table->char('target_period', 7);
            $table->date('work_date');
            $table->string('shift_code', 20);
            $table->string('reason', 255)->nullable();
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected', 'cancelled'])->default('submitted');
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->dateTime('reviewed_at')->nullable();
            $table->string('review_note', 255)->nullable();
            $table->boolean('applied_to_schedule')->default(false);
            $table->timestamps();

            $table->unique(['hrm_m_pegawai_code', 'work_date'], 'hrm_req_pegawai_date_unique');
            $table->index(['target_period', 'status', 'applied_to_schedule'], 'hrm_req_period_status_apply_idx');
            $table->index(['hrm_m_pegawai_code', 'target_period', 'shift_code'], 'hrm_req_pegawai_period_shift_idx');
            $table->index('work_date', 'hrm_req_date_idx');

            $table->foreign('employee_id', 'fk_hrm_req_pegawai_id')
                ->references('id_hrm_m_pegawai')
                ->on('hrm_master_pegawai')
                ->nullOnDelete();
        });

        Schema::create('hrm_shift_codes', function (Blueprint $table) {
            $table->id();
            $table->string('shift_code', 20)->unique();
            $table->string('shift_name', 100);
            $table->string('category', 20)->default('work')->comment('work | overtime | oncall | leave | off');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->boolean('cross_midnight')->default(false);
            $table->boolean('is_off')->default(false);
            $table->string('color_bg', 20)->default('#e2e8f0');
            $table->string('color_text', 20)->default('#0f172a');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('notes', 255)->nullable();
            $table->string('created_by', 100)->nullable();
            $table->string('updated_by', 100)->nullable();
            $table->timestamps();

            $table->index(['is_active', 'sort_order'], 'idx_hrm_shift_codes_active_sort');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hrm_schedules');
        Schema::dropIfExists('hrm_schedule_requests');
        Schema::dropIfExists('hrm_schedule_request_settings');
        Schema::dropIfExists('hrm_shift_codes');
    }
}
