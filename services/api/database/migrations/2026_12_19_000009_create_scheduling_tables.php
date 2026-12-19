<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The MVP availability model: a weekly plan that produces bookable slots.
 *
 *   schedules          the plan (one row per chamber and visit mode)
 *     schedule_rules       the normal week, e.g. Sunday 17:00-21:00
 *     schedule_exceptions  days off and extra hours
 *     schedule_slots       the bookable times made from rules minus exceptions
 *
 * This migration is additive. `schedules.starts_at` and `schedules.available`
 * stay exactly as they are, because ScheduleService and the discovery
 * free-time query still read them. The plan columns are added alongside with
 * defaults, so the current one-row-per-time inserts keep succeeding. Turning
 * `schedules` into a real plan row and dropping the old columns is a separate
 * migration that also rewrites that application code.
 *
 * The plan-level uniqueness rule from the data dictionary (one plan per
 * professional, facility and visit mode) is deliberately not added here: every
 * existing row would default to the same facility and visit mode and collide.
 * It belongs with the reshape migration, after the rows are collapsed.
 *
 * The plan status is called `plan_status`, not `status`. `schedules` is joined
 * to `appointments` in several queries that write `status` unqualified, and a
 * second `status` on this table would make those references ambiguous.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table): void {
            $table->foreignUuid('facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('department_id')->nullable()->constrained('departments')->restrictOnDelete();
            $table->string('visit_mode', 16)->default('in_person');
            $table->unsignedSmallInteger('slot_minutes')->default(15);
            $table->string('timezone', 64)->default('Asia/Dhaka');
            $table->string('booking_mode', 16)->default('automatic');
            $table->string('plan_status', 16)->default('active');
            $table->unsignedBigInteger('fee_minor')->nullable();
            $table->char('currency', 3)->default('BDT');
            // Lets schedule_slots prove its plan belongs to the same workspace and professional.
            $table->unique(['id', 'workspace_id', 'professional_id'], 'schedules_scope_unique');
            $table->index(['professional_id', 'plan_status']);
        });

        Schema::create('schedule_rules', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->unsignedSmallInteger('weekday');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->unsignedSmallInteger('capacity')->default(1);
            $table->date('valid_from');
            $table->date('valid_until')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['schedule_id', 'weekday']);
        });

        Schema::create('schedule_exceptions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->string('exception_type', 16);
            $table->string('reason_code', 64)->nullable();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['schedule_id', 'starts_at']);
            $table->index('created_by');
        });

        Schema::create('schedule_slots', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->foreignUuid('workspace_id')->constrained('workspaces')->restrictOnDelete();
            $table->foreignUuid('professional_id')->constrained('professionals')->restrictOnDelete();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->unsignedSmallInteger('capacity')->default(1);
            $table->unsignedSmallInteger('booked_count')->default(0);
            $table->string('status', 16)->default('open');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            // A slot cannot claim a plan from another workspace or professional.
            $table->foreign(['schedule_id', 'workspace_id', 'professional_id'], 'schedule_slots_plan_fk')
                ->references(['id', 'workspace_id', 'professional_id'])->on('schedules')->restrictOnDelete();
            $table->unique(['id', 'workspace_id', 'professional_id'], 'schedule_slots_scope_unique');
            // Two slots of one plan may not start at the same moment.
            $table->unique(['schedule_id', 'starts_at']);
            $table->index(['professional_id', 'starts_at']);
            $table->index(['schedule_id', 'status']);
            $table->index(['status', 'starts_at']);
            $table->index('workspace_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE schedules ADD CONSTRAINT schedules_visit_mode_check CHECK (visit_mode IN ('in_person', 'video', 'home'))");
            DB::statement("ALTER TABLE schedules ADD CONSTRAINT schedules_booking_mode_check CHECK (booking_mode IN ('automatic', 'approval'))");
            DB::statement("ALTER TABLE schedules ADD CONSTRAINT schedules_plan_status_check CHECK (plan_status IN ('draft', 'active', 'paused', 'ended'))");
            DB::statement('ALTER TABLE schedules ADD CONSTRAINT schedules_slot_minutes_check CHECK (slot_minutes BETWEEN 5 AND 480)');
            DB::statement('ALTER TABLE schedules ADD CONSTRAINT schedules_fee_check CHECK (fee_minor IS NULL OR fee_minor >= 0)');

            DB::statement('ALTER TABLE schedule_rules ADD CONSTRAINT schedule_rules_weekday_check CHECK (weekday BETWEEN 0 AND 6)');
            DB::statement('ALTER TABLE schedule_rules ADD CONSTRAINT schedule_rules_time_check CHECK (ends_at > starts_at)');
            DB::statement('ALTER TABLE schedule_rules ADD CONSTRAINT schedule_rules_capacity_check CHECK (capacity > 0)');
            DB::statement('ALTER TABLE schedule_rules ADD CONSTRAINT schedule_rules_validity_check CHECK (valid_until IS NULL OR valid_until >= valid_from)');

            DB::statement("ALTER TABLE schedule_exceptions ADD CONSTRAINT schedule_exceptions_type_check CHECK (exception_type IN ('closed', 'extra_time'))");
            DB::statement('ALTER TABLE schedule_exceptions ADD CONSTRAINT schedule_exceptions_window_check CHECK (ends_at > starts_at)');

            DB::statement("ALTER TABLE schedule_slots ADD CONSTRAINT schedule_slots_status_check CHECK (status IN ('open', 'blocked', 'cancelled'))");
            DB::statement('ALTER TABLE schedule_slots ADD CONSTRAINT schedule_slots_window_check CHECK (ends_at > starts_at)');
            DB::statement('ALTER TABLE schedule_slots ADD CONSTRAINT schedule_slots_capacity_check CHECK (capacity > 0 AND booked_count >= 0 AND booked_count <= capacity)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_slots');
        Schema::dropIfExists('schedule_exceptions');
        Schema::dropIfExists('schedule_rules');

        Schema::table('schedules', function (Blueprint $table): void {
            $table->dropUnique('schedules_scope_unique');
            $table->dropIndex(['professional_id', 'plan_status']);
            $table->dropConstrainedForeignId('department_id');
            $table->dropConstrainedForeignId('facility_id');
            $table->dropColumn(['visit_mode', 'slot_minutes', 'timezone', 'booking_mode', 'plan_status', 'fee_minor', 'currency']);
        });
    }
};
