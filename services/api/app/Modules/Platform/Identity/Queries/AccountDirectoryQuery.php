<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * All accounts, for platform administrators. The caller checks access first.
 */
final class AccountDirectoryQuery
{
    /**
     * @return LengthAwarePaginator<int, User>
     */
    public function paginate(?string $search, ?string $status, int $perPage): LengthAwarePaginator
    {
        $query = User::query()->when($status, fn ($q) => $q->where('status', $status));
        SearchTerm::apply($query, ['name', 'email'], $search);

        return $query->orderBy('id')->paginate($perPage);
    }
}
