<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\OrganizationTypes\Requests;

use App\Modules\HealthcareNetwork\OrganizationTypes\Policies\OrganizationTypePolicy;
use App\Shared\Catalog\SaveCatalogEntryRequest;

class StoreOrganizationTypeRequest extends SaveCatalogEntryRequest
{
    public function authorize(): bool
    {
        return app(OrganizationTypePolicy::class)->manage($this->user());
    }

    protected function table(): string
    {
        return 'organization_types';
    }
}
