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
use App\Modules\Platform\Authentication\Services\MfaService;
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
        private readonly MfaService $mfa,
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

        // With a confirmed authenticator the password is only the first step (gap G-22).
        if ($this->mfa->hasConfirmedMethod($user)) {
            return $this->startChallenge($request, $user);
        }

        $this->audit->record($request, 'auth.login', 'user', (string) $user->id, 'success', $user->id);

        return $this->establish($request, $user);
    }

    /** The second step of sign-in (gap G-22): a TOTP code or a recovery code completes the session. */
    public function verifyMfa(Request $request): JsonResponse
    {
        $validated = $request->validate(['code' => ['required', 'string', 'max:32']]);
        $pendingId = $request->session()->get('mfa_pending_user_id');
        $pendingAt = (int) $request->session()->get('mfa_pending_at', 0);
        $attempts = (int) $request->session()->get('mfa_attempts', 0);
        $expired = $pendingAt === 0 || now()->timestamp - $pendingAt > MfaService::CHALLENGE_MINUTES * 60;

        if (! is_string($pendingId) || $expired) {
            $request->session()->forget(['mfa_pending_user_id', 'mfa_pending_at', 'mfa_attempts']);

            return $this->problem(401, 'Authentication required', 'No sign-in is waiting for a verification code. Sign in again.');
        }

        if ($attempts >= MfaService::MAX_ATTEMPTS) {
            $request->session()->forget(['mfa_pending_user_id', 'mfa_pending_at', 'mfa_attempts']);

            return $this->problem(401, 'Authentication required', 'Too many verification attempts. Sign in again.');
        }

        $user = User::query()->find($pendingId);
        if (! $user instanceof User || $user->status !== 'active') {
            $request->session()->forget(['mfa_pending_user_id', 'mfa_pending_at', 'mfa_attempts']);

            return $this->problem(403, 'Access denied', 'Account is not active.');
        }

        if (! $this->mfa->consume($user, (string) $validated['code'])) {
            $request->session()->put('mfa_attempts', $attempts + 1);
            $this->audit->record($request, 'auth.login', 'user', (string) $user->id, 'denied', null, null, 'mfa_failed');

            return $this->problem(401, 'Authentication required', 'The verification code is not correct.');
        }

        $request->session()->forget(['mfa_pending_user_id', 'mfa_pending_at', 'mfa_attempts']);
        $this->audit->record($request, 'auth.mfa.verify', 'user', (string) $user->id, 'success', $user->id);
        $this->audit->record($request, 'auth.login', 'user', (string) $user->id, 'success', $user->id);

        return $this->establish($request, $user);
    }

    private function startChallenge(Request $request, User $user): JsonResponse
    {
        $request->session()->flush();
        $request->session()->put([
            'mfa_pending_user_id' => $user->id,
            'mfa_pending_at' => now()->timestamp,
            'mfa_attempts' => 0,
        ]);

        return response()->json([
            'status' => 'mfa_required',
            'methods' => ['totp'],
            'expiresAt' => now()->addMinutes(MfaService::CHALLENGE_MINUTES)->toIso8601ZuluString(),
        ], 202);
    }

    private function problem(int $status, string $title, string $detail): JsonResponse
    {
        return response()->json(['type' => 'about:blank', 'title' => $title, 'status' => $status, 'detail' => $detail], $status);
    }

    private function establish(Request $request, User $user): JsonResponse
    {
        return response()->json($this->sessions->signIn($request, $user));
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
