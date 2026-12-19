<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseAssignments\Queries;

use App\Modules\MedicalResponse\ResponseAssignments\Models\ResponseAssignment;
use App\Modules\MedicalResponse\ResponseAssignments\Policies\ResponseAssignmentPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The response assignment records a user may see.
 *
 * @extends RecordQuery<ResponseAssignment>
 */
final class ResponseAssignmentQuery extends RecordQuery
{
    protected const array FILTERS = [
        'responseId' => 'response_id',
        'responderId' => 'responder_id',
        'vehicleId' => 'vehicle_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ResponseAssignmentPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ResponseAssignment::class;
    }
}
