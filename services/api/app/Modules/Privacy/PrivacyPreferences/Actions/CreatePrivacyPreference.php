<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\PrivacyPreferences\Models\PrivacyPreference;
use App\Modules\Privacy\PrivacyPreferences\Requests\StorePrivacyPreferenceRequest;

/** Call inside a transaction. */
final class CreatePrivacyPreference
{
    public function __construct(private AuditService $audit) {}

    public function handle(StorePrivacyPreferenceRequest $request): PrivacyPreference
    {
        /** @var User $actor */
        $actor = $request->user();
        // Locking the account makes a repeated request see the first one.
        User::query()->whereKey($actor->id)->lockForUpdate()->first();
        abort_if(PrivacyPreference::query()->where('user_id', $actor->id)->where('preference_key', $request->validated('preferenceKey'))->exists(),
            409, 'You already made this choice. Change that one instead.');

        $preference = PrivacyPreference::query()->create([
            'user_id' => $actor->id,
            'preference_key' => $request->validated('preferenceKey'),
            'enabled' => $request->boolean('enabled'),
        ]);
        $this->audit->record($request, 'privacy_preference.create', 'privacy_preference', $preference->id);

        return $preference;
    }
}
