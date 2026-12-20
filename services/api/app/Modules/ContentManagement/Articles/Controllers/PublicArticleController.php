<?php

declare(strict_types=1);

namespace App\Modules\ContentManagement\Articles\Controllers;

use App\Modules\ContentManagement\Articles\Enums\ArticlePublicationStatus;
use App\Modules\ContentManagement\Articles\Models\Article;
use App\Modules\ContentManagement\Articles\Resources\PublicArticleResource;
use App\Shared\Http\Page;
use App\Shared\Support\SearchTerm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** News and health articles as a visitor sees them: published only, newest first. */
final class PublicArticleController
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'category' => ['sometimes', 'nullable', 'in:news,health'],
            'specialty' => ['sometimes', 'nullable', 'string', 'max:150'],
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);
        $articles = $this->published()
            ->when($filters['category'] ?? null, fn (Builder $q, string $category) => $q->where('articles.category', $category))
            ->when($filters['specialty'] ?? null, fn (Builder $q, string $slug) => $q->whereHas('specialty', fn (Builder $s) => $s->where('slug', $slug)))
            ->orderByDesc('articles.published_at')->orderBy('articles.id');
        SearchTerm::apply($articles, ['articles.title', 'articles.summary'], $filters['q'] ?? null);

        return Page::response($request, $articles->paginate(Page::size($request)), PublicArticleResource::class);
    }

    public function show(Request $request, string $slug): JsonResponse
    {
        $article = $this->published()->where('articles.slug', $slug)->firstOrFail();

        return response()->json((new PublicArticleResource($article))->resolve($request));
    }

    /**
     * @return Builder<Article>
     */
    private function published(): Builder
    {
        return Article::query()->with('specialty')
            ->where('articles.publication_status', ArticlePublicationStatus::Published->value)
            ->where('articles.published_at', '<=', now())
            ->select('articles.*')
            ->addSelect(['cover_version' => DB::table('media_assets')->whereColumn('media_assets.id', 'articles.cover_media_id')
                ->where('media_assets.publication_status', 'published')->selectRaw('media_assets.version')->limit(1)]);
    }
}
