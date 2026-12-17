<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Imaging\Queries;

use App\Modules\Diagnostics\DiagnosticOrders\Queries\DiagnosticWorkQuery;
use App\Modules\Diagnostics\Imaging\Models\ImagingStudy;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends DiagnosticWorkQuery<ImagingStudy>
 */
final class ImagingStudyQuery extends DiagnosticWorkQuery
{
    protected function records(): Builder
    {
        return $this->withOrder(ImagingStudy::query());
    }
}
