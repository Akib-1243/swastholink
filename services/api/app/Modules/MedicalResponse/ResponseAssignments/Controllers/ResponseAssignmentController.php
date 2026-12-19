<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseAssignments\Controllers;

use App\Modules\MedicalResponse\ResponseAssignments\Actions\CreateResponseAssignment;
use App\Modules\MedicalResponse\ResponseAssignments\Enums\ResponseAssignmentStatus;
use App\Modules\MedicalResponse\ResponseAssignments\Models\ResponseAssignment;
use App\Modules\MedicalResponse\ResponseAssignments\Policies\ResponseAssignmentPolicy;
use App\Modules\MedicalResponse\ResponseAssignments\Queries\ResponseAssignmentQuery;
use App\Modules\MedicalResponse\ResponseAssignments\Requests\StoreResponseAssignmentRequest;
use App\Modules\MedicalResponse\ResponseAssignments\Resources\ResponseAssignmentResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\ChangeStatusRequest;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The response assignment records of a workspace: list, read, create and their steps. */
final class ResponseAssignmentController
{
    public function __construct(
        private ResponseAssignmentQuery $records,
        private ResponseAssignmentPolicy $policy,
        private CreateResponseAssignment $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, ResponseAssignmentResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreResponseAssignmentRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add response assignment records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), ResponseAssignmentPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'response_assignment.create', 'response_assignment', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    /** Accept: response assignment. */
    public function accept(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ResponseAssignmentStatus::Accepted, fn (): array => ['accepted_at' => now()]);
        $this->audit->record($request, 'response_assignment.accept', 'response_assignment', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Decline: response assignment. */
    public function decline(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ResponseAssignmentStatus::Declined);
        $this->audit->record($request, 'response_assignment.decline', 'response_assignment', $record->id);

        return $this->respond($request, $record->refresh());
    }

    /** Release: response assignment. */
    public function release(ChangeStatusRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $record->step($request->integer('version'), ResponseAssignmentStatus::Released, fn (): array => ['released_at' => now()]);
        $this->audit->record($request, 'response_assignment.release', 'response_assignment', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): ResponseAssignment
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, ResponseAssignment $record, int $status = 200): JsonResponse
    {
        return response()->json((new ResponseAssignmentResource($record))->resolve($request), $status);
    }
}
