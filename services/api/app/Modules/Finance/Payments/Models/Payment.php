<?php

declare(strict_types=1);

namespace App\Modules\Finance\Payments\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $invoice_id
 * @property string $patient_id
 * @property string|null $provider_reference
 * @property string|null $idempotency_key
 * @property int $amount_minor
 * @property string $currency
 * @property string $status
 * @property int $version
 */
final class Payment extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['invoice_id', 'patient_id', 'provider_reference', 'idempotency_key',
        'amount_minor', 'currency', 'status', 'method', 'gateway', 'gateway_ref', 'receipt_number', 'received_by', 'paid_at'];

    protected $table = 'payments';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'amount_minor' => 'integer',
        'paid_at' => 'immutable_datetime',
        'version' => 'integer',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Finance\Invoicing\Models\Invoice::class, 'invoice_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\HealthcareNetwork\Patients\Models\Patient::class, 'patient_id');
    }

    public function providerEvents(): HasMany
    {
        return $this->hasMany(PaymentProviderEvent::class, 'payment_id');
    }
}
