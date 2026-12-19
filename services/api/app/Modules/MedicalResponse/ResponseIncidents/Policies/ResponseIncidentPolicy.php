<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseIncidents\Policies;

use App\Modules\MedicalResponse\ResponseIncidents\Models\ResponseIncident;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a response incident.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them. A row reaches its workspace through `response_id active_responses`.
 *
 * @extends RecordPolicy<ResponseIncident>
 */
final class ResponseIncidentPolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    protected const array PATH = [['response_id', 'active_responses']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['response_id' => 'active_responses', 'incident_id' => 'incidents'];
}
