<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Actions;

use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Support\Enums\TicketPriority;
use App\Modules\SharedServices\Support\Models\SupportTicket;
use App\Modules\SharedServices\Support\Policies\SupportTicketPolicy;
use App\Modules\SharedServices\Support\Requests\StoreSupportTicketRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateSupportTicket
{
    public function __construct(private SupportTicketPolicy $policy) {}

    public function handle(StoreSupportTicketRequest $request, User $user): SupportTicket
    {
        $workspaceId = $request->validated('workspaceId');
        if ($workspaceId !== null && ! $this->policy->inWorkspace($user, $workspaceId)) {
            throw ValidationException::withMessages(['workspaceId' => ['You are not a member of this workspace.']]);
        }
        $ticket = SupportTicket::query()->create([
            'requester_id' => $user->id,
            'workspace_id' => $workspaceId,
            // Random, so a number does not tell how many tickets there are.
            'ticket_number' => 'SL-'.Str::upper(Str::random(10)),
            'category' => $request->validated('category'),
            'subject' => $request->validated('subject'),
            'priority' => $request->validated('priority') ?? TicketPriority::Normal,
        ]);
        $ticket->messages()->create(['author_id' => $user->id, 'body' => $request->validated('body'), 'sent_at' => now()]);

        return $ticket;
    }
}
