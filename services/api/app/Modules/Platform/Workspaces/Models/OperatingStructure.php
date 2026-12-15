<?php

declare(strict_types=1);

namespace App\Modules\Platform\Workspaces\Models;

use App\Modules\Platform\Organizations\Models\Department;
use App\Modules\Platform\Organizations\Models\Organization;
use Illuminate\Database\Eloquent\Collection;

/**
 * How a workspace is organized: its organization, sister workspaces and departments.
 *
 * Built from those records and never stored, so it cannot go out of date.
 */
final readonly class OperatingStructure
{
    /**
     * @param  Collection<int, Workspace>  $workspaces
     * @param  Collection<int, Department>  $departments
     */
    private function __construct(
        public Workspace $workspace,
        public ?Organization $organization,
        public Collection $workspaces,
        public Collection $departments,
    ) {}

    /** Without `$whole`, sister workspaces are left out. */
    public static function of(Workspace $workspace, ?Organization $organization, bool $whole): self
    {
        $workspaces = Workspace::query()->withCount(['memberships' => fn ($q) => $q->where('status', 'active')])
            ->when($organization !== null && $whole, fn ($q) => $q->where('organization_id', $organization?->id), fn ($q) => $q->whereKey($workspace->id))
            ->orderBy('name')->orderBy('id')->get();
        $departments = Department::query()->where('organization_id', $organization?->id)->where('status', 'active')
            ->orderBy('name')->orderBy('id')->get();

        return new self($workspace, $organization, $workspaces, $departments);
    }
}
