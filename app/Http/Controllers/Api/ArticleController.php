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
    public function index(ArticleCache $cache): AnonymousResourceCollection
    {
        return ArticleResource::collection($cache->page(Paginator::resolveCurrentPage()));
    }

    public function store(SaveArticleRequest $request, PublishArticle $publish): JsonResponse
    {
        $article = $publish($request->validated());

        return (new ArticleResource($article))->response()->setStatusCode(201);
    }

    public function show(Article $article, ArticleCache $cache): ArticleResource
    {
        return new ArticleResource($cache->detail($article->id));
    }

    public function update(SaveArticleRequest $request, Article $article): ArticleResource
    {
        $article->update($request->validated());

        return new ArticleResource($article);
    }

    public function destroy(Article $article): Response
    {
        Gate::authorize('delete', $article);
        $article->delete();

        return response()->noContent();
    }
}
