<?php

declare(strict_types=1);

namespace App\Modules\Platform\MasterData\Controllers;

use App\Modules\Platform\MasterData\Services\TerminologyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Read access to the cached national terminology for any signed-in account.
 * Codes are public standards; no patient data is involved.
 */
final class TerminologyController
{
    public function __construct(private TerminologyService $terminology) {}

    public function index(Request $request): JsonResponse
    {
        /** @var array{namespace: string, q?: string|null, limit?: int|string|null} $filters */
        $filters = $request->validate([
            'namespace' => ['required', 'string', Rule::in($this->terminology->namespaces())],
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        return response()->json([
            'data' => $this->terminology->search($filters['namespace'], $filters['q'] ?? null, (int) ($filters['limit'] ?? 20)),
        ]);
    }
}
