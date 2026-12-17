<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Controllers;

use App\Modules\CareDelivery\CareEpisodes\Actions\ChangeCareStatus;
use App\Modules\CareDelivery\CareEpisodes\Controllers\CareRecordController;
use App\Modules\CareDelivery\CareEpisodes\Enums\CareStatus;
use App\Modules\CareDelivery\CareEpisodes\Models\CareRecord;
use App\Modules\CareDelivery\CareEpisodes\Requests\ChangeCareStatusRequest;
use App\Modules\CareDelivery\CareEpisodes\Services\CareAccess;
use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticWorkRecord;
use App\Modules\Diagnostics\DiagnosticOrders\Queries\DiagnosticWorkQuery;
use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use Closure;
use Illuminate\Http\JsonResponse;

/** For work that only the performing workspace may change. */
abstract class DiagnosticWorkController extends CareRecordController
{
    /**
     * @param  DiagnosticWorkQuery<covariant DiagnosticWorkRecord>  $records
     */
    public function __construct(
        DiagnosticWorkQuery $records,
        CareAccess $access,
        ChangeCareStatus $change,
        AuditService $audit,
        protected DiagnosticOrderAccess $orders,
    ) {
        parent::__construct($records, $access, $change, $audit);
    }

    protected function authorizeStep(User $user, CareRecord $record, CareStatus $next): void
    {
        $this->orders->authorizeClinician($user, $record->patientId(), $record->workspaceId());
    }

    /**
     * A step that brings the result closer. Stopping the work stays possible after the order was cancelled.
     *
     * @param  (Closure(): array<string, mixed>)|null  $changes
     */
    protected function advance(ChangeCareStatusRequest $request, DiagnosticWorkRecord $record, CareStatus $next, ?Closure $changes = null): JsonResponse
    {
        return $this->move($request, $record, $next, function () use ($record, $changes): array {
            $this->orders->lockOpen($record->item->order);

            return $changes === null ? [] : $changes();
        });
    }
}
