<?php

declare(strict_types=1);

namespace App\Modules\Governance\IncidentManagement\Controllers;

use App\Modules\Governance\IncidentManagement\Enums\IncidentStatus;
use App\Modules\Governance\IncidentManagement\Models\Incident;
use App\Modules\Governance\IncidentManagement\Policies\IncidentPolicy;
use App\Modules\Governance\IncidentManagement\Queries\IncidentQuery;
use App\Modules\Governance\IncidentManagement\Requests\StoreIncidentRequest;
use App\Modules\Governance\IncidentManagement\Resources\IncidentResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The incidents of a workspace, and what was done about them. */
final class IncidentController
{
    public function __construct(
        private IncidentQuery $incidents,
        private IncidentPolicy $policy,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'workspaceId' => ['sometimes', 'nullable', 'uuid'],
            'status' => ['sometimes', 'nullable', Rule::enum(IncidentStatus::class)],
            'category' => ['sometimes', 'nullable', Rule::in(Incident::CATEGORIES)],
        ]);

        return Page::response($request, $this->incidents->paginate($this->user($request), $filters, Page::size($request)), IncidentResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        return $this->respond($request, $this->find($request, $id));
    }

    public function store(StoreIncidentRequest $request): JsonResponse
    {
        $user = $this->user($request);
        $workspaceId = $request->validated('workspaceId');
        abort_unless($this->policy->report($user, $workspaceId), 403, 'You may not report an incident here.');

        $incident = Incident::query()->create([
            'workspace_id' => $workspaceId,
            'incident_number' => $request->validated('incidentNumber'),
            'category' => $request->validated('category'),
            'severity' => $request->validated('severity'),
            'title' => $request->validated('title'),
            'details_encrypted' => $request->validated('details'),
            'occurred_at' => $request->validated('occurredAt'),
            'detected_at' => $request->validated('detectedAt'),
            'reported_by' => $user->id,
            'status' => IncidentStatus::Open->value,
        ]);
        $this->audit->record($request, 'incident.create', 'incident', $incident->id, workspaceId: $incident->workspace_id);

        return $this->respond($request, $incident, 201);
    }

    /** The harm has been stopped. */
    public function contain(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $incident = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $incident), 403, 'You may not contain this incident.');

        $incident->step($request->integer('version'), IncidentStatus::Contained);
        $this->audit->record($request, 'incident.contain', 'incident', $incident->id, workspaceId: $incident->workspace_id);

        return $this->respond($request, $incident);
    }

    /** The matter has been settled. */
    public function close(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $incident = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $incident), 403, 'You may not close this incident.');

        $incident->step($request->integer('version'), IncidentStatus::Closed, fn (): array => [
            'closed_at' => now(),
        ]);
        $this->audit->record($request, 'incident.close', 'incident', $incident->id, workspaceId: $incident->workspace_id);

        return $this->respond($request, $incident);
    }

    /** PDPO s.20: the data protection authority was told about this breach. */
    public function notifyAuthority(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $incident = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $incident), 403, 'You may not record that the authority was notified.');
        abort_unless(in_array($incident->category, Incident::BREACH_CATEGORIES, true), 409, 'Only a privacy or security incident is a data breach.');
        abort_if($incident->authority_notified_at !== null, 409, 'The authority was already notified.');

        $incident->changeAtVersion($request->integer('version'), ['authority_notified_at' => now()]);
        $this->audit->record($request, 'incident.notify_authority', 'incident', $incident->id, workspaceId: $incident->workspace_id);

        return $this->respond($request, $incident->refresh());
    }

    /** PDPO s.20: the people whose data was affected were told about this breach. */
    public function notifyPeople(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $incident = $this->find($request, $id);
        abort_unless($this->policy->manage($this->user($request), $incident), 403, 'You may not record that the people affected were notified.');
        abort_unless(in_array($incident->category, Incident::BREACH_CATEGORIES, true), 409, 'Only a privacy or security incident is a data breach.');
        abort_if($incident->people_notified_at !== null, 409, 'The people affected were already notified.');

        $incident->changeAtVersion($request->integer('version'), ['people_notified_at' => now()]);
        $this->audit->record($request, 'incident.notify_people', 'incident', $incident->id, workspaceId: $incident->workspace_id);

        return $this->respond($request, $incident->refresh());
    }

    private function find(Request $request, string $id): Incident
    {
        return $this->incidents->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, Incident $incident, int $status = 200): JsonResponse
    {
        return response()->json((new IncidentResource($incident))->resolve($request), $status);
    }
}
