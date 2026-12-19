<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Messaging\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $message_id
 * @property string $file_name
 * @property string|null $media_type
 * @property int|null $size_bytes
 * @property int $version
 */
final class MessageAttachment extends Model
{
    use HasUuids;

    protected $fillable = ['message_id', 'file_name', 'media_type', 'size_bytes', 'document_id'];

    protected $table = 'message_attachments';

    protected $attributes = ['version' => 1];

    protected $casts = [
        'size_bytes' => 'integer',
        'version' => 'integer',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'message_id');
    }
}
