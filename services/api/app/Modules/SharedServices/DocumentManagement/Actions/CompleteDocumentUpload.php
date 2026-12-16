<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Actions;

use App\Integrations\Storage\DocumentStorage;
use App\Modules\HealthcareNetwork\Patients\Models\Patient;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\SharedServices\DocumentManagement\Models\Document;
use App\Modules\SharedServices\DocumentManagement\Requests\InitiateDocumentUploadRequest;
use App\Modules\SharedServices\DocumentManagement\Services\DocumentScanningService;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Ramsey\Uuid\Uuid;
use RuntimeException;

final class CompleteDocumentUpload
{
    public function __construct(private DocumentStorage $storage, private AuditService $audit, private DocumentScanningService $scanner) {}

    public function handle(InitiateDocumentUploadRequest $request, Patient $patient): Document
    {
        $id = Uuid::uuid5(Uuid::NAMESPACE_URL, 'swastholink:patient-documents:'.$patient->id.':'.strtolower($request->validated('upload_key')))->toString();
        $title = $request->validated('title');
        $bytes = $request->file('file')->get();

        if (! is_string($bytes)) {
            throw ValidationException::withMessages(['file' => 'The uploaded file could not be read.']);
        }

        // The storage ledger reserves this key independently of the document transaction.
        try {
            $this->storage->write($id, $bytes);
        } catch (InvalidArgumentException) {
            throw ValidationException::withMessages(['file' => 'Upload a valid PDF, PNG or JPEG of up to 10 MiB.']);
        } catch (DomainException) {
            abort(409, 'This upload key was used for a different file.');
        } catch (RuntimeException) {
            abort(503, 'Private storage is temporarily unavailable.');
        }

        $document = DB::transaction(function () use ($id, $patient, $request, $title): Document {
            $object = DB::table('private_object_writes')->where('id', $id)->whereNotNull('finalized_at')->lockForUpdate()->first();
            abort_unless($object, 503);

            $existing = Document::query()->find($id);
            if ($existing) {
                abort_unless($existing->patient_id === $patient->id && $existing->uploaded_by === $request->user()->id, 403);
                abort_unless($existing->title === $title, 409, 'This upload key was used for a different title.');

                return $existing;
            }

            $document = Document::query()->create([
                'id' => $id,
                'patient_id' => $patient->id,
                'uploaded_by' => $request->user()->id,
                'title' => $title,
                'storage_disk' => $object->disk,
                'storage_key' => $object->object_key,
                'content_type' => $object->mime,
                'size_bytes' => $object->size,
                'sha256' => $object->sha256,
            ]);
            $this->audit->record($request, 'document.upload', 'document', $id);

            return $document->refresh();
        });

        $this->scanner->scan($document);

        return $document;
    }
}
