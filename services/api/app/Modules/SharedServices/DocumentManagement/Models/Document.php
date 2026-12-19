<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Models;

use App\Shared\Concerns\HasVersion;
use Illuminate\Database\Eloquent\Model;

final class Document extends Model
{
    use HasVersion;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id', 'patient_id', 'workspace_id', 'uploaded_by', 'title', 'storage_disk',
        'storage_key', 'content_type', 'size_bytes', 'sha256',
        'document_type',
        'captured_on',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'captured_on' => 'date',
        ];
    }

    protected $hidden = ['storage_disk', 'storage_key', 'sha256'];
}
