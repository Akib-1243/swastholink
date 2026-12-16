<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Modules\Platform\Authorization\Models\Role;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class AdministrationDirectoryTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $admin;

    private string $org;

    private string $workspace;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->create(['name' => 'Olive Owner', 'email' => 'olive@example.test']);
        $this->admin = User::factory()->create(['name' => 'Adam Admin', 'email' => 'adam@example.test']);
        $this->admin->roles()->attach(Role::query()->where('code', 'platform_admin')->firstOrFail());
        $created = $this->actingAs($this->owner)->withSession(['auth.password_confirmed_at' => now()->timestamp])
            ->postJson('/api/v1/onboarding/organization', ['name' => 'Green 100% Clinic', 'slug' => 'green', 'organizationType' => 'clinic'])->assertCreated();
        $this->org = $created->json('id');
        $this->workspace = $created->json('workspaceId');
    }

    public function test_an_administrator_can_search_and_open_any_organization(): void
    {
        $path = '/api/v1/platform/organization-directory';
        $this->actingAs($this->admin)->getJson($path)->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.organizationType', 'clinic')->assertJsonPath('data.0.verificationStatus', 'submitted')
            ->assertJsonPath('data.0.workspaceCount', 1)->assertJsonMissingPath('data.0.workspaces');
        $this->getJson($path.'?q=GREEN')->assertJsonPath('meta.total', 1);
        $this->getJson($path.'?q='.urlencode('100%'))->assertJsonPath('meta.total', 1);
        // A wildcard must be searched for literally, not match everything.
        $this->getJson($path.'?q=_')->assertJsonPath('meta.total', 0);
        $this->getJson($path.'?status=suspended')->assertJsonPath('meta.total', 0);
        $this->getJson($path.'?status=unknown')->assertUnprocessable();
        $this->getJson($path.'/'.$this->org)->assertOk()->assertJsonPath('workspaces.0.id', $this->workspace);
        $this->getJson($path.'/'.fake()->uuid())->assertNotFound();
        $this->getJson($path.'/not-a-uuid')->assertNotFound();
    }

    public function test_accounts_can_be_searched_by_name_email_and_status(): void
    {
        $path = '/api/v1/identity/accounts';
        $this->actingAs($this->admin)->getJson($path.'?q=olive')->assertOk()->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.email', 'olive@example.test');
        $this->getJson($path.'?q=EXAMPLE.TEST')->assertJsonPath('meta.total', 2);
        $this->getJson($path.'?q=nobody')->assertJsonPath('meta.total', 0);
        $this->getJson($path.'?status=suspended')->assertJsonPath('meta.total', 0);
        $this->getJson($path.'?status=unknown')->assertUnprocessable();
    }

    public function test_the_roles_of_an_account_include_platform_and_workspace_roles(): void
    {
        $path = '/api/v1/authorization/accounts/';
        $this->actingAs($this->admin)->getJson($path.$this->admin->id.'/roles')->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.roleCode', 'platform_admin')->assertJsonPath('data.0.workspaceId', null);
        $this->getJson($path.$this->owner->id.'/roles')->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.roleCode', 'workspace_owner')->assertJsonPath('data.0.workspaceId', $this->workspace);
        $this->getJson($path.'999999/roles')->assertNotFound();
    }

    public function test_a_manager_sees_only_open_invitations_without_the_address_or_token(): void
    {
        Notification::fake();
        $path = '/api/v1/memberships/invitations';
        $list = $path.'?workspaceId='.$this->workspace;
        $id = $this->postJson($path, ['workspaceId' => $this->workspace, 'email' => 'new@example.test'])->assertAccepted()->json('id');
        $this->getJson($list)->assertOk()->assertJsonPath('meta.total', 1)->assertExactJsonStructure([
            'data' => [['id', 'workspaceId', 'invitedBy', 'status', 'createdAt', 'expiresAt', 'acceptedAt', 'revokedAt']], 'meta' => ['page', 'perPage', 'total'],
        ])->assertJsonPath('data.0.invitedBy', 'Olive Owner');
        $this->getJson($path)->assertUnprocessable();

        // Neither an outsider nor a platform administrator manages this workspace.
        $this->actingAs(User::factory()->create())->getJson($list)->assertForbidden();
        $this->actingAs($this->admin)->getJson($list)->assertForbidden();

        $this->actingAs($this->owner)->postJson($path.'/'.$id.'/revoke')->assertNoContent();
        $this->getJson($list)->assertJsonPath('meta.total', 0);
        $this->postJson($path, ['workspaceId' => $this->workspace, 'email' => 'late@example.test'])->assertAccepted();
        $this->travel(8)->days();
        $this->getJson($list)->assertJsonPath('meta.total', 0);
    }

    /** @return array<string, array{string}> */
    public static function administrativePaths(): array
    {
        return [
            'organizations' => ['/api/v1/platform/organization-directory'],
            'organization' => ['/api/v1/platform/organization-directory/{org}'],
            'accounts' => ['/api/v1/identity/accounts?q=a'],
            'roles' => ['/api/v1/authorization/accounts/{user}/roles'],
        ];
    }

    #[DataProvider('administrativePaths')]
    public function test_administrative_reads_need_the_right_role_and_a_recent_password(string $path): void
    {
        $path = str_replace(['{org}', '{user}'], [$this->org, (string) $this->owner->id], $path);
        $this->getJson($path)->assertForbidden();
        $reviewer = User::factory()->create();
        $reviewer->roles()->attach(Role::query()->where('code', 'platform_reviewer')->firstOrFail());
        $this->actingAs($reviewer)->getJson($path)->assertForbidden();
        $this->actingAs($this->admin)->withSession(['auth.password_confirmed_at' => now()->subHour()->timestamp])
            ->getJson($path)->assertForbidden();
    }

    #[DataProvider('administrativePaths')]
    public function test_signed_out_requests_are_refused(string $path): void
    {
        $this->app['auth']->forgetGuards();
        $this->flushSession();
        $this->getJson(str_replace(['{org}', '{user}'], [$this->org, '1'], $path))->assertUnauthorized();
    }

    public function test_an_explicit_null_workspace_never_becomes_a_platform_role(): void
    {
        $this->actingAs($this->admin)->postJson('/api/v1/authorization/accounts/'.$this->owner->id.'/roles/grant',
            ['roleCode' => 'audit_reader', 'workspaceId' => null])->assertUnprocessable();
        $this->assertFalse($this->owner->roles()->exists());
    }
}
