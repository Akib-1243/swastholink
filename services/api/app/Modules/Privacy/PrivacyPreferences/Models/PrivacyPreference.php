<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One choice a person made about their own data.
 *
 * A preference belongs to the account that made it, so one person never sees
 * or changes another person's choices.
 *
 * @property string $id
 * @property int $user_id
 * @property string $preference_key
 * @property bool $enabled
 * @property int $version
 */
final class PrivacyPreference extends Model
{
    use HasUuids;

    protected $table = 'privacy_preferences';

    protected $fillable = ['user_id', 'preference_key', 'enabled'];

    protected $attributes = ['version' => 1, 'enabled' => true];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['enabled' => 'boolean'];
    }
}
