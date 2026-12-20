<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Services;

use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Queries\ProviderWorkspaceQuery;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\ValueObjects\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Saves a package with its items and price. Call inside a transaction.
 *
 * @phpstan-type PackageInput array{
 *     name?: string,
 *     price?: array{amount: string, currency: string}|null,
 *     items?: list<array{serviceId?: string, testId?: string, quantity?: int}>,
 *     publicationStatus?: string,
 *     compareAt?: array{amount: string, currency: string}|null,
 *     summary?: string|null,
 *     description?: string|null,
 *     genderRule?: string,
 *     ageMinYears?: int|null,
 *     ageMaxYears?: int|null,
 *     validityDays?: int|null,
 *     homeCollection?: bool
 * }
 */
final class HealthcarePackageService
{
    public function __construct(private ProviderWorkspaceQuery $providers) {}

    /**
     * @param  PackageInput  $data
     */
    public function create(string $workspaceId, array $data): HealthcarePackage
    {
        // Locking the workspace makes a repeated request see the first one.
        Workspace::query()->whereKey($workspaceId)->lockForUpdate()->sole();
        $name = trim($data['name'] ?? '');
        if (HealthcarePackage::query()->where('workspace_id', $workspaceId)->where('name', $name)->exists()) {
            throw ValidationException::withMessages(['name' => ['This workspace already has a package with this name.']]);
        }

        $package = HealthcarePackage::query()->create([
            ...$this->attributes($data),
            'workspace_id' => $workspaceId,
            'slug' => trim(Str::slug($name).'-'.Str::lower(Str::random(8)), '-'),
        ]);
        $this->replaceItems($package, $data['items'] ?? []);

        return $package;
    }

    /**
     * @param  PackageInput  $data
     */
    public function update(HealthcarePackage $package, int $version, array $data): void
    {
        abort_if(($data['publicationStatus'] ?? null) === 'published'
            && ! $this->providers->reviewed()->whereKey($package->workspace_id)->exists(), 409,
            'Packages can be published only after the provider is approved.');

        abort_if($package->publication_status === 'archived', 409, 'An archived package cannot change.');
        $attributes = $this->attributes($data);
        if (($attributes['publication_status'] ?? null) === 'published' && $package->first_published_at === null) {
            $attributes['first_published_at'] = now();
        }
        $package->changeAtVersion($version, $attributes);
        if (isset($data['items'])) {
            $this->replaceItems($package, $data['items']);
        }
    }

    /** Hides the package for good. It stays for orders, prices and audits. */
    public function archive(HealthcarePackage $package, int $version): void
    {
        abort_if($package->publication_status === 'archived', 409, 'This package is already archived.');
        $package->changeAtVersion($version, ['publication_status' => 'archived']);
    }

    /** Deletes a draft that was never public and that nothing points at. */
    public function deleteDraft(HealthcarePackage $package, int $version): void
    {
        abort_if($package->version !== $version, 409, 'Someone changed this package. Reload and try again.');
        abort_unless($package->publication_status === 'draft' && $package->first_published_at === null, 409,
            'Only a draft that was never published can be deleted; archive it instead.');
        $used = DB::table('listings')->where('package_id', $package->id)->exists()
            || DB::table('service_prices')->where('package_id', $package->id)->exists();
        abort_if($used, 409, 'This package is in use; archive it instead.');
        $package->delete();
    }

    /**
     * @param  PackageInput  $data
     * @return array<string, mixed>
     */
    private function attributes(array $data): array
    {
        $attributes = [];
        if (isset($data['name'])) {
            $attributes['name'] = trim($data['name']);
        }
        if (isset($data['publicationStatus'])) {
            $attributes['publication_status'] = $data['publicationStatus'];
        }
        if (array_key_exists('price', $data)) {
            $price = $data['price'] === null ? null : new Money($data['price']['amount'], $data['price']['currency']);
            $attributes += ['price_minor' => $price?->minor(), 'currency' => $price?->currency];
        }
        if (array_key_exists('compareAt', $data)) {
            $attributes['compare_at_minor'] = $data['compareAt'] === null ? null : (new Money($data['compareAt']['amount'], $data['compareAt']['currency']))->minor();
        }
        $columns = ['summary' => 'summary', 'description' => 'description', 'genderRule' => 'gender_rule', 'ageMinYears' => 'age_min_years',
            'ageMaxYears' => 'age_max_years', 'validityDays' => 'validity_days', 'homeCollection' => 'home_collection'];
        foreach ($columns as $field => $column) {
            if (array_key_exists($field, $data)) {
                $attributes[$column] = $data[$field];
            }
        }

        return $attributes;
    }

    /**
     * @param  list<array{serviceId?: string, testId?: string, quantity?: int}>  $items
     */
    private function replaceItems(HealthcarePackage $package, array $items): void
    {
        $package->items()->delete();
        foreach ($items as $item) {
            $package->items()->create([
                'service_id' => $item['serviceId'] ?? null,
                'test_id' => $item['testId'] ?? null,
                'quantity' => $item['quantity'] ?? 1,
            ]);
        }
    }
}
