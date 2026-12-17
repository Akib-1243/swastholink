<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Models;

use App\Modules\SharedServices\Support\Enums\ContactMessageStatus;
use App\Modules\SharedServices\Support\Enums\ContactTopic;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A message from the public contact or partner page. The sender may have no account.
 *
 * @property string $id
 * @property string $name
 * @property string $email
 * @property ContactTopic $topic
 * @property string $body
 * @property ContactMessageStatus $status
 * @property int $version
 * @property Carbon|null $created_at
 */
final class ContactMessage extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['name', 'email', 'topic', 'body', 'status'];

    protected $attributes = ['status' => 'new', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['topic' => ContactTopic::class, 'body' => 'encrypted', 'status' => ContactMessageStatus::class];
    }
}
