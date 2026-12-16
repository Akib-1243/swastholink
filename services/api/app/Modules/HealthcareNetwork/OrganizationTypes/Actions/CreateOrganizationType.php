<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\OrganizationTypes\Actions;

use App\Modules\HealthcareNetwork\OrganizationTypes\Models\OrganizationType;
use App\Modules\HealthcareNetwork\OrganizationTypes\Requests\StoreOrganizationTypeRequest;
use App\Modules\Platform\Audit\Services\AuditService;

/** Call inside a transaction. */
final class CreateOrganizationType
{
    public function __construct(private AuditService $audit) {}

    public function handle(StoreOrganizationTypeRequest $request): OrganizationType
    {
        $type = OrganizationType::query()->create($request->validated());
        $this->audit->record($request, 'organization_type.create', 'organization_type', $type->id);

        return $type;
    }
}
