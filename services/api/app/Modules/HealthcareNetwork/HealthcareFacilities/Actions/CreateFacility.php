<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\HealthcareFacilities\Actions;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class CreateFacility
{
    /**
     * @param  array{name: string, city?: string|null, district?: string|null, address?: string|null}  $data
     */
    public function handle(HealthcareOrganization $organization, array $data): HealthcareFacility
    {
        // Locking the organization makes a repeated request see the first one.
        HealthcareOrganization::query()->whereKey($organization->id)->lockForUpdate()->first();
        $name = trim($data['name']);
        $facilities = HealthcareFacility::query()->where('healthcare_organization_id', $organization->id);
        if ((clone $facilities)->where('name', $name)->exists()) {
            throw ValidationException::withMessages(['name' => ['This organization already has a facility with this name.']]);
        }

        $slug = Str::slug($name);
        if ($slug === '' || (clone $facilities)->where('slug', $slug)->exists()) {
            $slug = trim($slug.'-'.Str::lower(Str::random(8)), '-');
        }

        return HealthcareFacility::query()->create([
            'healthcare_organization_id' => $organization->id,
            'name' => $name,
            'slug' => $slug,
            'city' => $data['city'] ?? null,
            'district' => $data['district'] ?? null,
            'address' => $data['address'] ?? null,
        ]);
    }
}
