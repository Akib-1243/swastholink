<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\Consultations\Actions\StartConsultation;
use App\Modules\CareDelivery\Consultations\Enums\ConsultationStatus;
use App\Modules\CareDelivery\Consultations\Models\Consultation;
use App\Modules\CareDelivery\Consultations\Policies\ConsultationPolicy;
use App\Modules\CareDelivery\Consultations\Queries\ConsultationQuery;
use App\Modules\CareDelivery\Consultations\Requests\StoreConsultationRequest;
use App\Modules\CareDelivery\Consultations\Resources\ConsultationResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Http\JsonResponse;

final class ConsultationController extends CareRecordController
{
    public function __construct(ConsultationQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, private ConsultationPolicy $policy)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreConsultationRequest $request, StartConsultation $start): JsonResponse
    {
        return $this->created($request, $start->handle($request, $this->user($request)));
    }

    /** Does not complete the encounter: the doctor may still be writing it. */
    public function complete(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), ConsultationStatus::Completed);
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->find($request, $id), ConsultationStatus::Cancelled);
    }

    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        /** @var Consultation $record */
        abort_unless($this->policy->write($user, $record->record()), 403, 'You cannot change this consultation.');
    }

    protected function resource(): string
    {
        return ConsultationResource::class;
    }
}
