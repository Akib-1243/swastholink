<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Conversations\Policies;

use App\Modules\Intelligence\Conversations\Models\AiConversation;
use App\Modules\Platform\Identity\Models\User;

/**
 * Who may change a conversation.
 *
 * A conversation belongs to the person who started it. Only that person may
 * read it and archive it, so a conversation is never shared by accident.
 */
final class AiConversationPolicy
{
    /** The actor started the conversation. */
    public function owns(User $actor, AiConversation $conversation): bool
    {
        return (int) $conversation->owner_id === (int) $actor->id;
    }

    /** The actor may archive the conversation. */
    public function archive(User $actor, AiConversation $conversation): bool
    {
        return $this->owns($actor, $conversation);
    }

    /** The conversations the actor may read: only their own. */
    public function readableConversations(User $actor): \Illuminate\Database\Eloquent\Builder
    {
        return AiConversation::query()->where('owner_id', $actor->id);
    }
}
