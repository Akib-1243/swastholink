<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Actions;

use App\Modules\Platform\Authentication\Events\SessionRevoked;
use App\Modules\Platform\Authentication\Models\Device;
use App\Modules\Platform\Authentication\Services\DeviceService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Remove a device and end every session signed in from it.
 */
final class RemoveTrustedDevice
{
    public function __construct(private readonly DeviceService $devices) {}

    public function handle(User $user, Device $device): void
    {
        $device->update(['revoked_at' => now()]);
        if (config('session.driver') === 'database') {
            $sessions = DB::table((string) config('session.table', 'sessions'));
            $ids = (clone $sessions)->where('user_id', $user->id)->get(['id', 'user_agent'])
                ->filter(fn (object $row): bool => $this->devices->deviceLabel((string) $row->user_agent) === $device->label)->pluck('id');
            $sessions->where('user_id', $user->id)->whereIn('id', $ids)->delete();
        }
        SessionRevoked::dispatch($user, null);
    }
}
