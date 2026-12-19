<?php

declare(strict_types=1);

namespace Tests\Feature\Identity;

use App\Modules\Platform\Identity\Models\Person;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class PersonReconciliationTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    public function test_an_administrator_can_close_an_empty_duplicate(): void
    {
        $duplicate = User::factory()->create(['name' => 'MAX member']);
        $path = '/api/v1/identity/people/'.$this->member->id;
        $this->as($this->admin)->getJson($path)->assertOk()->assertJsonPath('possibleDuplicates.0.id', (string) $duplicate->id)
            ->assertJsonPath('participations', ['organization']);
        $this->postJson($path.'/reconcile', ['duplicateAccountId' => $duplicate->id])->assertOk()->assertJsonPath('possibleDuplicates', []);
        $this->assertSame('closed', $duplicate->fresh()->status);
        $this->assertSame(2, $duplicate->fresh()->session_epoch);
        $this->assertDatabaseHas('audit_events', ['action' => 'identity.reconcile', 'target_id' => (string) $this->member->id]);
        $this->assertDatabaseHas('audit_events', ['action' => 'account.close', 'target_id' => (string) $duplicate->id]);
        Notification::assertSentTo(Person::query()->findOrFail($duplicate->id), SecurityAlertNotification::class);
    }

    public function test_accounts_with_something_to_lose_are_never_closed(): void
    {
        $path = '/api/v1/identity/people/'.$this->outsider->id.'/reconcile';
        $this->as($this->admin)->postJson($path, ['duplicateAccountId' => $this->member->id])->assertConflict();
        $this->postJson($path, ['duplicateAccountId' => $this->outsider->id])->assertConflict();
        $this->postJson($path, ['duplicateAccountId' => $this->admin->id])->assertForbidden();
        $this->postJson($path, ['duplicateAccountId' => '01950000-0000-7000-8000-000000000000'])->assertNotFound();
        $this->as($this->owner)->postJson($path, ['duplicateAccountId' => $this->member->id])->assertForbidden();
        $this->getJson('/api/v1/identity/people/'.$this->member->id)->assertForbidden();
        $this->assertSame('active', $this->member->fresh()->status);
    }
}
