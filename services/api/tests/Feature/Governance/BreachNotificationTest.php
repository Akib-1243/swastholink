<?php

declare(strict_types=1);

namespace Tests\Feature\Governance;

use App\Modules\Governance\IncidentManagement\Models\Incident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Feature\Support\PlatformScenario;
use Tests\TestCase;

/** PDPO s.20 breach register (Slice 24, G-06): a privacy or security incident can record its notification times once. */
final class BreachNotificationTest extends TestCase
{
    use PlatformScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createScenario();
    }

    private function incident(string $category = 'privacy'): Incident
    {
        return Incident::query()->create([
            'workspace_id' => $this->workspace,
            'incident_number' => 'INC-'.Str::upper(Str::substr((string) Str::uuid(), 0, 8)),
            'category' => $category,
            'severity' => 'high',
            'title' => 'Synthetic breach',
            'details_encrypted' => 'Synthetic details, not a real incident.',
            'occurred_at' => now()->subHour(),
            'detected_at' => now(),
            'reported_by' => $this->owner->id,
            'status' => 'open',
        ]);
    }

    private function url(Incident $incident, string $suffix): string
    {
        return "/api/v1/governance/incident-management/{$incident->id}/{$suffix}";
    }

    public function test_a_manager_records_the_authority_notification_once(): void
    {
        $incident = $this->incident();

        $this->as($this->owner)->postJson($this->url($incident, 'notify-authority'), ['version' => 1])
            ->assertOk()
            ->assertJsonPath('version', 2)
            ->assertJsonPath('breach', true);

        $fresh = $incident->fresh();
        $this->assertNotNull($fresh->authority_notified_at);
        $this->assertNull($fresh->people_notified_at);
        $this->assertDatabaseHas('audit_events', ['action' => 'incident.notify_authority']);

        // The same notification cannot be recorded twice.
        $this->as($this->owner)->postJson($this->url($incident, 'notify-authority'), ['version' => 2])->assertStatus(409);
        $this->assertSame(2, $fresh->fresh()->version);
    }

    public function test_the_people_affected_are_notified_with_the_current_version(): void
    {
        $incident = $this->incident();

        // A stale version is a conflict.
        $this->as($this->owner)->postJson($this->url($incident, 'notify-people'), ['version' => 7])->assertStatus(409);
        $this->assertNull($incident->fresh()->people_notified_at);

        $this->as($this->owner)->postJson($this->url($incident, 'notify-people'), ['version' => 1])
            ->assertOk()->assertJsonPath('version', 2);
        $this->assertNotNull($incident->fresh()->people_notified_at);
        $this->assertDatabaseHas('audit_events', ['action' => 'incident.notify_people']);
    }

    public function test_only_managers_notify_and_outsiders_see_nothing(): void
    {
        $incident = $this->incident();

        // A member reads through no incident list (workspace.read is not enough here), so they see nothing: 404.
        $this->as($this->member)->postJson($this->url($incident, 'notify-authority'), ['version' => 1])->assertNotFound();
        $this->as($this->outsider)->postJson($this->url($incident, 'notify-authority'), ['version' => 1])->assertNotFound();
        $this->assertNull($incident->fresh()->authority_notified_at);
        $this->assertSame(0, \DB::table('audit_events')->where('action', 'incident.notify_authority')->count());
    }

    public function test_a_clinical_or_service_incident_is_not_a_data_breach(): void
    {
        foreach (['clinical', 'service'] as $category) {
            $incident = $this->incident($category);

            $this->as($this->owner)->postJson($this->url($incident, 'notify-authority'), ['version' => 1])->assertStatus(409);
            $this->as($this->owner)->postJson($this->url($incident, 'notify-people'), ['version' => 1])->assertStatus(409);
            $this->assertNull($incident->fresh()->authority_notified_at);
        }
    }

    public function test_the_register_can_be_filtered_by_category(): void
    {
        $breach = $this->incident('privacy');
        $clinical = $this->incident('clinical');

        $this->as($this->owner)->getJson('/api/v1/governance/incident-management?category=privacy')
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $breach->id);
        $this->as($this->owner)->getJson('/api/v1/governance/incident-management?category=clinical')
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $clinical->id);
        $this->as($this->owner)->getJson('/api/v1/governance/incident-management?category=device')->assertUnprocessable();
    }
}
