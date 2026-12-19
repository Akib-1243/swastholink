<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Wave 7 of the tables designed in docs/database/data-dictionary.json.
 *
 * 16 tables: subscription_plans, subscriptions, subscription_members, wallet_accounts, wallet_entries, referral_codes, referral_redemptions, health_questions, health_answers, accreditations, rating_summaries, payment_methods, prescription_templates, prescription_template_items, test_components, test_reference_ranges.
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
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->string('code', 64);
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->bigInteger('price_minor');
            $table->char('currency', 3);
            $table->string('billing_period', 16);
            $table->smallInteger('max_members')->default(1);
            $table->jsonb('benefits')->nullable();
            $table->string('status', 16)->default('draft');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['workspace_id', 'code']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE subscription_plans ADD CONSTRAINT subscription_plans_billing_period_enum CHECK (billing_period IN ('month', 'quarter', 'year'))");
            DB::statement("ALTER TABLE subscription_plans ADD CONSTRAINT subscription_plans_status_enum CHECK (status IN ('draft', 'active', 'retired'))");
        }

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('plan_id')->constrained('subscription_plans')->restrictOnDelete();
            $table->foreignUuid('payer_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('billing_account_id')->nullable()->constrained('billing_accounts')->restrictOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('auto_renew')->default(false);
            $table->string('status', 16)->default('pending');
            $table->timestampTz('cancelled_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['payer_user_id', 'status']);
            $table->index(['plan_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_status_enum CHECK (status IN ('pending', 'active', 'past_due', 'cancelled', 'expired'))");
            DB::statement("ALTER TABLE subscriptions ADD CONSTRAINT subscriptions_check_1 CHECK (ends_on > starts_on)");
        }

        Schema::create('subscription_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('subscription_id')->constrained('subscriptions')->restrictOnDelete();
            $table->foreignUuid('patient_id')->constrained('patients')->restrictOnDelete();
            $table->timestampTz('added_at');
            $table->timestampTz('removed_at')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['subscription_id', 'patient_id']);
            $table->index(['patient_id']);
        });

        Schema::create('wallet_accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->char('currency', 3)->default('BDT');
            $table->string('status', 16)->default('active');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['user_id', 'currency']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE wallet_accounts ADD CONSTRAINT wallet_accounts_status_enum CHECK (status IN ('active', 'frozen', 'closed'))");
        }

        Schema::create('wallet_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('wallet_id')->constrained('wallet_accounts')->restrictOnDelete();
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->string('reason', 16);
            $table->foreignUuid('refund_id')->nullable()->constrained('refunds')->restrictOnDelete();
            $table->foreignUuid('payment_id')->nullable()->constrained('payments')->restrictOnDelete();
            $table->timestampTz('expires_at')->nullable();
            $table->string('idempotency_key', 100);
            $table->foreignUuid('created_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['wallet_id', 'idempotency_key']);
            $table->index(['wallet_id', 'created_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE wallet_entries ADD CONSTRAINT wallet_entries_reason_enum CHECK (reason IN ('refund', 'reward', 'spend', 'expiry', 'adjustment'))");
            DB::statement("ALTER TABLE wallet_entries ADD CONSTRAINT wallet_entries_check_1 CHECK (amount_minor <> 0)");
        }

        Schema::create('referral_codes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->string('code', 32);
            $table->string('status', 16)->default('active');
            $table->timestampsTz();
            $table->unique(['code']);
            $table->unique(['user_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE referral_codes ADD CONSTRAINT referral_codes_status_enum CHECK (status IN ('active', 'disabled'))");
        }

        Schema::create('referral_redemptions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('referral_code_id')->constrained('referral_codes')->restrictOnDelete();
            $table->foreignUuid('referred_user_id')->constrained('users')->restrictOnDelete();
            $table->timestampTz('qualified_at')->nullable();
            $table->foreignUuid('reward_entry_id')->nullable()->constrained('wallet_entries')->restrictOnDelete();
            $table->timestampTz('created_at')->useCurrent();
            $table->unique(['referred_user_id']);
            $table->index(['referral_code_id']);
        });

        Schema::create('health_questions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('asked_by')->constrained('users')->restrictOnDelete();
            $table->foreignUuid('specialty_id')->nullable()->constrained('specialties')->restrictOnDelete();
            $table->string('title', 200);
            $table->text('body');
            $table->string('moderation_status', 16)->default('pending');
            $table->foreignUuid('moderated_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('published_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['specialty_id', 'moderation_status', 'published_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE health_questions ADD CONSTRAINT health_questions_moderation_status_enum CHECK (moderation_status IN ('pending', 'published', 'rejected'))");
        }

        Schema::create('health_answers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('question_id')->constrained('health_questions')->restrictOnDelete();
            $table->foreignUuid('professional_id')->constrained('professionals')->restrictOnDelete();
            $table->text('body');
            $table->string('moderation_status', 16)->default('pending');
            $table->integer('helpful_count')->default(0);
            $table->timestampTz('published_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['question_id', 'moderation_status']);
            $table->index(['professional_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE health_answers ADD CONSTRAINT health_answers_moderation_status_enum CHECK (moderation_status IN ('pending', 'published', 'rejected'))");
        }

        Schema::create('accreditations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('healthcare_organization_id')->nullable()->constrained('healthcare_organizations')->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->string('body_code', 32);
            $table->string('certificate_number', 100)->nullable();
            $table->date('valid_from');
            $table->date('valid_until')->nullable();
            $table->foreignUuid('evidence_document_id')->nullable()->constrained('documents')->restrictOnDelete();
            $table->string('verification_status', 16)->default('unverified');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['body_code', 'verification_status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE accreditations ADD CONSTRAINT accreditations_verification_status_enum CHECK (verification_status IN ('unverified', 'verified', 'rejected'))");
            DB::statement("ALTER TABLE accreditations ADD CONSTRAINT accreditations_check_1 CHECK (num_nonnulls(healthcare_organization_id, facility_id) = 1)");
        }

        Schema::create('rating_summaries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('professional_id')->nullable()->constrained('professionals')->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('service_offering_id')->nullable()->constrained('service_offerings')->restrictOnDelete();
            $table->integer('review_count')->default(0);
            $table->decimal('rating_average', 3, 2)->nullable();
            $table->string('rating_histogram', 255);
            $table->jsonb('aspect_averages')->nullable();
            $table->timestampTz('refreshed_at');
            $table->unique(['professional_id']);
            $table->unique(['facility_id']);
            $table->unique(['service_offering_id']);
            $table->index(['rating_average']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE rating_summaries ALTER COLUMN rating_histogram TYPE integer[] USING rating_histogram::integer[]");
            DB::statement("ALTER TABLE rating_summaries ADD CONSTRAINT rating_summaries_check_1 CHECK (num_nonnulls(professional_id, facility_id, service_offering_id) = 1)");
        }

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->restrictOnDelete();
            $table->string('gateway', 32);
            $table->text('token_encrypted');
            $table->string('display_label', 64);
            $table->date('expires_on')->nullable();
            $table->boolean('is_default')->default(false);
            $table->string('status', 16)->default('active');
            $table->timestampTz('revoked_at')->nullable();
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->index(['user_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE payment_methods ADD CONSTRAINT payment_methods_gateway_enum CHECK (gateway IN ('bkash', 'nagad', 'rocket', 'sslcommerz', 'card_gateway'))");
            DB::statement("ALTER TABLE payment_methods ADD CONSTRAINT payment_methods_status_enum CHECK (status IN ('active', 'revoked', 'expired'))");
            DB::statement("CREATE UNIQUE INDEX payment_methods_user_id_uniq ON payment_methods (user_id) WHERE is_default and status = 'active'");
        }

        Schema::create('prescription_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('professional_id')->constrained('professionals')->restrictOnDelete();
            $table->string('name', 150);
            $table->text('advice_text')->nullable();
            $table->smallInteger('follow_up_days')->nullable();
            $table->string('status', 16)->default('active');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['professional_id', 'name']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE prescription_templates ADD CONSTRAINT prescription_templates_status_enum CHECK (status IN ('active', 'retired'))");
        }

        Schema::create('prescription_template_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('template_id')->constrained('prescription_templates')->restrictOnDelete();
            $table->smallInteger('position');
            $table->foreignUuid('medication_id')->nullable()->constrained('medication_catalog')->restrictOnDelete();
            $table->string('medication_name', 200);
            $table->string('dose_text', 120)->nullable();
            $table->string('frequency_text', 120)->nullable();
            $table->smallInteger('duration_days')->nullable();
            $table->string('instructions', 300)->nullable();
            $table->unique(['template_id', 'position']);
        });

        Schema::create('test_components', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('test_id')->constrained('test_catalog')->restrictOnDelete();
            $table->string('code_system', 32);
            $table->string('code', 32);
            $table->string('display', 200);
            $table->string('unit_code', 32)->nullable();
            $table->string('value_kind', 16);
            $table->smallInteger('position');
            $table->integer('version')->default(1);
            $table->timestampsTz();
            $table->unique(['test_id', 'code_system', 'code']);
            $table->unique(['test_id', 'position']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE test_components ADD CONSTRAINT test_components_value_kind_enum CHECK (value_kind IN ('numeric', 'text', 'coded'))");
        }

        Schema::create('test_reference_ranges', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('component_id')->constrained('test_components')->restrictOnDelete();
            $table->string('sex', 16)->default('any');
            $table->integer('age_min_days')->nullable();
            $table->integer('age_max_days')->nullable();
            $table->decimal('low', 18, 6)->nullable();
            $table->decimal('high', 18, 6)->nullable();
            $table->string('text_range', 120)->nullable();
            $table->foreignUuid('workspace_id')->nullable()->constrained('workspaces')->restrictOnDelete();
            $table->timestampsTz();
            $table->index(['component_id', 'sex']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE test_reference_ranges ADD CONSTRAINT test_reference_ranges_sex_enum CHECK (sex IN ('any', 'female', 'male'))");
            DB::statement("ALTER TABLE test_reference_ranges ADD CONSTRAINT test_reference_ranges_check_1 CHECK (low is not null or high is not null or text_range is not null)");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('test_reference_ranges');
        Schema::dropIfExists('test_components');
        Schema::dropIfExists('prescription_template_items');
        Schema::dropIfExists('prescription_templates');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('rating_summaries');
        Schema::dropIfExists('accreditations');
        Schema::dropIfExists('health_answers');
        Schema::dropIfExists('health_questions');
        Schema::dropIfExists('referral_redemptions');
        Schema::dropIfExists('referral_codes');
        Schema::dropIfExists('wallet_entries');
        Schema::dropIfExists('wallet_accounts');
        Schema::dropIfExists('subscription_members');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('subscription_plans');
    }
};
