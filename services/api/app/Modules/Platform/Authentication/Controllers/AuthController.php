<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Services\SessionPayloadService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

final class AuthController
{
    public function __construct(
        private readonly SessionPayloadService $sessions,
        private readonly AuditService $audit,
    ) {}

    public function csrf(Request $request): JsonResponse
    {
        $request->session()->regenerateToken();

        return response()->json([
            'token' => $request->session()->token(),
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:254'],
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
        ]);

        $normalizedEmail = Str::lower(trim((string) $validated['email']));
        if (User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->exists()) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Validation failed',
                'status' => 422,
                'message' => 'The given data was invalid.',
                'errors' => ['email' => ['The email has already been taken.']],
            ], 422);
        }

        $user = User::query()->create([
            'name' => trim((string) $validated['name']),
            'email' => $normalizedEmail,
            'password' => (string) $validated['password'],
            'status' => 'active',
            'session_epoch' => 1,
        ]);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->put('session_epoch', $user->session_epoch);
        $this->sessions->ensureRevocationHandle($request);

        $this->audit->record($request, 'auth.register', 'user', (string) $user->id, 'success', $user->id);

        return response()->json($this->sessions->build($request, $user));
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:254'],
            'password' => ['required', 'string', 'max:72'],
        ]);

        $normalizedEmail = Str::lower(trim((string) $validated['email']));
        $user = User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if (! $user instanceof User || ! Hash::check((string) $validated['password'], $user->password)) {
            $this->audit->record($request, 'auth.login', 'user', $user instanceof User ? (string) $user->id : null, 'denied', null, null, 'invalid_credentials');

            return response()->json([
                'type' => 'about:blank',
                'title' => 'Authentication required',
                'status' => 401,
                'detail' => 'Invalid email or password.',
            ], 401);
        }

        if ($user->status !== 'active') {
            $this->audit->record($request, 'auth.login', 'user', (string) $user->id, 'denied', $user->id, null, 'account_not_active');

            return response()->json([
                'type' => 'about:blank',
                'title' => 'Access denied',
                'status' => 403,
                'detail' => 'Account is not active.',
            ], 403);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();
        $request->session()->put('session_epoch', $user->session_epoch);
        $this->sessions->ensureRevocationHandle($request);

        $this->audit->record($request, 'auth.login', 'user', (string) $user->id, 'success', $user->id);

        return response()->json($this->sessions->build($request, $user));
    }

    public function session(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($this->sessions->build($request, $user));
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ]);

        /** @var User $user */
        $user = $request->user();
        $user->update(['name' => trim((string) $validated['name'])]);

        $this->audit->record($request, 'account.profile.update', 'user', (string) $user->id, 'success', $user->id);

        return response()->json($this->sessions->build($request, $user->refresh()));
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'max:72'],
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
        ]);

        /** @var User $user */
        $user = $request->user();
        if (! Hash::check((string) $validated['current_password'], $user->password)) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Validation failed',
                'status' => 422,
                'message' => 'The given data was invalid.',
                'errors' => ['current_password' => ['The current password is incorrect.']],
            ], 422);
        }

        $nextEpoch = ((int) $user->session_epoch) + 1;
        $user->update([
            'password' => (string) $validated['password'],
            'session_epoch' => $nextEpoch,
        ]);

        $currentSessionId = $request->session()->getId();
        if (config('session.driver') === 'database') {
            DB::table((string) config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->where('id', '!=', $currentSessionId)
                ->delete();
        }

        $request->session()->regenerate();
        $request->session()->put('session_epoch', $nextEpoch);
        $this->sessions->ensureRevocationHandle($request);

        $this->audit->record($request, 'auth.password.change', 'user', (string) $user->id, 'success', $user->id);

        return response()->json([
            'status' => 'ok',
            'csrfToken' => $request->session()->token(),
        ]);
    }

    public function confirmPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'max:72'],
        ]);

        /** @var User $user */
        $user = $request->user();
        if (! Hash::check((string) $validated['password'], $user->password)) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Validation failed',
                'status' => 422,
                'message' => 'The given data was invalid.',
                'errors' => ['password' => ['The provided password is incorrect.']],
            ], 422);
        }

        $confirmedAt = now();
        $request->session()->put('auth.password_confirmed_at', $confirmedAt->timestamp);

        return response()->json([
            'status' => 'ok',
            'confirmedAt' => $confirmedAt->toIso8601ZuluString(),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        $userId = $user instanceof User ? $user->id : null;

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($userId !== null) {
            $this->audit->record($request, 'auth.logout', 'user', (string) $userId, 'success', $userId);
        }

        return response()->json(['status' => 'ok']);
    }
}
