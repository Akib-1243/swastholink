<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticProcessing\Queries;

use App\Modules\Diagnostics\DiagnosticOrders\Queries\DiagnosticWorkQuery;
use App\Modules\Diagnostics\DiagnosticProcessing\Models\DiagnosticProcessingEvent;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends DiagnosticWorkQuery<DiagnosticProcessingEvent>
 */
final class DiagnosticProcessingEventQuery extends DiagnosticWorkQuery
{
    protected const bool PATIENT_READS = false;

    protected function records(): Builder
    {
        return $this->withOrder(DiagnosticProcessingEvent::query()->with('actor.professional'));
    }
}
