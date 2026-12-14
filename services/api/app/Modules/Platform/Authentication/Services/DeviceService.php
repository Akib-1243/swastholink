<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Services;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Reads the devices a user is signed in on.
 *
 * A device is a row in the session table — the session driver is the only
 * place the platform records where a user is active from, so the device view is
 * derived from it rather than kept in a second table that could drift.
 */
final class DeviceService
{
    /**
     * The devices a user is currently signed in on, most recent first.
     *
     * When the session driver is not the database there is no session table to
     * read, so the caller's own session is reported on its own.
     *
     * @return list<array{
     *     revocationHandle: string,
     *     deviceLabel: string,
     *     ipAddress: string|null,
     *     lastActiveAt: string,
     *     isCurrent: bool
     * }>
     */
    public function forUser(
        User $user,
        ?string $currentSessionId = null,
        ?string $currentRevocationHandle = null,
        ?string $currentUserAgent = null,
    ): array {
        if (config('session.driver') !== 'database') {
            if ($currentRevocationHandle === null) {
                return [];
            }

            return [[
                'revocationHandle' => $currentRevocationHandle,
                'deviceLabel' => $this->deviceLabel((string) ($currentUserAgent ?? '')),
                'ipAddress' => null,
                'lastActiveAt' => now()->toIso8601ZuluString(),
                'isCurrent' => true,
            ]];
        }

        $rows = DB::table((string) config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->orderByDesc('last_activity')
            ->limit(50)
            ->get(['id', 'revocation_handle', 'user_agent', 'ip_address', 'last_activity']);

        $devices = [];

        foreach ($rows as $row) {
            $handle = is_string($row->revocation_handle) ? $row->revocation_handle : (string) Str::uuid();

            if (! is_string($row->revocation_handle)) {
                DB::table((string) config('session.table', 'sessions'))
                    ->where('id', $row->id)
                    ->update(['revocation_handle' => $handle]);
            }

            $devices[] = [
                'revocationHandle' => $handle,
                'deviceLabel' => $this->deviceLabel((string) ($row->user_agent ?? '')),
                'ipAddress' => is_string($row->ip_address) ? $row->ip_address : null,
                'lastActiveAt' => Carbon::createFromTimestamp((int) $row->last_activity)->toIso8601ZuluString(),
                'isCurrent' => $currentSessionId !== null && $row->id === $currentSessionId,
            ];
        }

        return $devices;
    }

    /**
     * A human-readable label for a user agent string.
     */
    public function deviceLabel(string $userAgent): string
    {
        if ($userAgent === '') {
            return 'Unknown device';
        }

        $browser = match (true) {
            str_contains($userAgent, 'Edg/') => 'Edge',
            str_contains($userAgent, 'Chrome/') => 'Chrome',
            str_contains($userAgent, 'Firefox/') => 'Firefox',
            str_contains($userAgent, 'Safari/') => 'Safari',
            default => 'Web client',
        };

        $os = match (true) {
            str_contains($userAgent, 'Windows') => 'Windows',
            str_contains($userAgent, 'Mac OS') => 'macOS',
            str_contains($userAgent, 'Android') => 'Android',
            str_contains($userAgent, 'iPhone') || str_contains($userAgent, 'iPad') => 'iOS',
            str_contains($userAgent, 'Linux') => 'Linux',
            default => 'Unknown OS',
        };

        return "{$browser} on {$os}";
    }
}
