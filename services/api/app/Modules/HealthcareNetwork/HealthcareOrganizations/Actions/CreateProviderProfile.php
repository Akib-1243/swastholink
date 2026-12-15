<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareOrganizations\Actions;

use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;

/** Makes an organization a healthcare provider. It stays a draft until a reviewer approves it. */
final class CreateProviderProfile
{
    public function handle(string $organizationId, string $organizationType): HealthcareOrganization
    {
        abort_if(HealthcareOrganization::query()->where('organization_id', $organizationId)->exists(), 409,
            'This organization already has a healthcare profile.');

        return HealthcareOrganization::query()->create([
            'organization_id' => $organizationId,
            'organization_type' => $organizationType,
        ]);
    }
}
