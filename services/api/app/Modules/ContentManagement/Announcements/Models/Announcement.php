<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Announcements\Models;

use App\Modules\ContentManagement\Announcements\Enums\AnnouncementStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One row of `announcements`.
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $audience
 * @property string $title
 * @property string $body
 * @property string $created_by
 * @property Carbon $starts_at
 * @property Carbon|null $ends_at
 * @property AnnouncementStatus $status
 * @property int $version
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class Announcement extends Model
{
    use HasSteps, HasUuids;

    protected $table = 'announcements';

    protected $fillable = [
        'workspace_id',
        'audience',
        'title',
        'body',
        'created_by',
        'starts_at',
        'ends_at',
        'status',
    ];

    protected $attributes = ['version' => 1, 'status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'version' => 'integer',
            'status' => AnnouncementStatus::class,
        ];
    }
}
