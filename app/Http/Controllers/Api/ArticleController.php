<?php

namespace App\Http\Controllers\Api;

use App\Actions\PublishArticle;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaveArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Services\ArticleCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;

class ArticleController extends Controller
{
    public function __construct(private readonly ArticleCache $cache) {}

    public function index(): AnonymousResourceCollection
    {
        return ArticleResource::collection($this->cache->page(Paginator::resolveCurrentPage()));
    }

    public function store(SaveArticleRequest $request, PublishArticle $publish): JsonResponse
    {
        $article = $publish($request->validated());
        $this->cache->forgetPages();

        return (new ArticleResource($article))->response()->setStatusCode(201);
    }

    public function show(Article $article): ArticleResource
    {
        return new ArticleResource($this->cache->detail($article->id));
    }

    public function update(SaveArticleRequest $request, Article $article): ArticleResource
    {
        $article->update($request->validated());
        $this->cache->flushForArticle($article->id);

        return new ArticleResource($article);
    }

    public function destroy(Article $article): Response
    {
        Gate::authorize('delete', $article);
        $article->delete();
        $this->cache->flushForArticle($article->id);

        return response()->noContent();
    }
}
