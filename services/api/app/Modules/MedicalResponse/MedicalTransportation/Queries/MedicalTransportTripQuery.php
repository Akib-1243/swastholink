<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransportation\Queries;

use App\Modules\MedicalResponse\MedicalTransportation\Models\MedicalTransportTrip;
use App\Modules\MedicalResponse\MedicalTransportation\Policies\MedicalTransportTripPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The medical transport trip records a user may see.
 *
 * @extends RecordQuery<MedicalTransportTrip>
 */
final class MedicalTransportTripQuery extends RecordQuery
{
    protected const array FILTERS = [
        'transferId' => 'transfer_id',
        'responseId' => 'response_id',
        'vehicleId' => 'vehicle_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(MedicalTransportTripPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return MedicalTransportTrip::class;
    }
}
