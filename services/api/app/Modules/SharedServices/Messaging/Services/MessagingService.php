<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Messaging\Models\Message;
use App\Modules\SharedServices\Messaging\Models\MessageParticipant;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use App\Shared\Http\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * The message threads the signed-in account takes part in. A thread is only
 * ever visible to the people named on it.
 */
final class MessagingService
{
    /**
     * The threads the account takes part in, newest activity first.
     *
     * @return LengthAwarePaginator<int, MessageThread>
     */
    public function paginateThreads(User $user, int $perPage): LengthAwarePaginator
    {
        return MessageThread::query()
            ->whereIn('id', $this->threadIdsFor($user))
            ->orderByDesc('last_message_at')->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }

    /**
     * The messages of one thread the account takes part in, oldest first.
     *
     * @return LengthAwarePaginator<int, Message>
     */
    public function paginateMessages(User $user, MessageThread $thread, int $perPage): LengthAwarePaginator
    {
        return Message::query()->where('message_thread_id', $thread->id)
            ->orderBy('sent_at')->orderBy('id')
            ->paginate($perPage);
    }

    /** One thread, but only when the account takes part in it. */
    public function findThread(User $user, string $id): MessageThread
    {
        $thread = MessageThread::query()->findOrFail($id);
        abort_if(
            !$this->threadIdsFor($user)->contains($thread->id),
            404
        );

        return $thread;
    }

    /** The ids of the threads the account takes part in. */
    public function threadIdsFor(User $user): \Illuminate\Support\Collection
    {
        return MessageParticipant::query()
            ->where('user_id', $user->getKey())
            ->pluck('message_thread_id');
    }

    /** Records that the account has read up to now. */
    public function markRead(User $user, MessageThread $thread): void
    {
        MessageParticipant::query()
            ->where('message_thread_id', $thread->id)
            ->where('user_id', $user->getKey())
            ->update(['last_read_at' => now()]);
    }

    /** How many messages the account has not read in the thread. */
    public function unreadCount(User $user, MessageThread $thread): int
    {
        $participant = MessageParticipant::query()
            ->where('message_thread_id', $thread->id)
            ->where('user_id', $user->getKey())
            ->first();
        $readAt = $participant?->last_read_at;

        return Message::query()
            ->where('message_thread_id', $thread->id)
            ->when(
                $readAt !== null,
                fn ($query) => $query->where('sent_at', '>', $readAt)
            )
            ->where('sender_user_id', '!=', $user->getKey())
            ->count();
    }

    /** The other people taking part in the thread. */
    public function otherParticipants(MessageThread $thread, User $user): \Illuminate\Support\Collection
    {
        return User::query()
            ->whereIn('id', MessageParticipant::query()
                ->where('message_thread_id', $thread->id)
                ->where('user_id', '!=', $user->getKey())
                ->pluck('user_id'))
            ->orderBy('name')
            ->get();
    }
}
