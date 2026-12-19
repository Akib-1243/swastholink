<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\InstitutionalManagement\Queries;

use App\Modules\HealthcareOperations\InstitutionalManagement\Models\InstitutionalProfile;
use App\Modules\HealthcareOperations\InstitutionalManagement\Policies\InstitutionalProfilePolicy;
use App\Shared\Records\RecordQuery;

/**
 * The institutional profile records a user may see.
 *
 * @extends RecordQuery<InstitutionalProfile>
 */
final class InstitutionalProfileQuery extends RecordQuery
{
    protected const array FILTERS = [
        'organizationId' => 'organization_id',
        'ownership' => 'ownership',
    ];

    protected const ?string SEARCH = null;

    public function __construct(InstitutionalProfilePolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return InstitutionalProfile::class;
    }
}
