<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Policies;

use App\Modules\HealthcareOperations\BloodServices\Models\BloodCrossmatch;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodRequest;
use App\Modules\HealthcareOperations\BloodServices\Models\BloodUnit;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may work with blood.
 *
 * A unit and a request belong to a workspace, so the people who work in that
 * workspace may match, issue, transfuse and release them.
 */
final class BloodServicePolicy
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /** The actor may read this unit. */
    public function viewUnit(User $actor, BloodUnit $unit): bool
    {
        return $this->access->readsIn($actor, $unit->workspace_id);
    }

    /** The actor may release or discard this unit. */
    public function manageUnit(User $actor, BloodUnit $unit): bool
    {
        return $this->access->actsIn($actor, $unit->workspace_id);
    }

    /** The actor may read this request. */
    public function viewRequest(User $actor, BloodRequest $request): bool
    {
        return $this->access->readsIn($actor, $request->workspace_id);
    }

    /** The actor may match, issue, complete or cancel this request. */
    public function manageRequest(User $actor, BloodRequest $request): bool
    {
        return $this->access->actsIn($actor, $request->workspace_id);
    }

    /** The actor may read this crossmatch. */
    public function viewCrossmatch(User $actor, BloodCrossmatch $crossmatch): bool
    {
        return $this->access->readsIn($actor, $crossmatch->request?->workspace_id);
    }

    /** The actor may transfuse or return this crossmatch. */
    public function manageCrossmatch(User $actor, BloodCrossmatch $crossmatch): bool
    {
        return $this->access->actsIn($actor, $crossmatch->request?->workspace_id);
    }

    /**
     * The workspaces whose blood records the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->access->readableWorkspaceIds($actor);
    }
}
