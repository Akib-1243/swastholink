<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\DocumentManagement\Controllers;

use App\Modules\SharedServices\DocumentManagement\Actions\ArchiveDocument;
use App\Modules\SharedServices\DocumentManagement\Resources\DocumentResource;
use App\Modules\SharedServices\DocumentManagement\Services\DocumentAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class DocumentController
{
    public function __construct(private DocumentAccessService $access) {}

    public function index(Request $request): JsonResponse
    {
        $query = $this->access->ownedBy($request->user());
        $filters = $request->validate([
            'content_type' => ['sometimes', Rule::in(['application/pdf', 'image/png', 'image/jpeg'])],
            'status' => ['sometimes', Rule::in(['active', 'archived'])],
            'from' => ['sometimes', 'date_format:Y-m-d'],
            'to' => ['sometimes', 'date_format:Y-m-d', Rule::when($request->filled('from'), 'after_or_equal:from')],
            'page' => ['sometimes', 'integer', 'between:1,10000'],
        ]);

        if (isset($filters['content_type'])) {
            $query->where('content_type', $filters['content_type']);
        }
        if (isset($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        if (isset($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        $page = $query->where('status', $filters['status'] ?? 'active')->latest()->orderBy('id')
            ->paginate(20, page: (int) ($filters['page'] ?? 1));

        return response()->json([
            'items' => DocumentResource::collection($page->items())->resolve($request),
            'page' => $page->currentPage(),
            'last_page' => $page->lastPage(),
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $document = $this->access->ownedBy($request->user())->findOrFail($id);

        return response()->json((new DocumentResource($document))->resolve($request));
    }

    public function archive(Request $request, string $id, ArchiveDocument $archive): JsonResponse
    {
        $validated = $request->validate(['version' => ['required', 'integer', 'min:1']]);
        $document = $archive->handle($request, $id, (int) $validated['version']);

        return response()->json((new DocumentResource($document))->resolve($request));
    }
}
