<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

final class SessionPolicy
{
    public static function fresh(Request $request): bool
    {
        $age = now()->timestamp - (int) $request->session()->get('auth.password_confirmed_at', 0);

        return $age >= 0 && $age < 600;
    }

    public static function idleMinutes(User $user): int
    {
        $privileged = $user->roles()->whereHas('capabilities', fn ($q) => $q->where('code', 'admin.enter'))->exists()
            || $user->memberships()->where('status', 'active')->whereHas('roles', fn ($q) => $q->where('code', 'workspace_owner'))->exists();

        return min((int) config('session.lifetime', 120), $privileged ? 30 : 120);
    }

    public static function expiry(Request $request, User $user): Carbon
    {
        $start = (int) $request->session()->get('authenticated_at', now()->timestamp);

        return now()->addMinutes(self::idleMinutes($user))->min(Carbon::createFromTimestampUTC($start)->addHours(12));
    }
}
