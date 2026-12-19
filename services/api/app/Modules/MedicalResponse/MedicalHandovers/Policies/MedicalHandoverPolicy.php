<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalHandovers\Policies;

use App\Modules\MedicalResponse\MedicalHandovers\Models\MedicalHandover;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a medical handover.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them. A row reaches its workspace through `response_id active_responses`.
 *
 * @extends RecordPolicy<MedicalHandover>
 */
final class MedicalHandoverPolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    protected const array PATH = [['response_id', 'active_responses']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['response_id' => 'active_responses', 'summary_record_id' => 'patient_records', 'document_id' => 'documents'];
}
