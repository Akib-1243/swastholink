<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Recalls\Policies;

use App\Modules\SupplyChain\Recalls\Models\ProductRecall;
use App\Shared\Records\RecordPolicy;

/**
 * Who may read and change a product recall.
 *
 * Managers of the workspace change these records; readers may read them. A row reaches its workspace through `batch_id product_batches` → `product_id products`.
 *
 * @extends RecordPolicy<ProductRecall>
 */
final class ProductRecallPolicy extends RecordPolicy
{

    protected const array PATH = [['batch_id', 'product_batches'], ['product_id', 'products']];

    /** References a form may only make to rows of the actor's own workspaces. */
    public const array REFERENCES = [];
}
