<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Controllers;

use App\Integrations\Storage\DocumentStorage;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\DocumentManagement\Enums\DocumentScanStatus;
use App\Modules\SharedServices\DocumentManagement\Services\DocumentAccessService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class DocumentDownloadController
{
    public function __invoke(Request $request, string $id, DocumentAccessService $access, DocumentStorage $storage, AuditService $audit): Response
    {
        $document = $access->ownedBy($request->user())->findOrFail($id);
        abort_unless($document->scan_status === DocumentScanStatus::Clean->value, 409, 'The document has not passed its safety check.');

        try {
            $bytes = $storage->read($document->id);
        } catch (RuntimeException) {
            abort(503, 'Private storage is temporarily unavailable.');
        }
        DB::transaction(fn () => $audit->record($request, 'document.download', 'document', $id));

        $extension = match ($document->content_type) {
            'application/pdf' => 'pdf',
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
        };

        return response($bytes, 200, [
            'Content-Type' => $document->content_type,
            'Content-Disposition' => 'attachment; filename="document.'.$extension.'"',
            'Content-Length' => (string) strlen($bytes),
        ]);
    }
}
