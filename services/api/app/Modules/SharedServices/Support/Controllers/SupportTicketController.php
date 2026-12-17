<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\Support\Actions\AddSupportMessage;
use App\Modules\SharedServices\Support\Actions\CreateSupportTicket;
use App\Modules\SharedServices\Support\Enums\SupportCategory;
use App\Modules\SharedServices\Support\Enums\TicketPriority;
use App\Modules\SharedServices\Support\Enums\TicketStatus;
use App\Modules\SharedServices\Support\Models\SupportTicket;
use App\Modules\SharedServices\Support\Policies\SupportTicketPolicy;
use App\Modules\SharedServices\Support\Queries\SupportTicketQuery;
use App\Modules\SharedServices\Support\Requests\StoreSupportMessageRequest;
use App\Modules\SharedServices\Support\Requests\StoreSupportTicketRequest;
use App\Modules\SharedServices\Support\Resources\SupportMessageResource;
use App\Modules\SharedServices\Support\Resources\SupportTicketResource;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class SupportTicketController
{
    public function __construct(private SupportTicketQuery $tickets, private SupportTicketPolicy $policy, private AuditService $audit) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', Rule::enum(TicketStatus::class)],
            'priority' => ['sometimes', 'nullable', Rule::enum(TicketPriority::class)],
            'category' => ['sometimes', 'nullable', Rule::enum(SupportCategory::class)],
        ]);

        return Page::response($request, $this->tickets->paginate($this->user($request), $filters, Page::size($request)), SupportTicketResource::class);
    }

    /** With its newest messages, the oldest of them first. */
    public function show(Request $request, string $id): JsonResponse
    {
        $ticket = $this->find($request, $id);
        $staff = $this->policy->handle($this->user($request), $ticket);
        $messages = $ticket->messages()->when(! $staff, fn ($q) => $q->where('internal', false))
            ->orderByDesc('sent_at')->orderByDesc('id')->limit(100)->get();

        return $this->respond($request, $ticket->setRelation('messages', $messages->reverse()->values()));
    }

    public function store(StoreSupportTicketRequest $request, CreateSupportTicket $create): JsonResponse
    {
        $ticket = $create->handle($request, $this->user($request));
        $this->audit->record($request, 'support_ticket.create', 'support_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return $this->respond($request, $ticket, 201);
    }

    public function message(StoreSupportMessageRequest $request, string $id, AddSupportMessage $add): JsonResponse
    {
        $ticket = $this->find($request, $id);
        $message = $add->handle($request, $ticket, $this->user($request), $this->policy->handle($this->user($request), $ticket));
        $this->audit->record($request, 'support_ticket.message', 'support_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return response()->json((new SupportMessageResource($message, $ticket))->resolve($request), 201);
    }

    public function escalate(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $ticket = $this->handled($request, $id);
        $ticket->step($request->integer('version'), TicketStatus::Escalated, fn (): array => ['escalated_at' => now()]);
        $this->audit->record($request, 'support_ticket.escalate', 'support_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return $this->respond($request, $ticket);
    }

    public function resolve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $ticket = $this->handled($request, $id);
        $ticket->step($request->integer('version'), TicketStatus::Resolved, fn (): array => ['resolved_at' => now()]);
        $this->audit->record($request, 'support_ticket.resolve', 'support_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return $this->respond($request, $ticket);
    }

    /** Either side may close. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $ticket = $this->find($request, $id);
        $ticket->step($request->integer('version'), TicketStatus::Closed);
        $this->audit->record($request, 'support_ticket.close', 'support_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return $this->respond($request, $ticket);
    }

    private function find(Request $request, string $id): SupportTicket
    {
        return $this->tickets->visibleTo($this->user($request))->findOrFail($id);
    }

    private function handled(Request $request, string $id): SupportTicket
    {
        $ticket = $this->find($request, $id);
        abort_unless($this->policy->handle($this->user($request), $ticket), 403);

        return $ticket;
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, SupportTicket $ticket, int $status = 200): JsonResponse
    {
        return response()->json((new SupportTicketResource($ticket))->resolve($request), $status);
    }
}
