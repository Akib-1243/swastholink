<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $ticket_id
 * @property string $author_id
 * @property string $body
 * @property bool $internal Only for support staff.
 * @property Carbon $sent_at
 */
final class SupportMessage extends Model
{
    use HasUuids;

    protected $fillable = ['ticket_id', 'author_id', 'body', 'internal', 'sent_at'];

    protected $attributes = ['internal' => false];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        // Users write health details although the page asks them not to.
        return ['body' => 'encrypted', 'internal' => 'boolean', 'sent_at' => 'datetime'];
    }
}
