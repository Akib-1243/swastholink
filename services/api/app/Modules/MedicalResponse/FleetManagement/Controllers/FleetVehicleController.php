<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\FleetManagement\Controllers;

use App\Modules\MedicalResponse\FleetManagement\Actions\CreateFleetVehicle;
use App\Modules\MedicalResponse\FleetManagement\Models\FleetVehicle;
use App\Modules\MedicalResponse\FleetManagement\Policies\FleetVehiclePolicy;
use App\Modules\MedicalResponse\FleetManagement\Queries\FleetVehicleQuery;
use App\Modules\MedicalResponse\FleetManagement\Requests\StoreFleetVehicleRequest;
use App\Modules\MedicalResponse\FleetManagement\Requests\UpdateFleetVehicleRequest;
use App\Modules\MedicalResponse\FleetManagement\Resources\FleetVehicleResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The fleet vehicle records of a workspace: list, read, create, change. */
final class FleetVehicleController
{
    public function __construct(
        private FleetVehicleQuery $records,
        private FleetVehiclePolicy $policy,
        private CreateFleetVehicle $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, FleetVehicleResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreFleetVehicleRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add fleet vehicle records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), FleetVehiclePolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'fleet_vehicle.create', 'fleet_vehicle', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateFleetVehicleRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, FleetVehiclePolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'fleet_vehicle.update', 'fleet_vehicle', $record->id, workspaceId: $record->workspace_id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): FleetVehicle
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, FleetVehicle $record, int $status = 200): JsonResponse
    {
        return response()->json((new FleetVehicleResource($record))->resolve($request), $status);
    }
}
