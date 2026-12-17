<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\AdmissionManagement\Policies;

use App\Modules\HealthcareOperations\AdmissionManagement\Models\AdmissionRequest;
use App\Shared\Clinical\WorkspaceClinicalAccess;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may decide an admission request.
 *
 * A request belongs to a workspace, so the people who work in that workspace
 * decide it. The person who asked for the admission does not decide it.
 */
final class AdmissionRequestPolicy
{
    public function __construct(private WorkspaceClinicalAccess $access) {}

    /** The actor may read this request. */
    public function view(User $actor, AdmissionRequest $request): bool
    {
        return $this->access->readsIn($actor, $request->workspace_id);
    }

    /** The actor may approve, decline, admit or cancel this request. */
    public function decide(User $actor, AdmissionRequest $request): bool
    {
        return $this->access->actsIn($actor, $request->workspace_id);
    }

    /**
     * The workspaces whose requests the actor may read.
     *
     * @return list<string>
     */
    public function readableWorkspaceIds(User $actor): array
    {
        return $this->access->readableWorkspaceIds($actor);
    }
}
