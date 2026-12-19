<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Listings\Policies;

use App\Modules\HealthcareAccess\Listings\Models\Listing;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a listing.
 *
 * Managers of the workspace change these records; readers may read them.
 *
 * @extends RecordPolicy<Listing>
 */
final class ListingPolicy extends RecordPolicy
{

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = ['service_offering_id' => 'service_offerings', 'test_offering_id' => 'test_offerings', 'package_id' => 'healthcare_packages'];
}
