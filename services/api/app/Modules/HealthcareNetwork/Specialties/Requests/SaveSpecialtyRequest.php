<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Specialties\Requests;

use App\Modules\HealthcareNetwork\Specialties\Policies\SpecialtyPolicy;
use App\Shared\Catalog\SaveCatalogEntryRequest;

final class SaveSpecialtyRequest extends SaveCatalogEntryRequest
{
    public function authorize(): bool
    {
        return app(SpecialtyPolicy::class)->manage($this->user());
    }

    protected function table(): string
    {
        return 'specialties';
    }
}
