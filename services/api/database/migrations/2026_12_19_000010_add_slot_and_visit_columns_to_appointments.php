<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The appointment columns the MVP booking flow needs.
 *
 * Additive. `appointments.schedule_id` stays, because ScheduleService,
 * ProviderCare::appointments() and the discovery free-time query all join on
 * it. The new slot-based columns are nullable, so the existing booking path
 * keeps inserting rows that only carry `schedule_id`.
 *
 * `starts_at` and `ends_at` are nullable because a row booked through the old
 * path takes its time from `schedules.starts_at` and has no slot. Adding them
 * makes `starts_at` ambiguous in the queries that join `appointments` to
 * `schedules`, so those queries were qualified in the same change; see
 * ProviderCare::appointments(), ScheduleService::reserve(),
 * AppointmentController::index() and WorkspaceDashboardController.
 *
 * The status check is widened, never narrowed: 'pending' stays legal so the
 * current code keeps working, and the MVP states are added next to it.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table): void {
            // Nullable, and no composite foreign key: existing rows have no slot,
            // and the slot's workspace and professional are checked in the booking
            // transaction rather than by the database.
            $table->foreignUuid('slot_id')->nullable()->constrained('schedule_slots')->restrictOnDelete();
            $table->foreignUuid('facility_id')->nullable()->constrained('healthcare_facilities')->restrictOnDelete();
            $table->foreignUuid('booked_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('visit_mode', 16)->default('in_person');
            $table->string('visit_type', 16)->default('first');
            $table->timestampTz('starts_at')->nullable();
            $table->timestampTz('ends_at')->nullable();
            $table->text('reason')->nullable();
            $table->timestampTz('cancelled_at')->nullable();
            $table->foreignUuid('cancelled_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('cancel_reason_code', 64)->nullable();
            $table->foreignUuid('rescheduled_from_id')->nullable()->constrained('appointments')->restrictOnDelete();
            $table->unsignedInteger('serial_number')->nullable();
            $table->unsignedBigInteger('fee_minor')->nullable();
            $table->char('currency', 3)->nullable();

            $table->index(['patient_id', 'starts_at']);
            $table->index(['professional_id', 'starts_at']);
            $table->index(['workspace_id', 'starts_at']);
            $table->index('slot_id');
            $table->index('facility_id');
            $table->index('booked_by');
            $table->index('cancelled_by');
        });

        // One live appointment per patient and slot. Old rows have no slot, so they never collide.
        DB::statement("CREATE UNIQUE INDEX appointments_active_slot_unique ON appointments (patient_id, slot_id) WHERE slot_id IS NOT NULL AND status IN ('requested', 'confirmed', 'checked_in')");
        // An appointment can be rescheduled away only once.
        DB::statement('CREATE UNIQUE INDEX appointments_rescheduled_from_unique ON appointments (rescheduled_from_id) WHERE rescheduled_from_id IS NOT NULL');
        // The chamber serial is unique inside a slot, which is what the doctor reads out.
        DB::statement('CREATE UNIQUE INDEX appointments_slot_serial_unique ON appointments (slot_id, serial_number) WHERE slot_id IS NOT NULL AND serial_number IS NOT NULL');

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE appointments ADD CONSTRAINT appointments_status_check CHECK (status IN ('pending', 'requested', 'confirmed', 'checked_in', 'completed', 'cancelled', 'no_show'))");
            DB::statement("ALTER TABLE appointments ADD CONSTRAINT appointments_visit_mode_check CHECK (visit_mode IN ('in_person', 'video', 'home'))");
            DB::statement("ALTER TABLE appointments ADD CONSTRAINT appointments_visit_type_check CHECK (visit_type IN ('first', 'follow_up', 'report_review'))");
            DB::statement('ALTER TABLE appointments ADD CONSTRAINT appointments_window_check CHECK (starts_at IS NULL OR ends_at IS NULL OR ends_at > starts_at)');
            // Only one direction is enforced: the current cancel path sets the status
            // without a timestamp, and refusing that would break it.
            DB::statement("ALTER TABLE appointments ADD CONSTRAINT appointments_cancelled_check CHECK (cancelled_at IS NULL OR status = 'cancelled')");
            DB::statement('ALTER TABLE appointments ADD CONSTRAINT appointments_fee_check CHECK (fee_minor IS NULL OR fee_minor >= 0)');
            DB::statement('ALTER TABLE appointments ADD CONSTRAINT appointments_serial_check CHECK (serial_number IS NULL OR serial_number > 0)');
        }
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS appointments_active_slot_unique');
        DB::statement('DROP INDEX IF EXISTS appointments_rescheduled_from_unique');
        DB::statement('DROP INDEX IF EXISTS appointments_slot_serial_unique');

        Schema::table('appointments', function (Blueprint $table): void {
            $table->dropIndex(['patient_id', 'starts_at']);
            $table->dropIndex(['professional_id', 'starts_at']);
            $table->dropIndex(['workspace_id', 'starts_at']);
            $table->dropIndex(['slot_id']);
            $table->dropIndex(['facility_id']);
            $table->dropIndex(['booked_by']);
            $table->dropIndex(['cancelled_by']);
            $table->dropConstrainedForeignId('slot_id');
            $table->dropConstrainedForeignId('facility_id');
            $table->dropConstrainedForeignId('booked_by');
            $table->dropConstrainedForeignId('cancelled_by');
            $table->dropConstrainedForeignId('rescheduled_from_id');
            $table->dropColumn([
                'visit_mode', 'visit_type', 'starts_at', 'ends_at', 'reason',
                'cancelled_at', 'cancel_reason_code', 'serial_number', 'fee_minor', 'currency',
            ]);
        });
    }
};
