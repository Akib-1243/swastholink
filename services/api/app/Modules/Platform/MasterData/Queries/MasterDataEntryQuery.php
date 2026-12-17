<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Queries;

use App\Modules\Platform\MasterData\Models\AdministrativeArea;
use App\Modules\Platform\MasterData\Models\MasterDataEntry;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/** Short lists and administrative areas are stored apart and read in one way. */
final class MasterDataEntryQuery
{
    /**
     * @param  array{namespace: string, search?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, MasterDataEntry>
     */
    public function entries(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = MasterDataEntry::query()->where('namespace', $filters['namespace'])
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status));
        SearchTerm::apply($query, ['display', 'code'], $filters['search'] ?? null);

        return $query->orderBy('display')->orderBy('id')->paginate($perPage);
    }

    /**
     * @param  array{search?: string|null, status?: string|null, level?: string|null, parentId?: string|null}  $filters
     * @return LengthAwarePaginator<int, AdministrativeArea>
     */
    public function areas(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = AdministrativeArea::query()
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['level'] ?? null, fn ($q, $level) => $q->where('level', $level))
            ->when($filters['parentId'] ?? null, fn ($q, $id) => $q->where('parent_id', $id));
        SearchTerm::apply($query, ['name_en', 'code'], $filters['search'] ?? null);

        return $query->orderBy('name_en')->orderBy('id')->paginate($perPage);
    }

    public function find(string $id): MasterDataEntry|AdministrativeArea
    {
        return MasterDataEntry::query()->whereKey($id)->first() ?? AdministrativeArea::query()->whereKey($id)->firstOrFail();
    }
}
