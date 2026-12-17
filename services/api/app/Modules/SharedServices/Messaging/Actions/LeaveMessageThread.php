<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Messaging\Enums\ParticipantStatus;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use App\Modules\SharedServices\Messaging\Policies\MessageThreadPolicy;

/** Call inside a transaction. */
final class LeaveMessageThread
{
    public function __construct(private MessageThreadPolicy $policy) {}

    /** A patient never ends up alone in a conversation. */
    public function handle(MessageThread $thread, User $user, int $version): void
    {
        abort_if($thread->patient->user_id === $user->id, 403, 'A patient cannot leave. Close the conversation instead.');
        $thread->changeAtVersion($version, []);
        abort_unless($this->policy->reachableStaff($thread)->contains(fn (User $other): bool => $other->id !== $user->id), 409,
            'Nobody else of the workspace would stay. Close the conversation instead.');
        $thread->participants()->where('user_id', $user->id)->update(['status' => ParticipantStatus::Left]);
    }
}
