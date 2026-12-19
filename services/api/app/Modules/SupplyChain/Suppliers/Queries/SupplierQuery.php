<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Queries;

use App\Modules\SupplyChain\Suppliers\Models\Supplier;
use App\Modules\SupplyChain\Suppliers\Policies\SupplierPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The supplier records a user may see.
 *
 * @extends RecordQuery<Supplier>
 */
final class SupplierQuery extends RecordQuery
{
    protected const array FILTERS = [
        'workspaceId' => 'workspace_id',
        'organizationId' => 'organization_id',
    ];

    protected const ?string SEARCH = 'name';

    public function __construct(SupplierPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return Supplier::class;
    }
}
