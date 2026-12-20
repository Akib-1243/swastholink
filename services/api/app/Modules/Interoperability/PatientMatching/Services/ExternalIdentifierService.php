<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Services;

use App\Modules\Interoperability\PatientMatching\Models\ExternalIdentifier;

/**
 * Maps a partner system's id to one of our records (gap G-11). Call inside a transaction.
 *
 * A repeat with the same record returns the existing mapping; a different record for the same external value is a
 * conflict (409) because that value already names someone or something else.
 */
final class ExternalIdentifierService
{
    public function map(string $connectionId, string $entityType, string $entityId, string $externalValue): ExternalIdentifier
    {
        $existing = ExternalIdentifier::query()
            ->where('connection_id', $connectionId)
            ->where('entity_type', $entityType)
            ->where('external_value', $externalValue)
            ->lockForUpdate()
            ->first();

        if ($existing !== null) {
            abort_if($existing->entity_id !== $entityId, 409, 'This external identifier is already mapped to another record.');

            return $existing;
        }

        return ExternalIdentifier::query()->create([
            'connection_id' => $connectionId,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'external_value' => $externalValue,
        ]);
    }

    /** The record a partner id names, when it is mapped. */
    public function resolve(string $connectionId, string $entityType, string $externalValue): ?ExternalIdentifier
    {
        return ExternalIdentifier::query()
            ->where('connection_id', $connectionId)
            ->where('entity_type', $entityType)
            ->where('external_value', $externalValue)
            ->first();
    }
}
