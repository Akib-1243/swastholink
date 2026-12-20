<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One source record a request relied on (ai_request_sources).
 *
 * @property string $id
 * @property string $ai_request_id
 * @property string $record_id
 * @property int $record_version
 */
final class IntelligenceProvenance extends Model
{
    use HasUuids;

    protected $table = 'ai_request_sources';

    protected $fillable = ['ai_request_id', 'record_id', 'record_version'];
}
