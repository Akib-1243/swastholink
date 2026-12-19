<?php

declare(strict_types=1);

namespace App\Modules\Finance\ServicePricing\Queries;

use App\Modules\Finance\ServicePricing\Models\ServicePrice;
use App\Modules\Finance\ServicePricing\Policies\ServicePricePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The service price records a user may see.
 *
 * @extends RecordQuery<ServicePrice>
 */
final class ServicePriceQuery extends RecordQuery
{
    protected const array FILTERS = [
        'serviceOfferingId' => 'service_offering_id',
        'testOfferingId' => 'test_offering_id',
        'packageId' => 'package_id',
        'productId' => 'product_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ServicePricePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ServicePrice::class;
    }
}
