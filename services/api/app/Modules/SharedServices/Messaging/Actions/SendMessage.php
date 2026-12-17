<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Messaging\Enums\ThreadStatus;
use App\Modules\SharedServices\Messaging\Models\Message;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use App\Modules\SharedServices\Messaging\Policies\MessageThreadPolicy;
use App\Modules\SharedServices\Messaging\Queries\MessageThreadQuery;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use App\Modules\SharedServices\Notifications\Services\NotificationService;

/** Call inside a transaction, after the check that the user is in the conversation. */
final class SendMessage
{
    public function __construct(private MessageThreadPolicy $policy, private MessageThreadQuery $threads, private NotificationService $notifications) {}

    public function handle(MessageThread $thread, User $sender, string $body): Message
    {
        MessageThread::query()->lockForUpdate()->findOrFail($thread->id);
        $thread->refresh();
        abort_unless($thread->status === ThreadStatus::Open, 409, 'This conversation is closed.');
        $staff = $this->policy->reachableStaff($thread);
        $byPatient = $thread->patient->user_id === $sender->id;
        abort_if($byPatient && $staff->isEmpty(), 409, 'Nobody can answer this conversation any more. It can only be read.');
        abort_unless($byPatient || $staff->contains('id', $sender->id), 409, 'You are no longer connected with this patient. The conversation can only be read.');

        $this->notify($thread, $sender, $staff->pluck('id')->push($thread->patient->user_id)->all());
        $message = $thread->messages()->create(['sender_id' => $sender->id, 'body_encrypted' => $body, 'sent_at' => now()]);
        $thread->update(['last_message_at' => $message->sent_at]);

        return $message;
    }

    /**
     * One notice until the person looks, not one for each message.
     *
     * @param  array<int, int|null>  $userIds
     */
    private function notify(MessageThread $thread, User $sender, array $userIds): void
    {
        foreach ($userIds as $userId) {
            if ($userId !== null && $userId !== $sender->id && ! $this->threads->hasUnread($thread, $userId)) {
                $this->notifications->toUser($userId, NotificationTemplate::MessageReceived, 'message_thread', $thread->id);
            }
        }
    }
}
