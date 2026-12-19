<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\EquipmentManagement\Controllers;

use App\Modules\HealthcareOperations\EquipmentManagement\Actions\CreateEquipmentAsset;
use App\Modules\HealthcareOperations\EquipmentManagement\Models\EquipmentAsset;
use App\Modules\HealthcareOperations\EquipmentManagement\Policies\EquipmentAssetPolicy;
use App\Modules\HealthcareOperations\EquipmentManagement\Queries\EquipmentAssetQuery;
use App\Modules\HealthcareOperations\EquipmentManagement\Requests\StoreEquipmentAssetRequest;
use App\Modules\HealthcareOperations\EquipmentManagement\Requests\UpdateEquipmentAssetRequest;
use App\Modules\HealthcareOperations\EquipmentManagement\Resources\EquipmentAssetResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** The equipment asset records of a workspace: list, read, create, change. */
final class EquipmentAssetController
{
    public function __construct(
        private EquipmentAssetQuery $records,
        private EquipmentAssetPolicy $policy,
        private CreateEquipmentAsset $create,
        private AuditService $audit,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate($this->records->rules());
        $page = $this->records->paginate($this->user($request), $filters, Page::size($request));

        return Page::response($request, $page, EquipmentAssetResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $record = $this->find($request, $id);

        return $this->respond($request, $record);
    }

    public function store(StoreEquipmentAssetRequest $request): JsonResponse
    {
        $actor = $this->user($request);
        abort_unless($this->policy->mayCreate($actor), 403, 'You may not add equipment asset records.');
        $input = $request->validated();
        $this->policy->assertReferences($actor, $this->create->columns($input), EquipmentAssetPolicy::REFERENCES);
        $record = $this->create->handle($input, $actor);
        // Checked after the insert, inside the transaction, so a record placed outside the actor's workspaces is rolled back.
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not add records there.');
        $this->audit->record($request, 'equipment_asset.create', 'equipment_asset', $record->id);

        return $this->respond($request, $record->refresh(), 201);
    }

    public function update(UpdateEquipmentAssetRequest $request, string $id): JsonResponse
    {
        $actor = $this->user($request);
        $record = $this->find($request, $id);
        abort_unless($this->policy->mayManage($actor, $record), 403, 'You may not change this record.');
        $input = $request->validated();
        $changes = $this->create->columns($input);
        $this->policy->assertReferences($actor, $changes, EquipmentAssetPolicy::REFERENCES);
        $record->changeAtVersion($request->integer('version'), $changes);
        $this->audit->record($request, 'equipment_asset.update', 'equipment_asset', $record->id);

        return $this->respond($request, $record->refresh());
    }

    private function find(Request $request, string $id): EquipmentAsset
    {
        return $this->records->visibleTo($this->user($request))->findOrFail($id);
    }

    private function user(Request $request): User
    {
        /** @var User $user */
        $user = $request->user();

        return $user;
    }

    private function respond(Request $request, EquipmentAsset $record, int $status = 200): JsonResponse
    {
        return response()->json((new EquipmentAssetResource($record))->resolve($request), $status);
    }
}
