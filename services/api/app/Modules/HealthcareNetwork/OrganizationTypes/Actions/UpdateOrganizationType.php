<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\OrganizationTypes\Actions;

use App\Modules\HealthcareNetwork\OrganizationTypes\Models\OrganizationType;
use App\Modules\HealthcareNetwork\OrganizationTypes\Requests\UpdateOrganizationTypeRequest;
use App\Modules\Platform\Audit\Services\AuditService;

/** Call inside a transaction. */
final class UpdateOrganizationType
{
    public function __construct(private AuditService $audit) {}

    public function handle(UpdateOrganizationTypeRequest $request, OrganizationType $type): void
    {
        $type->changeAtVersion($request->integer('version'), $request->safe()->except('version'));
        $this->audit->record($request, 'organization_type.update', 'organization_type', $type->id);
    }
}
