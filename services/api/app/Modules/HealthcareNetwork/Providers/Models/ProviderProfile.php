<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Providers\Models;

use App\Modules\HealthcareNetwork\Providers\Enums\PublicationStatus;
use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * How one workspace presents itself to the public.
 *
 * @property string $id
 * @property string $workspace_id
 * @property string $public_name
 * @property string $slug
 * @property string|null $summary
 * @property PublicationStatus $publication_status
 * @property int $version
 */
final class ProviderProfile extends Model
{
    use HasUuids, HasVersion;

    protected $fillable = ['workspace_id', 'public_name', 'slug', 'summary', 'publication_status', 'logo_document_id', 'cover_document_id', 'logo_media_id', 'cover_media_id'];

    protected $attributes = ['publication_status' => 'draft', 'version' => 1];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['publication_status' => PublicationStatus::class];
    }
}
