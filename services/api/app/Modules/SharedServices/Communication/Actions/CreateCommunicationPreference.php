<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Communication\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Communication\Models\CommunicationPreference;
use App\Modules\SharedServices\Communication\Policies\CommunicationPreferencePolicy;
use App\Modules\SharedServices\Communication\Requests\StoreCommunicationPreferenceRequest;
use App\Modules\SharedServices\Notifications\Enums\NotificationCategory;
use Illuminate\Validation\ValidationException;

/** The last choice wins. */
final class CreateCommunicationPreference
{
    public function __construct(private CommunicationPreferencePolicy $policy) {}

    public function handle(StoreCommunicationPreferenceRequest $request, User $user): CommunicationPreference
    {
        $category = NotificationCategory::from($request->string('category')->toString());
        $enabled = $request->boolean('enabled');
        if (! $enabled && ! $this->policy->turnOff($category)) {
            throw ValidationException::withMessages(['enabled' => ['Security messages cannot be turned off.']]);
        }

        return CommunicationPreference::query()->updateOrCreate(
            ['user_id' => $user->id, 'category' => $category, 'channel' => $request->validated('channel')],
            ['enabled' => $enabled],
        );
    }
}
