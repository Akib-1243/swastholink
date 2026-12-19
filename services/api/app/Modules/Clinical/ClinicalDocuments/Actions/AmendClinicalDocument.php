<?php

declare(strict_types=1);

namespace App\Modules\Clinical\ClinicalDocuments\Actions;

use App\Modules\Clinical\ClinicalDocuments\Models\ClinicalDocument;
use App\Modules\Clinical\ClinicalDocuments\Policies\ClinicalDocumentPolicy;
use App\Modules\Clinical\PatientRecords\Actions\AmendClinicalRecord;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\DocumentManagement\Models\Document;

/**
 * Corrects a filing through the clinical amendment path: consent is checked
 * there, and the document it replaces is kept in the record's history.
 * Call inside a transaction.
 */
final class AmendClinicalDocument
{
    public function __construct(private AmendClinicalRecord $amend, private ClinicalDocumentPolicy $policy) {}

    /**
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(User $actor, ClinicalDocument $filed, array $input): ClinicalDocument
    {
        $record = PatientRecord::query()->findOrFail($filed->record_id);
        $enteredInError = (bool) ($input['enteredInError'] ?? false);
        if (! $enteredInError) {
            $this->policy->assertFileable(Document::query()->findOrFail($input['documentId']), $record);
        }
        $this->amend->handle($actor, $record, (int) $input['version'], (string) $input['reasonCode'], null, $enteredInError, ['document_id' => $filed->document_id]);
        if (! $enteredInError) {
            $filed->forceFill(['document_id' => $input['documentId']])->save();
        }

        return $filed->refresh()->load(['document', 'record']);
    }
}
