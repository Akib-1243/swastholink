<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\FollowUps\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\CareEpisodes\Services\CareReferences;
use App\Modules\CareDelivery\FollowUps\Actions\CreateFollowUp;
use App\Modules\CareDelivery\FollowUps\Enums\FollowUpStatus;
use App\Modules\CareDelivery\FollowUps\Models\FollowUp;
use App\Modules\CareDelivery\FollowUps\Queries\FollowUpQuery;
use App\Modules\CareDelivery\FollowUps\Requests\BookFollowUpRequest;
use App\Modules\CareDelivery\FollowUps\Requests\StoreFollowUpRequest;
use App\Modules\CareDelivery\FollowUps\Resources\FollowUpResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class FollowUpController extends CareRecordController
{
    public function __construct(FollowUpQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreFollowUpRequest $request, CreateFollowUp $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    /** Links the visit that was booked for it. Booking itself is done with the appointments API. */
    public function book(BookFollowUpRequest $request, string $id, CareReferences $references): JsonResponse
    {
        /** @var FollowUp $followUp */
        $followUp = $this->find($request, $id);

        return $this->move($request, $followUp, FollowUpStatus::Booked, function () use ($request, $followUp, $references): array {
            $appointmentId = $request->string('appointmentId')->toString();
            $references->appointment($appointmentId, $followUp->patient_id, $followUp->workspace_id);

            return ['appointment_id' => $appointmentId];
        });
    }

    public function complete(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), FollowUpStatus::Completed);
    }

    public function miss(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        /** @var FollowUp $followUp */
        $followUp = $this->find($request, $id);

        return $this->move($request, $followUp, FollowUpStatus::Missed, function () use ($followUp): array {
            abort_if($followUp->due_on->toDateString() > now('Asia/Dhaka')->toDateString(), 409, 'The date has not come yet. Cancel it instead.');

            return [];
        });
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), FollowUpStatus::Cancelled);
    }

    protected function resource(): string
    {
        return FollowUpResource::class;
    }
}
