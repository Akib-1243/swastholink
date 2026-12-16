<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\CareEnrollment\Controllers;

use App\Modules\CareDelivery\CareEnrollment\Actions\CreateCareEnrollment;
use App\Modules\CareDelivery\CareEnrollment\Enums\CareEnrollmentStatus;
use App\Modules\CareDelivery\CareEnrollment\Queries\CareEnrollmentQuery;
use App\Modules\CareDelivery\CareEnrollment\Requests\StoreCareEnrollmentRequest;
use App\Modules\CareDelivery\CareEnrollment\Requests\WithdrawCareEnrollmentRequest;
use App\Modules\CareDelivery\CareEnrollment\Resources\CareEnrollmentResource;
use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class CareEnrollmentController extends CareRecordController
{
    public function __construct(CareEnrollmentQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreCareEnrollmentRequest $request, CreateCareEnrollment $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function complete(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareEnrollmentStatus::Completed, fn (): array => ['ended_at' => now()]);
    }

    /** The patient leaves before the end. */
    public function withdraw(WithdrawCareEnrollmentRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), CareEnrollmentStatus::Withdrawn,
            fn (): array => ['ended_at' => now(), 'end_reason_code' => $request->validated('endReasonCode')]);
    }

    protected function resource(): string
    {
        return CareEnrollmentResource::class;
    }
}
