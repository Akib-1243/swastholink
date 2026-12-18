<?php

declare(strict_types=1);

namespace Tests\Feature\SharedServices;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class SupportTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_account_lists_the_tickets_it_raised(): void
    {
        $user = $this->signedInUser();

        $this->as($user)->postJson('/api/v1/shared-services/support', [
            'category' => 'billing',
            'subject' => 'I was charged twice',
            'body' => 'My card shows two charges for the same visit.',
        ])->assertCreated();

        $this->as($user)->getJson('/api/v1/shared-services/support')
            ->assertOk()
            ->assertJsonPath('data.0.subject', 'I was charged twice')
            ->assertJsonPath('data.0.category', 'billing')
            ->assertJsonPath('data.0.status', 'open');
    }

    public function test_a_ticket_is_read_with_its_messages(): void
    {
        $user = $this->signedInUser();
        $ticket = $this->raiseTicket($user, 'I was charged twice', 'billing');

        $this->as($user)->getJson("/api/v1/shared-services/support/{$ticket}")
            ->assertOk()
            ->assertJsonPath('subject', 'I was charged twice')
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.body', 'Something went wrong and I need help.');
    }

    public function test_a_reply_is_added_to_the_ticket(): void
    {
        $user = $this->signedInUser();
        $ticket = $this->raiseTicket($user, 'I was charged twice', 'billing');

        $this->travel(1)->minutes();
        $reply = $this->as($user)->postJson("/api/v1/shared-services/support/{$ticket}/reply", [
            'body' => 'Here is a photo of the receipt.',
        ])->assertCreated()->assertJsonPath('body', 'Here is a photo of the receipt.')->json('id');

        $this->as($user)->getJson("/api/v1/shared-services/support/{$ticket}")
            ->assertOk()->assertJsonCount(2, 'messages')
            ->assertJsonPath('messages.0.body', 'Something went wrong and I need help.')
            ->assertJsonPath('messages.1.id', $reply)
            ->assertJsonPath('messages.1.body', 'Here is a photo of the receipt.');
    }

    public function test_another_account_cannot_read_a_ticket_it_did_not_raise(): void
    {
        $user = $this->signedInUser();
        $ticket = $this->raiseTicket($user, 'I was charged twice', 'billing');
        $stranger = User::factory()->create(['name' => 'Una Stranger']);

        $this->as($stranger)->getJson('/api/v1/shared-services/support')->assertOk()->assertJsonCount(0, 'data');
        $this->as($stranger)->getJson("/api/v1/shared-services/support/{$ticket}")->assertNotFound();
        $this->as($stranger)->postJson("/api/v1/shared-services/support/{$ticket}/reply",
            ['body' => 'Let me in.'])->assertNotFound();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson('/api/v1/shared-services/support')->assertUnauthorized();
    }

    public function test_a_subject_a_body_and_a_category_are_required(): void
    {
        $user = $this->signedInUser();

        $this->as($user)->postJson('/api/v1/shared-services/support', ['subject' => 'Hello'])
            ->assertUnprocessable()->assertJsonValidationErrors(['category', 'body']);

        $this->as($user)->postJson('/api/v1/shared-services/support',
            ['category' => 'nonsense', 'subject' => 'Hello', 'body' => 'World'])
            ->assertUnprocessable()->assertJsonValidationErrors('category');
    }

    public function test_the_new_ticket_is_audited(): void
    {
        $user = $this->signedInUser();
        $this->raiseTicket($user, 'I was charged twice', 'billing');

        $this->assertDatabaseHas('audit_events', ['action' => 'support_ticket.create']);
    }

    private function signedInUser(): User
    {
        return User::factory()->create(['name' => 'Pat Patient']);
    }

    /** Signs the account in the way the browser does. */
    private function as(User $user): static
    {
        return $this->actingAs($user->fresh())
            ->withSession(['auth.password_confirmed_at' => now()->timestamp]);
    }

    private function raiseTicket(User $user, string $subject, string $category): string
    {
        return $this->actingAs($user->fresh())->postJson('/api/v1/shared-services/support', [
            'category' => $category,
            'subject' => $subject,
            'body' => 'Something went wrong and I need help.',
        ])->assertCreated()->json('id');
    }
}
