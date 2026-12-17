<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\ProductCatalog\Enums;

enum ProductCategory: string
{
    case Medicine = 'medicine';
    case Consumable = 'consumable';
    case Equipment = 'equipment';
    case Reagent = 'reagent';
    case Other = 'other';
}
