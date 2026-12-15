<?php

declare(strict_types=1);

namespace App\Modules\Platform\Organizations\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Memberships\Services\OrganizationMembershipService;
use App\Modules\Platform\Organizations\Events\OrganizationCreated;
use App\Modules\Platform\Organizations\Models\Organization;
use App\Modules\Platform\Workspaces\Models\Workspace;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Create an organization with its first workspace and make the user its owner.
 *
 * Call inside a transaction: a failure must not leave an organization without an owner.
 */
final class CreateOrganization
{
    public function __construct(private OrganizationMembershipService $memberships) {}

    /**
     * @return array{organization: Organization, workspace: Workspace}
     */
    public function handle(User $owner, string $name, string $slug): array
    {
        $name = trim($name);
        $slug = Str::lower(trim($slug));
        if (Organization::query()->where('slug', $slug)->exists()) {
            throw ValidationException::withMessages(['slug' => ['The organization slug has already been taken.']]);
        }

        $organization = Organization::query()->create(['name' => $name, 'slug' => $slug, 'status' => 'active']);
        $workspace = Workspace::query()->create([
            'organization_id' => $organization->id,
            'name' => mb_substr($name.' Workspace', 0, 150),
            'status' => 'active',
        ]);
        $this->memberships->bootstrap($workspace, $owner);
        OrganizationCreated::dispatch($organization, $owner->id);

        return ['organization' => $organization, 'workspace' => $workspace];
    }
}
