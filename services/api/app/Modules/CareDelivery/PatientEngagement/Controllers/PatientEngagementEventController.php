<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\PatientEngagement\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\CareDelivery\PatientEngagement\Actions\CreatePatientEngagementEvent;
use App\Modules\CareDelivery\PatientEngagement\Queries\PatientEngagementEventQuery;
use App\Modules\CareDelivery\PatientEngagement\Requests\StorePatientEngagementEventRequest;
use App\Modules\CareDelivery\PatientEngagement\Resources\PatientEngagementEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class PatientEngagementEventController extends CareRecordController
{
    public function __construct(PatientEngagementEventQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StorePatientEngagementEventRequest $request, CreatePatientEngagementEvent $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    protected function resource(): string
    {
        return PatientEngagementEventResource::class;
    }
}
