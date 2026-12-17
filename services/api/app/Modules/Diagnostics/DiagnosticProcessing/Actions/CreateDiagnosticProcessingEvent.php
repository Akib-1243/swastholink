<?php

declare(strict_types=1);

namespace App\Modules\Diagnostics\DiagnosticProcessing\Actions;

use App\Modules\Diagnostics\DiagnosticOrders\Services\DiagnosticOrderAccess;
use App\Modules\Diagnostics\DiagnosticProcessing\Models\DiagnosticProcessingEvent;
use App\Modules\Diagnostics\DiagnosticProcessing\Requests\StoreDiagnosticProcessingEventRequest;
use App\Modules\Platform\Identity\Models\User;
use App\Shared\Http\Timestamp;

/** Call inside a transaction. */
final class CreateDiagnosticProcessingEvent
{
    public function __construct(private DiagnosticOrderAccess $orders) {}

    public function handle(StoreDiagnosticProcessingEventRequest $request, User $user): DiagnosticProcessingEvent
    {
        return DiagnosticProcessingEvent::query()->create([
            'order_item_id' => $this->orders->lockItem($user, $request->string('orderItemId')->toString())->id,
            'actor_id' => $user->id,
            'step' => $request->validated('step'),
            'outcome' => $request->validated('outcome'),
            'note' => $request->validated('note'),
            'occurred_at' => Timestamp::from($request, 'occurredAt') ?? now(),
        ]);
    }
}
