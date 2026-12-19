<?php

declare(strict_types=1);

namespace App\Modules\Finance\ServicePricing\Policies;

use App\Modules\Finance\ServicePricing\Models\ServicePrice;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a service price.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `service_offering_id service_offerings`.
 *
 * @extends RecordPolicy<ServicePrice>
 */
final class ServicePricePolicy extends RecordPolicy
{

    protected const array PATH = [['service_offering_id', 'service_offerings']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['service_offering_id' => 'service_offerings', 'test_offering_id' => 'test_offerings', 'package_id' => 'healthcare_packages', 'product_id' => 'products'];
}
