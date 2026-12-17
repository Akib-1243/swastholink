<?php

declare(strict_types=1);

namespace Tests\Feature\SharedServices;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_account_lists_its_own_notifications(): void
    {
        $user = User::factory()->create(['name' => 'Nina Notify']);
        $this->seedNotification($user, 'Appointment confirmed', 'Your visit is booked.');

        $this->actingAs($user)->getJson('/api/v1/shared-services/notifications')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Appointment confirmed')
            ->assertJsonPath('data.0.readAt', null);
    }

    public function test_only_unread_notifications_are_listed_when_asked(): void
    {
        $user = User::factory()->create(['name' => 'Nina Notify']);
        $this->seedNotification($user, 'Read one', 'Already seen.');
        $unread = $this->seedNotification($user, 'Unread one', 'Not seen yet.');
        $this->actingAs($user)->getJson('/api/v1/shared-services/notifications')
            ->assertOk()->assertJsonCount(2, 'data');

        $this->actingAs($user)->postJson("/api/v1/shared-services/notifications/{$unread->id}/read")->assertOk()
            ->assertJsonPath('readAt', fn ($value) => is_string($value));

        $this->actingAs($user)->getJson('/api/v1/shared-services/notifications?status=unread')
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_another_account_cannot_read_or_mark_a_notification(): void
    {
        $owner = User::factory()->create(['name' => 'Nina Notify']);
        $stranger = User::factory()->create(['name' => 'Sam Stranger']);
        $notification = $this->seedNotification($owner, 'Private', 'For Nina only.');

        $this->actingAs($stranger)->getJson("/api/v1/shared-services/notifications/{$notification->id}")->assertNotFound();
        $this->actingAs($stranger)->postJson("/api/v1/shared-services/notifications/{$notification->id}/read")->assertNotFound();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson('/api/v1/shared-services/notifications')->assertUnauthorized();
    }

    public function test_marking_a_notification_read_is_audited(): void
    {
        $user = User::factory()->create(['name' => 'Nina Notify']);
        $notification = $this->seedNotification($user, 'Appointment confirmed', 'Your visit is booked.');

        $this->actingAs($user)->postJson("/api/v1/shared-services/notifications/{$notification->id}/read")->assertOk();

        $this->assertDatabaseHas('audit_events', ['action' => 'notification.read']);
    }

    public function test_marking_a_notification_read_twice_is_stable(): void
    {
        $user = User::factory()->create(['name' => 'Nina Notify']);
        $notification = $this->seedNotification($user, 'Appointment confirmed', 'Your visit is booked.');

        $first = $this->actingAs($user)->postJson("/api/v1/shared-services/notifications/{$notification->id}/read")
            ->assertOk()->json('readAt');

        $this->actingAs($user)->postJson("/api/v1/shared-services/notifications/{$notification->id}/read")
            ->assertOk()->assertJsonPath('readAt', $first);
    }

    private function seedNotification(User $user, string $title, string $body): Notification
    {
        return Notification::query()->create([
            'user_id' => $user->id,
            'category' => 'appointments',
            'template_key' => NotificationTemplate::AppointmentConfirmed,
        ]);
    }
}
