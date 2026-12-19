<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\Coverage\Queries;

use App\Modules\MedicalResponse\Coverage\Models\CoverageArea;
use App\Modules\MedicalResponse\Coverage\Policies\CoverageAreaPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The coverage area records a user may see.
 *
 * @extends RecordQuery<CoverageArea>
 */
final class CoverageAreaQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'areaId' => 'area_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(CoverageAreaPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return CoverageArea::class;
    }
}
