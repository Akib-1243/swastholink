<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Recalls\Queries;

use App\Modules\SupplyChain\Recalls\Models\ProductRecall;
use App\Modules\SupplyChain\Recalls\Policies\ProductRecallPolicy;
use App\Shared\Records\RecordQuery;

/**
 * The product recall records a user may see.
 *
 * @extends RecordQuery<ProductRecall>
 */
final class ProductRecallQuery extends RecordQuery
{
    protected const array FILTERS = [
        'batchId' => 'batch_id',
        'severity' => 'severity',
    ];

    protected const ?string SEARCH = null;

    public function __construct(ProductRecallPolicy $policy)
    {
        parent::__construct($policy);
    }

    protected function model(): string
    {
        return ProductRecall::class;
    }
}
