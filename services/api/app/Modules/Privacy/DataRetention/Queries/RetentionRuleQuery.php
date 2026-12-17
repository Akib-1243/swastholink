<?php

declare(strict_types=1);

namespace App\Modules\Privacy\DataRetention\Queries;

use App\Modules\Privacy\DataRetention\Models\RetentionRule;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class RetentionRuleQuery
{
    /**
     * @param  array{recordKind?: string|null, jurisdiction?: string|null, status?: string|null}  $filters
     * @return LengthAwarePaginator<int, RetentionRule>
     */
    public function paginate(array $filters, int $perPage): LengthAwarePaginator
    {
        return RetentionRule::query()->with('approver')
            ->when($filters['recordKind'] ?? null, fn ($q, $kind) => $q->where('record_kind', $kind))
            ->when($filters['jurisdiction'] ?? null, fn ($q, $code) => $q->where('jurisdiction', $code))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->orderBy('record_kind')->orderBy('jurisdiction')->orderByDesc('created_at')->orderBy('id')->paginate($perPage);
    }
}
