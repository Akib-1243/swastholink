<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Notifications\ActionLink;
use App\Modules\Platform\Authentication\Services\EmailChangeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

final class EmailChangeController
{
    public function __construct(private EmailChangeService $changes, private AuditService $audit) {}

    public function start(Request $request): JsonResponse
    {
        $email = Str::lower(trim($request->validate(['email' => 'required|string|email|max:254'])['email']));
        $user = $request->user();
        $token = $this->changes->begin($user, $email);
        $this->audit->record($request, 'auth.email.change', 'user', (string) $user->id);
        (new ActionLink('email', $token))->deliver($email);

        return response()->json(['status' => 'accepted'], 202);
    }

    public function confirm(Request $request): JsonResponse
    {
        $token = $request->validate(['token' => 'required|string|size:64'])['token'];
        $user = $request->user();
        $this->changes->confirm($user, $token);
        $this->audit->record($request, 'auth.email.changed', 'user', (string) $user->id);
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['status' => 'ok']);
    }
}
