<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One append-only usage record for an AI request (ai_usage_events).
 *
 * @property string $id
 * @property string $ai_request_id
 * @property int|null $input_tokens
 * @property int|null $output_tokens
 * @property int|null $duration_ms
 * @property int|null $cost_micro
 * @property Illuminate\Support\Carbon $occurred_at
 */
final class IntelligenceUsage extends Model
{
    use HasUuids;

    public const UPDATED_AT = null;

    protected $table = 'ai_usage_events';

    protected $fillable = ['ai_request_id', 'input_tokens', 'output_tokens', 'duration_ms', 'cost_micro', 'occurred_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['occurred_at' => 'immutable_datetime'];
    }
}
