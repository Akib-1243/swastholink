<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Services;

use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareAccess\HealthcarePackages\Queries\HealthcarePackageQuery;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\ValueObjects\Money;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Saves a package with its items and price. Call inside a transaction.
 *
 * @phpstan-type PackageInput array{
 *     name?: string,
 *     price?: array{amount: string, currency: string}|null,
 *     items?: list<array{serviceId?: string, testId?: string, quantity?: int}>,
 *     publicationStatus?: string
 * }
 */
final class HealthcarePackageService
{
    public function __construct(private HealthcarePackageQuery $packages) {}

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
            && ! $this->packages->reviewedWorkspaces()->whereKey($package->workspace_id)->exists(), 409,
            'Packages can be published only after the provider is approved.');

        $package->changeAtVersion($version, $this->attributes($data));
        if (isset($data['items'])) {
            $this->replaceItems($package, $data['items']);
        }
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
