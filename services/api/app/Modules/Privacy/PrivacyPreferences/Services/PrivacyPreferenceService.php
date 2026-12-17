<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\PrivacyPreferences\Enums\PrivacyPreferenceKey;
use App\Modules\Privacy\PrivacyPreferences\Models\PrivacyPreference;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * The privacy choices of the signed-in account.
 *
 * Every query is filtered by the signed-in user's own id, so one account can
 * never read or change another account's choices.
 */
final class PrivacyPreferenceService
{
    /**
     * @return LengthAwarePaginator<int, PrivacyPreference>
     */
    public function paginate(User $user, int $perPage, ?string $preferenceKey = null): LengthAwarePaginator
    {
        return $this->ownedQuery($user)
            ->when($preferenceKey !== null && $preferenceKey !== '', fn (Builder $query) => $query->where('preference_key', $preferenceKey))
            ->orderBy('preference_key')->orderBy('id')
            ->paginate($perPage);
    }

    /** One preference of the signed-in account. Another account's preference is not found. */
    public function find(User $user, string $id): PrivacyPreference
    {
        return $this->ownedQuery($user)->findOrFail($id);
    }

    /**
     * @return Builder<PrivacyPreference>
     */
    private function ownedQuery(User $user): Builder
    {
        return PrivacyPreference::query()->where('user_id', $user->id);
    }

    /**
     * The choice a person made for one key, or the default when they made none.
     *
     * A key the person never answered is not an error: it reads as the default
     * so the page can show every choice it knows about.
     */
    public function effective(User $user, PrivacyPreferenceKey $key): PrivacyPreference
    {
        $preference = $this->ownedQuery($user)->where('preference_key', $key->value)->first();

        if ($preference !== null) {
            return $preference;
        }

        $preference = new PrivacyPreference(['preference_key' => $key->value, 'enabled' => true]);
        $preference->user_id = $user->id;
        $preference->id = (string) Str::uuid();
        $preference->version = 1;

        return $preference;
    }
}
