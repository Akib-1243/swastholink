<?php

declare(strict_types=1);

namespace Tests\Feature\HealthcareAccess;

use App\Modules\HealthcareAccess\Offerings\Models\ServiceOffering;
use App\Modules\HealthcareAccess\ServiceCatalog\Models\HealthcareService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** A patient's own bookings and orders. */
final class BookingsAndOrdersTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private string $offering;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->offering = $this->makeOffering();
    }

    /** The clinic offers one service from the catalogue. */
    private function makeOffering(): string
    {
        $service = HealthcareService::query()->create([
            'code' => 'CONSULT', 'name' => 'General consultation', 'slug' => 'general-consultation',
        ]);

        return (string) ServiceOffering::query()->create([
            'service_id' => $service->id, 'workspace_id' => $this->workspace,
        ])->id;
    }

    public function test_a_patient_books_a_service_and_reads_it_back(): void
    {
        $booking = $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient,
            'serviceOfferingId' => $this->offering,
            'patientNote' => 'I would like a morning appointment.',
        ])->assertCreated()->assertJson([
            'patientId' => $this->patient,
            'workspaceId' => $this->workspace,
            'status' => 'requested',
            'patientNote' => 'I would like a morning appointment.',
        ]);

        $this->as($this->patientUser)->getJson('/api/v1/healthcare-access/bookings')
            ->assertOk()->assertJsonPath('meta.total', 1);
        $this->as($this->patientUser)->getJson('/api/v1/healthcare-access/bookings/'.$booking->json('id'))
            ->assertOk()->assertJsonPath('status', 'requested');
    }

    public function test_a_provider_lists_only_the_bookings_its_workspace_serves(): void
    {
        $booking = $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient, 'serviceOfferingId' => $this->offering,
        ])->assertCreated()->json('id');

        $this->as($this->doctor)->getJson('/api/v1/healthcare-access/bookings?workspaceId='.$this->workspace)
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $booking);
        $this->as($this->doctor)->getJson("/api/v1/healthcare-access/bookings/{$booking}?workspaceId={$this->workspace}")
            ->assertOk()->assertJsonPath('status', 'requested');

        // Someone who works elsewhere cannot read this workspace's bookings, or reach one through their own.
        $this->as($this->rival)->getJson('/api/v1/healthcare-access/bookings?workspaceId='.$this->workspace)->assertForbidden();
        $this->as($this->rival)->getJson("/api/v1/healthcare-access/bookings/{$booking}?workspaceId={$this->rivalWorkspace}")->assertNotFound();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->getJson('/api/v1/healthcare-access/bookings')->assertForbidden();
        $this->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient, 'serviceOfferingId' => $this->offering,
        ])->assertForbidden();
        $this->getJson('/api/v1/healthcare-access/orders')->assertForbidden();
    }

    public function test_a_patient_without_a_profile_is_refused(): void
    {
        $stranger = User::factory()->create();

        $this->as($stranger)->getJson('/api/v1/healthcare-access/bookings')->assertForbidden();
        $this->as($stranger)->getJson('/api/v1/healthcare-access/orders')->assertForbidden();
    }

    public function test_one_patient_cannot_read_the_booking_of_another(): void
    {
        $booking = $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient, 'serviceOfferingId' => $this->offering,
        ])->assertCreated();

        // The rival has no patient profile of their own, so the read is refused outright.
        $this->as($this->rival)->getJson('/api/v1/healthcare-access/bookings/'.$booking->json('id'))
            ->assertForbidden();
        $this->as($this->rival)->getJson('/api/v1/healthcare-access/bookings')->assertForbidden();

        // The rival may not book against the patient's profile.
        $this->as($this->rival)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient, 'serviceOfferingId' => $this->offering,
        ])->assertForbidden();
    }

    public function test_a_booking_of_another_patient_is_not_in_the_list(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient, 'serviceOfferingId' => $this->offering,
        ])->assertCreated();

        // A second patient with a profile of their own sees none of the first patient's bookings.
        $other = User::factory()->create();
        $otherPatient = $this->as($other)->postJson('/api/v1/patients', [
            'displayName' => 'Other Patient', 'birthDate' => '1988-01-01', 'administrativeGender' => 'male',
        ])->assertCreated()->json('id');

        $this->as($other)->getJson('/api/v1/healthcare-access/bookings')
            ->assertOk()->assertJsonPath('meta.total', 0);
        $this->as($other)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $otherPatient, 'serviceOfferingId' => $this->offering,
        ])->assertCreated();
    }

    public function test_a_booking_must_name_the_service_or_the_appointment(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient,
        ])->assertStatus(422);
    }

    public function test_a_withdrawn_offering_cannot_be_booked(): void
    {
        ServiceOffering::query()->whereKey($this->offering)->update(['status' => 'withdrawn']);

        $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient, 'serviceOfferingId' => $this->offering,
        ])->assertStatus(422);
    }

    public function test_a_booking_is_audited(): void
    {
        $booking = $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient, 'serviceOfferingId' => $this->offering,
        ])->assertCreated();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'clinical.care.write',
            'target_id' => $booking->json('id'),
            'outcome' => 'success',
        ]);
    }

    public function test_a_patient_places_an_order_and_reads_its_lines(): void
    {
        $order = $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/orders', [
            'patientId' => $this->patient,
            'workspaceId' => $this->workspace,
            'orderedAt' => '2026-03-04T10:00:00Z',
            'items' => [
                ['description' => 'Consultation', 'quantity' => 2, 'unitPriceMinor' => 150000],
                ['description' => 'Report copy', 'quantity' => 1, 'unitPriceMinor' => 5000],
            ],
        ])->assertCreated()->assertJson([
            'status' => 'placed',
            'currency' => 'BDT',
            'totalMinor' => 305000,
        ])->assertJsonCount(2, 'items');

        $this->as($this->patientUser)->getJson('/api/v1/healthcare-access/orders')
            ->assertOk()->assertJsonPath('meta.total', 1);
        $this->as($this->patientUser)->getJson('/api/v1/healthcare-access/orders/'.$order->json('id'))
            ->assertOk()->assertJsonPath('totalMinor', 305000)->assertJsonCount(2, 'items');
    }

    public function test_one_patient_cannot_read_the_order_of_another(): void
    {
        $order = $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/orders', [
            'patientId' => $this->patient,
            'workspaceId' => $this->workspace,
            'items' => [['description' => 'Consultation', 'quantity' => 1, 'unitPriceMinor' => 150000]],
        ])->assertCreated();

        $this->as($this->rival)->getJson('/api/v1/healthcare-access/orders/'.$order->json('id'))
            ->assertForbidden();
        $this->as($this->rival)->getJson('/api/v1/healthcare-access/orders')->assertForbidden();
    }

    public function test_an_order_must_have_at_least_one_line(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/orders', [
            'patientId' => $this->patient,
            'workspaceId' => $this->workspace,
            'items' => [],
        ])->assertStatus(422);
    }

    public function test_an_order_line_total_is_derived_not_accepted(): void
    {
        $order = $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/orders', [
            'patientId' => $this->patient,
            'workspaceId' => $this->workspace,
            'items' => [
                ['description' => 'Consultation', 'quantity' => 3, 'unitPriceMinor' => 150000, 'totalMinor' => 1],
            ],
        ])->assertCreated();

        $this->assertSame(450000, (int) $order->json('totalMinor'));
        $this->assertSame(450000, (int) $order->json('items.0.totalMinor'));
    }

    public function test_an_order_is_audited(): void
    {
        $order = $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/orders', [
            'patientId' => $this->patient,
            'workspaceId' => $this->workspace,
            'items' => [['description' => 'Consultation', 'quantity' => 1, 'unitPriceMinor' => 150000]],
        ])->assertCreated();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'clinical.care.write',
            'target_id' => $order->json('id'),
            'outcome' => 'success',
        ]);
    }

    public function test_the_registry_defines_no_other_access_operation(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/healthcare-access/bookings', [
            'patientId' => $this->patient, 'serviceOfferingId' => $this->offering,
        ])->assertCreated();
        $bookingId = DB::table('bookings')->value('id');

        // The registry defines list, read and create for bookings, and no amendment.
        $this->postJson("/api/v1/healthcare-access/bookings/{$bookingId}/amendments", [])
            ->assertNotFound();
        $this->patchJson("/api/v1/healthcare-access/bookings/{$bookingId}", [])
            ->assertStatus(405);
    }
}
