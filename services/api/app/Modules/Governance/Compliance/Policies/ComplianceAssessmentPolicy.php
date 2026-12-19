<?php

declare(strict_types=1);

namespace App\Modules\Governance\Compliance\Policies;

use App\Modules\Governance\Compliance\Models\ComplianceAssessment;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a compliance assessment.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<ComplianceAssessment>
 */
final class ComplianceAssessmentPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['document_id' => 'documents'];
}
