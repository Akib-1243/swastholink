<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Messaging\Models\Message;
use App\Modules\SharedServices\Messaging\Models\MessageThread;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/** Call inside a transaction. */
final class ReadMessages
{
    /**
     * Newest first. The first page marks what it shows as read.
     *
     * @return LengthAwarePaginator<int, Message>
     */
    public function handle(MessageThread $thread, User $user, int $perPage): LengthAwarePaginator
    {
        $page = $thread->messages()->orderByDesc('sent_at')->orderByDesc('id')->paginate($perPage);
        $newest = $page->currentPage() === 1 ? ($page->items()[0] ?? null) : null;
        if ($newest !== null) {
            $thread->participants()->where('user_id', $user->id)->sole()->update(['last_read_at' => $newest->sent_at]);
        }

        return $page;
    }
}
