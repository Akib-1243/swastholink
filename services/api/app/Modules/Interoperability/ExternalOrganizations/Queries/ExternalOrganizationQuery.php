<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\ExternalOrganizations\Queries;

use App\Modules\Interoperability\ExternalOrganizations\Models\ExternalOrganization;
use App\Modules\Interoperability\ExternalOrganizations\Policies\ExternalOrganizationPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The external organization records a user may see.
 *
 * @extends RecordQuery<ExternalOrganization>
 */
final class ExternalOrganizationQuery extends RecordQuery
{
    protected const array FILTERS = [
        'externalSystemId' => 'external_system_id',
        'organizationId' => 'organization_id',
        'facilityId' => 'facility_id',
    ];

    protected const ?string SEARCH = 'external_name';

    public function __construct(ExternalOrganizationPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ExternalOrganization::class;
    }
}
