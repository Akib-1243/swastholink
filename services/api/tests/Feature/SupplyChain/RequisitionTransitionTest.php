<?php

declare(strict_types=1);

namespace Tests\Feature\SupplyChain;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Requisitions\Enums\RequisitionStatus;
use App\Modules\SupplyChain\Requisitions\Models\Requisition;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

/**
 * The approved steps of a requisition.
 *
 * A requisition is raised, then decided by someone who is not its author. These
 * cover the guard rails rather than the happy path alone: a member may not
 * decide, the author may not decide their own, a stale version is refused, and
 * a step out of order is refused.
 */
final class RequisitionTransitionTest extends TestCase
{
    use PlatformScenario;
    use RefreshDatabase;

    private string $warehouse;

    private User $peer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->createScenario();

        // A second manager of the same workspace, so one person may check
        // another's work.
        $this->peer = User::factory()->create(['name' => 'Pat Peer']);
        $this->as($this->owner)->postJson('/api/v1/memberships', [
            'workspaceId' => $this->workspace,
            'userId' => $this->peer->id,
            'roleCode' => 'workspace_owner',
        ], ['Idempotency-Key' => 'add-peer'])->assertCreated();

        $this->as($this->owner)->postJson('/api/v1/supply-chain/warehouses', [
            'workspaceId' => $this->workspace,
            'code' => 'MAIN',
            'name' => 'Main store',
            'warehouseType' => 'main',
        ])->assertCreated();

        $this->warehouse = (string) DB::table('warehouses')->where('workspace_id', $this->workspace)->value('id');
    }

    private function raise(): Requisition
    {
        $created = $this->as($this->owner)->postJson('/api/v1/supply-chain/requisitions', [
            'workspaceId' => $this->workspace,
            'warehouseId' => $this->warehouse,
        ])->assertCreated();

        return Requisition::query()->findOrFail($created->json('id'));
    }

    public function test_the_owner_submits_and_another_manager_approves(): void
    {
        $requisition = $this->raise();
        $this->assertSame(RequisitionStatus::Draft, $requisition->status);

        $this->as($this->owner)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/submit", ['version' => 1])
            ->assertOk()
            ->assertJsonPath('status', 'submitted');

        $this->assertSame(2, $requisition->fresh()->version);

        // The owner raised it, so the owner may not approve it.
        $this->as($this->owner)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/approve", ['version' => 2])
            ->assertForbidden();

        // The second manager of the same workspace approves it.
        $this->as($this->peer)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/approve", ['version' => 2])
            ->assertOk()
            ->assertJsonPath('status', 'approved');

        $approved = $requisition->fresh();
        $this->assertSame($this->peer->id, $approved->approved_by);
        $this->assertNotNull($approved->approved_at);
    }

    public function test_a_stale_version_is_refused(): void
    {
        $requisition = $this->raise();

        $this->as($this->owner)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/submit", ['version' => 1])
            ->assertOk();

        // The caller still holds version 1, but the record is on 2.
        $this->as($this->owner)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/cancel", ['version' => 1])
            ->assertStatus(409);
    }

    public function test_a_step_out_of_order_is_refused(): void
    {
        $requisition = $this->raise();

        // A draft cannot be approved before it is submitted.
        $this->as($this->peer)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/approve", ['version' => 1])
            ->assertStatus(409);

        $this->assertSame(RequisitionStatus::Draft, $requisition->fresh()->status);
    }

    public function test_a_workspace_member_may_not_decide(): void
    {
        $requisition = $this->raise();

        $this->as($this->owner)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/submit", ['version' => 1])
            ->assertOk();

        $this->as($this->member)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/approve", ['version' => 2])
            ->assertForbidden();
    }

    public function test_someone_outside_the_workspace_cannot_even_find_it(): void
    {
        $requisition = $this->raise();

        $this->as($this->outsider)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/submit", ['version' => 1])
            ->assertNotFound();
    }

    public function test_the_version_is_required(): void
    {
        $requisition = $this->raise();

        $this->as($this->owner)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/submit", [])
            ->assertStatus(422)
            ->assertJsonValidationErrors('version');
    }

    public function test_the_step_is_recorded_in_the_audit_trail(): void
    {
        $requisition = $this->raise();

        $this->as($this->owner)
            ->postJson("/api/v1/supply-chain/requisitions/{$requisition->id}/submit", ['version' => 1])
            ->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'requisition.submit',
            'target_type' => 'requisition',
            'target_id' => $requisition->id,
            'actor_user_id' => $this->owner->id,
        ]);
    }
}
