<?php

declare(strict_types=1);

namespace Tests\Feature\AccessControl;

use App\Modules\Platform\Authorization\Contracts\CredentialStatusReader;
use App\Modules\Platform\Authorization\Models\BreakGlassAccess;
use App\Modules\Platform\Authorization\Services\BreakGlassAccessService;
use App\Modules\Platform\Identity\Notifications\SecurityAlertNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

final class BreakGlassAccessTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    private const string PATH = '/api/v1/authorization/emergency-access';

    private function body(): array
    {
        return ['workspaceId' => $this->workspace, 'reasonCode' => 'life_threatening', 'justification' => 'Synthetic emergency', 'durationMinutes' => 30];
    }

    private function enable(): void
    {
        config(['authorization.emergency_access' => true]);
        $this->app->bind(CredentialStatusReader::class, fn () => new class($this->member->id) implements CredentialStatusReader
        {
            public function __construct(private string $clinician) {}

            public function hasVerifiedProfessionalCredential(string $userId): bool
            {
                return $userId === $this->clinician;
            }
        });
    }

    public function test_it_is_switched_off_by_default(): void
    {
        $this->assertFalse(config('authorization.emergency_access'));
        $this->as($this->member)->postJson(self::PATH, $this->body())->assertNotFound();
        $this->as($this->owner)->getJson(self::PATH.'?workspaceId='.$this->workspace)->assertNotFound();
    }

    public function test_a_verified_clinician_can_open_and_end_it_and_everyone_is_told(): void
    {
        $this->enable();
        $response = $this->as($this->member)->postJson(self::PATH, $this->body())->assertCreated()->assertJsonMissingPath('justification');
        $this->postJson(self::PATH, $this->body())->assertConflict();
        $this->assertNotSame('Synthetic emergency', DB::table('break_glass_accesses')->value('justification'));
        $this->assertDatabaseHas('audit_events', ['action' => 'emergency_access.grant', 'actor_user_id' => $this->member->id, 'target_id' => $response->json('id')]);
        Notification::assertSentTo($this->admin, SecurityAlertNotification::class);
        $service = app(BreakGlassAccessService::class);
        $this->assertTrue($service->isActive($this->member, $this->workspace));

        $this->as($this->owner)->getJson(self::PATH.'?workspaceId='.$this->workspace)->assertOk()->assertJsonPath('meta.total', 1);
        $this->as($this->member)->postJson(self::PATH.'/'.$response->json('id').'/end')->assertNoContent();
        $this->assertFalse($service->isActive($this->member, $this->workspace));
        $this->assertDatabaseHas('audit_events', ['action' => 'emergency_access.end']);
    }

    public function test_it_expires_and_gives_no_permission_by_itself(): void
    {
        $this->enable();
        $before = $this->as($this->member)->getJson('/api/v1/authorization/capabilities')->json();
        $this->postJson(self::PATH, $this->body())->assertCreated();
        $this->assertSame($before, $this->getJson('/api/v1/authorization/capabilities')->json());
        $this->travel(31)->minutes();
        $this->assertFalse(app(BreakGlassAccessService::class)->isActive($this->member, $this->workspace));
        $this->assertSame('expired', BreakGlassAccess::query()->sole()->status()->value);
    }

    public function test_people_without_a_verified_credential_are_refused(): void
    {
        $this->enable();
        foreach ([$this->owner, $this->admin, $this->outsider] as $user) {
            $this->as($user)->postJson(self::PATH, $this->body())->assertForbidden();
        }
        foreach ([$this->member, $this->admin, $this->outsider] as $user) {
            $this->as($user)->getJson(self::PATH.'?workspaceId='.$this->workspace)->assertForbidden();
        }
        $this->assertDatabaseCount('break_glass_accesses', 0);
    }
}
