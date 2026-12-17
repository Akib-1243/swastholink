<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticProcessing\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Diagnostics\DiagnosticOrders\Controllers\DiagnosticWorkController;
use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\DiagnosticProcessing\Actions\CreateDiagnosticProcessingEvent;
use App\Modules\Diagnostics\DiagnosticProcessing\Queries\DiagnosticProcessingEventQuery;
use App\Modules\Diagnostics\DiagnosticProcessing\Requests\StoreDiagnosticProcessingEventRequest;
use App\Modules\Diagnostics\DiagnosticProcessing\Resources\DiagnosticProcessingEventResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class DiagnosticProcessingEventController extends DiagnosticWorkController
{
    public function __construct(DiagnosticProcessingEventQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit, DiagnosticOrderAccess $orders)
    {
        parent::__construct($records, $access, $change, $audit, $orders);
    }

    public function store(StoreDiagnosticProcessingEventRequest $request, CreateDiagnosticProcessingEvent $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    protected function resource(): string
    {
        return DiagnosticProcessingEventResource::class;
    }
}
