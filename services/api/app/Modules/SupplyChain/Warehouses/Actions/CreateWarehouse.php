<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Actions;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\Platform\Workspaces\Models\Workspace;
use App\Modules\SupplyChain\Warehouses\Models\Warehouse;
use App\Modules\SupplyChain\Warehouses\Requests\StoreWarehouseRequest;
use Illuminate\Validation\ValidationException;

final class CreateWarehouse
{
    public function handle(StoreWarehouseRequest $request): Warehouse
    {
        $workspaceId = $request->string('workspaceId')->toString();
        $facilityId = $request->validated('facilityId');
        self::checkFacility($facilityId, $workspaceId);

        return Warehouse::query()->create([
            'workspace_id' => $workspaceId,
            'facility_id' => $facilityId,
            'code' => $request->validated('code'),
            'name' => $request->validated('name'),
            'warehouse_type' => $request->validated('warehouseType'),
        ]);
    }

    /** The building must belong to the organization of the workspace. */
    public static function checkFacility(?string $facilityId, string $workspaceId): void
    {
        $organizationId = $facilityId === null ? null : Workspace::query()->whereKey($workspaceId)->value('organization_id');
        if ($facilityId !== null && ($organizationId === null || ! HealthcareFacility::query()->whereKey($facilityId)
            ->whereHas('healthcareOrganization', fn ($q) => $q->where('organization_id', $organizationId))->exists())) {
            throw ValidationException::withMessages(['facilityId' => ['This facility does not belong to the organization of the workspace.']]);
        }
    }
}
