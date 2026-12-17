<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticQuality\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Diagnostics\DiagnosticQuality\Actions\CreateDiagnosticQualityReview;
use App\Modules\Diagnostics\DiagnosticQuality\Queries\DiagnosticQualityReviewQuery;
use App\Modules\Diagnostics\DiagnosticQuality\Requests\StoreDiagnosticQualityReviewRequest;
use App\Modules\Diagnostics\DiagnosticQuality\Resources\DiagnosticQualityReviewResource;
use App\Modules\Platform\Audit\Services\AuditService;
use Illuminate\Http\JsonResponse;

final class DiagnosticQualityReviewController extends CareRecordController
{
    public function __construct(DiagnosticQualityReviewQuery $records, CareAccess $access, ChangeCareStatus $change, AuditService $audit)
    {
        parent::__construct($records, $access, $change, $audit);
    }

    public function store(StoreDiagnosticQualityReviewRequest $request, CreateDiagnosticQualityReview $create): JsonResponse
    {
        return $this->created($request, $create->handle($request, $this->user($request)));
    }

    protected function resource(): string
    {
        return DiagnosticQualityReviewResource::class;
    }
}
