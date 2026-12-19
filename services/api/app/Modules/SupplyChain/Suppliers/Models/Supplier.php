<?php

declare(strict_types=1);

namespace App\Modules\SupplyChain\Suppliers\Models;

use App\Modules\SupplyChain\Suppliers\Enums\SupplierStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `suppliers`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string|null $organization_id
 * @property string $name
 * @property string $supplier_code
 * @property string|null $phone_e164
 * @property string|null $email
 * @property string|null $license_number
 * @property \Illuminate\Support\Carbon|null $license_expires_on
 * @property SupplierStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Supplier extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'suppliers';

    protected $fillable = [
        'workspace_id',
        'organization_id',
        'name',
        'supplier_code',
        'phone_e164',
        'email',
        'license_number',
        'license_expires_on',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'pending'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'license_expires_on' => 'date',
            'version' => 'integer',
            'status' => SupplierStatus::class,
        ];
    }
}
