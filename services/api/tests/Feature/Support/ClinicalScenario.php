<?php

declare(strict_types=1);

namespace Tests\Feature\Support;

use Illuminate\Testing\TestResponse;

/** A care scenario in which the clinic may read and write every kind of clinical entry. */
trait ClinicalScenario
{
    use CareScenario;

    private const array KINDS = ['encounter', 'clinical_note', 'diagnosis', 'allergy', 'observation', 'condition', 'procedure', 'immunization', 'care_plan', 'diagnostic_report'];

    private string $consent;

    private function createClinicalScenario(): void
    {
        $this->createCareScenario();
        $scopes = [];
        foreach (self::KINDS as $kind) {
            $scopes[] = ['recordKind' => $kind, 'action' => 'read'];
            $scopes[] = ['recordKind' => $kind, 'action' => 'write'];
        }
        $this->consent = $this->grant($scopes)->assertCreated()->json('id');
    }

    /**
     * The clinic's doctor adds one entry.
     *
     * @param  array<string, mixed>  $content
     */
    private function enter(string $path, array $content, string $eventAt = '2026-01-02T09:00:00Z'): TestResponse
    {
        return $this->as($this->doctor)->postJson("/api/v1/{$path}",
            ['patientId' => $this->patient, 'workspaceId' => $this->workspace, 'eventAt' => $eventAt, ...$content]);
    }
}
