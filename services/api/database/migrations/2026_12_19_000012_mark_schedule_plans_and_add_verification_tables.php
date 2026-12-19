<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Separates weekly plans from one-off times, and adds the profile and
 * verification evidence tables the MVP review still lacked.
 *
 * Until the reshape migration collapses `schedules` into plan rows only, the
 * table holds two kinds of row: an old one-off bookable time, and a weekly plan
 * whose `starts_at` is only a placeholder. `is_plan` tells them apart, so the
 * one-off code never offers, frees or books a plan, and the plan code never
 * lists a one-off time. The one-time-per-professional rule now applies to
 * one-off times only, because a placeholder is not a real time.
 *
 * Everything else is additive.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table): void {
            $table->boolean('is_plan')->default(false);
        });

        // Rows that already have rules or slots are plans made before this column existed.
        DB::table('schedules')->where(fn ($query) => $query
            ->whereExists(fn ($rules) => $rules->selectRaw('1')->from('schedule_rules')->whereColumn('schedule_rules.schedule_id', 'schedules.id'))
            ->orWhereExists(fn ($slots) => $slots->selectRaw('1')->from('schedule_slots')->whereColumn('schedule_slots.schedule_id', 'schedules.id')))
            ->update(['is_plan' => true]);

        Schema::table('schedules', function (Blueprint $table): void {
            $table->dropUnique(['professional_id', 'starts_at']);
        });
        DB::statement('CREATE UNIQUE INDEX schedules_one_off_time_unique ON schedules (professional_id, starts_at) WHERE is_plan = false');

        Schema::create('professional_qualifications', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('professional_id')->constrained('professionals')->restrictOnDelete();
            $table->string('degree_code', 64);
            $table->string('degree_name', 150);
            $table->string('field', 150)->nullable();
            $table->string('institution', 200);
            $table->char('country', 2);
            $table->unsignedSmallInteger('completed_year')->nullable();
            $table->foreignUuid('evidence_document_id')->nullable()->constrained('documents')->restrictOnDelete();
            $table->string('verification_status', 16)->default('unverified');
            $table->unsignedSmallInteger('position')->default(0);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['professional_id', 'position']);
            $table->index('evidence_document_id');
        });

        Schema::create('verification_request_documents', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_id')->constrained('verification_requests')->restrictOnDelete();
            $table->foreignUuid('document_id')->constrained('documents')->restrictOnDelete();
            $table->string('document_kind', 32);
            $table->string('status', 16)->default('submitted');
            $table->string('reject_reason_code', 64)->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['request_id', 'document_id']);
            $table->index(['request_id', 'document_kind']);
            $table->index('document_id');
        });

        Schema::create('verification_checks', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_id')->constrained('verification_requests')->restrictOnDelete();
            $table->string('check_code', 32);
            $table->string('result', 16);
            $table->string('registry_reference', 100)->nullable();
            $table->foreignUuid('checked_by')->constrained('users')->restrictOnDelete();
            $table->timestampTz('checked_at');
            $table->string('note', 500)->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['request_id', 'check_code']);
            $table->index('checked_by');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE professional_qualifications ADD CONSTRAINT professional_qualifications_status_check CHECK (verification_status IN ('unverified', 'verified', 'rejected'))");
            DB::statement('ALTER TABLE professional_qualifications ADD CONSTRAINT professional_qualifications_year_check CHECK (completed_year IS NULL OR completed_year BETWEEN 1900 AND 2100)');
            DB::statement("ALTER TABLE professional_qualifications ADD CONSTRAINT professional_qualifications_country_check CHECK (country ~ '^[A-Z]{2}$')");
            DB::statement("ALTER TABLE verification_request_documents ADD CONSTRAINT verification_request_documents_kind_check CHECK (document_kind IN ('national_id', 'passport', 'bmdc_certificate', 'bnmc_certificate', 'pharmacy_council_certificate', 'degree_certificate', 'dghs_license', 'trade_license', 'drug_license', 'tin_certificate', 'owner_national_id', 'authorization_letter', 'other'))");
            DB::statement("ALTER TABLE verification_request_documents ADD CONSTRAINT verification_request_documents_status_check CHECK (status IN ('submitted', 'accepted', 'rejected'))");
            DB::statement("ALTER TABLE verification_request_documents ADD CONSTRAINT verification_request_documents_reason_check CHECK (status = 'rejected' OR reject_reason_code IS NULL)");
            DB::statement("ALTER TABLE verification_checks ADD CONSTRAINT verification_checks_code_check CHECK (check_code IN ('registry_lookup', 'name_match', 'photo_match', 'document_authentic', 'license_valid', 'address_confirmed', 'phone_confirmed', 'duplicate_search'))");
            DB::statement("ALTER TABLE verification_checks ADD CONSTRAINT verification_checks_result_check CHECK (result IN ('pass', 'fail', 'not_applicable'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_checks');
        Schema::dropIfExists('verification_request_documents');
        Schema::dropIfExists('professional_qualifications');

        // Refuses to run while two plans share a placeholder time; that is the
        // rule this migration lifted, so such rows must be removed first.
        DB::statement('DROP INDEX IF EXISTS schedules_one_off_time_unique');
        Schema::table('schedules', function (Blueprint $table): void {
            $table->unique(['professional_id', 'starts_at']);
        });
        Schema::table('schedules', fn (Blueprint $table) => $table->dropColumn('is_plan'));
    }
};
