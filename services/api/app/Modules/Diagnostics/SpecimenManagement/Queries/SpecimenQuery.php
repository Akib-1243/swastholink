<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\SpecimenManagement\Queries;

use App\Modules\Diagnostics\DiagnosticOrders\Queries\DiagnosticWorkQuery;
use App\Modules\Diagnostics\SpecimenManagement\Models\Specimen;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends DiagnosticWorkQuery<Specimen>
 */
final class SpecimenQuery extends DiagnosticWorkQuery
{
    protected function records(): Builder
    {
        return $this->withOrder(Specimen::query()->with('collector.professional'));
    }
}
