<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Services;

use App\Modules\Privacy\DataRetention\Models\RetentionRule;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * The retention rules that say how long data is kept.
 *
 * A rule is policy, so every signed-in account may read the same rules. The
 * rules carry no personal data.
 */
final class DataRetentionService
{
    /**
     * @return LengthAwarePaginator<int, RetentionRule>
     */
    public function paginate(int $perPage, ?string $scope = null): LengthAwarePaginator
    {
        return RetentionRule::query()->with('legalHolds')
            ->when($scope !== null && $scope !== '', fn (Builder $query) => $query->where('scope', $scope))
            ->orderBy('scope')->orderBy('id')
            ->paginate($perPage);
    }

    public function find(string $id): RetentionRule
    {
        return RetentionRule::query()->with('legalHolds')->findOrFail($id);
    }
}
