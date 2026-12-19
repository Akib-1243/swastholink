<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseRequests\Queries;

use App\Modules\MedicalResponse\ResponseRequests\Models\ResponseRequest;
use App\Modules\MedicalResponse\ResponseRequests\Policies\ResponseRequestPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The response request records a user may see.
 *
 * @extends RecordQuery<ResponseRequest>
 */
final class ResponseRequestQuery extends RecordQuery
{
    protected const array FILTERS = [
        'patientId' => 'patient_id',
        'areaId' => 'area_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ResponseRequestPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ResponseRequest::class;
    }
}
