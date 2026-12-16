<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationCatalog\Queries;

use App\Modules\MedicationManagement\MedicationCatalog\Enums\MedicationStatus;
use App\Modules\MedicationManagement\MedicationCatalog\Models\MedicationCatalog;
use App\Modules\MedicationManagement\MedicationCatalog\Policies\MedicationCatalogPolicy;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Everyone who is signed in reads the list. Retired medicine is visible only to the people who maintain it. */
final class MedicationCatalogQuery
{
    public function __construct(private MedicationCatalogPolicy $policy) {}

    /**
     * @param  array{search?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, MedicationCatalog>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->visibleTo($user)->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status));
        SearchTerm::apply($query, ['generic_name', 'brand_name', 'code'], $filters['search'] ?? null);

        return $query->orderBy('generic_name')->orderBy('brand_name')->orderBy('id')->paginate($perPage);
    }

    /**
     * @return Builder<MedicationCatalog>
     */
    public function visibleTo(User $user): Builder
    {
        return MedicationCatalog::query()->when(! $this->policy->manage($user), fn ($q) => $q->where('status', MedicationStatus::Active));
    }
}
