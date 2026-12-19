<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Banners\Models;

use App\Modules\ContentManagement\Banners\Enums\BannerStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `banners`.
 *
 * @property string $id
 * @property string $title
 * @property string|null $media_id
 * @property string|null $destination_path
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon|null $ends_at
 * @property int $position
 * @property BannerStatus $status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class Banner extends Model
{
    use HasUuids, HasSteps;

    protected $table = 'banners';

    protected $fillable = [
        'title',
        'media_id',
        'destination_path',
        'starts_at',
        'ends_at',
        'position',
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
            'position' => 'integer',
            'version' => 'integer',
            'status' => BannerStatus::class,
        ];
    }
}
