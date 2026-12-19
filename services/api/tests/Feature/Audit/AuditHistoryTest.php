<?php

declare(strict_types=1);

namespace Tests\Feature\Audit;

use App\Modules\Platform\Audit\Contracts\ClinicalAccessEvent;
use App\Modules\Platform\Audit\Contracts\FinancialEvent;
use App\Modules\Platform\Audit\Exceptions\AuditIntegrityException;
use App\Modules\Platform\Audit\Models\AuditLog;
use App\Modules\Platform\Audit\Services\AuditIntegrityService;
use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithConsoleEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class AuditHistoryTest extends TestCase
{
    use PlatformScenario, RefreshDatabase, WithConsoleEvents;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    public function test_the_export_holds_only_what_the_reader_may_see_and_is_audited(): void
    {
        $path = '/api/v1/audit-events/export';
        $this->as($this->member)->getJson($path.'?workspaceId='.$this->workspace)->assertForbidden();
        $this->as($this->owner)->getJson($path)->assertForbidden();
        $export = $this->getJson($path.'?workspaceId='.$this->workspace)->assertOk();
        $this->assertStringContainsString('membership.create', $export->json('content'));
        $this->assertCount($export->json('count') + 1, explode("\n", trim($export->json('content'))));
        $this->assertDatabaseHas('audit_events', ['action' => 'audit.export', 'actor_user_id' => $this->owner->id]);
        $this->getJson($path.'?workspaceId='.$this->workspace.'&acton=role.grant')->assertUnprocessable();
    }

    public function test_the_history_of_one_record_is_scoped_to_the_reader(): void
    {
        $query = '/api/v1/audit-events/history?targetType=membership&targetId='.$this->membership;
        $this->as($this->admin)->getJson($query)->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.workspaceId', $this->workspace);
        $this->as($this->owner)->getJson($query.'&workspaceId='.$this->workspace)->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson($query)->assertForbidden();
        $this->as($this->outsider)->getJson($query.'&workspaceId='.$this->workspace)->assertForbidden();
    }

    public function test_only_platform_auditors_see_another_accounts_activity(): void
    {
        $path = '/api/v1/identity/accounts/'.$this->owner->id.'/security-activity';
        $this->as($this->admin)->getJson($path)->assertOk()->assertJsonPath('data.0.action', 'membership.create');
        $this->as($this->owner)->getJson('/api/v1/identity/accounts/'.$this->member->id.'/security-activity')->assertForbidden();
        $this->getJson('/api/v1/identity/accounts/999999/security-activity')->assertForbidden();
    }

    public function test_sealed_days_detect_changed_and_added_events(): void
    {
        $integrity = app(AuditIntegrityService::class);
        $this->assertSame(0, $integrity->seal());
        $this->travel(2)->days();
        $this->assertSame(2, $integrity->seal());
        $this->assertSame(0, $integrity->seal());
        $this->assertSame([], $integrity->violations());
        $this->artisan('platform:maintain')->assertSuccessful();

        $copy = (array) DB::table('audit_events')->first();
        DB::table('audit_events')->insert([...$copy, 'id' => fake()->uuid()]);
        $this->assertSame([now()->subDays(2)->toDateString()], $integrity->violations());
        $this->artisan('platform:maintain')->assertFailed();
        Notification::assertSentTo($this->admin, SecurityAlertNotification::class);
    }

    public function test_the_audit_log_model_cannot_change_history(): void
    {
        $this->expectException(AuditIntegrityException::class);
        AuditLog::query()->firstOrFail()->update(['action' => 'role.grant']);
    }

    public function test_other_domains_can_announce_clinical_and_financial_events(): void
    {
        $record = fake()->uuid();
        event(new class($this->owner->id, $this->workspace, $record) implements ClinicalAccessEvent, FinancialEvent
        {
            public function __construct(private string $actor, private string $workspace, private string $id) {}

            public function actorUserId(): string
            {
                return $this->actor;
            }

            public function workspaceId(): string
            {
                return $this->workspace;
            }

            public function recordId(): string
            {
                return $this->id;
            }

            public function transactionId(): string
            {
                return $this->id;
            }

            public function outcome(): string
            {
                return 'success';
            }
        });
        $this->assertDatabaseHas('audit_events', ['action' => 'clinical.record.access', 'target_id' => $record, 'actor_user_id' => $this->owner->id]);
        $this->assertDatabaseHas('audit_events', ['action' => 'finance.transaction.record', 'target_id' => $record]);
    }
}
