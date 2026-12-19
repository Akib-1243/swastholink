<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Communication\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Communication\Enums\CommunicationChannel;
use App\Modules\SharedServices\Communication\Models\CommunicationPreference;
use App\Modules\SharedServices\Notifications\Enums\NotificationCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** A user sees only their own choices, whatever their role. */
final class CommunicationPreferenceQuery
{
    /**
     * @return LengthAwarePaginator<int, CommunicationPreference>
     */
    public function paginate(User $user, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)->orderBy('category')->orderBy('channel')->paginate($perPage);
    }

    /**
     * @return Builder<CommunicationPreference>
     */
    public function visibleTo(User $user): Builder
    {
        return CommunicationPreference::query()->where('user_id', $user->id);
    }

    /** Whether the user wants to see this category inside the app. */
    public function wantsInApp(string $userId, NotificationCategory $category): bool
    {
        return $category === NotificationCategory::Security || CommunicationPreference::query()->where('user_id', $userId)
            ->where('category', $category)->where('channel', CommunicationChannel::InApp)->where('enabled', false)->doesntExist();
    }
}
