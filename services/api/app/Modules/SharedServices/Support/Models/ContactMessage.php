<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Support\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A message sent to the support team without a ticket, or from an address
 * that is not signed in.
 *
 * @property string $id
 * @property string|null $support_ticket_id
 * @property string|null $sender_user_id
 * @property string $name
 * @property string $email
 * @property string $category
 * @property string $body
 * @property string $status
 * @property int $version
 */
final class ContactMessage extends Model
{
    use HasUuids;

    protected $fillable = ['support_ticket_id', 'sender_user_id', 'name', 'email', 'category', 'body', 'status'];

    protected $table = 'contact_messages';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'version' => 'integer',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }
}
