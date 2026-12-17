<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticOrders\Queries;

use App\Modules\CareDelivery\Appointments\Services\ProviderCare;
use App\Modules\Diagnostics\DiagnosticOrders\Models\DiagnosticOrder;
use Illuminate\Database\Eloquent\Builder;

/** An order is open to the professional who placed it and to the workspace that performs it, while the patient agrees. */
final class DiagnosticOrderQuery
{
    /**
     * @return Builder<DiagnosticOrder>
     */
    public function readable(ProviderCare $care): Builder
    {
        abort_if($care->professional === null, 403);

        return DiagnosticOrder::query()->with('items.test')->whereIn('patient_id', $care->orderPatients('read'))
            ->where(fn ($q) => $q->where('performing_workspace_id', $care->workspace)
                ->orWhere(fn ($own) => $own->where('workspace_id', $care->workspace)->where('professional_id', $care->professional)));
    }

    /**
     * @return Builder<DiagnosticOrder>
     */
    public function writable(ProviderCare $care): Builder
    {
        return $this->readable($care)->whereIn('patient_id', $care->orderPatients('write'));
    }
}
