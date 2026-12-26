<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTableSatuSehat extends Migration
{
    private string $charset = 'utf8mb4';
    private string $collation = 'utf8mb4_unicode_ci';

    public function up()
    {
        // 1. Konfigurasi Kredensial & Token OAuth2 SATUSEHAT per Cabang/Faskes
        if (!Schema::hasTable('ss_config')) {
            Schema::create('ss_config', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_config');
                $table->string('ss_faskes_code', 30)->unique();
                $table->string('ss_faskes_name', 150);
                $table->string('ss_environment', 20)->default('staging'); // staging | production
                $table->string('ss_organization_id', 100);
                $table->string('ss_client_id', 255);
                $table->text('ss_client_secret');
                $table->string('ss_auth_url', 255)->default('https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1');
                $table->string('ss_base_url', 255)->default('https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1');
                $table->string('ss_consent_url', 255)->default('https://api-satusehat-stg.dto.kemkes.go.id/consent/v1');
                $table->text('ss_access_token')->nullable();
                $table->dateTime('ss_token_expired_at')->nullable();
                $table->tinyInteger('ss_status')->default(1);
                $table->timestamps();
            });
        }

        // 2. Mapping Struktur Organisasi / Departemen / Unit Internal -> FHIR Organization
        if (!Schema::hasTable('ss_organization')) {
            Schema::create('ss_organization', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_org');
                $table->string('ss_faskes_code', 30);
                $table->string('internal_unit_code', 50);
                $table->string('internal_unit_name', 150);
                $table->string('ihs_organization_id', 100)->nullable();
                $table->string('part_of_ihs_id', 100)->nullable(); // Induk Organization ID
                $table->string('org_type_code', 30)->default('dept'); // dept | prov | team
                $table->tinyInteger('sync_status')->default(0); // 0=belum sync, 1=synced
                $table->dateTime('last_synced_at')->nullable();
                $table->timestamps();

                $table->unique(['ss_faskes_code', 'internal_unit_code'], 'uq_ss_org_unit');
                $table->index('ihs_organization_id', 'idx_ss_org_ihs');
            });
        }

        // 3. Mapping Ruangan / Poli / Bed -> FHIR Location
        if (!Schema::hasTable('ss_location')) {
            Schema::create('ss_location', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_location');
                $table->string('ss_faskes_code', 30);
                $table->string('internal_room_code', 50);
                $table->string('internal_room_name', 150);
                $table->string('internal_unit_code', 50)->nullable();
                $table->string('ihs_location_id', 100)->nullable();
                $table->string('managing_org_ihs_id', 100)->nullable();
                $table->string('physical_type_code', 30)->default('ro'); // ro=Room, wa=Ward, bd=Bed
                $table->decimal('longitude', 11, 8)->nullable();
                $table->decimal('latitude', 10, 8)->nullable();
                $table->tinyInteger('sync_status')->default(0);
                $table->dateTime('last_synced_at')->nullable();
                $table->timestamps();

                $table->unique(['ss_faskes_code', 'internal_room_code'], 'uq_ss_loc_room');
                $table->index('ihs_location_id', 'idx_ss_loc_ihs');
            });
        }

        // 4. Mapping Tenaga Kesehatan / Dokter (NIK -> IHS Practitioner ID)
        if (!Schema::hasTable('ss_practitioner')) {
            Schema::create('ss_practitioner', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_practitioner');
                $table->string('internal_doctor_code', 50)->unique();
                $table->string('doctor_name', 150);
                $table->string('nik', 20)->index();
                $table->string('str_number', 50)->nullable();
                $table->string('ihs_practitioner_id', 100)->nullable()->index();
                $table->tinyInteger('sync_status')->default(0); // 0=belum ditemukan, 1=valid IHS
                $table->dateTime('last_synced_at')->nullable();
                $table->timestamps();
            });
        }

        // 5. Mapping Pasien (NIK / No RM -> IHS Patient ID & Status Informed Consent)
        if (!Schema::hasTable('ss_patient')) {
            Schema::create('ss_patient', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_patient');
                $table->string('no_rm', 50)->unique();
                $table->string('patient_name', 150);
                $table->string('nik', 20)->nullable()->index();
                $table->string('ihs_patient_id', 100)->nullable()->index();
                $table->string('consent_status', 30)->default('pending'); // pending | opt-in | opt-out
                $table->dateTime('consent_updated_at')->nullable();
                $table->tinyInteger('sync_status')->default(0);
                $table->dateTime('last_synced_at')->nullable();
                $table->timestamps();
            });
        }

        // 6. Mapping Master Tindakan / Lab / Obat ke Terminologi Standar (LOINC, SNOMED, KFA, ICD-10)
        if (!Schema::hasTable('ss_terminology_map')) {
            Schema::create('ss_terminology_map', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_term');
                $table->string('domain_type', 30); // lab_loinc | rad_loinc | procedure_icd9 | medication_kfa | specimen_snomed
                $table->string('internal_item_code', 60);
                $table->string('internal_item_name', 200);
                $table->string('standard_system', 150); // http://loinc.org | http://sys-ids.kemkes.go.id/kfa
                $table->string('standard_code', 60);
                $table->string('standard_display', 255);
                $table->tinyInteger('is_active')->default(1);
                $table->timestamps();

                $table->unique(['domain_type', 'internal_item_code'], 'uq_ss_term_domain_item');
                $table->index('standard_code', 'idx_ss_term_std_code');
            });
        }

        // 7. Episode Perawatan Pasien -> FHIR EpisodeOfCare
        if (!Schema::hasTable('ss_episode_of_care')) {
            Schema::create('ss_episode_of_care', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_episode');
                $table->string('ss_faskes_code', 30);
                $table->string('episode_code', 60)->unique();
                $table->string('no_rm', 50)->index();
                $table->string('ihs_patient_id', 100)->nullable()->index();
                $table->string('ihs_practitioner_id', 100)->nullable();
                $table->string('ihs_episode_id', 100)->nullable()->index(); // UUID balikan dari SATUSEHAT
                $table->string('episode_status', 30)->default('active'); // planned | waitlist | active | onhold | finished | cancelled
                $table->string('episode_type_code', 40)->nullable();
                $table->string('episode_type_display', 200)->nullable();
                $table->dateTime('period_start');
                $table->dateTime('period_end')->nullable();
                $table->string('sync_status', 20)->default('pending'); // pending | queued | success | failed
                $table->integer('retry_count')->default(0);
                $table->text('last_error_message')->nullable();
                $table->dateTime('synced_at')->nullable();
                $table->timestamps();

                $table->index(['ss_faskes_code', 'sync_status', 'period_start'], 'idx_ss_ep_faskes_status');
            });
        }

        // 8. Header Kunjungan Pasien -> FHIR Encounter
        if (!Schema::hasTable('ss_encounter')) {
            Schema::create('ss_encounter', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_encounter');
                $table->string('ss_faskes_code', 30);
                $table->string('no_registrasi', 60)->unique();
                $table->string('episode_code', 60)->nullable()->index();
                $table->string('no_rm', 50)->index();
                $table->string('ihs_patient_id', 100)->nullable();
                $table->string('ihs_practitioner_id', 100)->nullable();
                $table->string('ihs_location_id', 100)->nullable();
                $table->string('ihs_encounter_id', 100)->nullable()->index(); // UUID balikan dari SATUSEHAT
                $table->string('encounter_class', 20)->default('AMB'); // AMB (Rawat Jalan) | IMP (Rawat Inap) | EMER (IGD)
                $table->string('encounter_status', 30)->default('arrived'); // arrived | in-progress | finished | cancelled
                $table->dateTime('period_start');
                $table->dateTime('period_end')->nullable();
                $table->string('sync_status', 20)->default('pending'); // pending | queued | success | failed
                $table->integer('retry_count')->default(0);
                $table->text('last_error_message')->nullable();
                $table->dateTime('synced_at')->nullable();
                $table->timestamps();

                $table->index(['ss_faskes_code', 'sync_status', 'period_start'], 'idx_ss_enc_faskes_status');
            });
        }

        // 9. Detail Resource Klinis per Kunjungan (Condition, Observation, Procedure, MedicationRequest, DiagnosticReport)
        if (!Schema::hasTable('ss_clinical_resource')) {
            Schema::create('ss_clinical_resource', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_resource');
                $table->string('ss_faskes_code', 30);
                $table->string('no_registrasi', 60)->index();
                $table->string('ihs_encounter_id', 100)->nullable();
                $table->string('resource_type', 40); // Condition | Observation | Procedure | MedicationRequest | ServiceRequest | Specimen | DiagnosticReport
                $table->string('internal_ref_id', 80); // ID tabel asal (misal ID diagnosa, ID TTV, ID hasil lab)
                $table->string('ihs_resource_id', 100)->nullable()->index();
                $table->string('code_system', 150)->nullable();
                $table->string('code_value', 60)->nullable(); // Kode ICD-10 / LOINC / KFA
                $table->string('code_display', 255)->nullable();
                $table->longText('payload_json')->nullable();
                $table->string('sync_status', 20)->default('pending'); // pending | success | failed | skipped
                $table->integer('retry_count')->default(0);
                $table->text('last_error_message')->nullable();
                $table->dateTime('synced_at')->nullable();
                $table->timestamps();

                $table->index(['no_registrasi', 'resource_type'], 'idx_ss_res_reg_type');
                $table->index(['sync_status', 'resource_type'], 'idx_ss_res_status_type');
                $table->index(['resource_type', 'internal_ref_id'], 'idx_ss_res_internal_ref');
            });
        }

        // 10. Antrean Job Pengiriman Asinkron (Queue Worker)
        if (!Schema::hasTable('ss_sync_queue')) {
            Schema::create('ss_sync_queue', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_queue');
                $table->string('ss_faskes_code', 30);
                $table->string('no_registrasi', 60)->index();
                $table->string('resource_type', 40);
                $table->unsignedBigInteger('target_record_id');
                $table->tinyInteger('priority')->default(5); // 1=Encounter (tertinggi), 2=Condition, dst.
                $table->string('queue_status', 20)->default('waiting'); // waiting | processing | completed | dead
                $table->integer('attempts')->default(0);
                $table->dateTime('available_at')->nullable();
                $table->text('error_log')->nullable();
                $table->timestamps();

                $table->index(['queue_status', 'priority', 'available_at'], 'idx_ss_queue_worker');
            });
        }

        // 11. Antrean Asesmen & Rencana Klinik (ClinicalImpression, CarePlan, ServiceRequest)
        if (!Schema::hasTable('ss_asesmen_rencana_klinik')) {
            Schema::create('ss_asesmen_rencana_klinik', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->bigIncrements('id_ss_resource');
                $table->string('no_registrasi', 64);
                $table->string('ss_faskes_code', 30)->nullable();
                $table->string('resource_type', 40);
                $table->string('code_value', 64);
                $table->string('code_display', 255);
                $table->longText('payload_json')->nullable();
                $table->longText('response_json')->nullable();
                $table->string('satusehat_id', 100)->nullable()->index();
                $table->string('sync_status', 20)->default('pending');
                $table->text('last_error_message')->nullable();
                $table->dateTime('synced_at')->nullable();
                $table->timestamps();

                $table->index('no_registrasi', 'idx_arkl_no_reg');
                $table->index('sync_status', 'idx_arkl_sync_status');
                $table->index(['ss_faskes_code', 'resource_type', 'sync_status'], 'idx_arkl_faskes_type_status');
            });
        }

        // 12. Log Audit Request & Response HTTP API SATUSEHAT
        if (!Schema::hasTable('ss_api_log')) {
            Schema::create('ss_api_log', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->id('id_ss_log');
                $table->string('ss_faskes_code', 30);
                $table->string('no_registrasi', 60)->nullable()->index();
                $table->string('resource_type', 40);
                $table->string('http_method', 10); // POST | PUT | GET | PATCH
                $table->string('endpoint_url', 255);
                $table->integer('http_status_code')->nullable(); // 200 | 201 | 400 | 401 | 422 | 500
                $table->longText('request_payload')->nullable();
                $table->longText('response_payload')->nullable();
                $table->integer('duration_ms')->nullable();
                $table->string('triggered_by', 60)->nullable(); // cron | user_id
                $table->timestamps();

                $table->index(['ss_faskes_code', 'http_status_code', 'created_at'], 'idx_ss_log_status_date');
            });
        }

        // 13. Master Referensi ICD-10
        if (!Schema::hasTable('medical_master_icd10')) {
            Schema::create('medical_master_icd10', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->bigIncrements('id_icd10');
                $table->string('icd10_code', 16)->comment('Kode ICD-10 terformat, misal A09, E11.9, J06.9');
                $table->string('icd10_code_nodot', 16)->comment('Kode tanpa titik untuk pencarian cepat, misal E119');
                $table->string('icd10_display', 255)->comment('Deskripsi resmi ICD-10 (English/standar)');
                $table->string('icd10_display_id', 255)->nullable()->comment('Terjemahan / istilah bahasa Indonesia (opsional)');
                $table->string('chapter_code', 16)->nullable()->comment('Kode Bab ICD-10, misal I, IV, X');
                $table->string('chapter_name', 255)->nullable()->comment('Nama Bab ICD-10');
                $table->string('block_code', 24)->nullable()->comment('Kode Blok ICD-10, misal J00-J99');
                $table->string('block_name', 255)->nullable()->comment('Nama Blok ICD-10');
                $table->string('category_code', 16)->nullable()->comment('Kode kategori 3 karakter, misal E11, J06');
                $table->boolean('is_billable')->default(1)->comment('1 = layak dipakai sebagai kode diagnosa leaf/spesifik, 0 = header/grup saja');
                $table->boolean('is_active')->default(1)->comment('1 = aktif, 0 = nonaktif');
                $table->timestamps();

                $table->unique('icd10_code', 'uq_medical_master_icd10_code');
                $table->index('icd10_code_nodot', 'idx_icd10_code_nodot');
                $table->index('category_code', 'idx_icd10_category_code');
                $table->index(['is_active', 'is_billable'], 'idx_icd10_active_billable');
            });

            if (DB::getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE `medical_master_icd10` ADD FULLTEXT `ft_icd10_display` (`icd10_display`, `icd10_display_id`)');
            }
        }
        // 14. Master Referensi ICD-9-CM (Prosedur / Tindakan Medis)
        if (!Schema::hasTable('medical_master_icd9')) {
            Schema::create('medical_master_icd9', function (Blueprint $table) {
                $table->charset = $this->charset;
                $table->collation = $this->collation;

                $table->bigIncrements('id_icd9');
                $table->string('icd9_code', 16)->comment('Kode ICD-9-CM terformat, misal 89.03, 93.54, 45.13');
                $table->string('icd9_code_nodot', 16)->comment('Kode tanpa titik untuk pencarian cepat, misal 8903');
                $table->string('icd9_display', 255)->comment('Deskripsi resmi ICD-9-CM (English/standar)');
                $table->string('icd9_display_id', 255)->nullable()->comment('Terjemahan / istilah bahasa Indonesia (opsional)');
                $table->string('chapter_code', 16)->nullable()->comment('Kode Bab / Section ICD-9-CM, misal 00-99');
                $table->string('chapter_name', 255)->nullable()->comment('Nama Bab / Section ICD-9-CM');
                $table->string('category_code', 16)->nullable()->comment('Kode kategori 2 digit, misal 89, 93');
                $table->boolean('is_billable')->default(1)->comment('1 = layak dipakai sebagai kode tindakan leaf/spesifik, 0 = header/grup saja');
                $table->boolean('is_active')->default(1)->comment('1 = aktif, 0 = nonaktif');
                $table->timestamps();

                $table->unique('icd9_code', 'uq_medical_master_icd9_code');
                $table->index('icd9_code_nodot', 'idx_icd9_code_nodot');
                $table->index('category_code', 'idx_icd9_category_code');
                $table->index(['is_active', 'is_billable'], 'idx_icd9_active_billable');
            });

            if (DB::getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE `medical_master_icd9` ADD FULLTEXT `ft_icd9_display` (`icd9_display`, `icd9_display_id`)');
            }
        }
        if (!Schema::hasTable('ss_resume_medis')) {
            Schema::create('ss_resume_medis', function (Blueprint $table) {
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';

                $table->bigIncrements('id_ss_resume');
                $table->string('no_registrasi', 64)->unique();
                $table->string('ss_faskes_code', 30)->nullable();
                $table->string('resource_type', 40)->default('Composition'); // Composition | Bundle
                $table->string('composition_status', 30)->default('final'); // preliminary | final | amended | entered-in-error
                $table->string('title', 255)->default('Resume Medis Pasien');
                $table->string('discharge_disposition', 100)->nullable(); // home | transfer | expired | etc.
                $table->text('chief_complaint')->nullable();
                $table->text('clinical_summary')->nullable();
                $table->text('diagnosis_summary')->nullable();
                $table->text('procedure_summary')->nullable();
                $table->text('medication_summary')->nullable();
                $table->text('discharge_instruction')->nullable();
                $table->longText('payload_json')->nullable();
                $table->longText('response_json')->nullable();
                $table->string('satusehat_id', 100)->nullable()->index();
                $table->string('sync_status', 20)->default('pending'); // pending | success | failed
                $table->text('last_error_message')->nullable();
                $table->dateTime('synced_at')->nullable();
                $table->timestamps();

                $table->index(['ss_faskes_code', 'sync_status'], 'idx_rm_faskes_status');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('medical_master_icd10');
        Schema::dropIfExists('ss_api_log');
        Schema::dropIfExists('ss_asesmen_rencana_klinik');
        Schema::dropIfExists('ss_sync_queue');
        Schema::dropIfExists('ss_clinical_resource');
        Schema::dropIfExists('ss_encounter');
        Schema::dropIfExists('ss_episode_of_care');
        Schema::dropIfExists('ss_terminology_map');
        Schema::dropIfExists('ss_patient');
        Schema::dropIfExists('ss_practitioner');
        Schema::dropIfExists('ss_location');
        Schema::dropIfExists('ss_organization');
        Schema::dropIfExists('ss_config');
        Schema::dropIfExists('medical_master_icd9');
        Schema::dropIfExists('ss_resume_medis');
    }
}
