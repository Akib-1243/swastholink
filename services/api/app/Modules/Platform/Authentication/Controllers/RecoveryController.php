<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Actions\CompleteAccountRecovery;
use App\Modules\Platform\Authentication\Actions\RequestAccountRecovery;
use App\Modules\Platform\Authentication\Requests\ForgotPasswordRequest;
use App\Modules\Platform\Authentication\Requests\ResetPasswordRequest;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

final class RecoveryController
{
    public function __construct(
        private readonly RequestAccountRecovery $requestRecovery,
        private readonly CompleteAccountRecovery $completeRecovery,
        private readonly AuditService $audit,
    ) {}

    public function forgot(ForgotPasswordRequest $request): JsonResponse
    {
        abort_unless(config('mail.delivery_enabled'), 503);
        $validated = $request->validated();
        $normalizedEmail = Str::lower(trim((string) $validated['email']));
        $user = User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->lockForUpdate()->first();

        $issued = $this->requestRecovery->handle((string) $validated['email']);

        if ($issued && $user instanceof User) {
            $this->audit->record($request, 'auth.password.forgot', 'user', (string) $user->id, 'success');
        } else {
            $this->audit->record($request, 'auth.password.forgot', 'user', null, 'ignored', null, null, 'nonexistent_or_inactive');
        }

        return response()->json([
            'status' => 'accepted',
            'message' => 'If an account matches that email address, recovery instructions have been issued.',
        ], 202);
    }

    public function reset(ResetPasswordRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $normalizedEmail = Str::lower(trim((string) $validated['email']));
        $user = User::query()->whereRaw('LOWER(email) = ?', [$normalizedEmail])->lockForUpdate()->first();

        $status = $this->completeRecovery->handle(
            (string) $validated['email'],
            (string) $validated['token'],
            (string) $validated['password'],
        );

        $reset = $status->isCompleted();

        if (! $reset) {
            $this->audit->record($request, 'auth.password.reset', 'user', $user instanceof User ? (string) $user->id : null, 'denied', null, null, 'invalid_token');

            return response()->json([
                'type' => 'about:blank',
                'title' => 'Validation failed',
                'status' => 422,
                'message' => 'The password reset token is invalid or expired.',
                'errors' => ['token' => ['The password reset token is invalid or expired.']],
            ], 422);
        }

        $this->audit->record($request, 'auth.password.reset', 'user', $user instanceof User ? (string) $user->id : null, 'success', $user?->id);

        return response()->json(['status' => 'ok']);
    }
}
