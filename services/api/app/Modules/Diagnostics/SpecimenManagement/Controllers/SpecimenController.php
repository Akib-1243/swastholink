<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Diagnostics\DiagnosticOrders\Controllers\DiagnosticWorkController;
use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\SpecimenManagement\Actions\CreateSpecimen;
use App\Modules\Diagnostics\SpecimenManagement\Enums\SpecimenStatus;
use App\Modules\Diagnostics\SpecimenManagement\Models\Specimen;
use App\Modules\Diagnostics\SpecimenManagement\Queries\SpecimenQuery;
use App\Modules\Diagnostics\SpecimenManagement\Requests\CollectSpecimenRequest;
use App\Modules\Diagnostics\SpecimenManagement\Requests\RejectSpecimenRequest;
use App\Modules\Diagnostics\SpecimenManagement\Requests\StoreSpecimenRequest;
use App\Modules\Diagnostics\SpecimenManagement\Resources\SpecimenResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Timestamp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class SpecimenController extends DiagnosticWorkController
{
    public function __construct(SpecimenQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, DiagnosticOrderAccess $orders)
    {
        parent::__construct($records, $access, $change, $audit, $orders);
    }

    public function store(StoreSpecimenRequest $request, CreateSpecimen $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function collect(CollectSpecimenRequest $request, string $id): JsonResponse
    {
        return $this->advance($request, $this->specimen($request, $id), SpecimenStatus::Collected, fn (): array => [
            // A clock that runs a little ahead must not put the collection after the arrival.
            'collected_at' => min(Timestamp::from($request, 'collectedAt') ?? now(), now()),
            'collected_by' => $this->user($request)->id,
        ]);
    }

    public function receive(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->advance($request, $this->specimen($request, $id), SpecimenStatus::Received, fn (): array => ['received_at' => now()]);
    }

    public function reject(RejectSpecimenRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->specimen($request, $id), SpecimenStatus::Rejected,
            fn (): array => ['rejected_reason_code' => $request->validated('reasonCode')]);
    }

    public function discard(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->specimen($request, $id), SpecimenStatus::Discarded);
    }

    protected function resource(): string
    {
        return SpecimenResource::class;
    }

    private function specimen(Request $request, string $id): Specimen
    {
        /** @var Specimen */
        return $this->find($request, $id);
    }
}
