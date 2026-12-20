<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A partner system's id for one of our records, through one connection (gap G-11).
 *
 * @property string $id
 * @property string $connection_id
 * @property string $entity_type
 * @property string $entity_id
 * @property string $external_value
 */
final class ExternalIdentifier extends Model
{
    use HasUuids;

    /** What an external id may point at. */
    public const array ENTITY_TYPES = ['patient', 'encounter', 'practitioner', 'organization'];

    protected $table = 'external_identifiers';

    protected $fillable = ['connection_id', 'entity_type', 'entity_id', 'external_value'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'entity_type' => 'string',
            'external_value' => 'string',
        ];
    }

    /**
     * @return BelongsTo<IntegrationConnection, $this>
     */
    public function connection(): BelongsTo
    {
        return $this->belongsTo(IntegrationConnection::class, 'connection_id');
    }
}
