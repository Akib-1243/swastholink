<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One person's feedback about one AI output (ai_feedback).
 *
 * @property string $id
 * @property string $output_id
 * @property string $user_id
 * @property bool $helpful
 * @property string|null $reason_code
 * @property string|null $comment
 * @property int $version
 */
final class IntelligenceFeedback extends Model
{
    use HasUuids;

    protected $table = 'ai_feedback';

    protected $fillable = ['output_id', 'user_id', 'helpful', 'reason_code', 'comment'];

    protected $attributes = ['helpful' => false, 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['helpful' => 'boolean'];
    }
}
