<?php

declare(strict_types=1);

namespace Tests\Feature\Privacy;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\DataSubjectRequests\Enums\DataRequestStatus;
use App\Modules\Privacy\DataSubjectRequests\Models\DataSubjectRequest;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Answering a data-subject request and creating a retention rule.
 *
 * These are the Privacy operations the owner approved after the first
 * account-privacy work: the two answers a request may get, and the creation of
 * a retention rule.
 */
final class PrivacyResolutionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_staff_complete_an_open_data_request(): void
    {
        $staff = $this->privacyStaff();
        $data = $this->openRequest();

        $this->as($staff)
            ->postJson("/api/v1/privacy/data-subject-requests/{$data->id}/complete", [])
            ->assertOk()
            ->assertJsonPath('status', 'completed')
            ->assertJsonPath('id', $data->id);

        $this->assertDatabaseHas('data_subject_requests', [
            'id' => $data->id,
            'status' => 'completed',
        ]);
    }

    public function test_a_refusal_needs_a_reason(): void
    {
        $staff = $this->privacyStaff();
        $data = $this->openRequest();

        $this->as($staff)
            ->postJson("/api/v1/privacy/data-subject-requests/{$data->id}/refuse", [])
            ->assertUnprocessable();
    }

    public function test_staff_refuse_a_request_with_a_reason(): void
    {
        $staff = $this->privacyStaff();
        $data = $this->openRequest();

        $this->as($staff)
            ->postJson("/api/v1/privacy/data-subject-requests/{$data->id}/refuse", ['reasonCode' => 'outside_scope'])
            ->assertOk()
            ->assertJsonPath('status', 'refused')
            ->assertJsonPath('reasonCode', 'outside_scope');
    }

    public function test_a_request_cannot_be_answered_twice(): void
    {
        $staff = $this->privacyStaff();
        $data = $this->openRequest();

        $this->as($staff)->postJson("/api/v1/privacy/data-subject-requests/{$data->id}/complete", [])->assertOk();

        $this->as($staff)
            ->postJson("/api/v1/privacy/data-subject-requests/{$data->id}/refuse", ['reasonCode' => 'outside_scope'])
            ->assertStatus(409);
    }

    public function test_an_account_without_the_privacy_capability_cannot_answer_a_request(): void
    {
        $data = $this->openRequest();

        $this->as(User::factory()->create())
            ->postJson("/api/v1/privacy/data-subject-requests/{$data->id}/complete", [])
            ->assertForbidden();
    }

    public function test_answering_a_request_leaves_an_audit_record(): void
    {
        $staff = $this->privacyStaff();
        $data = $this->openRequest();

        $this->as($staff)->postJson("/api/v1/privacy/data-subject-requests/{$data->id}/complete", [])->assertOk();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'data_subject_request.complete',
            'target_type' => 'data_subject_request',
            'target_id' => $data->id,
        ]);
    }

    public function test_an_unknown_request_is_not_found(): void
    {
        $staff = $this->privacyStaff();

        $this->as($staff)
            ->postJson('/api/v1/privacy/data-subject-requests/00000000-0000-4000-8000-000000000000/complete', [])
            ->assertNotFound();
    }

    public function test_staff_create_a_retention_rule(): void
    {
        $staff = $this->privacyStaff();

        $this->as($staff)
            ->postJson('/api/v1/privacy/data-retention', [
                'recordKind' => 'observation',
                'jurisdiction' => 'BD',
                'policyVersion' => '2026',
                'retentionDays' => 365,
                'action' => 'anonymise',
                'legalBasis' => 'Records are kept for the care of the patient.',
            ])
            ->assertCreated()
            ->assertJsonPath('recordKind', 'observation')
            ->assertJsonPath('status', 'draft')
            ->assertJsonPath('retentionDays', 365);

        $this->assertDatabaseHas('retention_rules', ['record_kind' => 'observation', 'jurisdiction' => 'BD']);
    }

    public function test_a_rule_that_deletes_needs_a_number_of_days(): void
    {
        $staff = $this->privacyStaff();

        $this->as($staff)
            ->postJson('/api/v1/privacy/data-retention', [
                'recordKind' => 'observation',
                'jurisdiction' => 'BD',
                'policyVersion' => '2026',
                'action' => 'delete',
                'legalBasis' => 'Records are kept for the care of the patient.',
            ])
            ->assertUnprocessable();
    }

    public function test_a_rule_needs_a_record_kind_and_an_action(): void
    {
        $staff = $this->privacyStaff();

        $this->as($staff)
            ->postJson('/api/v1/privacy/data-retention', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['recordKind', 'action']);
    }

    public function test_an_account_without_the_retention_capability_cannot_create_a_rule(): void
    {
        $this->as(User::factory()->create())
            ->postJson('/api/v1/privacy/data-retention', [
                'recordKind' => 'observation',
                'jurisdiction' => 'BD',
                'policyVersion' => '2026',
                'retentionDays' => 365,
                'action' => 'anonymise',
                'legalBasis' => 'Records are kept for the care of the patient.',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('retention_rules', ['record_kind' => 'observation']);
    }

    public function test_creating_a_rule_leaves_an_audit_record(): void
    {
        $staff = $this->privacyStaff();

        $this->as($staff)->postJson('/api/v1/privacy/data-retention', [
            'recordKind' => 'observation',
            'jurisdiction' => 'BD',
            'policyVersion' => '2026',
            'retentionDays' => 365,
            'action' => 'anonymise',
            'legalBasis' => 'Records are kept for the care of the patient.',
        ])->assertCreated();

        $this->assertDatabaseHas('audit_events', [
            'action' => 'retention_rule.create',
            'target_type' => 'retention_rule',
        ]);
    }

    private function as(User $user): static
    {
        return $this->actingAs($user->fresh())
            ->withSession(['auth.password_confirmed_at' => now()->timestamp]);
    }

    private function privacyStaff(): User
    {
        $user = User::factory()->create();
        $role = Role::query()->where('code', 'platform_admin')->first();

        if ($role instanceof Role) {
            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $role->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $user;
    }

    private function openRequest(): DataSubjectRequest
    {
        return DataSubjectRequest::query()->create([
            'user_id' => User::factory()->create()->id,
            'request_type' => 'access',
            'status' => DataRequestStatus::Received->value,
            'due_at' => now()->addDays(30),
        ]);
    }
}
