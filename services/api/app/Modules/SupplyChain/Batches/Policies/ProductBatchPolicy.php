<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Batches\Policies;

use App\Modules\HealthcareNetwork\Professionals\Services\ProviderAccess;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SupplyChain\Batches\Models\ProductBatch;
use App\Modules\SupplyChain\ProductCatalog\Models\Product;
use App\Modules\SupplyChain\ProductCatalog\Policies\ProductPolicy;

final class ProductBatchPolicy
{
    public function __construct(private ProviderAccess $providers, private ProductPolicy $products) {}

    /** A verified professional of the workspace, or of any workspace for a shared product. */
    public function create(User $actor, Product $product): bool
    {
        $workspaces = $this->providers->workspaceIds($actor);

        return $product->workspace_id === null ? $workspaces !== [] : in_array($product->workspace_id, $workspaces, true);
    }

    /** Other workspaces may hold a batch of a shared product, so only the maintainers of the shared list decide about it. */
    public function change(User $actor, ProductBatch $batch): bool
    {
        return $this->products->manage($actor, $batch->product->workspace_id);
    }
}
