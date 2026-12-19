<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDocuments\Actions;

use App\Modules\Clinical\ClinicalDocuments\Models\ClinicalDocument;
use App\Modules\Clinical\ClinicalDocuments\Policies\ClinicalDocumentPolicy;
use App\Modules\Clinical\PatientRecords\Enums\ClinicalRecordStatus;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\DocumentManagement\Models\Document;

/** Files a document into a record once. Call inside a transaction. */
final class CreateClinicalDocument
{
    public function __construct(private ClinicalDocumentPolicy $policy) {}

    public function handle(User $actor, string $documentId, string $recordId): ClinicalDocument
    {
        $record = PatientRecord::query()->whereKey($recordId)->lockForUpdate()->firstOrFail();
        // The same answer as a missing record, so ids cannot be tested here.
        abort_unless($this->policy->mayWrite($actor, $record), 404);
        abort_if($record->status === ClinicalRecordStatus::EnteredInError, 409, 'This record was entered in error.');
        $this->policy->assertFileable(Document::query()->findOrFail($documentId), $record);
        abort_if(ClinicalDocument::query()->where('document_id', $documentId)->where('record_id', $recordId)->exists(), 409, 'This document is already filed here.');

        $filed = ClinicalDocument::query()->create(['document_id' => $documentId, 'record_id' => $recordId]);
        $record->forceFill(['has_content' => true])->save();

        return $filed->load(['document', 'record']);
    }
}
