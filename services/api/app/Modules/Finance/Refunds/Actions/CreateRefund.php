<?php

declare(strict_types=1);

namespace App\Modules\Finance\Refunds\Actions;

use App\Modules\Finance\Payments\Models\Payment;
use App\Modules\Finance\Refunds\Models\Refund;
use App\Modules\Platform\Identity\Models\User;
use Illuminate\Support\Carbon;

/**
 * Creates a refund. The server sets who did it, the reference number and any
 * hash; the form never does.
 *
 * A refund is checked against the payment it is drawn from, because the
 * product's own acceptance says *"prevent double refunds"*: the payment must
 * have actually been received (`paid_at` set), and the sum of refunds already
 * raised against it — excluding failed and declined ones — may never exceed what
 * was paid. Without this, the same payment can be refunded repeatedly and for
 * more than it was worth, and the refund screen offers no ceiling of its own.
 */
final class CreateRefund
{
    /** Field of the body => column. */
    private const array FIELDS = [
        'paymentId' => 'payment_id',
        'currency' => 'currency',
        'amountMinor' => 'amount_minor',
        'reasonCode' => 'reason_code',
        'gatewayRef' => 'gateway_ref',
    ];

    /** Fields that hold a moment, stored in UTC. */
    private const array MOMENTS = [];

    /** Refund states that no longer hold money against the payment. */
    private const array RELEASED = ['failed', 'declined'];

    /**
     * The columns behind the fields the body holds. A field left out is left
     * alone, so this also serves a partial change.
     *
     * @param  array<string, mixed>  $input  the validated body
     * @return array<string, mixed>
     */
    public function columns(array $input): array
    {
        $columns = [];
        foreach (self::FIELDS as $field => $column) {
            if (! array_key_exists($field, $input)) {
                continue;
            }
            $value = $input[$field];
            $columns[$column] = $value !== null && in_array($field, self::MOMENTS, true) ? Carbon::parse($value)->utc() : $value;
        }

        return $columns;
    }

    /**
     * Call inside the request's transaction.
     *
     * @param  array<string, mixed>  $input  the validated body
     */
    public function handle(array $input, User $actor): Refund
    {
        $payment = Payment::query()
            ->whereKey($input['paymentId'])
            ->lockForUpdate()
            ->firstOrFail();

        // Money that was never received cannot be given back.
        abort_if($payment->paid_at === null, 409, 'This payment has not been received, so it cannot be refunded.');

        $amount = (int) $input['amountMinor'];

        abort_if($amount < 1, 422, 'A refund must be for more than zero. Use a ledger adjustment to correct a balance.');

        $already = (int) Refund::query()
            ->where('payment_id', $payment->id)
            ->whereNotIn('status', self::RELEASED)
            ->sum('amount_minor');

        $remaining = (int) $payment->amount_minor - $already;

        abort_if($remaining < 1, 409, 'This payment has already been refunded in full.');

        abort_if($amount > $remaining, 409, 'This refund is more than the payment has left to refund.');

        abort_if($payment->currency !== $input['currency'], 422, 'The refund currency must match the payment currency.');

        $record = new Refund($this->columns($input));
        $record->requested_by = $actor->id;
        $record->idempotency_key = $input['idempotencyKey'];
        $record->save();

        return $record;
    }
}
