<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Queries;

use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Messaging\Enums\ParticipantStatus;
use App\Modules\SharedServices\Messaging\Models\Message;
use App\Modules\SharedServices\Messaging\Models\MessageParticipant;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Only the people in a conversation see it. A professional who left the workspace no longer does. */
final class MessageThreadQuery
{
    public function __construct(private ProviderAccess $providers) {}

    /**
     * @param  array<string, string|null>  $filters
     * @return LengthAwarePaginator<int, MessageThread>
     */
    public function paginate(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->visibleTo($user)
            ->when($filters['workspaceId'] ?? null, fn ($q, $id) => $q->where('workspace_id', $id))
            ->when($filters['patientId'] ?? null, fn ($q, $id) => $q->where('patient_id', $id))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('last_message_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * @return Builder<MessageThread>
     */
    public function visibleTo(User $user): Builder
    {
        return MessageThread::query()->with(['patient', 'participants.user.professional'])
            ->select('message_threads.*')->selectSub($this->unread($user->id)->selectRaw('count(*)'), 'unread_count')
            ->whereHas('participants', fn ($q) => $q->where('user_id', $user->id)->where('status', ParticipantStatus::Active))
            ->where(fn ($q) => $q->whereHas('patient', fn ($patient) => $patient->where('user_id', $user->id))
                ->orWhereIn('workspace_id', $this->providers->workspaceIds($user)));
    }

    public function hasUnread(MessageThread $thread, string $userId): bool
    {
        return MessageThread::query()->whereKey($thread->id)->whereExists($this->unread($userId))->exists();
    }

    /**
     * What others wrote after the user last looked, for the conversation of the outer query.
     *
     * @return Builder<Message>
     */
    private function unread(string $userId): Builder
    {
        $notRead = MessageParticipant::query()->whereColumn('message_participants.thread_id', 'messages.thread_id')->where('user_id', $userId)
            ->where(fn ($q) => $q->whereNull('last_read_at')->orWhereColumn('last_read_at', '<', 'messages.sent_at'));

        return Message::query()->whereColumn('messages.thread_id', 'message_threads.id')
            ->where('sender_id', '!=', $userId)->whereExists($notRead);
    }
}
