<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `integration_ingress_events`.
 *
 * @property string $id
 * @property string|null $connection_id
 * @property string $correlation_id
 * @property string|null $source_digest
 * @property string $outcome
 * @property string|null $error_code
 * @property \Illuminate\Support\Carbon $received_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class IntegrationIngressEvent extends Model
{
    use HasUuids;

    protected $table = 'integration_ingress_events';

    protected $fillable = [
        'connection_id',
        'correlation_id',
        'source_digest',
        'outcome',
        'error_code',
        'received_at',
    ];

    protected $attributes = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
        ];
    }
}
