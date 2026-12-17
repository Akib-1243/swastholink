<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\Laboratory\Queries;

use App\Modules\Diagnostics\DiagnosticOrders\Queries\DiagnosticWorkQuery;
use App\Modules\Diagnostics\Laboratory\Models\LaboratoryWorkItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @extends DiagnosticWorkQuery<LaboratoryWorkItem>
 */
final class LaboratoryWorkItemQuery extends DiagnosticWorkQuery
{
    protected function records(): Builder
    {
        return $this->withOrder(LaboratoryWorkItem::query()->with('assignee.professional'));
    }

    protected function links(Model $record): array
    {
        return [...parent::links($record), 'specimenId' => 'laboratory_work_items.specimen_id'];
    }
}
