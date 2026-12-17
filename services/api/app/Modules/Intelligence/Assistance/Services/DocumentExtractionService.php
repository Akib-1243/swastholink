<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\Assistance\Services;

use App\Integrations\AI\SyntheticDocumentTranscription;
use App\Integrations\Storage\DocumentStorage;
use App\Modules\Platform\Audit\Services\AuditService;
use App\Modules\Platform\Identity\Models\User;
use App\Modules\SharedServices\DocumentManagement\Models\Document;
use App\Modules\SharedServices\DocumentManagement\Services\DocumentAccessService;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

final class DocumentExtractionService
{
    public function __construct(
        private DocumentAccessService $access,
        private DocumentStorage $storage,
        private SyntheticDocumentTranscription $ocr,
        private AuditService $audit,
    ) {}

    public function start(Request $request, string $id): array
    {
        $actor = $request->user();
        $policy = $this->requireEnabled();
        $document = $this->documentFor($actor, $id);
        $lock = Cache::lock('ai:document-extraction:'.$document->id, 35);
        abort_unless($lock->get(), 429);
        try {
            $current = $this->results($document, $actor)->first();
            if ($current) {
                return $this->receipt($current);
            }
            try {
                $bytes = $this->storage->read($id);
            } catch (RuntimeException) {
                abort(503);
            }

            $correlation = (string) Str::uuid();
            $suggestion = $this->ocr->extract($bytes, $document->content_type, $correlation);
            abort_if($suggestion === null, 503);

            return DB::transaction(function () use ($request, $actor, $id, $document, $correlation, $suggestion, $policy): array {
                abort_unless($this->requireEnabled(true) === $policy, 409);
                $current = $this->documentFor($actor, $id, lock: true);
                abort_unless($current->version === $document->version, 409);
                $requestId = (string) Str::uuid();
                $outputId = (string) Str::uuid();
                $now = now();
                DB::table('ai_requests')->insert([
                    'id' => $requestId, 'requester_id' => $actor->id, 'patient_id' => $document->patient_id,
                    'document_id' => $id, 'document_version' => $document->version, 'task_type' => 'document_extraction',
                    'mode' => 'synthetic', 'status' => 'completed', 'model_key' => 'tesseract.js-6.0.1-eng-ben-best-int',
                    'correlation_id' => $correlation, 'finished_at' => $now, 'created_at' => $now, 'updated_at' => $now,
                ]);
                DB::table('ai_outputs')->insert([
                    'id' => $outputId, 'ai_request_id' => $requestId,
                    'output_text_encrypted' => Crypt::encryptString($suggestion),
                    'generated_at' => $now, 'expires_at' => $now->copy()->addDay(),
                ]);
                $this->audit->record($request, 'document.extraction.create', 'document', $id);

                return $this->receipt($this->results($document, $actor)->where('outputs.id', $outputId)->firstOrFail());
            });
        } finally {
            $lock->release();
        }
    }

    public function latest(User $actor, string $id): ?array
    {
        $policy = $this->requireEnabled();
        $document = $this->documentFor($actor, $id);
        $current = $this->results($document, $actor)->first();

        return $current ? $this->receipt($current) : null;
    }

    public function show(User $actor, string $output): array
    {
        $this->requireEnabled();
        $id = $this->source($actor, $output);
        $document = $this->documentFor($actor, $id);

        $result = $this->results($document, $actor)->where('outputs.id', $output)->first();
        abort_unless($result, 404);

        return $this->receipt($result);
    }

    public function review(Request $request, array $input): array
    {
        $this->requireEnabled();
        $actor = $request->user();

        return DB::transaction(function () use ($request, $actor, $input): array {
            $this->requireEnabled(true);
            $id = $this->source($actor, $input['output_id']);
            $document = $this->documentFor($actor, $id, lock: true);
            $query = $this->results($document, $actor)->where('outputs.id', $input['output_id']);
            $current = $query->first();
            abort_unless($current, 404);
            abort_unless($current->review_status === 'waiting' && (int) $current->version === (int) $input['version'], 409);
            DB::table('ai_reviews')->insert([
                'id' => (string) Str::uuid(), 'output_id' => $current->id, 'reviewer_id' => $actor->id,
                'decision' => $input['decision'], 'reviewed_at' => now(),
                'corrected_text_encrypted' => isset($input['corrected_text']) ? Crypt::encryptString($input['corrected_text']) : null,
            ]);
            DB::table('ai_outputs')->where('id', $current->id)->update([
                'review_status' => $input['decision'], 'version' => $current->version + 1,
            ]);
            $this->audit->record($request, 'document.extraction.review', 'document', $id);

            return $this->receipt($query->firstOrFail());
        });
    }

