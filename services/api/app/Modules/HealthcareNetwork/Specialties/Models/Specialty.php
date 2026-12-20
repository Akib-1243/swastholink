<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Specialties\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $code
 * @property string $name
 * @property string $slug
 * @property string $status
 * @property string|null $description
 * @property string|null $icon_key
 * @property string|null $search_terms
 * @property string|null $parent_id
 * @property int|null $position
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

    /**
     * The broader specialty this one sits under, if any.
     *
     * @return BelongsTo<self, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Common problems a visitor might search for, kept one per line in `search_terms`.
     *
     * @return list<string>
     */
    public function commonProblems(): array
    {
        $lines = preg_split('/\R/', (string) $this->search_terms) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line): bool => $line !== ''));
    }

    /**
     * @param  list<string>|null  $problems
     */
    public static function joinProblems(?array $problems): ?string
    {
        $kept = array_values(array_unique(array_filter(array_map('trim', $problems ?? []), fn (string $p): bool => $p !== '')));

        return $kept === [] ? null : implode("\n", $kept);
    }
}
