<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Warehouses\Enums;

enum WarehouseStatus: string
{
    case Active = 'active';
    case Closed = 'closed';
}
