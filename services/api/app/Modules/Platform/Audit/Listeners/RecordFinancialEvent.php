<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Listeners;

use App\Modules\Platform\Audit\Actions\RecordAuditEvent;
use App\Modules\Platform\Audit\Contracts\FinancialEvent;
use App\Modules\Platform\Audit\DTOs\AuditEventData;
use App\Modules\Platform\Audit\Enums\AuditAction;

final class RecordFinancialEvent
{
    public function __construct(private RecordAuditEvent $record) {}

    public function handle(FinancialEvent $event): void
    {
        $this->record->handle(new AuditEventData(AuditAction::FinanceTransactionRecord, 'financial_transaction', $event->transactionId(),
            $event->outcome(), $event->actorUserId(), $event->workspaceId()));
    }
}
