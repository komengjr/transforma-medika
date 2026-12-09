<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQcTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('qc_lab_master', function (Blueprint $table) {
            $table->id('id_qc_lab');
            $table->string('qc_lab_code', 30)->unique();
            $table->string('qc_lab_name', 150);
            $table->string('qc_lab_region', 100)->nullable();
            $table->string('qc_lab_address', 255)->nullable();
            $table->string('qc_lab_pic', 120)->nullable();
            $table->string('qc_lab_phone', 30)->nullable();
            $table->tinyInteger('qc_lab_status')->default(1); // 1 = aktif, 0 = non-aktif
            $table->timestamps();

            $table->index(['qc_lab_code', 'qc_lab_status']);
        });
        Schema::create('qc_lab_akses', function (Blueprint $table) {
            $table->id('id_qc_lab_akses');
            $table->string('userid', 60);
            $table->string('qc_lab_code', 30);
            $table->string('qc_role_lab', 30)->default('operator'); // operator | verifier | admin
            $table->boolean('can_input')->default(true);
            $table->boolean('can_verify')->default(false);
            $table->tinyInteger('status')->default(1); // 1 = aktif, 0 = non-aktif
            $table->string('updated_by', 60)->nullable();
            $table->timestamps();

            $table->unique(['userid', 'qc_lab_code'], 'uq_qc_lab_akses_user_lab');
            $table->index(['qc_lab_code', 'status'], 'idx_qc_lab_akses_lab_status');
        });
        Schema::create('qc_standar_kontrol', function (Blueprint $table) {
            $table->id('id_qc_standar');
            $table->string('qc_lab_code', 30);
            $table->string('qc_parameter_code', 40);
            $table->string('qc_parameter_name', 150);
            $table->string('qc_level', 30)->default('Level 1'); // Level 1 | Level 2 | Level 3
            $table->string('qc_lot_number', 60);
            $table->date('qc_lot_expired_at')->nullable();
            $table->string('qc_unit', 30)->nullable();
            $table->decimal('qc_target_mean', 12, 4);
            $table->decimal('qc_sd_value', 12, 4)->nullable();
            $table->decimal('qc_cv_target', 8, 4)->nullable();
            $table->decimal('qc_min_limit', 12, 4);
            $table->decimal('qc_max_limit', 12, 4);
            $table->string('qc_instrument_name', 120)->nullable();
            $table->tinyInteger('qc_standar_status')->default(1);
            $table->timestamps();

            $table->index(['qc_lab_code', 'qc_parameter_code', 'qc_lot_number'], 'idx_qc_standar_lab_param_lot');
        });
        Schema::create('qc_hasil_lab', function (Blueprint $table) {
            $table->id('id_qc_hasil');
            $table->string('qc_hasil_code', 50)->unique();
            $table->string('qc_lab_code', 30);
            $table->string('qc_run_code', 50)->nullable();
            $table->unsignedBigInteger('id_qc_standar')->nullable();
            $table->string('qc_parameter_code', 40);
            $table->string('qc_parameter_name', 150);
            $table->string('qc_level', 30)->default('Level 1');
            $table->string('qc_lot_number', 60);
            $table->string('qc_unit', 30)->nullable();
            $table->decimal('qc_target_mean', 12, 4)->nullable();
            $table->decimal('qc_min_limit', 12, 4)->nullable();
            $table->decimal('qc_max_limit', 12, 4)->nullable();
            $table->decimal('qc_result_value', 12, 4);
            $table->decimal('qc_deviation', 12, 4)->nullable(); // hasil - target
            $table->decimal('qc_z_score', 10, 4)->nullable();  // (hasil - target) / sd
            $table->string('qc_status', 30)->default('pass');   // pass | warning | out_of_range
            $table->string('qc_instrument_name', 120)->nullable();
            $table->text('qc_corrective_action')->nullable();
            $table->text('qc_notes')->nullable();
            $table->date('qc_test_date');
            $table->dateTime('qc_tested_at');
            $table->string('qc_input_by_userid', 60);
            $table->string('qc_input_by_name', 150)->nullable();
            $table->string('qc_verified_by_userid', 60)->nullable();
            $table->dateTime('qc_verified_at')->nullable();
            $table->timestamps();

            $table->index(['qc_lab_code', 'qc_test_date'], 'idx_qc_hasil_lab_date');
            $table->index(['qc_lab_code', 'qc_status'], 'idx_qc_hasil_lab_status');
            $table->index(['qc_lab_code', 'qc_parameter_code', 'qc_level', 'qc_tested_at'], 'idx_qc_hasil_series');
            $table->index('qc_run_code', 'idx_qc_hasil_run_code');
        });
        Schema::create('qc_control_sample', function (Blueprint $table) {
            $table->id('id_qc_control_sample');
            $table->string('qc_sample_code', 50)->unique();
            $table->string('qc_lab_code', 30);
            $table->string('qc_sample_name', 150);
            $table->string('qc_parameter_code', 40);
            $table->string('qc_parameter_name', 150);
            $table->string('qc_level', 30)->default('Level 1'); // Level 1 | Level 2 | Level 3
            $table->string('qc_lot_number', 60);
            $table->string('qc_manufacturer', 120)->nullable();
            $table->string('qc_instrument_name', 120)->nullable();
            $table->string('qc_unit', 30)->nullable();
            $table->decimal('qc_target_mean', 12, 4);
            $table->decimal('qc_sd_value', 12, 4)->nullable();
            $table->decimal('qc_cv_target', 8, 4)->nullable();
            $table->decimal('qc_min_limit', 12, 4);
            $table->decimal('qc_max_limit', 12, 4);
            $table->integer('qc_stock_qty')->default(0);
            $table->string('qc_stock_unit', 30)->default('Vial'); // Vial | Bottle | Pack
            $table->integer('qc_min_stock_alert')->default(2);
            $table->date('qc_received_at')->nullable();
            $table->date('qc_expired_at');
            $table->string('qc_storage_temp', 50)->nullable(); // Contoh: 2°C - 8°C
            $table->string('qc_sample_status', 30)->default('active'); // active | expiring_soon | expired | inactive
            $table->text('qc_notes')->nullable();
            $table->string('qc_created_by', 60)->nullable();
            $table->string('qc_updated_by', 60)->nullable();
            $table->timestamps();

            $table->index(['qc_lab_code', 'qc_sample_status'], 'idx_qc_sample_lab_status');
            $table->index(['qc_lab_code', 'qc_lot_number'], 'idx_qc_sample_lab_lot');
            $table->index('qc_expired_at', 'idx_qc_sample_expired');
        });
        Schema::create('qc_worklist', function (Blueprint $table) {
            $table->id('id_qc_worklist');
            $table->string('qc_worklist_code', 50)->unique();
            $table->string('qc_lab_code', 30);
            $table->unsignedBigInteger('id_qc_control_sample')->nullable();
            $table->unsignedBigInteger('id_qc_instrument')->nullable();
            $table->string('qc_instrument_code', 50)->nullable();
            $table->string('qc_parameter_code', 40);
            $table->string('qc_parameter_name', 150);
            $table->string('qc_level', 30)->default('Level 1');
            $table->string('qc_lot_number', 60);
            $table->string('qc_instrument_name', 120)->nullable();
            $table->string('qc_unit', 30)->nullable();
            $table->decimal('qc_target_mean', 12, 4)->nullable();
            $table->decimal('qc_sd_value', 12, 4)->nullable();
            $table->decimal('qc_min_limit', 12, 4)->nullable();
            $table->decimal('qc_max_limit', 12, 4)->nullable();
            $table->date('qc_schedule_date');
            $table->string('qc_shift', 30)->default('Pagi');
            $table->time('qc_due_time')->nullable();
            $table->string('qc_priority', 20)->default('normal');
            $table->string('qc_worklist_status', 30)->default('pending');
            $table->string('qc_assigned_userid', 60)->nullable();
            $table->string('qc_assigned_name', 150)->nullable();
            $table->string('qc_hasil_code', 50)->nullable();
            $table->decimal('qc_result_value', 12, 4)->nullable();
            $table->string('qc_result_status', 30)->nullable();
            $table->dateTime('qc_completed_at')->nullable();
            $table->string('qc_completed_by', 60)->nullable();
            $table->text('qc_notes')->nullable();
            $table->string('qc_created_by', 60)->nullable();
            $table->timestamps();

            $table->index(['qc_lab_code', 'qc_schedule_date'], 'idx_qc_wl_lab_date');
            $table->index(['qc_lab_code', 'qc_worklist_status'], 'idx_qc_wl_lab_status');
            $table->index(['id_qc_control_sample', 'qc_schedule_date', 'qc_shift'], 'idx_qc_wl_sample_date');
            $table->index(['qc_lab_code', 'id_qc_instrument'], 'idx_qc_wl_instrument');
        });
        Schema::create('qc_westgard_rule', function (Blueprint $table) {
            $table->id('id_westgard_rule');
            $table->string('qc_rule_code', 30);
            $table->string('qc_rule_label', 50);
            $table->string('qc_lab_code', 30);
            $table->string('qc_rule_name', 120);
            $table->string('qc_error_type', 40)->default('random'); // random | systematic | shift
            $table->string('qc_action_type', 30)->default('warning'); // warning | reject
            $table->decimal('qc_sd_threshold', 6, 2)->default(2.00);
            $table->integer('qc_consecutive_runs')->default(1);
            $table->text('qc_description');
            $table->text('qc_sop_instruction')->nullable();
            $table->tinyInteger('qc_rule_status')->default(1);
            $table->string('qc_updated_by', 60)->nullable();
            $table->timestamps();

            $table->unique(['qc_lab_code', 'qc_rule_code'], 'uq_westgard_lab_rule');
            $table->index(['qc_lab_code', 'qc_rule_status'], 'idx_westgard_lab_status');
        });
        Schema::create('qc_alat_hasil_raw', function (Blueprint $table) {
            $table->id('id_alat_hasil');
            $table->string('qc_lab_code', 30);
            $table->string('instrument_code', 50)->nullable();
            $table->string('instrument_name', 120);
            $table->string('parameter_code', 40);
            $table->string('parameter_name', 150)->nullable();
            $table->string('qc_level', 30)->nullable()->default('Level 1');
            $table->string('lot_number', 60)->nullable();
            $table->decimal('result_value', 12, 4);
            $table->string('unit', 30)->nullable();
            $table->dateTime('measured_at');
            $table->string('sync_status', 20)->default('pending')->comment('pending | imported | ignored');
            $table->string('qc_hasil_code', 50)->nullable();
            $table->dateTime('imported_at')->nullable();
            $table->string('imported_by', 60)->nullable();
            $table->timestamps();

            $table->index(['qc_lab_code', 'sync_status', 'measured_at'], 'idx_qc_alat_lab_sync');
            $table->index(['qc_lab_code', 'parameter_code', 'lot_number'], 'idx_qc_alat_param_lot');
        });
        Schema::create('qc_investigation', function (Blueprint $table) {
            $table->id('id_qc_investigation');
            $table->string('qc_inv_code', 50)->unique();
            $table->string('qc_lab_code', 30);
            $table->string('qc_hasil_code', 50)->nullable();
            $table->string('qc_parameter_code', 40);
            $table->string('qc_parameter_name', 150);
            $table->string('qc_level', 30)->default('Level 1');
            $table->string('qc_lot_number', 60)->nullable();
            $table->string('qc_instrument_name', 120)->nullable();
            $table->decimal('qc_result_value', 12, 4)->nullable();
            $table->string('qc_unit', 30)->nullable();
            $table->string('qc_triggered_rule', 50)->nullable();
            $table->string('qc_severity', 20)->default('high');
            $table->string('qc_root_cause_category', 50)->nullable();
            $table->text('qc_root_cause_detail')->nullable();
            $table->text('qc_corrective_action')->nullable();
            $table->text('qc_preventive_action')->nullable();
            $table->decimal('qc_retest_result', 12, 4)->nullable();
            $table->string('qc_retest_status', 30)->nullable();
            $table->string('qc_inv_status', 30)->default('open');
            $table->string('qc_reported_by_userid', 60)->nullable();
            $table->string('qc_reported_by_name', 150)->nullable();
            $table->string('qc_verified_by_userid', 60)->nullable();
            $table->string('qc_verified_by_name', 150)->nullable();
            $table->dateTime('qc_closed_at')->nullable();
            $table->timestamps();

            $table->index(['qc_lab_code', 'qc_inv_status'], 'idx_qc_inv_lab_status');
            $table->index('qc_hasil_code', 'idx_qc_inv_hasil_code');
        });
        Schema::create('qc_run', function (Blueprint $table) {
            $table->id('id_qc_run');
            $table->string('qc_run_code', 50)->unique();
            $table->string('qc_lab_code', 30);
            $table->date('qc_run_date');
            $table->string('qc_run_shift', 30)->default('Pagi');
            $table->integer('qc_run_number')->default(1);
            $table->string('qc_instrument_name', 120);
            $table->string('qc_operator_userid', 60)->nullable();
            $table->string('qc_operator_name', 150)->nullable();
            $table->integer('qc_total_tests')->default(0);
            $table->integer('qc_pass_count')->default(0);
            $table->integer('qc_warning_count')->default(0);
            $table->integer('qc_fail_count')->default(0);
            $table->string('qc_run_status', 30)->default('open');
            $table->text('qc_decision_notes')->nullable();
            $table->string('qc_reviewed_by_userid', 60)->nullable();
            $table->string('qc_reviewed_by_name', 150)->nullable();
            $table->dateTime('qc_reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['qc_lab_code', 'qc_run_date', 'qc_run_shift'], 'idx_qc_run_lab_date');
            $table->index(['qc_lab_code', 'qc_run_status'], 'idx_qc_run_status');
        });
        Schema::create('qc_instrument_master', function (Blueprint $table) {
            $table->id('id_qc_instrument');
            $table->string('instrument_code', 50)->unique();
            $table->string('qc_lab_code', 30);
            $table->string('instrument_name', 120);
            $table->string('instrument_brand', 100)->nullable();
            $table->string('instrument_model', 100)->nullable();
            $table->string('serial_number', 100)->nullable();
            $table->string('default_shift', 30)->default('Pagi');
            $table->time('default_due_time')->nullable()->default('08:00:00');
            $table->text('supported_parameters')->nullable();
            $table->tinyInteger('instrument_status')->default(1);
            $table->text('qc_notes')->nullable();
            $table->string('created_by', 60)->nullable();
            $table->string('updated_by', 60)->nullable();
            $table->timestamps();

            $table->index(['qc_lab_code', 'instrument_status'], 'idx_qc_inst_lab_status');
            $table->index(['qc_lab_code', 'instrument_name'], 'idx_qc_inst_lab_name');
        });
        Schema::create('qc_instrument_parameter', function (Blueprint $table) {
            $table->id('id_qc_inst_param');
            $table->unsignedBigInteger('id_qc_instrument');
            $table->string('instrument_code', 50);
            $table->string('qc_lab_code', 30);
            $table->string('qc_parameter_code', 40);
            $table->string('qc_parameter_name', 150);
            $table->string('qc_level', 30)->default('Level 1');
            $table->string('qc_unit', 30)->nullable();
            $table->decimal('qc_target_mean', 12, 4)->nullable();
            $table->decimal('qc_sd_value', 12, 4)->nullable();
            $table->decimal('qc_min_limit', 12, 4)->nullable();
            $table->decimal('qc_max_limit', 12, 4)->nullable();
            $table->string('qc_stock_unit', 30)->default('Vial');
            $table->string('qc_storage_temp', 50)->nullable()->default('2°C - 8°C');
            $table->tinyInteger('is_active')->default(1);
            $table->string('created_by', 60)->nullable();
            $table->string('updated_by', 60)->nullable();
            $table->timestamps();

            $table->unique(['id_qc_instrument', 'qc_parameter_code', 'qc_level'], 'uq_qc_inst_param_level');
            $table->index(['qc_lab_code', 'instrument_code', 'is_active'], 'idx_qc_inst_param_lab');
            $table->foreign('id_qc_instrument', 'fk_qc_inst_param_instrument')
                ->references('id_qc_instrument')
                ->on('qc_instrument_master')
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
        Schema::dropIfExists('qc_lab_master');
        Schema::dropIfExists('qc_lab_akses');
        Schema::dropIfExists('qc_standar_kontrol');
        Schema::dropIfExists('qc_hasil_lab');
        Schema::dropIfExists('qc_control_sample');
        Schema::dropIfExists('qc_worklist');
        Schema::dropIfExists('qc_westgard_rule');
        Schema::dropIfExists('qc_alat_hasil_raw');
        Schema::dropIfExists('qc_investigation');
        Schema::dropIfExists('qc_run');
        Schema::dropIfExists('qc_instrument_master');
        Schema::dropIfExists('qc_instrument_parameter');
    }
}
