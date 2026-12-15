<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * Moves an account to a new login email once the new inbox confirms it.
 */
final class EmailChangeService
{
    /**
     * Record the requested address. Only a digest of the token is stored.
     *
     * @return string The token to send to the new address.
     */
    public function begin(User $user, string $email): string
    {
        abort_if(User::query()->whereRaw('lower(email) = ?', [$email])->exists(), 409);
        $token = Str::random(64);
        $user->pending_email = $email;
        $user->email_change_digest = hash('sha256', $token);
        $user->email_change_expires_at = now()->addHour();
        $user->save();

        return $token;
    }

    /**
     * Switch the address, then end every session and outstanding password reset.
     */
    public function confirm(User $user, string $token): void
    {
        abort_unless($user->pending_email && $user->email_change_expires_at?->isFuture()
            && hash_equals((string) $user->email_change_digest, hash('sha256', $token)), 403);
        // Reset tokens are stored by email, so clear both the old and the new address.
        Password::broker()->deleteToken($user);
        $user->email = $user->pending_email;
        $user->email_verified_at = now();
        $user->pending_email = $user->email_change_digest = $user->email_change_expires_at = null;
        $user->session_epoch++;
        $user->save();
        Password::broker()->deleteToken($user);
        DB::table('sessions')->where('user_id', $user->id)->delete();
    }
}
