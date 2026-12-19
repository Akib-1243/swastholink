<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The HealthcareAccess tables the state transitions need.
 *
 * The designed data dictionary (SL-DB-127, SL-DB-129, SL-DB-134, SL-DB-268)
 * describes availability, reservations, reviews and review reports, and widens
 * the booking and order lifecycles to the states the owner approved:
 *
 *  - a booking is requested, confirmed, completed, cancelled or a no-show;
 *  - an order is a draft, placed, accepted, completed or cancelled.
 *
 * The earlier migration allowed a narrower set of states, so its check
 * constraints are replaced here.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offering_availability', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('service_offering_id')->constrained('service_offerings')->restrictOnDelete();
            $table->timestampTz('starts_at');
            $table->timestampTz('ends_at');
            $table->unsignedInteger('capacity')->default(1);
            $table->unsignedInteger('booked_count')->default(0);
            $table->string('status', 16)->default('open');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['service_offering_id', 'starts_at']);
            $table->index(['status', 'ends_at']);
        });

        Schema::create('reservations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('availability_id')->constrained('offering_availability')->restrictOnDelete();
            // A reservation may stand on its own, or be the hold behind a booking.
            $table->foreignUuid('booking_id')->nullable()->constrained('bookings')->restrictOnDelete();
            $table->foreignUuid('held_by')->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->timestampTz('expires_at');
            $table->string('status', 16)->default('held');
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['availability_id']);
            $table->index(['held_by']);
            $table->index(['status', 'expires_at']);
        });

        Schema::create('reviews', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('appointment_id')->nullable()->constrained('appointments')->restrictOnDelete();
            $table->foreignUuid('booking_id')->nullable()->constrained('bookings')->restrictOnDelete();
            $table->foreignUuid('author_id')->constrained('users')->restrictOnDelete();
            $table->unsignedSmallInteger('rating');
            $table->text('body')->nullable();
            $table->string('moderation_status', 16)->default('pending');
            $table->foreignUuid('moderated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('provider_reply')->nullable();
            $table->timestampTz('provider_replied_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['author_id']);
            $table->index(['moderated_by']);
            $table->index(['booking_id']);
        });

        Schema::create('review_reports', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('review_id')->constrained('reviews')->restrictOnDelete();
            $table->foreignUuid('reported_by')->constrained('users')->restrictOnDelete();
            $table->string('reason_code', 64);
            $table->text('details')->nullable();
            $table->string('status', 16)->default('open');
            $table->foreignUuid('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('decided_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->index(['review_id']);
            $table->index(['reported_by']);
            $table->index(['decided_by']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check');
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status IN ('pending', 'requested', 'confirmed', 'completed', 'cancelled', 'no_show'))");

            DB::statement('ALTER TABLE access_orders DROP CONSTRAINT IF EXISTS access_orders_status_check');
            DB::statement("ALTER TABLE access_orders ADD CONSTRAINT access_orders_status_check CHECK (status IN ('draft', 'placed', 'accepted', 'completed', 'cancelled'))");

            DB::statement("ALTER TABLE offering_availability ADD CONSTRAINT offering_availability_status_check CHECK (status IN ('open', 'closed'))");
            DB::statement('ALTER TABLE offering_availability ADD CONSTRAINT offering_availability_window_check CHECK (ends_at > starts_at AND capacity > 0 AND booked_count >= 0 AND booked_count <= capacity)');

            DB::statement("ALTER TABLE reservations ADD CONSTRAINT reservations_status_check CHECK (status IN ('held', 'used', 'released', 'expired'))");
            DB::statement('ALTER TABLE reservations ADD CONSTRAINT reservations_quantity_check CHECK (quantity > 0 AND (status <> \'used\' OR booking_id IS NOT NULL))');

            DB::statement("ALTER TABLE reviews ADD CONSTRAINT reviews_moderation_status_check CHECK (moderation_status IN ('pending', 'published', 'rejected'))");
            DB::statement('ALTER TABLE reviews ADD CONSTRAINT reviews_rating_check CHECK (rating BETWEEN 1 AND 5)');
            DB::statement('ALTER TABLE reviews ADD CONSTRAINT reviews_subject_check CHECK (num_nonnulls(appointment_id, booking_id) = 1)');

            DB::statement("ALTER TABLE review_reports ADD CONSTRAINT review_reports_status_check CHECK (status IN ('open', 'upheld', 'dismissed'))");
            DB::statement('ALTER TABLE review_reports ADD CONSTRAINT review_reports_decision_check CHECK ((status = \'open\') = (decided_at IS NULL))');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('review_reports');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('offering_availability');
    }
};
