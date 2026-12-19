<?php

declare(strict_types=1);

namespace App\Modules\Privacy\PrivacyPreferences\Models;

use App\Modules\Privacy\PrivacyPreferences\Enums\PreferenceKey;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $user_id
 * @property PreferenceKey $preference_key
 * @property bool $enabled
 * @property int $version
 * @property Carbon|null $updated_at
 */
final class PrivacyPreference extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['user_id', 'preference_key', 'enabled'];

    protected $attributes = ['enabled' => false, 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['preference_key' => PreferenceKey::class, 'enabled' => 'boolean'];
    }
}
