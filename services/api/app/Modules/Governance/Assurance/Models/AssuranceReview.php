<?php

declare(strict_types=1);

namespace App\Modules\Governance\Assurance\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `assurance_reviews`.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $reviewer_id
 * @property string $subject_type
 * @property string|null $subject_id
 * @property string $outcome
 * @property string|null $comment
 * @property \Illuminate\Support\Carbon $reviewed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class AssuranceReview extends Model
{
    use HasUuids;

    protected $table = 'assurance_reviews';

    protected $fillable = [
        'workspace_id',
        'reviewer_id',
        'subject_type',
        'subject_id',
        'outcome',
        'comment',
        'reviewed_at',
    ];

    protected $attributes = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }
}
