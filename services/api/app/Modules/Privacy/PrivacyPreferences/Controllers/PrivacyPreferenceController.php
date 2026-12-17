<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Privacy\PrivacyPreferences\Enums\PrivacyPreferenceKey;
use App\Modules\Privacy\PrivacyPreferences\Models\PrivacyPreference;
use App\Modules\Privacy\PrivacyPreferences\Requests\StorePrivacyPreferenceRequest;
use App\Modules\Privacy\PrivacyPreferences\Requests\UpdatePrivacyPreferenceRequest;
use App\Modules\Privacy\PrivacyPreferences\Resources\PrivacyPreferenceResource;
use App\Modules\Privacy\PrivacyPreferences\Services\PrivacyPreferenceService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The privacy choices of the signed-in account.
 *
 * The owner is always the signed-in account. A body that names another
 * account is refused rather than silently ignored.
 */
final class PrivacyPreferenceController
{
    public function __construct(private PrivacyPreferenceService $preferences, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'preferenceKey' => ['sometimes', 'nullable', 'string'],
        ]);

        $page = $this->preferences->paginate($request->user(), Page::size($request), $filters['preferenceKey'] ?? null);

        return Page::response($request, $page, PrivacyPreferenceResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->preferences->find($request->user(), $id));
    }

    public function store(StorePrivacyPreferenceRequest $request): JsonResponse
    {
        $user = $request->user();

        // The body may name the owner, but only the signed-in account may store one.
        $named = $request->validated('userId');
        abort_if($named !== null && (int) $named !== (int) $user->id, 403, 'You may only set your own preferences.');

        $key = PrivacyPreferenceKey::from($request->validated('preferenceKey'));

        // One row per key: setting a key again changes the choice rather than
        // adding a second one.
        $preference = PrivacyPreference::query()->where('user_id', $user->id)->where('preference_key', $key->value)->first();

        if ($preference === null) {
            $preference = PrivacyPreference::query()->create([
                'user_id' => $user->id,
                'preference_key' => $key->value,
                'enabled' => $request->validated('enabled', true),
            ]);
        } else {
            $preference->fill(['enabled' => $request->validated('enabled', true)]);
            $preference->version++;
            $preference->save();
        }

        $this->audit->record($request, 'privacy.preference.update', 'privacy_preference', $preference->id);

        return $this->respond($request, $preference->refresh(), 201);
    }

    public function update(UpdatePrivacyPreferenceRequest $request, string $id): JsonResponse
    {
        $preference = $this->preferences->find($request->user(), $id);

        // A stale write is refused so two tabs cannot undo each other.
        $expected = $request->validated('expectedVersion');
        abort_if($expected !== null && (int) $expected !== (int) $preference->version, 409, 'This preference has changed. Reload it and try again.');

        // The key is fixed when the preference is created.
        $namedKey = $request->validated('preferenceKey');
        abort_if($namedKey !== null && $namedKey !== $preference->preference_key, 422, 'The preference key cannot be changed.');

        if ($request->has('enabled')) {
            $preference->enabled = $request->boolean('enabled');
        }

        $preference->version++;
        $preference->save();

        $this->audit->record($request, 'privacy.preference.update', 'privacy_preference', $preference->id);

        return $this->respond($request, $preference->refresh());
    }

    private function respond(Request $request, PrivacyPreference $preference, int $status = 200): JsonResponse
    {
        return response()->json((new PrivacyPreferenceResource($preference))->resolve($request), $status);
    }
}
