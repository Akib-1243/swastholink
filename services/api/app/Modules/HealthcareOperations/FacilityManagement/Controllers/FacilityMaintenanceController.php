<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\FacilityManagement\Controllers;

use App\Modules\HealthcareOperations\FacilityManagement\Actions\CreateFacilityMaintenance;
use App\Modules\HealthcareOperations\FacilityManagement\Models\FacilityMaintenance;
use App\Modules\HealthcareOperations\FacilityManagement\Policies\FacilityMaintenancePolicy;
use App\Modules\HealthcareOperations\FacilityManagement\Queries\FacilityMaintenanceQuery;
use App\Modules\HealthcareOperations\FacilityManagement\Requests\StoreFacilityMaintenanceRequest;
use App\Modules\HealthcareOperations\FacilityManagement\Requests\UpdateFacilityMaintenanceRequest;
use App\Modules\HealthcareOperations\FacilityManagement\Resources\FacilityMaintenanceResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The facility maintenance records of a workspace: list, read, create, change. */
final class FacilityMaintenanceController
{
    public function __construct(
        private FacilityMaintenanceQuery $records,
        private FacilityMaintenancePolicy $policy,
        private CreateFacilityMaintenance $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, FacilityMaintenanceResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreFacilityMaintenanceRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add facility maintenance records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), FacilityMaintenancePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'facility_maintenance.create', 'facility_maintenance', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateFacilityMaintenanceRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, FacilityMaintenancePolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'facility_maintenance.update', 'facility_maintenance', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): FacilityMaintenance
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, FacilityMaintenance $record, int $status = 200): JsonResponse
    {
        return response()->json((new FacilityMaintenanceResource($record))->resolve($request), $status);
    }
}
