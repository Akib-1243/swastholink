<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Notifications\Models\Notification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** A user sees only their own notifications, whatever their role. */
final class NotificationQuery
{
    /**
     * @param  array{category?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, Notification>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $status = $filters['status'] ?? null;

        return $this->visibleTo($user)
            ->when($filters['category'] ?? null, fn ($q, $category) => $q->where('category', $category))
            ->when($status !== null, fn ($q) => $status === 'read' ? $q->whereNotNull('read_at') : $q->whereNull('read_at'))
            ->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<Notification>
     */
    public function visibleTo(User $user): Builder
    {
        return Notification::query()->where('user_id', $user->id);
    }
}
