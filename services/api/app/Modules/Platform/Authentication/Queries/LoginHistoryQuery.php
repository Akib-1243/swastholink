<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Queries;

use App\Modules\Platform\Authentication\Models\LoginHistory;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * The sign-in attempts on an account, newest first.
 */
final class LoginHistoryQuery
{
    /**
     * @return LengthAwarePaginator<int, LoginHistory>
     */
    public function forUser(User $user, int $page = 1, int $perPage = 20): LengthAwarePaginator
    {
        return LoginHistory::query()->forAccount($user)->orderByDesc('occurred_at')->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page);
    }
}
