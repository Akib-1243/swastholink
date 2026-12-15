<?php

declare(strict_types=1);

namespace App\Modules\Platform\Identity\Controllers;

use App\Modules\Platform\Authentication\Services\SessionService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AccountController
{
    public function participations(Request $request, SessionService $sessions): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($sessions->participationsFor($user));
    }
}
