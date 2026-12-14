<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Notifications\ActionLink;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

final class EmailChangeController
{
    public function __construct(private AuditService $audit) {}

    public function start(Request $request): JsonResponse
    {
        $email = Str::lower(trim($request->validate(['email' => 'required|string|email|max:254'])['email']));
        abort_if(User::query()->whereRaw('lower(email) = ?', [$email])->exists(), 409);
        $user = $request->user();
        $token = Str::random(64);
        $user->pending_email = $email;
        $user->email_change_digest = hash('sha256', $token);
        $user->email_change_expires_at = now()->addHour();
        $user->save();
        $this->audit->record($request, 'auth.email.change', 'user', (string) $user->id);
        (new ActionLink('email', $token))->deliver($email);

        return response()->json(['status' => 'accepted'], 202);
    }

    public function confirm(Request $request): JsonResponse
    {
        $token = $request->validate(['token' => 'required|string|size:64'])['token'];
        $user = $request->user();
        abort_unless($user->pending_email && $user->email_change_expires_at?->isFuture()
            && hash_equals((string) $user->email_change_digest, hash('sha256', $token)), 403);
        Password::broker()->deleteToken($user);
        $user->email = $user->pending_email;
        $user->email_verified_at = now();
        $user->pending_email = $user->email_change_digest = $user->email_change_expires_at = null;
        $user->session_epoch++;
        $user->save();
        Password::broker()->deleteToken($user);
        DB::table('sessions')->where('user_id', $user->id)->delete();
        $this->audit->record($request, 'auth.email.changed', 'user', (string) $user->id);
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['status' => 'ok']);
    }
}
