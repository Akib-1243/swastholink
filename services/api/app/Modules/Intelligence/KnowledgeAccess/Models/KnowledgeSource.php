<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\KnowledgeAccess\Models;

use App\Modules\Intelligence\KnowledgeAccess\Enums\KnowledgeSourceStatus;
use App\Shared\Concerns\HasSteps;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * A document the assistant may rely on.
 *
 * A source is tied to the document it comes from, and to the release of that
 * document, so the assistant relies on the reviewed text (SL-DB-195).
 *
 * @property string $id
 * @property string|null $workspace_id
 * @property string $document_id
 * @property string $title
 * @property string $release
 * @property string|null $reviewed_by
 * @property \Illuminate\Support\Carbon|null $reviewed_at
 * @property \Illuminate\Support\Carbon|null $review_due_on
 * @property KnowledgeSourceStatus $status
 * @property int $version
 */
final class KnowledgeSource extends Model
{
    use HasSteps;
    use HasUuids;

    protected $fillable = ['workspace_id', 'document_id', 'title', 'release', 'reviewed_by', 'reviewed_at', 'review_due_on', 'status'];

    protected $attributes = ['status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'review_due_on' => 'immutable_date',
            'reviewed_at' => 'immutable_datetime',
            'status' => KnowledgeSourceStatus::class,
        ];
    }
}
