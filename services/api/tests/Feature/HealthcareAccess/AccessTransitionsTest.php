<?php

declare(strict_types=1);

namespace Tests\Feature\HealthcareAccess;

use App\Modules\HealthcareAccess\Availability\Models\OfferingAvailability;
use App\Modules\HealthcareAccess\Bookings\Models\Booking;
use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareAccess\Orders\Models\AccessOrder;
use App\Modules\HealthcareAccess\Reservations\Models\Reservation;
use App\Modules\HealthcareAccess\Reviews\Models\Review;
use App\Modules\HealthcareAccess\Reviews\Models\ReviewReport;
use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use Database\Seeders\HealthcareCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Feature\Support\CareScenario;

/**
 * The state changes a patient, a provider and a moderator may make.
 *
 * These are the HealthcareAccess operations the owner approved: the four states
 * a booking may reach, the four states an order may reach, the two states a
 * reservation may reach, and the two ways a report about a review is decided.
 */
final class AccessTransitionsTest extends TestCase
{
    use CareScenario;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
    }

    public function test_a_provider_confirms_a_booking(): void
    {
        $booking = $this->booking();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/confirm", ['version' => $booking->version])
            ->assertOk()
            ->assertJsonPath('status', 'confirmed');

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'confirmed']);
    }

    public function test_a_confirmed_booking_is_completed(): void
    {
        $booking = $this->confirmedBooking();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/complete", ['version' => $booking->version])
            ->assertOk()
            ->assertJsonPath('status', 'completed');
    }

    public function test_a_confirmed_booking_may_be_a_no_show(): void
    {
        $booking = $this->confirmedBooking();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/no-show", ['version' => $booking->version])
            ->assertOk()
            ->assertJsonPath('status', 'no_show');
    }

    public function test_the_patient_cancels_their_own_booking(): void
    {
        $booking = $this->booking();

        $this->as($this->patientUser)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/cancel", ['version' => $booking->version])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    public function test_a_provider_may_not_cancel_someone_elses_booking(): void
    {
        $booking = $this->booking();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/cancel", ['version' => $booking->version])
            ->assertForbidden();
    }

    public function test_a_patient_may_not_confirm_their_own_booking(): void
    {
        $booking = $this->booking();

        $this->as($this->patientUser)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/confirm", ['version' => $booking->version])
            ->assertForbidden();
    }

    public function test_a_booking_cannot_be_confirmed_twice(): void
    {
        $booking = $this->confirmedBooking();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/confirm", ['version' => $booking->version])
            ->assertStatus(409);
    }

    public function test_a_booking_cannot_be_completed_before_it_is_confirmed(): void
    {
        $booking = $this->booking();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/complete", ['version' => $booking->version])
            ->assertStatus(409);
    }

    public function test_a_stale_version_is_refused(): void
    {
        $booking = $this->booking();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/confirm", ['version' => $booking->version + 5])
            ->assertStatus(409);
    }

    public function test_a_change_needs_the_version(): void
    {
        $booking = $this->booking();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/confirm", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['version']);
    }

    public function test_an_account_with_no_role_may_not_confirm_a_booking(): void
    {
        $booking = $this->booking();

        $this->as($this->outsider)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/confirm", ['version' => $booking->version])
            ->assertForbidden();
    }

    public function test_confirming_a_booking_leaves_an_audit_record(): void
    {
        $booking = $this->booking();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/bookings/{$booking->id}/confirm", ['version' => $booking->version])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'booking.confirmed',
            'target_type' => 'booking',
            'target_id' => $booking->id,
        ]);
    }

    public function test_a_provider_accepts_an_order(): void
    {
        $order = $this->order();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/orders/{$order->id}/accept", ['version' => $order->version])
            ->assertOk()
            ->assertJsonPath('status', 'accepted');
    }

    public function test_an_accepted_order_is_completed(): void
    {
        $order = $this->acceptedOrder();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/orders/{$order->id}/complete", ['version' => $order->version])
            ->assertOk()
            ->assertJsonPath('status', 'completed');
    }

    public function test_the_patient_cancels_their_own_order(): void
    {
        $order = $this->order();

        $this->as($this->patientUser)
            ->postJson("/api/v1/healthcare-access/orders/{$order->id}/cancel", ['version' => $order->version])
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    public function test_an_order_cannot_be_accepted_twice(): void
    {
        $order = $this->acceptedOrder();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/orders/{$order->id}/accept", ['version' => $order->version])
            ->assertStatus(409);
    }

    public function test_a_provider_may_not_cancel_someone_elses_order(): void
    {
        $order = $this->order();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/orders/{$order->id}/cancel", ['version' => $order->version])
            ->assertForbidden();
    }

    public function test_the_provider_uses_a_reservation(): void
    {
        $reservation = $this->reservation();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/reservations/{$reservation->id}/use", ['version' => $reservation->version])
            ->assertOk()
            ->assertJsonPath('status', 'used');
    }

    public function test_the_holder_releases_a_reservation(): void
    {
        $reservation = $this->reservation();

        $this->as($this->patientUser)
            ->postJson("/api/v1/healthcare-access/reservations/{$reservation->id}/release", ['version' => $reservation->version])
            ->assertOk()
            ->assertJsonPath('status', 'released');
    }

    public function test_a_reservation_cannot_be_used_twice(): void
    {
        $reservation = $this->reservation();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/reservations/{$reservation->id}/use", ['version' => $reservation->version])
            ->assertOk();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/reservations/{$reservation->id}/use", ['version' => $reservation->version + 1])
            ->assertStatus(409);
    }

    public function test_an_account_with_no_role_may_not_use_a_reservation(): void
    {
        $reservation = $this->reservation();

        $this->as($this->outsider)
            ->postJson("/api/v1/healthcare-access/reservations/{$reservation->id}/use", ['version' => $reservation->version])
            ->assertForbidden();
    }

    public function test_a_provider_upholds_a_report(): void
    {
        $report = $this->report();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/reviews/reports/{$report->id}/uphold", ['version' => $report->version])
            ->assertOk()
            ->assertJsonPath('id', $report->review_id)
            ->assertJsonPath('moderationStatus', 'rejected');

        $this->assertDatabaseHas('review_reports', ['id' => $report->id, 'status' => 'upheld']);
    }

    public function test_a_provider_dismisses_a_report(): void
    {
        $report = $this->report();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/reviews/reports/{$report->id}/dismiss", ['version' => $report->version])
            ->assertOk();

        $this->assertDatabaseHas('review_reports', ['id' => $report->id, 'status' => 'dismissed']);
    }

    public function test_a_report_cannot_be_decided_twice(): void
    {
        $report = $this->report();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/reviews/reports/{$report->id}/dismiss", ['version' => $report->version])
            ->assertOk();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/reviews/reports/{$report->id}/uphold", ['version' => $report->version + 1])
            ->assertStatus(409);
    }

    public function test_an_account_with_no_role_may_not_decide_a_report(): void
    {
        $report = $this->report();

        $this->as($this->outsider)
            ->postJson("/api/v1/healthcare-access/reviews/reports/{$report->id}/dismiss", ['version' => $report->version])
            ->assertForbidden();
    }

    public function test_deciding_a_report_leaves_an_audit_record(): void
    {
        $report = $this->report();

        $this->as($this->doctor)
            ->postJson("/api/v1/healthcare-access/reviews/reports/{$report->id}/uphold", ['version' => $report->version])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'review_report.upheld',
            'target_type' => 'review_report',
            'target_id' => $report->id,
        ]);
    }

    public function test_an_unknown_booking_is_not_found(): void
    {
        $this->as($this->doctor)
            ->postJson('/api/v1/healthcare-access/bookings/00000000-0000-4000-8000-000000000000/confirm', ['version' => 1])
            ->assertNotFound();
    }

    /** A booking the patient has just made. */
    private function booking(): Booking
    {
        return Booking::query()->create([
            'patient_id' => $this->patient,
            'workspace_id' => $this->workspace,
            'status' => 'requested',
        ]);
    }

    /** A booking the provider has already confirmed. */
    private function confirmedBooking(): Booking
    {
        $booking = $this->booking();
        $booking->status = 'confirmed';
        $booking->save();

        return $booking;
    }

    private function order(): AccessOrder
    {
        return AccessOrder::query()->create([
            'patient_id' => $this->patient,
            'workspace_id' => $this->workspace,
            'ordered_at' => now(),
            'currency' => 'BDT',
            'total_minor' => 100,
            'status' => 'placed',
        ]);
    }

    private function acceptedOrder(): AccessOrder
    {
        $order = $this->order();
        $order->status = 'accepted';
        $order->save();

        return $order;
    }

    /** A hold the patient took on a slot the clinic offers. */
    private function reservation(): Reservation
    {
        $offeringId = $this->offeringId();

        $availability = OfferingAvailability::query()->create([
            'service_offering_id' => $offeringId,
            'starts_at' => now()->addHour(),
            'ends_at' => now()->addHours(2),
            'capacity' => 1,
            'booked_count' => 0,
            'status' => 'open',
        ]);

        // A hold that is used stands behind the booking that took the place.
        $booking = Booking::query()->create([
            'patient_id' => $this->patient,
            'workspace_id' => $this->workspace,
            'service_offering_id' => $offeringId,
            'status' => 'requested',
        ]);

        return Reservation::query()->create([
            'availability_id' => $availability->id,
            'booking_id' => $booking->id,
            'held_by' => $this->patientUser->id,
            'quantity' => 1,
            'expires_at' => now()->addMinutes(5),
            'status' => 'held',
        ]);
    }

    private function report(): ReviewReport
    {
        $review = Review::query()->create([
            'booking_id' => $this->booking()->id,
            'author_id' => $this->patientUser->id,
            'rating' => 2,
            'body' => 'The waiting room was cold.',
            'moderation_status' => 'published',
        ]);

        return ReviewReport::query()->create([
            'review_id' => $review->id,
            'reported_by' => $this->outsider->id,
            'reason_code' => 'abusive',
            'status' => 'open',
        ]);
    }

    /** An offering the clinic provides. */
    private function offeringId(): string
    {
        $this->seed(HealthcareCatalogSeeder::class);

        $serviceId = (string) HealthcareService::query()->where('code', 'GENERAL_CONSULTATION')->value('id');

        return (string) ServiceOffering::query()->create([
            'service_id' => $serviceId,
            'workspace_id' => $this->workspace,
            'status' => 'active',
        ])->id;
    }
}
