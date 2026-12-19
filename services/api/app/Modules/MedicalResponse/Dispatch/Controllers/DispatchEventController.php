<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Dispatch\Controllers;

use App\Modules\MedicalResponse\Dispatch\Actions\AssignResponse;
use App\Modules\MedicalResponse\Dispatch\Models\DispatchEvent;
use App\Modules\MedicalResponse\Dispatch\Policies\DispatchEventPolicy;
use App\Modules\MedicalResponse\Dispatch\Queries\DispatchEventQuery;
use App\Modules\MedicalResponse\Dispatch\Requests\AssignResponseRequest;
use App\Modules\MedicalResponse\Dispatch\Resources\DispatchEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The dispatch event records of a workspace: list, read. */
final class DispatchEventController
{
    public function __construct(
        private DispatchEventQuery $records,
        private DispatchEventPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, DispatchEventResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    /** A dispatcher of the response's workspace sends a responder; the event is logged with it. */
    public function assign(AssignResponseRequest $request, AssignResponse $assign): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not dispatch responders.');
        $this->policy->assertReferences($actor, ['response_id' => $request->validated('responseId')], DispatchEventPolicy::REFERENCES);
        ['assignment' => $assignment, 'event' => $event, 'workspaceId' => $workspaceId] = $assign->handle($actor, $request->validated());
        $this->audit->record($request, 'response_assignment.create', 'response_assignment', $assignment->id, workspaceId: $workspaceId);

        return response()->json([
            'assignmentId' => $assignment->id,
            'responseId' => $assignment->response_id,
            'responderId' => $assignment->responder_id,
            'vehicleId' => $assignment->vehicle_id,
            'status' => $assignment->status->value,
            'version' => $assignment->version,
            'event' => (new DispatchEventResource($event))->resolve($request),
        ], 201);
    }

    private function find(Request $request, string $id): DispatchEvent
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, DispatchEvent $record, int $status = 200): JsonResponse
    {
        return response()->json((new DispatchEventResource($record))->resolve($request), $status);
    }
}