    public function tasks(User $actor): Builder
    {
        $this->requireEnabled();
        $patient = $this->access->patientFor($actor);
        $allowed = array_filter(array_map('trim', explode(',', (string) config('intelligence.synthetic_fixture_hashes'))));

        return DB::table('ai_requests as r')
            ->join('documents as d', 'd.id', '=', 'r.document_id')
            ->join('ai_outputs as o', 'o.ai_request_id', '=', 'r.id')
            ->where('r.requester_id', $actor->id)->where('r.patient_id', $patient->id)
            ->whereColumn('d.patient_id', 'r.patient_id')->whereColumn('r.document_version', 'd.version')
            ->where('d.status', 'active')->where('d.scan_status', 'clean')->whereIn('d.sha256', $allowed)
            ->whereIn('d.content_type', ['image/png', 'image/jpeg'])->where('d.size_bytes', '<=', 2097152)
            ->where('r.mode', 'synthetic')->where('r.task_type', 'document_extraction')
            ->where('o.expires_at', '>', now())->where('o.review_status', 'approved')
            ->orderByDesc('r.finished_at')->orderByDesc('r.id')
            ->select('r.id', 'r.document_id', 'd.title', 'r.model_key', 'r.status', 'o.review_status', 'o.expires_at', 'o.id as output_id');
    }

    private function requireEnabled(bool $lock = false): int
    {
        abort_unless(app()->environment(['local', 'testing']) && config('intelligence.enabled'), 503);
        $settings = DB::table('ai_settings')->where('task_type', 'extraction')
            ->where('enabled', true)->whereNotNull('approved_review_id')
            ->where('model_key', 'tesseract.js-6.0.1-eng-ben-best-int')->where('policy_version', 'local-v1');
        $version = ($lock ? $settings->lockForUpdate() : $settings)->value('version');
        abort_unless($version, 503);

        return (int) $version;
    }

    private function documentFor(User $actor, string $id, bool $lock = false): Document
    {
        $query = $this->access->ownedBy($actor)->where('status', 'active');
        $document = ($lock ? $query->lockForUpdate() : $query)->findOrFail($id);
        $allowed = array_map('trim', explode(',', (string) config('intelligence.synthetic_fixture_hashes')));
        abort_unless($document->scan_status === 'clean'
            && in_array($document->content_type, ['image/png', 'image/jpeg'], true)
            && $document->size_bytes <= 2 * 1024 * 1024
            && in_array($document->sha256, $allowed, true), 422, 'This image is outside the approved synthetic extraction scope.');

        return $document;
    }

    private function source(User $actor, string $output): string
    {
        $match = DB::table('ai_requests as requests')->join('ai_outputs as outputs', 'requests.id', '=', 'outputs.ai_request_id')
            ->where('requests.requester_id', $actor->id)->where('outputs.id', $output)
            ->select('requests.document_id')->first();
        abort_unless($match, 404);

        return $match->document_id;
    }

    private function results(Document $document, User $actor): Builder
    {
        return DB::table('ai_outputs as outputs')->join('ai_requests as requests', 'requests.id', '=', 'outputs.ai_request_id')
            ->leftJoin('ai_reviews as reviews', 'reviews.output_id', '=', 'outputs.id')
            ->where('requests.task_type', 'document_extraction')->where('requests.mode', 'synthetic')
            ->where('requests.requester_id', $actor->id)->where('requests.document_id', $document->id)->where('requests.document_version', $document->version)
            ->where('outputs.expires_at', '>', now())->orderByDesc('outputs.generated_at')
            ->select('outputs.id', 'outputs.version', 'outputs.review_status', 'outputs.output_text_encrypted',
                'requests.document_id', 'reviews.corrected_text_encrypted');
    }

    private function receipt(object $result): array
    {
        return [
            'id' => $result->id,
            'document_id' => $result->document_id,
            'suggestion' => $result->review_status === 'rejected' ? null
                : Crypt::decryptString($result->corrected_text_encrypted ?? $result->output_text_encrypted),
            'review_status' => $result->review_status,
            'version' => (int) $result->version,
        ];
    }
}
