<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Services\MfaService;
use App\Modules\Platform\Authentication\Services\TotpService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Authenticator-app two-factor authentication (gap G-22): status, enrolment, confirmation, disable and recovery
 * codes. The sign-in step that uses them is in AuthController (`verifyMfa`).
 */
final class MfaController
{
    public function __construct(
        private readonly MfaService $mfa,
        private readonly TotpService $totp,
        private readonly AuditService $audit,
    ) {}

    public function status(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $method = $this->mfa->confirmed($user);

        return response()->json([
            'enabled' => $method !== null,
            'confirmedAt' => $method?->confirmed_at?->toIso8601ZuluString(),
            'recoveryCodesRemaining' => $method !== null ? $this->mfa->remainingRecoveryCodes($user) : 0,
        ]);
    }

    /** Starts an enrolment; the secret is returned once, for the authenticator app. */
    public function setup(Request $request): JsonResponse
    {
        $user = $this->user($request);
        [, $secret] = $this->mfa->begin($user);

        return response()->json([
            'secret' => $secret,
            'otpauthUri' => $this->totp->otpauthUri($user->email, $secret),
        ], 201);
    }

    /** Confirms the enrolment with a code and hands out the recovery codes once. */
    public function confirm(Request $request): JsonResponse
    {
        $validated = $request->validate(['code' => ['required', 'string', 'max:16']]);
        $user = $this->user($request);
        $method = $this->mfa->pending($user);
        abort_if($method === null, 409, 'Start two-factor setup first.');
        if (! $this->mfa->confirm($user, $method, (string) $validated['code'])) {
            throw ValidationException::withMessages(['code' => 'The verification code is not correct.']);
        }
        $codes = $this->mfa->issueRecoveryCodes($user);
        $this->audit->record($request, 'auth.mfa.enable', 'user', (string) $user->id, 'success', $user->id);

        return response()->json([
            'confirmedAt' => $method->confirmed_at?->toIso8601ZuluString(),
            'recoveryCodes' => $codes,
        ]);
    }

    /** Turns the authenticator off; a current code (or a recovery code) is required. */
    public function disable(Request $request): JsonResponse
    {
        $validated = $request->validate(['code' => ['required', 'string', 'max:32']]);
        $user = $this->user($request);
        abort_if($this->mfa->confirmed($user) === null, 409, 'Two-factor authentication is not enabled.');
        if (! $this->mfa->consume($user, (string) $validated['code'])) {
            throw ValidationException::withMessages(['code' => 'The verification code is not correct.']);
        }
        $this->mfa->disable($user);
        $this->audit->record($request, 'auth.mfa.disable', 'user', (string) $user->id, 'success', $user->id);

        return response()->json(['status' => 'ok']);
    }

    /** Replaces the recovery codes; the old ones stop working at once. */
    public function regenerateRecoveryCodes(Request $request): JsonResponse
    {
        $validated = $request->validate(['code' => ['required', 'string', 'max:32']]);
        $user = $this->user($request);
        abort_if($this->mfa->confirmed($user) === null, 409, 'Two-factor authentication is not enabled.');
        if (! $this->mfa->consume($user, (string) $validated['code'])) {
            throw ValidationException::withMessages(['code' => 'The verification code is not correct.']);
        }
        $codes = $this->mfa->issueRecoveryCodes($user);
        $this->audit->record($request, 'auth.mfa.recovery_codes', 'user', (string) $user->id, 'success', $user->id);

        return response()->json(['recoveryCodes' => $codes]);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }
}
