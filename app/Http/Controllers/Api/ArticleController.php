<?php

namespace App\Http\Controllers\Api;

use App\Actions\PublishArticle;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaveArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    private const PAGE_SIZE = 10;

    private const PAGE_VERSION_KEY = 'svr:articles:page-version';

    public function index(): AnonymousResourceCollection
    {
        $page = Paginator::resolveCurrentPage();
        $cache = Cache::store('articles');
        $version = $cache->rememberForever(self::PAGE_VERSION_KEY, fn () => (string) Str::uuid());
        $data = $cache->remember("svr:articles:pages:{$version}:{$page}", now()->addMinutes(10), function () use ($page): array {
            $articles = Article::query()->latest('id')->paginate(self::PAGE_SIZE, ['*'], 'page', $page);

            return ['items' => $articles->items(), 'total' => $articles->total()];
        });

        $articles = new LengthAwarePaginator(
            $data['items'],
            $data['total'],
            self::PAGE_SIZE,
            $page,
            ['path' => Paginator::resolveCurrentPath()],
        );

        return ArticleResource::collection($articles);
    }

    public function store(SaveArticleRequest $request, PublishArticle $publish): JsonResponse
    {
        $article = $publish($request->validated());
        Cache::store('articles')->forget(self::PAGE_VERSION_KEY);

        return (new ArticleResource($article))->response()->setStatusCode(201);
    }

    public function show(Article $article): ArticleResource
    {
        $cache = Cache::store('articles');
        $key = "svr:articles:detail:{$article->id}";
        $article = $cache->lock($key.':lock', 10)->block(
            5,
            fn () => $cache->rememberForever(
                $key,
                fn () => Article::query()->with('approvedComments.user')->findOrFail($article->id),
            ),
        );

        return new ArticleResource($article);
    }

    public function update(SaveArticleRequest $request, Article $article): ArticleResource
    {
        $article->update($request->validated());
        $this->flushNewsCache($article->id);

        return new ArticleResource($article);
    }

    public function destroy(Article $article): Response
    {
        Gate::authorize('delete', $article);
        $article->delete();
        $this->flushNewsCache($article->id);

        return response()->noContent();
    }

    private function flushNewsCache(int $articleId): void
    {
        $cache = Cache::store('articles');
        $cache->lock("svr:articles:detail:{$articleId}:lock", 10)->block(5, fn () => $cache->flush());
    }
}
