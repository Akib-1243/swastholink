<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Controllers;

use App\Modules\Platform\Authentication\Services\SessionService;
use App\Modules\Platform\Identity\Actions\UpdateUserProfileInformation;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Identity\Requests\UpdateProfileRequest;
use App\Modules\Platform\Identity\Resources\AccountResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The signed-in person's own profile. */
final class ProfileController
{
    public function show(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json((new AccountResource($user))->resolve($request));
    }

    public function update(UpdateProfileRequest $request, UpdateUserProfileInformation $update, SessionService $sessions): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($sessions->build($request, $update->handle($request, $user, (string) $request->validated('name'))));
    }
}
