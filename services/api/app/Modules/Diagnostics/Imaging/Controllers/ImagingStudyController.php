<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Imaging\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Diagnostics\DiagnosticOrders\Controllers\DiagnosticWorkController;
use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\Imaging\Actions\CreateImagingStudy;
use App\Modules\Diagnostics\Imaging\Enums\ImagingStudyStatus;
use App\Modules\Diagnostics\Imaging\Models\ImagingStudy;
use App\Modules\Diagnostics\Imaging\Queries\ImagingStudyQuery;
use App\Modules\Diagnostics\Imaging\Requests\MakeStudyAvailableRequest;
use App\Modules\Diagnostics\Imaging\Requests\StoreImagingStudyRequest;
use App\Modules\Diagnostics\Imaging\Resources\ImagingStudyResource;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Shared\Http\Timestamp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ImagingStudyController extends DiagnosticWorkController
{
    public function __construct(ImagingStudyQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, DiagnosticOrderAccess $orders)
    {
        parent::__construct($records, $access, $change, $audit, $orders);
    }

    public function store(StoreImagingStudyRequest $request, CreateImagingStudy $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    public function makeAvailable(MakeStudyAvailableRequest $request, string $id): JsonResponse
    {
        return $this->advance($request, $this->study($request, $id), ImagingStudyStatus::Available,
            fn (): array => ['performed_at' => Timestamp::from($request, 'performedAt') ?? now()]);
    }

    public function report(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        $study = $this->study($request, $id);

        return $this->advance($request, $study, ImagingStudyStatus::Reported, function () use ($study): array {
            abort_unless($study->item->order->report?->isFinal() ?? false, 409, 'The order has no final report yet.');

            return [];
        });
    }

    public function cancel(ChangeCareStatusRequest $request, string $id): JsonResponse
    {
        return $this->move($request, $this->study($request, $id), ImagingStudyStatus::Cancelled);
    }

    protected function resource(): string
    {
        return ImagingStudyResource::class;
    }

    private function study(Request $request, string $id): ImagingStudy
    {
        /** @var ImagingStudy */
        return $this->find($request, $id);
    }
}
