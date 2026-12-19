<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Communication\Models;

use App\Modules\SharedServices\Communication\Enums\CommunicationChannel;
use App\Modules\SharedServices\Notifications\Enums\NotificationCategory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * One choice a user made. Without a choice, in-app messages are on and the other channels are off.
 *
 * @property string $id
 * @property string $user_id
 * @property NotificationCategory $category
 * @property CommunicationChannel $channel
 * @property bool $enabled
 */
final class CommunicationPreference extends Model
{
    use HasUuids;

    protected $fillable = ['user_id', 'category', 'channel', 'enabled'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['category' => NotificationCategory::class, 'channel' => CommunicationChannel::class, 'enabled' => 'boolean'];
    }
}
