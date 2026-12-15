<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Services\SessionService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Identity\Requests\UpdateProfileRequest;
use App\Modules\Platform\Identity\Resources\AccountResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AccountController
{
    public function __construct(
        private readonly SessionService $sessions,
        private readonly AuditService $audit,
    ) {}

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json((new AccountResource($user))->resolve($request));
    }

    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $validated = $request->validated();

        /** @var User $user */
        $user = $request->user();
        $user->update(['name' => trim((string) $validated['name'])]);

        $this->audit->record($request, 'account.profile.update', 'user', (string) $user->id, 'success', $user->id);

        return response()->json($this->sessions->build($request, $user->refresh()));
    }

    public function participations(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($this->sessions->participationsFor($user));
    }
}
