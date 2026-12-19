<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Media\Actions;

use App\Integrations\Storage\DocumentStorage;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\DocumentManagement\Models\Document;
use App\Modules\SharedServices\DocumentManagement\Services\DocumentScanningService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Ramsey\Uuid\Uuid;
use RuntimeException;

/**
 * Stores a picture for a workspace rather than for a patient.
 *
 * The patient upload path resolves its owner from the signed-in user's patient
 * record, which a clinic's pictures do not have. This mirrors that flow for a
 * workspace owner, keeping the same guarantees: the bytes go through the verified
 * private storage ledger, the document is written in a transaction, and the
 * picture is scanned before anything can publish it.
 *
 * The storage key is derived from the idempotency key and the workspace, so a
 * retried upload cannot create a second copy.
 */
final class UploadMediaDocument
{
    public function __construct(
        private DocumentStorage $storage,
        private AuditService $audit,
        private DocumentScanningService $scanner,
    ) {}

    public function handle(Request $request, string $workspaceId): Document
    {
        $uploadKey = strtolower((string) $request->header('Idempotency-Key'));
        abort_unless(Uuid::isValid($uploadKey), 422, 'Send a UUID Idempotency-Key header.');

        $bytes = $request->file('file')?->get();
        if (! is_string($bytes)) {
            throw ValidationException::withMessages(['file' => 'The uploaded file could not be read.']);
        }

        $id = Uuid::uuid5(Uuid::NAMESPACE_URL, 'swastholink:media-documents:'.$workspaceId.':'.$uploadKey)->toString();

        try {
            // The ledger reserves this key independently of the document transaction.
            $this->storage->write($id, $bytes);
        } catch (InvalidArgumentException) {
            throw ValidationException::withMessages(['file' => 'Upload a valid PNG or JPEG of up to 10 MiB.']);
        } catch (DomainException) {
            abort(409, 'This upload key was used for a different file.');
        } catch (RuntimeException) {
            abort(503, 'Private storage is temporarily unavailable.');
        }

        $document = DB::transaction(function () use ($id, $workspaceId, $request): Document {
            $object = DB::table('private_object_writes')->where('id', $id)->whereNotNull('finalized_at')->lockForUpdate()->first();
            abort_unless($object, 503);

            $existing = Document::query()->find($id);
            if ($existing) {
                abort_unless($existing->workspace_id === $workspaceId && $existing->uploaded_by === $request->user()->getKey(), 403);

                return $existing;
            }

            $document = Document::query()->create([
                'id' => $id,
                // A workspace picture belongs to no patient; the table's check
                // constraint requires one of the two owners, and workspace_id is set.
                'patient_id' => null,
                'workspace_id' => $workspaceId,
                'uploaded_by' => $request->user()->getKey(),
                'title' => $request->input('title', 'Picture'),
                'storage_disk' => $object->disk,
                'storage_key' => $object->object_key,
                'content_type' => $object->mime,
                'size_bytes' => $object->size,
                'sha256' => $object->sha256,
            ]);
            $this->audit->record($request, 'document.upload', 'document', $id, workspaceId: $workspaceId);

            return $document->refresh();
        });

        $this->scanner->scan($document);

        return $document->refresh();
    }
}
