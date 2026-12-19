<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransportation\Policies;

use App\Modules\MedicalResponse\MedicalTransportation\Models\MedicalTransportTrip;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a medical transport trip.
 *
 * The verified professionals and managers of the workspace act on these records; readers may read them. A row reaches its workspace through `response_id active_responses`.
 *
 * @extends RecordPolicy<MedicalTransportTrip>
 */
final class MedicalTransportTripPolicy extends RecordPolicy
{
    protected const string ACCESS = 'clinical';

    protected const array PATH = [['response_id', 'active_responses']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['response_id' => 'active_responses', 'vehicle_id' => 'fleet_vehicles'];
}
