<?php

declare(strict_types=1);

namespace Tests\Feature\Communication;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\Privacy\ConsentManagement\Models\Consent;
use App\Modules\SharedServices\Notifications\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class NotificationTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    private const PATH = '/api/v1/shared-services/notifications';

    private const READ = ['recordKind' => 'observation', 'action' => 'read'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->connect();
    }

    public function test_a_consent_request_notifies_only_the_patient(): void
    {
        $consent = $this->askForConsent();

        $notification = $this->as($this->patientUser)->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 1)->json('data.0');
        $this->assertSame(['id', 'category', 'title', 'body', 'subjectType', 'subjectId', 'readAt', 'createdAt'], array_keys($notification));
        $this->assertSame(['security', 'consent', $consent, null],
            [$notification['category'], $notification['subjectType'], $notification['subjectId'], $notification['readAt']]);
        $this->getJson(self::PATH."/{$notification['id']}")->assertOk()->assertExactJson($notification);

        foreach ([$this->doctor, $this->rival, $this->admin] as $stranger) {
            $this->as($stranger)->getJson(self::PATH)->assertOk()->assertJsonPath('meta.total', 0);
            $this->getJson(self::PATH."/{$notification['id']}")->assertNotFound();
            $this->postJson(self::PATH."/{$notification['id']}/read")->assertNotFound();
        }
        $this->assertDatabaseHas('notifications', ['id' => $notification['id'], 'read_at' => null]);
    }

    public function test_the_answer_to_a_request_notifies_the_person_who_asked(): void
    {
        $request = $this->askForConsent();
        $this->as($this->patientUser)->postJson("/api/v1/consents/{$request}/deny")->assertOk();
        $this->assertSame(['consent.denied'], $this->keysFor($this->doctor));

        $this->grant([self::READ], ['requestId' => $this->askForConsent()])->assertCreated();
        $this->assertSame(['consent.denied', 'consent.granted'], $this->keysFor($this->doctor));
        $this->assertSame(['consent.requested', 'consent.requested'], $this->keysFor($this->patientUser));
    }

    public function test_consent_given_without_a_request_notifies_nobody(): void
    {
        $this->grant([self::READ])->assertCreated();
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_each_appointment_change_notifies_the_patient(): void
    {
        [$scope, $path] = $this->book();
        $next = $this->slot(2);
        $this->postJson($path.'/confirm', $scope + ['version' => 1])->assertOk();
        $this->postJson($path.'/cancel', $scope + ['version' => 1])->assertConflict();
        $this->postJson($path.'/reschedule', $scope + ['version' => 2, 'scheduleId' => $next])->assertOk();
        $this->postJson($path.'/cancel', $scope + ['version' => 3])->assertOk();

        $this->assertSame(['appointment.booked', 'appointment.confirmed', 'appointment.rescheduled', 'appointment.cancelled'], $this->keysFor($this->patientUser));
        $this->assertSame([], $this->keysFor($this->doctor));
    }

    public function test_the_text_names_no_person_and_no_health_detail(): void
    {
        $this->book();
        $this->askForConsent();
        foreach ($this->as($this->patientUser)->getJson(self::PATH)->assertJsonPath('meta.total', 2)->json('data') as $row) {
            $this->assertNotEmpty($row['title']);
            $this->assertNotEmpty($row['body']);
            $this->assertDoesNotMatchRegularExpression("/{$this->doctor->name}|Pat Patient|Green Clinic|observation|\d/i", $row['title'].$row['body']);
        }
    }

    public function test_a_patient_without_an_account_has_nobody_to_notify(): void
    {
        [$scope, $path] = $this->book();
        Notification::query()->delete();
        $this->patientUser->patient()->update(['user_id' => null]);
        $this->postJson($path.'/confirm', $scope + ['version' => 1])->assertOk();
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_reading_is_remembered_once_and_can_be_filtered(): void
    {
        $this->book();
        $this->askForConsent();
        $id = $this->as($this->patientUser)->getJson(self::PATH.'?category=security')->assertOk()->assertJsonPath('meta.total', 1)->json('data.0.id');
        $this->getJson(self::PATH.'?status=unread&perPage=1')->assertJsonPath('meta.total', 2)->assertJsonCount(1, 'data');

        $readAt = $this->postJson(self::PATH."/{$id}/read")->assertOk()->json('readAt');
        $this->assertNotNull($readAt);
        $this->travel(5)->minutes();
        $this->postJson(self::PATH."/{$id}/read")->assertOk()->assertJsonPath('readAt', $readAt);

        $this->getJson(self::PATH.'?status=read')->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);
        $this->getJson(self::PATH.'?status=unread')->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.category', 'appointments');
        $this->getJson(self::PATH.'?status=open')->assertUnprocessable();
        $this->getJson(self::PATH.'?category=gossip')->assertUnprocessable();
    }

    public function test_newest_comes_first(): void
    {
        $this->book();
        $this->travel(1)->minutes();
        $this->askForConsent();
        $this->as($this->patientUser)->getJson(self::PATH)
            ->assertJsonPath('data.0.category', 'security')->assertJsonPath('data.1.category', 'appointments');
    }

    public function test_signing_in_is_required(): void
    {
        $id = fake()->uuid();
        $this->app['auth']->forgetGuards();
        $this->flushSession();
        $this->getJson(self::PATH)->assertUnauthorized();
        $this->getJson(self::PATH."/{$id}")->assertUnauthorized();
        $this->postJson(self::PATH."/{$id}/read")->assertUnauthorized();
    }

    /** Without the web group a browser session is never read, and actingAs() hides that from every other test. */
    public function test_every_signed_in_route_reads_the_browser_session(): void
    {
        foreach (Route::getRoutes() as $route) {
            if (in_array('auth:web', $route->gatherMiddleware(), true)) {
                $this->assertContains('web', $route->gatherMiddleware(), $route->uri());
            }
        }
    }

    public function test_the_change_and_its_notification_are_saved_together(): void
    {
        Notification::created(static fn () => throw new RuntimeException('Synthetic failure.'));
        $this->as($this->doctor)->postJson('/api/v1/consents', $this->consentBody([self::READ]))->assertServerError();
        $this->assertSame(0, Consent::query()->count());
        $this->assertDatabaseCount('notifications', 0);
    }

    private function askForConsent(): string
    {
        return $this->as($this->doctor)->postJson('/api/v1/consents', $this->consentBody([self::READ]))->assertCreated()->json('id');
    }

    /** An open time of the doctor, some hours from tomorrow. */
    private function slot(int $hours): string
    {
        return $this->as($this->doctor)->postJson('/api/v1/schedules', ['workspaceId' => $this->workspace,
            'startsAt' => now()->addDay()->startOfHour()->addHours($hours)->toIso8601ZuluString()])->assertCreated()->json('id');
    }

    /** @return array{array{workspaceId: string}, string} */
    private function book(): array
    {
        $scope = ['workspaceId' => $this->workspace];
        $id = $this->slot(1);
        $id = $this->postJson('/api/v1/appointments', $scope + ['patientId' => $this->patient, 'scheduleId' => $id])->assertCreated()->json('id');

        return [$scope, "/api/v1/appointments/{$id}"];
    }

    /** @return list<string> */
    private function keysFor(User $user): array
    {
        return array_values(Notification::query()->where('user_id', $user->id)->orderBy('created_at')->orderBy('id')->toBase()->pluck('template_key')->all());
    }
}
