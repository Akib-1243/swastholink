<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Queries;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Reads the sign-in history of an account from the session table.
 */
final class LoginHistoryQuery
{
    /**
     * @return LengthAwarePaginator<int, object>
     */
    public function forUser(User $user, int $page = 1, int $perPage = 20): LengthAwarePaginator
    {
        if (config('session.driver') !== 'database') {
            return DB::table((string) config('session.table', 'sessions'))
                ->whereRaw('1 = 0')
                ->paginate($perPage, ['*'], 'page', $page);
        }

        return DB::table((string) config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->orderByDesc('last_activity')
            ->paginate($perPage, ['id', 'user_agent', 'ip_address', 'last_activity'], 'page', $page);
    }
}
