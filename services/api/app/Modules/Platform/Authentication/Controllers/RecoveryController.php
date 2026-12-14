<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

final class RecoveryController
{
    public function __construct(
        private readonly AuditService $audit,
    ) {}

    public function forgot(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:254'],
        ]);

        $normalizedEmail = Str::lower(trim((string) $validated['email']));
        $user = User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if ($user instanceof User && $user->status === 'active') {
            Password::broker()->createToken($user);
            $this->audit->record($request, 'auth.password.forgot', 'user', (string) $user->id, 'success', $user->id);
        } else {
            $this->audit->record($request, 'auth.password.forgot', 'user', null, 'ignored', null, null, 'nonexistent_or_inactive');
        }

        return response()->json([
            'status' => 'accepted',
            'message' => 'If an account matches that email address, recovery instructions have been issued.',
        ], 202);
    }

    public function reset(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:254'],
            'token' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
        ]);

        $normalizedEmail = Str::lower(trim((string) $validated['email']));
        $user = User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if (! $user instanceof User || ! Password::broker()->tokenExists($user, (string) $validated['token'])) {
            $this->audit->record($request, 'auth.password.reset', 'user', $user instanceof User ? (string) $user->id : null, 'denied', null, null, 'invalid_token');

            return response()->json([
                'type' => 'about:blank',
                'title' => 'Validation failed',
                'status' => 422,
                'message' => 'The password reset token is invalid or expired.',
                'errors' => ['token' => ['The password reset token is invalid or expired.']],
            ], 422);
        }

        $nextEpoch = ((int) $user->session_epoch) + 1;
        $user->update([
            'password' => (string) $validated['password'],
            'session_epoch' => $nextEpoch,
        ]);

        Password::broker()->deleteToken($user);

        if (config('session.driver') === 'database') {
            DB::table((string) config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->delete();
        }

        $this->audit->record($request, 'auth.password.reset', 'user', (string) $user->id, 'success', $user->id);

        return response()->json(['status' => 'ok']);
    }
}
