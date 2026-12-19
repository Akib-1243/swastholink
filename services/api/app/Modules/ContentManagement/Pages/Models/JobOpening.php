<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Models;

use App\Modules\ContentManagement\Pages\Enums\JobOpeningPublicationStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One row of `job_openings`.
 *
 * @property string $id
 * @property string $slug
 * @property string $title
 * @property string $location
 * @property string $body
 * @property \Illuminate\Support\Carbon|null $closes_on
 * @property JobOpeningPublicationStatus $publication_status
 * @property int $version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
final class JobOpening extends Model
{
    use HasUuids, HasVersion;

    protected $table = 'job_openings';

    protected $fillable = [
        'slug',
        'title',
        'location',
        'body',
        'closes_on',
        'publication_status',
    ];

    protected $attributes = ['version' => 1, 'publication_status' => 'draft'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'closes_on' => 'date',
            'version' => 'integer',
            'publication_status' => JobOpeningPublicationStatus::class,
        ];
    }
}
