<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Controllers;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\Support\Models\SupportMessage;
use App\Modules\SharedServices\Support\Models\SupportTicket;
use App\Modules\SharedServices\Support\Resources\SupportMessageResource;
use App\Modules\SharedServices\Support\Resources\SupportTicketResource;
use App\Modules\SharedServices\Support\Services\SupportService;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The support tickets of the signed-in account, and nothing else. */
final class SupportTicketController
{
    public function index(Request $request, SupportService $service): JsonResponse
    {
        $page = $service->paginate($request->user(), Page::size($request));

        return Page::response($request, $page, SupportTicketResource::class);
    }

    public function show(Request $request, SupportService $service, string $id): JsonResponse
    {
        $ticket = $service->find($request->user(), $id);
        $messages = $service->paginateMessages($ticket, Page::size($request));

        return response()->json([
            'ticket' => (new SupportTicketResource($ticket))->resolve($request),
            'messages' => SupportMessageResource::collection($messages->items())->resolve($request),
            'meta' => [
                'page' => $messages->currentPage(),
                'perPage' => $messages->perPage(),
                'total' => $messages->total(),
            ],
        ]);
    }

    public function store(Request $request, SupportService $service, AuditService $audit): JsonResponse
    {
        $data = $request->validate([
            'category' => ['required', 'string', Rule::in(['general', 'billing', 'technical', 'clinical', 'complaint'])],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:5000'],
            'workspaceId' => ['nullable', 'uuid', Rule::exists('workspaces', 'id')],
        ]);

        $ticket = SupportTicket::query()->create([
            'requester_id' => $request->user()->getKey(),
            'workspace_id' => $data['workspaceId'] ?? null,
            'category' => $data['category'],
            'subject' => $data['subject'],
            'body' => $data['body'],
            'status' => 'open',
            'priority' => 'normal',
        ]);

        $audit->record($request, 'support_ticket.create', 'support_ticket', $ticket->id);

        return response()->json((new SupportTicketResource($ticket))->resolve($request), 201);
    }

    public function reply(Request $request, SupportService $service, AuditService $audit, string $id): JsonResponse
    {
        $ticket = $service->find($request->user(), $id);
        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $message = SupportMessage::query()->create([
            'support_ticket_id' => $ticket->id,
            'author_user_id' => $request->user()->getKey(),
            'body' => $data['body'],
            'sent_at' => now(),
        ]);

        $audit->record($request, 'support_message.create', 'support_message', $message->id);

        return response()->json((new SupportMessageResource($message))->resolve($request), 201);
    }
}
