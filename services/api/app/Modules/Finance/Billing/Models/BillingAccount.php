<?php

declare(strict_types=1);

namespace App\Modules\Finance\Billing\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $patient_id
 * @property string|null $workspace_id
 * @property string $currency
 * @property int $balance_minor
 * @property int $version
 */
final class BillingAccount extends Model
{
    use HasUuids;
    use HasVersion;

    protected $fillable = ['patient_id', 'workspace_id', 'currency', 'balance_minor', 'status'];

    protected $table = 'billing_accounts';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'balance_minor' => 'integer',
        'version' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\HealthcareNetwork\Patients\Models\Patient::class, 'patient_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(\App\Modules\Finance\Invoicing\Models\Invoice::class, 'billing_account_id');
    }
}
