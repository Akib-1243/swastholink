<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Inventory\Enums;

/** People write receipt, adjustment and disposal. The module that owns the event writes the others. */
enum StockMovementType: string
{
    case Receipt = 'receipt';
    case Dispense = 'dispense';
    case TransferOut = 'transfer_out';
    case TransferIn = 'transfer_in';
    case Distribution = 'distribution';
    case Return = 'return';
    case Adjustment = 'adjustment';
    case Disposal = 'disposal';
}
