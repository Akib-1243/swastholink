<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\QueueManagement\Controllers;

use App\Modules\HealthcareOperations\QueueManagement\Actions\CreateQueueTicket;
use App\Modules\HealthcareOperations\QueueManagement\Enums\QueueTicketStatus;
use App\Modules\HealthcareOperations\QueueManagement\Models\QueueTicket;
use App\Modules\HealthcareOperations\QueueManagement\Policies\QueueTicketPolicy;
use App\Modules\HealthcareOperations\QueueManagement\Queries\QueueTicketQuery;
use App\Modules\HealthcareOperations\QueueManagement\Requests\StoreQueueTicketRequest;
use App\Modules\HealthcareOperations\QueueManagement\Resources\QueueTicketResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The queues patients wait in. */
final class QueueTicketController
{
    public function __construct(
        private QueueTicketQuery $tickets,
        private QueueTicketPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'departmentId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(QueueTicketStatus::class)],
        ]);

        return Page::response($request, $this->tickets->paginate($this->user($request), $filters, Page::size($request)), QueueTicketResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    /** The patient is called to the front. */
    public function call(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $ticket = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $ticket), 403, 'You may not call this ticket.');

        $ticket->step($request->integer('version'), QueueTicketStatus::Called, fn (): array => [
            'called_at' => now(),
        ]);
        $this->audit->record($request, 'queue_ticket.call', 'queue_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return $this->respond($request, $ticket);
    }

    /** The patient is seen. */
    public function start(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $ticket = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $ticket), 403, 'You may not start this ticket.');

        $ticket->step($request->integer('version'), QueueTicketStatus::InService);
        $this->audit->record($request, 'queue_ticket.start', 'queue_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return $this->respond($request, $ticket);
    }

    /** The patient has been seen. */
    public function complete(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $ticket = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $ticket), 403, 'You may not complete this ticket.');

        $ticket->step($request->integer('version'), QueueTicketStatus::Done, fn (): array => [
            'finished_at' => now(),
        ]);
        $this->audit->record($request, 'queue_ticket.complete', 'queue_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return $this->respond($request, $ticket);
    }

    /** The patient is not seen this time. */
    public function skip(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $ticket = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $ticket), 403, 'You may not skip this ticket.');

        $ticket->step($request->integer('version'), QueueTicketStatus::Skipped, fn (): array => [
            'finished_at' => now(),
        ]);
        $this->audit->record($request, 'queue_ticket.skip', 'queue_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return $this->respond($request, $ticket);
    }

    /** The ticket is not wanted. */
    public function cancel(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $ticket = $this->find($request, $id);
        abort_unless($this->policy->work($this->user($request), $ticket), 403, 'You may not cancel this ticket.');

        $ticket->step($request->integer('version'), QueueTicketStatus::Cancelled, fn (): array => [
            'finished_at' => now(),
        ]);
        $this->audit->record($request, 'queue_ticket.cancel', 'queue_ticket', $ticket->id, workspaceId: $ticket->workspace_id);

        return $this->respond($request, $ticket);
    }

    /** Checks a patient in and gives the next ticket number of the department for today. */
    public function store(StoreQueueTicketRequest $request, CreateQueueTicket $create): JsonResponse
    {
        [$record, $workspaceId] = $create->handle($request->validated(), $this->user($request));
        $this->audit->record($request, 'queue_ticket.create', 'queue_ticket', $record->id, workspaceId: $workspaceId);

        return $this->respond($request, $record, 201);
    }

    private function find(Request $request, string $id): QueueTicket
    {
        return $this->tickets->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, QueueTicket $ticket, int $status = 200): JsonResponse
    {
        return response()->json((new QueueTicketResource($ticket))->resolve($request), $status);
    }
}
