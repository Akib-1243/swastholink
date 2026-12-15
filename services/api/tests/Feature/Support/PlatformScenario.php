<?php

declare(strict_types=1);

namespace Tests\Feature\Support;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Facades\Notification;

/** An owner with one organization, one ordinary member and a platform administrator. */
trait PlatformScenario
{
    private User $owner;

    private User $member;

    private User $admin;

    private User $outsider;

    private string $org;

    private string $workspace;

    private string $membership;

    private function createScenario(): void
    {
        Notification::fake();
        config(['mail.delivery_enabled' => true]);
        $this->owner = User::factory()->create(['name' => 'Olive Owner']);
        $this->member = User::factory()->create(['name' => 'Max Member']);
        $this->admin = User::factory()->create(['name' => 'Ada Admin']);
        $this->outsider = User::factory()->create(['name' => 'Otto Outsider']);
        $this->admin->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail());
        $created = $this->as($this->owner)->postJson('/api/v1/onboarding/organization',
            ['name' => 'Green Clinic', 'slug' => 'green', 'organizationType' => 'clinic'])->assertCreated();
        $this->org = $created->json('id');
        $this->workspace = $created->json('workspaceId');
        $this->membership = $this->postJson('/api/v1/memberships', ['workspaceId' => $this->workspace,
            'userId' => $this->member->id, 'roleCode' => 'workspace_member'], ['Idempotency-Key' => 'add-member'])->assertCreated()->json('id');
    }

    private function as(User $user): static
    {
        return $this->actingAs($user->fresh())->withSession(['auth.password_confirmed_at' => now()->timestamp]);
    }
}
