<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Notifications\Models;

use App\Modules\SharedServices\Notifications\Enums\NotificationCategory;
use App\Modules\SharedServices\Notifications\Enums\NotificationTemplate;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One message for one user.
 *
 * @property string $id
 * @property string $user_id
 * @property NotificationCategory $category
 * @property NotificationTemplate $template_key
 * @property string|null $subject_type
 * @property string|null $subject_id
 * @property Carbon|null $read_at
 * @property Carbon $created_at
 */
final class Notification extends Model
{
    use HasUuids;

    protected $fillable = ['user_id', 'category', 'template_key', 'subject_type', 'subject_id', 'read_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => NotificationCategory::class,
            'template_key' => NotificationTemplate::class,
            'read_at' => 'datetime',
        ];
    }
}
