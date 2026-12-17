<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Enums;

enum WarehouseType: string
{
    case Main = 'main';
    case Pharmacy = 'pharmacy';
    case Ward = 'ward';
    case ColdStore = 'cold_store';
}
