<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseIncidents\Queries;

use App\Modules\MedicalResponse\ResponseIncidents\Models\ResponseIncident;
use App\Modules\MedicalResponse\ResponseIncidents\Policies\ResponseIncidentPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The response incident records a user may see.
 *
 * @extends RecordQuery<ResponseIncident>
 */
final class ResponseIncidentQuery extends RecordQuery
{
    protected const array FILTERS = [
        'responseId' => 'response_id',
        'incidentId' => 'incident_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ResponseIncidentPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ResponseIncident::class;
    }
}
