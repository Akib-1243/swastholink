<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Wave 6 of the tables designed in docs/database/data-dictionary.json.
 *
 * 20 tables: consultation_fees, waitlist_entries, questionnaires, questionnaire_items, questionnaire_responses, questionnaire_answers, health_profiles, family_health_histories, health_goals, health_data_sources, medication_statements, medication_reminders, medication_intake_logs, immunization_recommendations, patient_alerts, blood_donors, policy_acceptances, notification_templates, search_synonyms, provider_insurance_acceptances.
 *
 * Columns, types, nullability, defaults and foreign keys come from the design.
 * CHECK constraints, partial unique indexes, exclusion constraints, arrays and
 * append-only triggers are Postgres-only, so they are guarded; the test suite
 * runs on SQLite.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
            DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');
        }

        Schema::create('consultation_fees', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('schedule_id')->constrained('schedules')->restrictOnDelete();
            $table->string('visit_type', 16);
            $table->bigInteger('amount_minor');
            $table->char('currency', 3)->default('BDT');
            $table->smallInteger('follow_up_valid_days')->nullable();
            $table->timestampTz('effective_from');
            $table->timestampTz('effective_until')->nullable();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['schedule_id', 'visit_type', 'effective_from']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE consultation_fees ADD CONSTRAINT consultation_fees_visit_type_enum CHECK (visit_type IN ('first', 'follow_up', 'report_review'))");
            // Exclusion: no overlapping (schedule_id, visit_type) periods
            DB::statement("ALTER TABLE consultation_fees ADD CONSTRAINT consultation_fees_no_overlap EXCLUDE USING gist ((COALESCE(schedule_id::text, '')) WITH =, (COALESCE(visit_type::text, '')) WITH =, tstzrange(effective_from, effective_until) WITH &&)");
        }

        Schema::create('waitlist_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('professional_id')->constrained('professionals')->restrictOnDelete();
            $table->foreignUuid('schedule_id')->nullable()->constrained('schedules')->restrictOnDelete();
            $table->date('earliest_on');
            $table->date('latest_on');
            $table->string('visit_mode', 16);
            $table->string('status', 16)->default('waiting');
            $table->foreignUuid('offered_slot_id')->nullable()->constrained('schedule_slots')->restrictOnDelete();
            $table->timestampTz('offer_expires_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['professional_id', 'status', 'earliest_on']);
            $table->index(['patient_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE waitlist_entries ADD CONSTRAINT waitlist_entries_visit_mode_enum CHECK (visit_mode IN ('in_person', 'video', 'home'))");
            DB::statement("ALTER TABLE waitlist_entries ADD CONSTRAINT waitlist_entries_status_enum CHECK (status IN ('waiting', 'offered', 'booked', 'expired', 'cancelled'))");
            DB::statement("ALTER TABLE waitlist_entries ADD CONSTRAINT waitlist_entries_check_1 CHECK (latest_on >= earliest_on)");
        }

        Schema::create('questionnaires', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('code', 64);
            $table->string('title', 200);
            $table->string('purpose', 16);
            $table->string('language', 16)->default('en');
            $table->string('release', 32);
            $table->string('status', 16)->default('draft');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'code', 'release']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE questionnaires ADD CONSTRAINT questionnaires_purpose_enum CHECK (purpose IN ('intake', 'screening', 'outcome', 'satisfaction', 'follow_up'))");
            DB::statement("ALTER TABLE questionnaires ADD CONSTRAINT questionnaires_language_enum CHECK (language IN ('en', 'bn'))");
            DB::statement("ALTER TABLE questionnaires ADD CONSTRAINT questionnaires_status_enum CHECK (status IN ('draft', 'active', 'retired'))");
        }

        Schema::create('questionnaire_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('questionnaire_id')->constrained('questionnaires')->restrictOnDelete();
            $table->string('link_id', 64);
            $table->smallInteger('position');
            $table->string('text', 500);
            $table->string('answer_type', 16);
            $table->jsonb('options')->nullable();
            $table->boolean('required')->default(false);
            $table->string('unit_code', 32)->nullable();
            $table->unique(['questionnaire_id', 'link_id']);
            $table->unique(['questionnaire_id', 'position']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE questionnaire_items ADD CONSTRAINT questionnaire_items_answer_type_enum CHECK (answer_type IN ('text', 'number', 'boolean', 'choice', 'multi_choice', 'date'))");
        }

        Schema::create('questionnaire_responses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('questionnaire_id')->constrained('questionnaires')->restrictOnDelete();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('appointment_id')->nullable()->constrained('appointments')->restrictOnDelete();
            $table->foreignUuid('booking_id')->nullable()->constrained('bookings')->restrictOnDelete();
            $table->foreignUuid('encounter_id')->nullable()->constrained('encounters')->restrictOnDelete();
            $table->foreignUuid('submitted_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 16)->default('in_progress');
            $table->timestampTz('submitted_at')->nullable();
            $table->decimal('score', 18, 6)->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['patient_id', 'submitted_at']);
            $table->index(['appointment_id']);
            $table->index(['questionnaire_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE questionnaire_responses ADD CONSTRAINT questionnaire_responses_status_enum CHECK (status IN ('in_progress', 'completed', 'amended'))");
        }

        Schema::create('questionnaire_answers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('response_id')->constrained('questionnaire_responses')->restrictOnDelete();
            $table->foreignUuid('item_id')->constrained('questionnaire_items')->restrictOnDelete();
            $table->text('value_text_encrypted')->nullable();
            $table->decimal('value_numeric', 18, 6)->nullable();
            $table->boolean('value_boolean')->nullable();
            $table->date('value_date')->nullable();
            $table->string('value_codes', 500)->nullable();
            $table->timestampsTz();
            $table->unique(['response_id', 'item_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE questionnaire_answers ADD CONSTRAINT questionnaire_answers_check_1 CHECK (value_text_encrypted is not null or value_numeric is not null or value_boolean is not null or value_date is not null or value_codes is not null)");
        }

        Schema::create('health_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->string('blood_group', 8)->default('unknown');
            $table->string('rh_factor', 8)->default('unknown');
            $table->decimal('height_cm', 5, 1)->nullable();
            $table->string('smoking_status', 16)->default('unknown');
            $table->string('alcohol_use', 16)->default('unknown');
            $table->string('physical_activity', 16)->default('unknown');
            $table->text('disabilities_encrypted')->nullable();
            $table->boolean('organ_donor')->nullable();
            $table->foreignUuid('updated_by')->constrained('users')->restrictOnDelete();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['patient_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE health_profiles ADD CONSTRAINT health_profiles_blood_group_enum CHECK (blood_group IN ('A', 'B', 'AB', 'O', 'unknown'))");
            DB::statement("ALTER TABLE health_profiles ADD CONSTRAINT health_profiles_rh_factor_enum CHECK (rh_factor IN ('positive', 'negative', 'unknown'))");
            DB::statement("ALTER TABLE health_profiles ADD CONSTRAINT health_profiles_smoking_status_enum CHECK (smoking_status IN ('never', 'former', 'current', 'unknown'))");
            DB::statement("ALTER TABLE health_profiles ADD CONSTRAINT health_profiles_alcohol_use_enum CHECK (alcohol_use IN ('none', 'occasional', 'regular', 'unknown'))");
            DB::statement("ALTER TABLE health_profiles ADD CONSTRAINT health_profiles_physical_activity_enum CHECK (physical_activity IN ('low', 'moderate', 'high', 'unknown'))");
        }

        Schema::create('family_health_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->string('relation', 16);
            $table->string('condition_code_system', 32)->nullable();
            $table->string('condition_code', 32)->nullable();
            $table->string('condition_display', 200);
            $table->smallInteger('onset_age')->nullable();
            $table->boolean('deceased_from_condition')->nullable();
            $table->text('note_encrypted')->nullable();
            $table->foreignUuid('recorded_by')->constrained('users')->restrictOnDelete();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['patient_id', 'relation']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE family_health_histories ADD CONSTRAINT family_health_histories_relation_enum CHECK (relation IN ('mother', 'father', 'sibling', 'child', 'grandparent', 'aunt_uncle', 'other'))");
        }

        Schema::create('health_goals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('plan_id')->nullable()->constrained('health_monitoring_plans')->restrictOnDelete();
            $table->string('metric_code', 64);
            $table->decimal('target_low', 18, 6)->nullable();
            $table->decimal('target_high', 18, 6)->nullable();
            $table->string('unit_code', 32);
            $table->date('due_on')->nullable();
            $table->string('status', 16)->default('active');
            $table->foreignUuid('set_by')->constrained('users')->restrictOnDelete();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['patient_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE health_goals ADD CONSTRAINT health_goals_status_enum CHECK (status IN ('active', 'achieved', 'cancelled'))");
            DB::statement("ALTER TABLE health_goals ADD CONSTRAINT health_goals_check_1 CHECK (target_low is not null or target_high is not null)");
        }

        Schema::create('health_data_sources', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->string('source_kind', 16);
            $table->string('vendor_code', 64);
            $table->string('device_label', 120)->nullable();
            $table->char('external_ref_digest', 64)->nullable();
            $table->string('status', 16)->default('connected');
            $table->timestampTz('connected_at');
            $table->timestampTz('revoked_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['patient_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE health_data_sources ADD CONSTRAINT health_data_sources_source_kind_enum CHECK (source_kind IN ('device', 'app'))");
            DB::statement("ALTER TABLE health_data_sources ADD CONSTRAINT health_data_sources_status_enum CHECK (status IN ('connected', 'paused', 'revoked'))");
        }

        Schema::create('medication_statements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('medication_id')->nullable()->constrained('medication_catalog')->restrictOnDelete();
            $table->string('medication_name', 200);
            $table->string('dose_text', 120)->nullable();
            $table->string('frequency_text', 120)->nullable();
            $table->date('started_on')->nullable();
            $table->date('stopped_on')->nullable();
            $table->string('source', 16);
            $table->string('status', 16)->default('active');
            $table->foreignUuid('recorded_by')->constrained('users')->restrictOnDelete();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['patient_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE medication_statements ADD CONSTRAINT medication_statements_source_enum CHECK (source IN ('patient', 'clinician', 'import'))");
            DB::statement("ALTER TABLE medication_statements ADD CONSTRAINT medication_statements_status_enum CHECK (status IN ('active', 'stopped', 'unknown'))");
        }

        Schema::create('medication_reminders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignUuid('prescription_item_id')->nullable()->constrained('prescription_items')->restrictOnDelete();
            $table->foreignUuid('medication_statement_id')->nullable()->constrained('medication_statements')->restrictOnDelete();
            $table->string('label', 150);
            $table->string('times_of_day', 255);
            $table->string('timezone', 64)->default('Asia/Dhaka');
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->string('status', 16)->default('active');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['patient_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE medication_reminders ALTER COLUMN times_of_day TYPE time without time zone[] USING times_of_day::time without time zone[]");
            DB::statement("ALTER TABLE medication_reminders ADD CONSTRAINT medication_reminders_status_enum CHECK (status IN ('active', 'paused', 'ended'))");
            DB::statement("ALTER TABLE medication_reminders ADD CONSTRAINT medication_reminders_check_1 CHECK (num_nonnulls(prescription_item_id, medication_statement_id) <= 1)");
        }

        Schema::create('medication_intake_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('reminder_id')->constrained('medication_reminders')->restrictOnDelete();
            $table->timestampTz('scheduled_for');
            $table->string('status', 16);
            $table->timestampTz('recorded_at');
            $table->foreignUuid('recorded_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['reminder_id', 'scheduled_for']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE medication_intake_logs ADD CONSTRAINT medication_intake_logs_status_enum CHECK (status IN ('taken', 'skipped', 'missed'))");
        }

        Schema::create('immunization_recommendations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->string('schedule_code', 32);
            $table->string('vaccine_code', 32);
            $table->smallInteger('dose_number');
            $table->date('due_on');
            $table->string('status', 16)->default('due');
            $table->foreignUuid('immunization_id')->nullable()->constrained('immunizations')->restrictOnDelete();
            $table->timestampsTz();
            $table->unique(['patient_id', 'schedule_code', 'vaccine_code', 'dose_number']);
            $table->index(['patient_id', 'due_on']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE immunization_recommendations ADD CONSTRAINT immunization_recommendations_status_enum CHECK (status IN ('due', 'overdue', 'completed', 'not_applicable'))");
        }

        Schema::create('patient_alerts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('record_id')->constrained('patient_records')->restrictOnDelete();
            $table->string('category', 16);
            $table->string('code', 64);
            $table->string('display', 200);
            $table->string('severity', 16);
            $table->timestampTz('active_from');
            $table->timestampTz('active_until')->nullable();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->unique(['record_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE patient_alerts ADD CONSTRAINT patient_alerts_category_enum CHECK (category IN ('clinical', 'safety', 'administrative'))");
            DB::statement("ALTER TABLE patient_alerts ADD CONSTRAINT patient_alerts_severity_enum CHECK (severity IN ('info', 'warning', 'critical'))");
        }

        Schema::create('blood_donors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->string('blood_group', 8);
            $table->string('rh_factor', 8);
            $table->foreignUuid('area_id')->constrained('administrative_areas')->restrictOnDelete();
            $table->boolean('available')->default(true);
            $table->date('last_donated_on')->nullable();
            $table->boolean('contact_shareable')->default(false);
            $table->string('status', 16)->default('active');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['user_id']);
            $table->index(['blood_group', 'rh_factor', 'area_id', 'available']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE blood_donors ADD CONSTRAINT blood_donors_blood_group_enum CHECK (blood_group IN ('A', 'B', 'AB', 'O'))");
            DB::statement("ALTER TABLE blood_donors ADD CONSTRAINT blood_donors_rh_factor_enum CHECK (rh_factor IN ('positive', 'negative'))");
            DB::statement("ALTER TABLE blood_donors ADD CONSTRAINT blood_donors_status_enum CHECK (status IN ('active', 'paused', 'withdrawn'))");
        }

        Schema::create('policy_acceptances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->string('document_kind', 16);
            $table->string('document_release', 32);
            $table->char('document_sha256', 64);
            $table->timestampTz('accepted_at');
            $table->char('ip_digest', 64)->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['user_id', 'document_kind', 'document_release']);
            $table->index(['document_kind', 'document_release']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE policy_acceptances ADD CONSTRAINT policy_acceptances_document_kind_enum CHECK (document_kind IN ('terms', 'privacy', 'cookies', 'telehealth'))");
        }

        Schema::create('notification_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('template_key', 100);
            $table->string('channel', 16);
            $table->string('language', 16)->default('en');
            $table->string('subject', 200)->nullable();
            $table->text('body');
            $table->jsonb('variables')->nullable();
            $table->string('status', 16)->default('draft');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['template_key', 'channel', 'language']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE notification_templates ADD CONSTRAINT notification_templates_channel_enum CHECK (channel IN ('in_app', 'email', 'sms', 'push'))");
            DB::statement("ALTER TABLE notification_templates ADD CONSTRAINT notification_templates_language_enum CHECK (language IN ('en', 'bn'))");
            DB::statement("ALTER TABLE notification_templates ADD CONSTRAINT notification_templates_status_enum CHECK (status IN ('draft', 'active', 'retired'))");
        }

        Schema::create('search_synonyms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('term', 120);
            $table->foreignUuid('specialty_id')->nullable()->constrained('specialties')->restrictOnDelete();
            $table->foreignUuid('service_id')->nullable()->constrained('service_catalog')->restrictOnDelete();
            $table->foreignUuid('test_id')->nullable()->constrained('test_catalog')->restrictOnDelete();
            $table->string('language', 16)->default('en');
            $table->string('status', 16)->default('active');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['term', 'language', 'specialty_id', 'service_id', 'test_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE search_synonyms ADD CONSTRAINT search_synonyms_language_enum CHECK (language IN ('en', 'bn'))");
            DB::statement("ALTER TABLE search_synonyms ADD CONSTRAINT search_synonyms_status_enum CHECK (status IN ('active', 'retired'))");
            DB::statement("ALTER TABLE search_synonyms ADD CONSTRAINT search_synonyms_check_1 CHECK (num_nonnulls(specialty_id, service_id, test_id) = 1)");
            DB::statement("CREATE INDEX search_synonyms_term_trgm ON search_synonyms USING gin (term gin_trgm_ops)");
        }

        Schema::create('provider_insurance_acceptances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('insurer_id')->constrained('insurers')->restrictOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('plan_name', 150)->nullable();
            $table->boolean('cashless')->default(false);
            $table->date('valid_from');
            $table->date('valid_until')->nullable();
            $table->string('status', 16)->default('active');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['insurer_id', 'status']);
            $table->index(['workspace_id', 'facility_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE provider_insurance_acceptances ADD CONSTRAINT provider_insurance_acceptances_status_enum CHECK (status IN ('active', 'ended'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_insurance_acceptances');
        Schema::dropIfExists('search_synonyms');
        Schema::dropIfExists('notification_templates');
        Schema::dropIfExists('policy_acceptances');
        Schema::dropIfExists('blood_donors');
        Schema::dropIfExists('patient_alerts');
        Schema::dropIfExists('immunization_recommendations');
        Schema::dropIfExists('medication_intake_logs');
        Schema::dropIfExists('medication_reminders');
        Schema::dropIfExists('medication_statements');
        Schema::dropIfExists('health_data_sources');
        Schema::dropIfExists('health_goals');
        Schema::dropIfExists('family_health_histories');
        Schema::dropIfExists('health_profiles');
        Schema::dropIfExists('questionnaire_answers');
        Schema::dropIfExists('questionnaire_responses');
        Schema::dropIfExists('questionnaire_items');
        Schema::dropIfExists('questionnaires');
        Schema::dropIfExists('waitlist_entries');
        Schema::dropIfExists('consultation_fees');
    }
};
