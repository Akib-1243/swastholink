<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authentication\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Authentication\Actions\RemoveTrustedDevice;
use App\Modules\Platform\Authentication\Models\Device;
use App\Modules\Platform\Authentication\Policies\DevicePolicy;
use App\Modules\Platform\Authentication\Resources\DeviceResource;
use App\Modules\Platform\Authentication\Services\DeviceService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/** The devices an account has signed in from. SessionController lists open sessions. */
final class DeviceController
{
    public function __construct(private DeviceService $devices) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $current = $this->devices->deviceLabel((string) $request->userAgent());
        $devices = Device::query()->where('user_id', $user->id)->whereNull('revoked_at')->orderByDesc('last_seen_at')->limit(50)->get();

        return response()->json(['data' => $devices->map(static fn (Device $device): array => [
            ...(new DeviceResource($device))->resolve($request), 'isCurrent' => $device->label === $current,
        ])->all()]);
    }

    public function destroy(Request $request, string $id, DevicePolicy $policy, RemoveTrustedDevice $remove, AuditService $audit): Response
    {
        abort_unless(Str::isUuid($id), 404);
        /** @var User $user */
        $user = $request->user();
        $device = Device::query()->whereNull('revoked_at')->lockForUpdate()->find($id);
        // Same answer for a missing device and someone else's.
        abort_unless($device !== null && $policy->delete($user, $device), 404);
        abort_if($device->label === $this->devices->deviceLabel((string) $request->userAgent()), 409, 'Sign out to remove the device you are using.');
        $remove->handle($user, $device);
        $audit->record($request, 'auth.device.remove', 'device', $device->id);

        return response()->noContent();
    }
}
