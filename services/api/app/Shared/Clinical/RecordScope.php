<?php

declare(strict_types=1);

namespace App\Shared\Clinical;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\HealthcareOperations\InpatientManagement\Models\InpatientStay;
use Illuminate\Support\Facades\DB;

/**
 * The workspace that a clinical record belongs to.
 *
 * Some records carry their workspace. Others reach it through the record they
 * belong to, so this service walks that chain once and every module answers
 * the same way.
 */
final class RecordScope
{
    /**
     * The workspace of a patient record.
     */
    public function workspaceOfRecord(string $recordId): ?string
    {
        return PatientRecord::query()->whereKey($recordId)->value('workspace_id');
    }

    /**
     * The workspace of an inpatient stay.
     */
    public function workspaceOfStay(string $stayId): ?string
    {
        return InpatientStay::query()->whereKey($stayId)->value('workspace_id');
    }

    /**
     * The workspace of an encounter, through the record it belongs to.
     */
    public function workspaceOfEncounter(string $encounterId): ?string
    {
        return DB::table('encounters')->where('encounters.id', $encounterId)
            ->join('patient_records', 'patient_records.id', '=', 'encounters.record_id')
            ->value('patient_records.workspace_id');
    }

    /**
     * The workspaces of the records of these encounters.
     *
     * @param  list<string>  $encounterIds
     * @return list<string>
     */
    public function workspaceIdsOfEncounters(array $encounterIds): array
    {
        if ($encounterIds === []) {
            return [];
        }

        return DB::table('encounters')->whereIn('encounters.id', $encounterIds)
            ->join('patient_records', 'patient_records.id', '=', 'encounters.record_id')
            ->pluck('patient_records.workspace_id')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * The workspaces of these records.
     *
     * @param  list<string>  $recordIds
     * @return list<string>
     */
    public function workspaceIdsOfRecords(array $recordIds): array
    {
        if ($recordIds === []) {
            return [];
        }

        return PatientRecord::query()->whereIn('id', $recordIds)->pluck('workspace_id')->unique()->values()->all();
    }

    /**
     * The workspaces of these stays.
     *
     * @param  list<string>  $stayIds
     * @return list<string>
     */
    public function workspaceIdsOfStays(array $stayIds): array
    {
        if ($stayIds === []) {
            return [];
        }

        return InpatientStay::query()->whereIn('id', $stayIds)->pluck('workspace_id')->unique()->values()->all();
    }
}
