<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Laboratory\Actions;

use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\Laboratory\Enums\LaboratoryWorkStatus;
use App\Modules\Diagnostics\Laboratory\Models\LaboratoryWorkItem;
use App\Modules\Diagnostics\Laboratory\Requests\StoreLaboratoryWorkItemRequest;
use App\Modules\Diagnostics\SpecimenManagement\Enums\SpecimenStatus;
use App\Modules\Diagnostics\SpecimenManagement\Models\Specimen;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Validation\ValidationException;

/** Call inside a transaction. */
final class CreateLaboratoryWorkItem
{
    public function __construct(private DiagnosticOrderAccess $orders, private CareAccess $access) {}

    public function handle(StoreLaboratoryWorkItemRequest $request, User $user): LaboratoryWorkItem
    {
        $item = $this->orders->lockItem($user, $request->string('orderItemId')->toString());
        $workspace = (string) $item->order->performing_workspace_id;
        $specimen = $request->validated('specimenId');
        // One tube may serve several tests of the same order.
        if ($specimen !== null && Specimen::query()->whereKey($specimen)->whereHas('item', fn ($q) => $q->where('order_id', $item->order_id))
            ->whereNotIn('status', [SpecimenStatus::Rejected, SpecimenStatus::Discarded])->doesntExist()) {
            throw ValidationException::withMessages(['specimenId' => ['This is not a usable sample of the order.']]);
        }
        $assignee = $request->validated('assignedProfessionalId');
        $assignee = $assignee === null ? null : $this->access->teamMember($assignee, $workspace, 'assignedProfessionalId')->user_id;
        abort_if(LaboratoryWorkItem::query()->where('order_item_id', $item->id)->whereIn('status', LaboratoryWorkStatus::OPEN)->exists(), 409,
            'This test is already on the work list.');

        return LaboratoryWorkItem::query()->create([
            'order_item_id' => $item->id,
            'workspace_id' => $workspace,
            'specimen_id' => $specimen,
            'assigned_to' => $assignee,
            'bench' => $request->validated('bench'),
        ]);
    }
}
