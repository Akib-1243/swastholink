<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Queries;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\PrivacyPreferences\Models\PrivacyPreference;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** A person's own choices. Nobody else can read them through this API. */
final class PrivacyPreferenceQuery
{
    /**
     * @return LengthAwarePaginator<int, PrivacyPreference>
     */
    public function paginate(User $user, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)->orderBy('preference_key')->paginate($perPage);
    }

    /**
     * @return Builder<PrivacyPreference>
     */
    public function visibleTo(User $user): Builder
    {
        return PrivacyPreference::query()->where('user_id', $user->id);
    }
}
