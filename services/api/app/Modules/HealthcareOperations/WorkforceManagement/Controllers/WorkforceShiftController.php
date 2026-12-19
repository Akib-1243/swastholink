<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WorkforceManagement\Controllers;

use App\Modules\HealthcareOperations\WorkforceManagement\Actions\CreateWorkforceShift;
use App\Modules\HealthcareOperations\WorkforceManagement\Models\WorkforceShift;
use App\Modules\HealthcareOperations\WorkforceManagement\Policies\WorkforceShiftPolicy;
use App\Modules\HealthcareOperations\WorkforceManagement\Queries\WorkforceShiftQuery;
use App\Modules\HealthcareOperations\WorkforceManagement\Requests\StoreWorkforceShiftRequest;
use App\Modules\HealthcareOperations\WorkforceManagement\Requests\UpdateWorkforceShiftRequest;
use App\Modules\HealthcareOperations\WorkforceManagement\Resources\WorkforceShiftResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The workforce shift records of a workspace: list, read, create, change. */
final class WorkforceShiftController
{
    public function __construct(
        private WorkforceShiftQuery $records,
        private WorkforceShiftPolicy $policy,
        private CreateWorkforceShift $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, WorkforceShiftResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreWorkforceShiftRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add workforce shift records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), WorkforceShiftPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'workforce_shift.create', 'workforce_shift', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateWorkforceShiftRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, WorkforceShiftPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'workforce_shift.update', 'workforce_shift', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): WorkforceShift
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, WorkforceShift $record, int $status = 200): JsonResponse
    {
        return response()->json((new WorkforceShiftResource($record))->resolve($request), $status);
    }
}
