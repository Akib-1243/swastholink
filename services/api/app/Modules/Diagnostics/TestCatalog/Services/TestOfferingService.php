<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\TestCatalog\Services;

use App\Modules\Diagnostics\TestCatalog\Models\TestOffering;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Shared\ValueObjects\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Saves an offering and keeps one price in force at a time. */
final class TestOfferingService
{
    private const array COLUMNS = [
        'facilityId' => 'facility_id', 'turnaroundHours' => 'turnaround_hours', 'preparation' => 'preparation_text',
        'homeCollection' => 'home_collection', 'publicationStatus' => 'publication_status',
    ];

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(User $actor, string $workspaceId, array $data): TestOffering
    {
        $this->assertOwnPlace($workspaceId, $data['facilityId'] ?? null);
        $duplicate = TestOffering::query()->where('workspace_id', $workspaceId)->where('test_id', $data['testId'])
            ->where('facility_id', $data['facilityId'] ?? null)->exists();
        if ($duplicate) {
            throw ValidationException::withMessages(['testId' => ['This test is already offered at this place.']]);
        }

        $offering = TestOffering::query()->create(['workspace_id' => $workspaceId, 'test_id' => $data['testId'], ...$this->columns($data)]);
        $this->setPrice($actor, $offering, $data);

        return $offering;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User $actor, TestOffering $offering, int $version, array $data): void
    {
        if (array_key_exists('facilityId', $data)) {
            $this->assertOwnPlace($offering->workspace_id, $data['facilityId']);
        }
        $offering->changeAtVersion($version, $this->columns($data));
        $this->setPrice($actor, $offering, $data);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function columns(array $data): array
    {
        $columns = [];
        foreach (self::COLUMNS as $field => $column) {
            if (array_key_exists($field, $data)) {
                $columns[$column] = $data[$field];
            }
        }

        return $columns;
    }

    /**
     * Ends the price in force and starts the new one; a null price only ends it.
     *
     * @param  array<string, mixed>  $data
     */
    private function setPrice(User $actor, TestOffering $offering, array $data): void
    {
        if (! array_key_exists('price', $data)) {
            return;
        }
        $now = now();
        DB::table('service_prices')->where('test_offering_id', $offering->id)
            ->where(fn ($q) => $q->whereNull('effective_until')->orWhere('effective_until', '>', $now))
            ->update(['effective_until' => $now, 'updated_at' => $now]);
        if (is_array($data['price'])) {
            $price = new Money((string) $data['price']['amount'], (string) $data['price']['currency']);
            DB::table('service_prices')->insert(['id' => (string) Str::uuid(), 'test_offering_id' => $offering->id,
                'amount_minor' => $price->minor(), 'currency' => $price->currency, 'effective_from' => $now,
                'created_by' => $actor->id, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    /** A place must belong to the organization that owns the workspace. */
    private function assertOwnPlace(string $workspaceId, mixed $facilityId): void
    {
        if ($facilityId === null) {
            return;
        }
        $organizationId = Workspace::query()->whereKey($workspaceId)->value('organization_id');
        $owned = $organizationId !== null && DB::table('healthcare_facilities')
            ->join('healthcare_organizations', 'healthcare_organizations.id', '=', 'healthcare_facilities.healthcare_organization_id')
            ->where('healthcare_facilities.id', $facilityId)->where('healthcare_organizations.organization_id', $organizationId)->exists();
        if (! $owned) {
            throw ValidationException::withMessages(['facilityId' => ['Choose one of your own places.']]);
        }
    }
}
