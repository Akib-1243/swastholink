<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Specialties\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $code
 * @property string $name
 * @property string $slug
 * @property string $status
 * @property int $version
 */
final class Specialty extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['code', 'name', 'slug', 'status', 'description', 'icon_key', 'search_terms', 'parent_id', 'position'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }

    protected $attributes = ['status' => 'active', 'version' => 1];
}
