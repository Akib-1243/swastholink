<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Services;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Support\Models\SupportMessage;
use App\Modules\SharedServices\Support\Models\SupportTicket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * The support tickets the signed-in account raised. Only the requester may
 * read or add to them.
 */
final class SupportService
{
    /**
     * @return LengthAwarePaginator<int, SupportTicket>
     */
    public function paginate(User $user, int $perPage): LengthAwarePaginator
    {
        return SupportTicket::query()->where('requester_id', $user->getKey())
            ->orderByDesc('created_at')->orderBy('id')
            ->paginate($perPage);
    }

    public function find(User $user, string $id): SupportTicket
    {
        return SupportTicket::query()
            ->where('requester_id', $user->getKey())
            ->findOrFail($id);
    }

    /**
     * The messages on one ticket, oldest first.
     *
     * @return LengthAwarePaginator<int, SupportMessage>
     */
    public function paginateMessages(SupportTicket $ticket, int $perPage): LengthAwarePaginator
    {
        return SupportMessage::query()->where('support_ticket_id', $ticket->id)
            ->orderBy('sent_at')->orderBy('id')
            ->paginate($perPage);
    }
}
