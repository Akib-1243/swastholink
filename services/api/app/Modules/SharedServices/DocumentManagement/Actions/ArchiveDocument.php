<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Actions;

use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\DocumentManagement\Models\Document;
use App\Modules\SharedServices\DocumentManagement\Services\DocumentAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ArchiveDocument
{
    public function __construct(private DocumentAccessService $access, private AuditService $audit) {}

    public function handle(Request $request, string $id, int $version): Document
    {
        return DB::transaction(function () use ($request, $id, $version): Document {
            $document = $this->access->ownedBy($request->user())->lockForUpdate()->findOrFail($id);
            abort_unless($document->version === $version, 409, 'The document changed. Refresh and try again.');

            if ($document->status === 'active') {
                $document->status = 'archived';
                $document->version++;
                $document->save();
                $this->audit->record($request, 'document.archive', 'document', $id);
            }

            return $document;
        });
    }
}
