<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Listings\Queries;

use App\Modules\HealthcareAccess\Listings\Models\Listing;
use App\Modules\HealthcareAccess\Listings\Policies\ListingPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The listing records a user may see.
 *
 * @extends RecordQuery<Listing>
 */
final class ListingQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'serviceOfferingId' => 'service_offering_id',
        'testOfferingId' => 'test_offering_id',
        'packageId' => 'package_id',
    ];

    protected const ?string SEARCH = 'title';

    public function __construct(ListingPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Listing::class;
    }
}
