<?php

declare(strict_types=1);

namespace App\Modules\PersonalHealth\HealthGraph\Services;

use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordKind;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;

/**
 * Draws only links that were really written down: whose record it is, the visit it was written in,
 * the report it is part of, the workspace and the author. It never guesses that one thing caused another.
 *
 * @phpstan-type Node array{id: string, type: string, label: string|null, eventAt: string|null}
 * @phpstan-type Edge array{from: string, to: string, type: string}
 */
final class HealthGraphService
{
    /**
     * @param  list<PatientRecord>  $records
     * @return array{nodes: list<Node>, edges: list<Edge>}
     */
    public function build(array $records): array
    {
        $visits = [];
        $observations = [];
        foreach ($records as $record) {
            $entryId = $record->content['id'] ?? null;
            if ($record->record_kind === ClinicalRecordKind::Encounter && $entryId !== null) {
                $visits[$entryId] = "record:{$record->id}";
            } elseif ($record->record_kind === ClinicalRecordKind::Observation && $entryId !== null) {
                $observations[$entryId] = "record:{$record->id}";
            }
        }

        $nodes = [];
        $edges = [];
        foreach ($records as $record) {
            $id = "record:{$record->id}";
            $nodes[$id] = $this->node($id, $record->record_kind->value, $this->label($record), $record->event_at->toIso8601ZuluString());

            $patient = "patient:{$record->patient_id}";
            $nodes[$patient] ??= $this->node($patient, 'patient', $record->patient?->display_name);
            $edges[] = ['from' => $id, 'to' => $patient, 'type' => 'record_of'];

            $workspace = "workspace:{$record->workspace_id}";
            $nodes[$workspace] ??= $this->node($workspace, 'workspace', $record->workspace?->name);
            $edges[] = ['from' => $id, 'to' => $workspace, 'type' => 'recorded_at'];

            $author = $record->author?->professional;
            if ($author !== null) {
                $nodes["professional:{$author->id}"] ??= $this->node("professional:{$author->id}", 'professional', $author->public_name);
                $edges[] = ['from' => $id, 'to' => "professional:{$author->id}", 'type' => 'recorded_by'];
            }

            // Only when the reader can also see that visit on this page.
            $visit = $visits[$record->content['encounterId'] ?? ''] ?? null;
            if ($visit !== null) {
                $edges[] = ['from' => $id, 'to' => $visit, 'type' => 'during_encounter'];
            }
            foreach ($record->content['observationIds'] ?? [] as $observationId) {
                if (isset($observations[$observationId])) {
                    $edges[] = ['from' => $observations[$observationId], 'to' => $id, 'type' => 'part_of_report'];
                }
            }
        }

        return ['nodes' => array_values($nodes), 'edges' => $edges];
    }

    /** A short name. The text of a note stays in the timeline. */
    private function label(PatientRecord $record): ?string
    {
        $label = $record->content['display'] ?? $record->content['substance'] ?? $record->content['title'] ?? $record->content['encounterType'] ?? null;

        return is_string($label) ? $label : null;
    }

    /**
     * @return Node
     */
    private function node(string $id, string $type, ?string $label, ?string $eventAt = null): array
    {
        return ['id' => $id, 'type' => $type, 'label' => $label, 'eventAt' => $eventAt];
    }
}
