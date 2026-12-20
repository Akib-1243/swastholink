<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIReview\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A person's decision about one AI output (SL-DB-199).
 *
 * @property string $id
 * @property string $output_id
 * @property string $reviewer_id
 * @property string $decision
 * @property string|null $corrected_text_encrypted
 * @property Illuminate\Support\Carbon $reviewed_at
 * @property string|null $comment
 */
final class AiReview extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'ai_reviews';

    protected $fillable = ['output_id', 'reviewer_id', 'decision', 'corrected_text_encrypted', 'reviewed_at', 'comment'];

    protected $hidden = ['corrected_text_encrypted'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['reviewed_at' => 'immutable_datetime'];
    }
}
