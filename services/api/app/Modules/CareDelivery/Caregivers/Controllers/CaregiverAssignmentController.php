<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Caregivers\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\Caregivers\Actions\AssignCaregiver;
use App\Modules\CareDelivery\Caregivers\Enums\CaregiverAssignmentStatus;
use App\Modules\CareDelivery\Caregivers\Models\CaregiverAssignment;
use App\Modules\CareDelivery\Caregivers\Queries\CaregiverAssignmentQuery;
use App\Modules\CareDelivery\Caregivers\Requests\StoreCaregiverAssignmentRequest;
use App\Modules\CareDelivery\Caregivers\Resources\CaregiverAssignmentResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class CaregiverAssignmentController extends CareRecordController
{
    public function __construct(CaregiverAssignmentQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreCaregiverAssignmentRequest $request, AssignCaregiver $assign): JsonResponse
    {
        return $this->created($request, $assign->handle($request, $this->user($request)));
    }

    public function end(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        /** @var CaregiverAssignment $assignment */
        $assignment = $this->find($request, $id);

        return $this->move($request, $assignment, CaregiverAssignmentStatus::Ended,
            fn (): array => ['ends_on' => max(now('Asia/Dhaka')->toDateString(), $assignment->starts_on->toDateString())]);
    }

    protected function resource(): string
    {
        return CaregiverAssignmentResource::class;
    }
}
