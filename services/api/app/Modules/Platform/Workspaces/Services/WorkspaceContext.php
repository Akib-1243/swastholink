<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Http\Request;

final readonly class WorkspaceContext
{
    private function __construct(public string $actorId, public string $workspaceId, public ?string $organizationId) {}

    public static function bind(Request $request, User $actor, Workspace $workspace): self
    {
        $context = new self($actor->id, $workspace->id, $workspace->organization_id);
        abort_if($request->attributes->has(self::class), 409);
        $request->attributes->set(self::class, $context);

        return $context;
    }
}
