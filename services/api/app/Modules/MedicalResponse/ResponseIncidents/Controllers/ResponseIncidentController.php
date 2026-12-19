<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseIncidents\Controllers;

use App\Modules\MedicalResponse\ResponseIncidents\Actions\CreateResponseIncident;
use App\Modules\MedicalResponse\ResponseIncidents\Enums\ResponseIncidentStatus;
use App\Modules\MedicalResponse\ResponseIncidents\Models\ResponseIncident;
use App\Modules\MedicalResponse\ResponseIncidents\Policies\ResponseIncidentPolicy;
use App\Modules\MedicalResponse\ResponseIncidents\Queries\ResponseIncidentQuery;
use App\Modules\MedicalResponse\ResponseIncidents\Requests\StoreResponseIncidentRequest;
use App\Modules\MedicalResponse\ResponseIncidents\Resources\ResponseIncidentResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The response incident records of a workspace: list, read, create and their steps. */
final class ResponseIncidentController
{
    public function __construct(
        private ResponseIncidentQuery $records,
        private ResponseIncidentPolicy $policy,
        private CreateResponseIncident $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ResponseIncidentResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreResponseIncidentRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add response incident records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ResponseIncidentPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'response_incident.create', 'response_incident', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Resolve: response incident. */
    public function resolve(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ResponseIncidentStatus::Resolved);
        $this->audit->record($request, 'response_incident.resolve', 'response_incident', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): ResponseIncident
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ResponseIncident $record, int $status = 200): JsonResponse
    {
        return response()->json((new ResponseIncidentResource($record))->resolve($request), $status);
    }
}
