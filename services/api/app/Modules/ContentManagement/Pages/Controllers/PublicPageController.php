<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Pages\Controllers;

use App\Modules\ContentManagement\Pages\Enums\ContentPagePublicationStatus;
use App\Modules\ContentManagement\Pages\Enums\JobOpeningPublicationStatus;
use App\Modules\ContentManagement\Pages\Models\ContentPage;
use App\Modules\ContentManagement\Pages\Models\JobOpening;
use App\Modules\ContentManagement\Pages\Resources\PublicContentPageResource;
use App\Modules\ContentManagement\Pages\Resources\PublicJobOpeningResource;
use App\Shared\Http\Page;
use App\Shared\Support\SearchTerm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Help, FAQ, legal and partner pages, and open jobs, as a visitor sees them. */
final class PublicPageController
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'pageType' => ['sometimes', 'nullable', 'in:page,help,faq,legal,partner'],
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);
        $pages = $this->pages()
            ->when($filters['pageType'] ?? null, fn (Builder $q, string $type) => $q->where('page_type', $type))
            ->orderByRaw('position is null')->orderBy('position')->orderBy('title')->orderBy('id');
        SearchTerm::apply($pages, ['title', 'body'], $filters['q'] ?? null);

        return Page::response($request, $pages->paginate(Page::size($request)), PublicContentPageResource::class);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $page = $this->pages()->where('slug', $slug)->firstOrFail();

        return response()->json((new PublicContentPageResource($page))->resolve($request));
    }

    /** Published openings whose closing day has not passed, soonest closing first. */
    public function jobs(Request $request): JsonResponse
    {
        $jobs = $this->jobsOpen()->orderByRaw('closes_on is null')->orderBy('closes_on')->orderBy('title')->orderBy('id');

        return Page::response($request, $jobs->paginate(Page::size($request)), PublicJobOpeningResource::class);
    }

    public function job(Request $request, string $slug): JsonResponse
    {
        $job = $this->jobsOpen()->where('slug', $slug)->firstOrFail();

        return response()->json((new PublicJobOpeningResource($job))->resolve($request));
    }

    /**
     * @return Builder<ContentPage>
     */
    private function pages(): Builder
    {
        return ContentPage::query()
            ->where('publication_status', ContentPagePublicationStatus::Published->value)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    /**
     * @return Builder<JobOpening>
     */
    private function jobsOpen(): Builder
    {
        return JobOpening::query()
            ->where('publication_status', JobOpeningPublicationStatus::Published->value)
            ->where(fn (Builder $q) => $q->whereNull('closes_on')->orWhere('closes_on', '>=', now()->timezone('Asia/Dhaka')->toDateString()));
    }
}
