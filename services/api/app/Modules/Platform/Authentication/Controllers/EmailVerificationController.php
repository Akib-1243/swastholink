<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Notifications\VerifyEmailNotification;
use App\Modules\Platform\Authentication\Requests\VerifyEmailRequest;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class EmailVerificationController
{
    public function __construct(
        private readonly AuditService $audit,
    ) {}

    public function resend(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'status' => 'already_verified',
                'emailVerified' => true,
            ]);
        }

        abort_unless(config('mail.delivery_enabled'), 503);
        DB::afterCommit(static function () use ($user): void {
            try {
                $user->notify(new VerifyEmailNotification);
            } catch (\Throwable) {
                Log::warning('verification.delivery_failed');
                abort(503);
            }
        });
        $this->audit->record($request, 'auth.email.resend', 'user', (string) $user->id, 'success', $user->id);

        return response()->json([
            'status' => 'accepted',
            'emailVerified' => false,
            'message' => 'Verification instructions have been issued.',
        ], 202);
    }

    public function verify(VerifyEmailRequest $request): JsonResponse
    {
        $validated = $request->validated();

        /** @var User $user */
        $user = $request->user();

        if ((string) $user->id !== (string) $validated['id']) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Access denied',
                'status' => 403,
                'detail' => 'Verification challenge does not match the signed-in account.',
            ], 403);
        }

        if ((int) $validated['expires'] <= now()->timestamp) {
            return response()->json([
                'type' => 'about:blank',
                'title' => 'Validation failed',
                'status' => 422,
                'message' => 'Verification link has expired.',
                'errors' => ['expires' => ['Verification link has expired.']],
            ], 422);
        }

        $expectedHash = sha1($user->getEmailForVerification());
        $payload = "{$user->id}|{$expectedHash}|{$validated['expires']}";
        $expectedSignature = hash_hmac('sha256', $payload, (string) config('app.key'));

        if (! hash_equals($expectedHash, (string) $validated['hash']) || ! hash_equals($expectedSignature, (string) $validated['signature'])) {
            $this->audit->record($request, 'auth.email.verify', 'user', (string) $user->id, 'denied', $user->id, null, 'invalid_signature');

            return response()->json([
                'type' => 'about:blank',
                'title' => 'Access denied',
                'status' => 403,
                'detail' => 'Invalid verification signature.',
            ], 403);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            $this->audit->record($request, 'auth.email.verify', 'user', (string) $user->id, 'success', $user->id);
        }

        return response()->json([
            'status' => 'verified',
            'emailVerified' => true,
        ]);
    }
}
