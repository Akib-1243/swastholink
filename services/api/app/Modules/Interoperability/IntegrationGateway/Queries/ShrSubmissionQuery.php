<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Queries;

use App\Modules\Interoperability\IntegrationGateway\Models\ShrSubmission;
use App\Modules\Interoperability\IntegrationGateway\Policies\ShrSubmissionPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The SHR submissions a user may see.
 *
 * @extends RecordQuery<ShrSubmission>
 */
final class ShrSubmissionQuery extends RecordQuery
{
    protected const array FILTERS = [
        'patientId' => 'patient_id',
        'workspaceId' => 'workspace_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ShrSubmissionPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ShrSubmission::class;
    }
}
