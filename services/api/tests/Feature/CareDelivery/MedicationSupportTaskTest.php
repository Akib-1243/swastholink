<?php

declare(strict_types=1);

namespace Tests\Feature\CareDelivery;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

/**
 * The patient records their own doses (owner decision, 19 December 2026).
 * Anyone else needs the patient's care-plan consent to see or change the task.
 */
final class MedicationSupportTaskTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1/care-delivery/medication-support';

    public function test_the_patient_records_their_own_doses_without_consent(): void
    {
        $this->createCareScenario();
        $consent = $this->grantCare();
        $episode = $this->openEpisode();
        $item = $this->prescriptionItem();

        $taken = $this->task($episode, $item, now()->subMinutes(10))->assertCreated()
            ->assertJsonPath('status', 'due')->assertJsonPath('version', 1)->json('id');
        $skipped = $this->task($episode, $item, now()->addMinutes(10))->assertCreated()->json('id');
        $missed = $this->task($episode, $item, now()->subMinutes(20))->assertCreated()->json('id');

        // The clinic needs the patient's consent to see or change care tasks.
        $this->as($this->doctor)->getJson(self::PATH)->assertOk()->assertJsonCount(3, 'data');
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$consent}/revoke")->assertOk();
        $this->as($this->doctor)->getJson(self::PATH)->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->doctor)->postJson(self::PATH."/{$taken}/take", ['version' => 1])->assertNotFound();
        $this->as($this->rival)->getJson(self::PATH)->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->rival)->postJson(self::PATH."/{$taken}/take", ['version' => 1])->assertNotFound();

        // The patient reads their own doses and records what happened.
        $this->as($this->patientUser)->getJson(self::PATH)->assertOk()->assertJsonCount(3, 'data');

        $this->as($this->patientUser)->postJson(self::PATH."/{$taken}/take", ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'taken')->assertJsonPath('version', 2);
        $this->assertDatabaseHas('medication_support_tasks', [
            'id' => $taken, 'status' => 'taken', 'confirmed_by' => $this->patientUser->id,
        ]);
        $this->assertNotNull(DB::table('medication_support_tasks')->where('id', $taken)->value('confirmed_at'));
        $this->assertDatabaseHas('audit_events', ['action' => 'clinical.care.write', 'target_id' => $taken]);

        // A dose cannot change twice, and a stale version is refused.
        $this->postJson(self::PATH."/{$taken}/skip", ['version' => 2])->assertConflict();
        $this->postJson(self::PATH."/{$skipped}/skip", ['version' => 9])->assertConflict();

        // Missed is only for a dose whose time has come; a future dose may be skipped.
        $this->postJson(self::PATH."/{$skipped}/miss", ['version' => 1])->assertConflict();
        $this->postJson(self::PATH."/{$skipped}/skip", ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'skipped');
        $this->postJson(self::PATH."/{$missed}/miss", ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'missed');
    }

    public function test_a_clinic_can_manage_doses_only_while_the_patient_allows_care(): void
    {
        $this->createCareScenario();
        $consent = $this->grantCare();
        $episode = $this->openEpisode();
        $item = $this->prescriptionItem();
        $first = $this->task($episode, $item, now()->subMinutes(10))->assertCreated()->json('id');
        $second = $this->task($episode, $item, now()->subMinutes(5))->assertCreated()->json('id');

        $this->as($this->doctor)->getJson(self::PATH)->assertOk()->assertJsonCount(2, 'data');
        $this->as($this->doctor)->postJson(self::PATH."/{$first}/take", ['version' => 1])
            ->assertOk()->assertJsonPath('status', 'taken');
        $this->assertDatabaseHas('medication_support_tasks', [
            'id' => $first, 'status' => 'taken', 'confirmed_by' => $this->doctor->id,
        ]);

        $this->as($this->patientUser)->postJson("/api/v1/consents/{$consent}/revoke")->assertOk();
        $this->as($this->doctor)->getJson(self::PATH)->assertOk()->assertJsonCount(0, 'data');
        $this->as($this->doctor)->postJson(self::PATH."/{$second}/skip", ['version' => 1])->assertNotFound();
    }

    private function grantCare(): string
    {
        return $this->grant([
            ['action' => 'read', 'recordKind' => 'care_plan'],
            ['action' => 'write', 'recordKind' => 'care_plan'],
            ['action' => 'read', 'recordKind' => 'prescription'],
            ['action' => 'write', 'recordKind' => 'prescription'],
        ])->assertCreated()->json('id');
    }

    private function openEpisode(): string
    {
        $created = $this->as($this->doctor)->postJson('/api/v1/care-delivery/care-episodes', [
            'patientId' => $this->patient, 'workspaceId' => $this->workspace,
            'title' => 'Synthetic care plan', 'startsAt' => now()->toIso8601ZuluString(),
        ])->assertCreated()->assertJsonPath('status', 'planned');

        $this->postJson('/api/v1/care-delivery/care-episodes/'.$created->json('id').'/activate', ['version' => $created->json('version')])
            ->assertOk()->assertJsonPath('status', 'active');

        return $created->json('id');
    }

    private function prescriptionItem(): string
    {
        $rx = $this->as($this->doctor)->postJson('/api/v1/prescriptions', [
            'patientId' => $this->patient, 'workspaceId' => $this->workspace,
            'eventAt' => now()->toIso8601ZuluString(),
            'items' => [['medicationName' => 'Synthetic item', 'doseText' => '1 tablet', 'frequencyText' => 'once daily']],
        ])->assertCreated()->json('id');

        return (string) DB::table('prescription_items')->where('prescription_id', $rx)->value('id');
    }

    private function task(string $episode, string $item, \DateTimeInterface $due): TestResponse
    {
        return $this->as($this->doctor)->postJson(self::PATH, [
            'episodeId' => $episode, 'prescriptionItemId' => $item, 'dueAt' => $due->format('Y-m-d\TH:i:s\Z'),
        ]);
    }
}
