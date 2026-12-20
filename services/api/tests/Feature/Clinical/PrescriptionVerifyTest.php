<?php

declare(strict_types=1);

namespace Tests\Feature\Clinical;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/** Pharmacy prescription verification (gap G-17, Slice 27): read-only validity and lines for a workspace with read consent. */
final class PrescriptionVerifyTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const string PATH = '/api/v1/prescriptions';

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->grant([
            ['action' => 'read', 'recordKind' => 'prescription'],
            ['action' => 'write', 'recordKind' => 'prescription'],
        ])->assertCreated();
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function prescribe(array $changes = []): array
    {
        $response = $this->as($this->doctor)->postJson(self::PATH, array_merge([
            'patientId' => $this->patient,
            'workspaceId' => $this->workspace,
            'eventAt' => '2026-01-02T09:00:00Z',
            'items' => [[
                'medicationName' => 'Synthetic amoxicillin 500 mg',
                'doseText' => '1 capsule',
                'frequencyText' => 'three times a day',
                'quantity' => 21,
                'quantityUnit' => 'capsule',
                'refillsAllowed' => 1,
                'instructions' => 'Only for the pharmacy',
            ]],
        ], $changes))->assertCreated();

        return [(string) $response->json('id'), (string) $response->json('record.id')];
    }

    public function test_a_pharmacy_with_read_consent_sees_validity_and_lines_without_free_text(): void
    {
        [$id] = $this->prescribe();

        $response = $this->as($this->doctor)->getJson(self::PATH."/{$id}/verify")
            ->assertOk()
            ->assertJsonPath('prescriptionId', $id)
            ->assertJsonPath('validity', 'valid')
            ->assertJsonPath('version', 1)
            ->assertJsonPath('items.0.medicationName', 'Synthetic amoxicillin 500 mg')
            ->assertJsonPath('items.0.doseText', '1 capsule')
            ->assertJsonPath('items.0.frequencyText', 'three times a day')
            ->assertJsonPath('items.0.quantity', 21)
            ->assertJsonPath('items.0.refillsAllowed', 1)
            ->assertJsonPath('dispenses.count', 0)
            ->assertJsonMissingPath('instructions')
            ->assertJsonMissingPath('items.0.instructions');

        $this->assertNotEmpty($response->json('patient.displayName'));
        $this->assertNotEmpty($response->json('prescriberWorkspace.name'));
        $this->assertDatabaseHas('audit_events', ['action' => 'prescription.verify']);
    }

    public function test_a_cancelled_prescription_reads_as_cancelled(): void
    {
        [$id] = $this->prescribe();

        $this->as($this->doctor)->postJson(self::PATH."/{$id}/cancel", [
            'version' => 1, 'cancelled' => true, 'reasonCode' => 'incorrect_entry',
        ])->assertOk();

        $this->as($this->doctor)->getJson(self::PATH."/{$id}/verify")->assertOk()->assertJsonPath('validity', 'cancelled');
    }

    public function test_a_prescription_past_its_valid_until_reads_as_expired(): void
    {
        [$id] = $this->prescribe(['validUntil' => now('Asia/Dhaka')->toDateString()]);

        $this->as($this->doctor)->getJson(self::PATH."/{$id}/verify")->assertOk()->assertJsonPath('validity', 'valid');

        $this->travel(2)->days();

        $this->as($this->doctor)->getJson(self::PATH."/{$id}/verify")->assertOk()->assertJsonPath('validity', 'expired');
    }

    public function test_a_prescription_entered_in_error_is_not_valid(): void
    {
        [$id, $recordId] = $this->prescribe();

        PatientRecord::query()->whereKey($recordId)->update(['status' => 'entered_in_error']);

        $this->as($this->doctor)->getJson(self::PATH."/{$id}/verify")->assertOk()->assertJsonPath('validity', 'entered_in_error');
    }

    public function test_a_professional_without_consent_cannot_verify(): void
    {
        [$id] = $this->prescribe();

        $this->as($this->rival)->getJson(self::PATH."/{$id}/verify")->assertNotFound();
        $this->as($this->rival)->getJson(self::PATH.'/'.(string) Str::uuid().'/verify')->assertNotFound();

        $this->assertSame(0, DB::table('audit_events')->where('action', 'prescription.verify')->count());
    }
}
