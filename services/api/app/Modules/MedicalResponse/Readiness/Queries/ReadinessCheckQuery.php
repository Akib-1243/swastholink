<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Readiness\Queries;

use App\Modules\MedicalResponse\Readiness\Models\ReadinessCheck;
use App\Modules\MedicalResponse\Readiness\Policies\ReadinessCheckPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The readiness check records a user may see.
 *
 * @extends RecordQuery<ReadinessCheck>
 */
final class ReadinessCheckQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'vehicleId' => 'vehicle_id',
        'outcome' => 'outcome',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ReadinessCheckPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ReadinessCheck::class;
    }
}
