<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDocuments\Policies;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Services\ConsentEvaluationService;
use App\Modules\SharedServices\DocumentManagement\Models\Document;

/**
 * Only a clinician the patient lets write the record files a document into it,
 * and only a document of that same patient that passed its safety check.
 */
final class ClinicalDocumentPolicy
{
    public function __construct(private ConsentEvaluationService $consents) {}

    public function mayWrite(User $actor, PatientRecord $record): bool
    {
        return $this->consents->mayWrite($actor, $record->patient_id, $record->workspace_id, $record->record_kind, $record->id);
    }

    public function assertFileable(Document $document, PatientRecord $record): void
    {
        abort_unless($document->patient_id === $record->patient_id, 422, 'The document belongs to a different patient.');
        abort_unless($document->status === 'active' && $document->scan_status === 'clean', 409, 'Only an active document that passed its safety check can be filed.');
    }
}
