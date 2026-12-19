<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Search\Queries;

use App\Modules\HealthcareAccess\HealthcarePackages\Queries\HealthcarePackageQuery;
use App\Modules\HealthcareNetwork\HealthcareDirectory\Queries\HealthcareDirectoryQuery;
use App\Shared\Support\SearchTerm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * One search over what anyone may already see: the published directory,
 * published packages, active catalogue services and published articles.
 *
 * It stores nothing and never reads patient, clinical or account data, so a
 * result is never more than the public pages already show.
 */
final class SearchQuery
{
    public const array KINDS = ['professional', 'organization', 'facility', 'provider', 'package', 'service', 'article'];

    public function __construct(
        private HealthcareDirectoryQuery $directory,
        private HealthcarePackageQuery $packages,
    ) {}

    /**
     * @param  array{q: string, kind?: string|null}  $filters
     * @return LengthAwarePaginator<int, \stdClass>
     */
    public function paginate(array $filters, int $perPage): LengthAwarePaginator
    {
        $pattern = SearchTerm::pattern($filters['q']);
        $directory = $this->directory->entries()->selectRaw('id, kind, name, slug');
        $packages = $this->packages->published()->toBase()->selectRaw("id, 'package' as kind, name, slug");
        $services = DB::table('service_catalog')->where('status', 'active')->selectRaw("id, 'service' as kind, name, slug");
        $articles = DB::table('articles')->where('publication_status', 'published')->where('published_at', '<=', now())
            ->selectRaw("id, 'article' as kind, title as name, slug");

        return DB::query()->fromSub($directory->unionAll($packages)->unionAll($services)->unionAll($articles), 'results')
            ->when($filters['kind'] ?? null, fn ($query, $kind) => $query->where('kind', $kind))
            ->whereRaw("lower(name) like ? escape '!'", [$pattern])
            ->orderBy('name')->orderBy('id')
            ->paginate($perPage);
    }
}
