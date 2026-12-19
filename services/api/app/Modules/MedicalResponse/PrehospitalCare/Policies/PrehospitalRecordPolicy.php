<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\PrehospitalCare\Policies;

use App\Modules\MedicalResponse\PrehospitalCare\Models\PrehospitalRecord;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a prehospital record.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them. A row reaches its workspace through `response_id active_responses`.
 *
 * @extends RecordPolicy<PrehospitalRecord>
 */
final class PrehospitalRecordPolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    protected const array PATH = [['response_id', 'active_responses']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['record_id' => 'patient_records', 'response_id' => 'active_responses'];
}
