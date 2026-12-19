<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Media\Models;

use App\Modules\SharedServices\DocumentManagement\Models\Document;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A picture the public directory may show.
 *
 * The asset holds no bytes. It points at a private `documents` row, so the file
 * stays in private storage and visibility is decided by one column here. That is
 * what lets a picture be withdrawn without touching the bucket.
 *
 * @property string $id
 * @property string $document_id
 * @property string $alt_text
 * @property string|null $credit
 * @property string $publication_status
 * @property string $purpose
 * @property int|null $width_px
 * @property int|null $height_px
 * @property int $version
 */
final class MediaAsset extends Model
{
    use HasUuids, HasVersion;

    public const array PURPOSES = ['photo', 'logo', 'cover', 'gallery', 'article', 'banner'];

    public const array STATUSES = ['draft', 'published', 'archived'];

    protected $fillable = [
        'document_id', 'alt_text', 'credit', 'publication_status', 'purpose', 'width_px', 'height_px',
    ];

    protected $attributes = ['publication_status' => 'draft', 'version' => 1];

    /**
     * @return BelongsTo<Document, $this>
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    public function isPublished(): bool
    {
        return $this->publication_status === 'published';
    }
}
