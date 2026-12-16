<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Requests;

use App\Integrations\Storage\DocumentStorage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

final class InitiateDocumentUploadRequest extends FormRequest
{
    public function validationData(): array
    {
        return ['upload_key' => $this->header('Idempotency-Key')] + parent::validationData();
    }

    public function rules(): array
    {
        return [
            'upload_key' => ['required', 'uuid:4'],
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', File::types(['pdf', 'png', 'jpg', 'jpeg'])->max(DocumentStorage::MAX_BYTES / 1024)],
            'patient_id' => ['missing'],
            'workspace_id' => ['missing'],
            'record_id' => ['missing'],
            'scan_status' => ['missing'],
        ];
    }
}
