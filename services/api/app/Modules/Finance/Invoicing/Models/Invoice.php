<?php

declare(strict_types=1);

namespace App\Modules\Finance\Invoicing\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $billing_account_id
 * @property string $invoice_number
 * @property string $currency
 * @property int $total_minor
 * @property int $amount_paid_minor
 * @property string $status
 * @property \Illuminate\Support\Carbon $issued_at
 * @property \Illuminate\Support\Carbon|null $due_at
 * @property int $version
 */
final class Invoice extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['billing_account_id', 'invoice_number', 'currency', 'total_minor',
        'amount_paid_minor', 'status', 'issued_at', 'due_at', 'order_id', 'invoice_type', 'corrects_invoice_id',
        'subtotal_minor', 'discount_minor', 'tax_minor', 'voided_at'];

    protected $table = 'invoices';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'total_minor' => 'integer',
        'amount_paid_minor' => 'integer',
        'issued_at' => 'immutable_datetime',
        'due_at' => 'immutable_datetime',
        'subtotal_minor' => 'integer',
        'discount_minor' => 'integer',
        'tax_minor' => 'integer',
        'voided_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function billingAccount(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Finance\Billing\Models\BillingAccount::class, 'billing_account_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(\App\Modules\Finance\Payments\Models\Payment::class, 'invoice_id');
    }

    /** What is still owed on this invoice. */
    public function amountDueMinor(): int
    {
        return max(0, $this->total_minor - $this->amount_paid_minor);
    }

    /**
     * Where the receivable on this invoice stands.
     *
     * A void invoice owes nothing, an invoice that is fully paid is settled,
     * and a part-paid invoice is still outstanding.
     */
    public function receivableStatus(): string
    {
        if (in_array($this->status, ['void', 'voided'], true)) {
            return 'void';
        }
        if ($this->amountDueMinor() === 0) {
            return 'settled';
        }
        return $this->amount_paid_minor > 0 ? 'partially_paid' : 'outstanding';
    }

    /**
     * What the receivable on this invoice is worth.
     *
     * A void invoice has been cancelled, so it owes nothing however much was
     * charged on it. This differs from the invoice's own amount due, which is
     * what the patient is billed.
     */
    public function receivableAmountDueMinor(): int
    {
        if (in_array($this->status, ['void', 'voided'], true)) {
            return 0;
        }

        return $this->amountDueMinor();
    }
}
