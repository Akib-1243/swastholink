<?php

declare(strict_types=1);

namespace Tests\Feature\SharedServices;

use App\Modules\Platform\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Support\CareScenario;
use Tests\TestCase;

final class MessagingTest extends TestCase
{
    use CareScenario, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createCareScenario();
        $this->connect();
    }

    public function test_an_account_lists_the_threads_it_takes_part_in(): void
    {
        $thread = $this->startThread('Question about my results');

        $this->as($this->patientUser)->getJson('/api/v1/shared-services/messaging')
            ->assertOk()
            ->assertJsonPath('data.0.id', $thread)
            ->assertJsonPath('data.0.subject', 'Question about my results');
    }

    public function test_a_thread_is_read_with_its_messages(): void
    {
        $thread = $this->startThread('Question about my results');

        $this->as($this->patientUser)->getJson("/api/v1/shared-services/messaging/{$thread}")
            ->assertOk()
            ->assertJsonPath('subject', 'Question about my results');

        $this->getJson("/api/v1/shared-services/messaging/{$thread}/messages")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.body', 'When will my results be ready?');
    }

    public function test_a_reply_is_added_to_the_thread(): void
    {
        $thread = $this->startThread('Question about my results');

        $reply = $this->as($this->patientUser)->postJson("/api/v1/shared-services/messaging/{$thread}/reply",
            ['body' => 'Thank you for the update.'])->assertCreated()
            ->assertJsonPath('body', 'Thank you for the update.')->json('id');

        $this->getJson("/api/v1/shared-services/messaging/{$thread}/messages")
            ->assertOk()->assertJsonCount(2, 'data');
        $this->assertDatabaseHas('messages', ['id' => $reply, 'thread_id' => $thread]);
    }

    public function test_the_newest_message_comes_first_in_the_backend_page(): void
    {
        $thread = $this->startThread('Question about my results');
        $this->travel(1)->minutes();
        $this->as($this->patientUser)->postJson("/api/v1/shared-services/messaging/{$thread}/reply",
            ['body' => 'A second message.'])->assertCreated();

        $this->getJson("/api/v1/shared-services/messaging/{$thread}/messages")
            ->assertOk()
            ->assertJsonPath('data.0.body', 'A second message.')
            ->assertJsonPath('data.1.body', 'When will my results be ready?');
    }

    public function test_another_account_cannot_read_a_thread_it_is_not_on(): void
    {
        $thread = $this->startThread('Question about my results');
        $stranger = User::factory()->create(['name' => 'Una Stranger']);

        $this->as($stranger)->getJson('/api/v1/shared-services/messaging')->assertOk()->assertJsonCount(0, 'data');
        $this->as($stranger)->getJson("/api/v1/shared-services/messaging/{$thread}")->assertNotFound();
        $this->getJson("/api/v1/shared-services/messaging/{$thread}/messages")->assertNotFound();
        $this->as($stranger)->postJson("/api/v1/shared-services/messaging/{$thread}/reply",
            ['body' => 'Let me in.'])->assertNotFound();
    }

    public function test_a_signed_out_visitor_is_refused(): void
    {
        $this->flushSession();
        $this->app->make('auth')->forgetGuards();

        $this->getJson('/api/v1/shared-services/messaging')->assertUnauthorized();
    }

    public function test_a_subject_and_a_body_are_required(): void
    {
        $this->as($this->patientUser)->postJson('/api/v1/shared-services/messaging', ['subject' => 'Hello'])
            ->assertUnprocessable()->assertJsonValidationErrors('body');

        $this->as($this->patientUser)->postJson('/api/v1/shared-services/messaging', ['body' => 'Hello'])
            ->assertUnprocessable()->assertJsonValidationErrors('subject');
    }

    public function test_the_new_thread_is_audited(): void
    {
        $this->startThread('Question about my results');

        $this->assertDatabaseHas('audit_events', ['action' => 'message_thread.create']);
    }

    /** Starts a thread as the signed-in patient and returns its id. */
    private function startThread(string $subject): string
    {
        return $this->as($this->patientUser)->postJson('/api/v1/shared-services/messaging', [
            'patientId' => $this->patient,
            'workspaceId' => $this->workspace,
            'professionalId' => $this->doctorId,
            'subject' => $subject,
            'body' => 'When will my results be ready?',
        ])->assertCreated()->json('id');
    }
}
