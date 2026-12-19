<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Actions\UpdateUserPassword;
use App\Modules\Platform\Authentication\Notifications\VerifyEmailNotification;
use App\Modules\Platform\Authentication\Requests\ChangePasswordRequest;
use App\Modules\Platform\Authentication\Requests\ConfirmPasswordRequest;
use App\Modules\Platform\Authentication\Requests\LoginRequest;
use App\Modules\Platform\Authentication\Requests\RegisterRequest;
use App\Modules\Platform\Authentication\Services\SessionService;
use App\Modules\Platform\Identity\Actions\CreateNewUser;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

final class AuthController
{
    public function __construct(
        private readonly CreateNewUser $createUser,
        private readonly SessionService $sessions,
        private readonly AuditService $audit,
        private readonly UpdateUserPassword $updatePassword,
    ) {}

    public function csrf(Request $request): JsonResponse
    {
        return response()->json([
            'token' => $request->session()->token(),
        ]);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $this->createUser->handle($validated['name'], $validated['email'], $validated['password']);

        $this->audit->record($request, 'auth.register', 'user', (string) $user->id, 'success', $user->id);

        if (config('mail.delivery_enabled')) {
            // The account already exists by now, so a mail failure must not fail registration; resend remains available.
            DB::afterCommit(static function () use ($user): void {
                try {
                    $user->notify(new VerifyEmailNotification);
                } catch (\Throwable) {
                    Log::warning('verification.delivery_failed');
                }
            });
        }

        return $this->establish($request, $user);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $normalizedEmail = Str::lower(trim((string) $validated['email']));
        $user = User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        // Unknown addresses must cost one hash too, or response time reveals which accounts exist.
        if (! $user instanceof User) {
            Hash::make('unknown-account');
        }

        if (! $user instanceof User || ! Hash::check((string) $validated['password'], $user->password)) {
            $this->audit->record($request, 'auth.login', 'user', $user instanceof User ? (string) $user->id : null, 'denied', null, null, 'invalid_credentials');
            event(new Failed('web', $user, []));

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

        if (Hash::needsRehash($user->password)) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }
        $this->audit->record($request, 'auth.login', 'user', (string) $user->id, 'success', $user->id);

        return $this->establish($request, $user);
    }

    private function establish(Request $request, User $user): JsonResponse
    {
        $request->session()->flush();
        Auth::guard('web')->login($user);
        $now = now()->timestamp;
        // Signing in counts as a recent password confirmation for the `fresh` middleware.
        // Revoking other sessions still requires POST /auth/confirm-password after acting-as.
        $request->session()->put([
            'session_epoch' => $user->session_epoch,
            'authenticated_at' => $now,
            'last_authenticated_activity' => $now,
            'auth.password_confirmed_at' => $now,
        ]);

        return response()->json($this->sessions->build($request, $user));
    }

    public function session(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($this->sessions->build($request, $user));
    }

    public function updatePassword(ChangePasswordRequest $request): JsonResponse
    {
        $validated = $request->validated();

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

        $nextEpoch = $this->updatePassword->handle(
            $user,
            (string) $validated['password'],
            $request->session()->getId(),
        );

        $request->session()->regenerate(true);
        $request->session()->put('session_epoch', $nextEpoch);
        $this->sessions->ensureRevocationHandle($request);

        $this->audit->record($request, 'auth.password.change', 'user', (string) $user->id, 'success', $user->id);

        return response()->json([
            'status' => 'ok',
            'csrfToken' => $request->session()->token(),
        ]);
    }

    public function confirmPassword(ConfirmPasswordRequest $request): JsonResponse
    {
        $validated = $request->validated();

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
