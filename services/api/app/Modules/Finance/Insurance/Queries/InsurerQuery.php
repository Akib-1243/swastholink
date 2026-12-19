<?php

declare(strict_types=1);

namespace App\Modules\Finance\Insurance\Queries;

use App\Modules\Finance\Insurance\Models\Insurer;
use App\Modules\Finance\Insurance\Policies\InsurerPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The insurer records a user may see.
 *
 * @extends RecordQuery<Insurer>
 */
final class InsurerQuery extends RecordQuery
{
    protected const array FILTERS = [
        'organizationId' => 'organization_id',
    ];

    protected const ?string SEARCH = null;

    public function __construct(InsurerPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Insurer::class;
    }
}
