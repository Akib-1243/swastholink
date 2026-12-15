<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataTransformation\Models;

use App\Integrations\Healthcare\Protocols\FHIR\FhirResourceMapper;
use App\Modules\Interoperability\DataExchange\Enums\ExchangeErrorCode;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * What became of one resource in one attempt.
 *
 * @property string $id
 * @property string $exchange_id
 * @property int $attempt
 * @property string $resource_type
 * @property string|null $external_id
 * @property string $status
 * @property string $mapping_version
 * @property ExchangeErrorCode|null $error_code
 * @property string|null $record_id
 * @property Carbon $created_at
 */
final class TransformationOutcome extends Model
{
    use HasUuids;

    public const null UPDATED_AT = null;

    protected $fillable = ['attempt', 'resource_type', 'external_id', 'status', 'mapping_version', 'error_code', 'record_id'];

    protected $attributes = ['mapping_version' => FhirResourceMapper::VERSION];

    protected $casts = ['attempt' => 'integer', 'error_code' => ExchangeErrorCode::class];

    /**
     * @return BelongsTo<Exchange, $this>
     */
    public function exchange(): BelongsTo
    {
        return $this->belongsTo(Exchange::class, 'exchange_id');
    }
}
