<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Enums;

enum ProductStatus: string
{
    case Active = 'active';
    case Retired = 'retired';
}
