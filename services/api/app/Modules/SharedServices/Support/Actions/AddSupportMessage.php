<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Support\Enums\TicketStatus;
use App\Modules\SharedServices\Support\Models\SupportMessage;
use App\Modules\SharedServices\Support\Models\SupportTicket;
use App\Modules\SharedServices\Support\Requests\StoreSupportMessageRequest;

/** Call inside a transaction. The answer decides who is expected to act next. */
final class AddSupportMessage
{
    public function handle(StoreSupportMessageRequest $request, SupportTicket $ticket, User $author, bool $asStaff): SupportMessage
    {
        $internal = $request->boolean('internal');
        abort_if($internal && ! $asStaff, 403, 'Only support staff write internal notes.');
        SupportTicket::query()->lockForUpdate()->findOrFail($ticket->id);
        $ticket->refresh();
        abort_if($ticket->status === TicketStatus::Closed, 409, 'This ticket is closed. Open a new one.');
        if (! $internal) {
            // An answer after `resolved` opens the ticket again.
            $ticket->changeAtVersion($ticket->version, ['status' => $asStaff ? TicketStatus::Waiting : TicketStatus::Open, 'resolved_at' => null]);
        }

        return $ticket->messages()->create(['author_id' => $author->id, 'body' => $request->validated('body'), 'internal' => $internal, 'sent_at' => now()]);
    }
}
