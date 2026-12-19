<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Availability\Queries;

use App\Modules\HealthcareAccess\Availability\Models\OfferingAvailability;
use App\Modules\HealthcareAccess\Availability\Policies\OfferingAvailabilityPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The offering availability records a user may see.
 *
 * @extends RecordQuery<OfferingAvailability>
 */
final class OfferingAvailabilityQuery extends RecordQuery
{
    protected const array FILTERS = [
        'serviceOfferingId' => 'service_offering_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(OfferingAvailabilityPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return OfferingAvailability::class;
    }
}
