<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\MedicalTransfers\Queries;

use App\Modules\MedicalResponse\MedicalTransfers\Models\MedicalTransfer;
use App\Modules\MedicalResponse\MedicalTransfers\Policies\MedicalTransferPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The medical transfer records a user may see.
 *
 * @extends RecordQuery<MedicalTransfer>
 */
final class MedicalTransferQuery extends RecordQuery
{
    protected const array FILTERS = [
        'responseId' => 'response_id',
        'patientId' => 'patient_id',
        'originFacilityId' => 'origin_facility_id',
        'destinationFacilityId' => 'destination_facility_id',
        'stayId' => 'stay_id',
        'urgency' => 'urgency',
    ];

    protected const ?string SEARCH = null;

    public function __construct(MedicalTransferPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return MedicalTransfer::class;
    }
}
