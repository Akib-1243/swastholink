<?php

declare(strict_types=1);

namespace App\Modules\Platform\Authorization\Controllers;

use App\Modules\Platform\Authorization\Services\CapabilityResolver;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class CapabilityController
{
    public function __construct(
        private readonly CapabilityResolver $capabilities,
        private readonly OrganizationMembershipService $memberships,
    ) {}

    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json($this->capabilities->forUser($user));
    }

    public function forWorkspace(Request $request, string $workspaceId): JsonResponse
    {
        if (! Str::isUuid($workspaceId)) {
            abort(404, 'Workspace not found.');
        }

        /** @var User $user */
        $user = $request->user();

        if (! $this->memberships->isActiveMember($user, $workspaceId)) {
            abort(403, 'Access denied for this workspace.');
        }

        return response()->json($this->capabilities->forWorkspace($user, $workspaceId));
    }
}
