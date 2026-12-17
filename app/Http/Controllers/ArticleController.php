<?php

namespace App\Http\Controllers;

use App\Actions\PublishArticle;
use App\Http\Requests\SaveArticleRequest;
use App\Models\Article;
use App\Services\ArticleCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    private const PAGE_SIZE = 10;

    private const PAGE_VERSION_KEY = 'svr:articles:page-version';

    public function __construct(private ArticleCache $cache) {}

    public function index(): View
    {
        $page = Paginator::resolveCurrentPage();
        $cache = Cache::store(ArticleCache::STORE);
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

        return view('articles.index', ['articles' => $articles]);
    }

    public function create(): View
    {
        Gate::authorize('create', Article::class);

        return view('articles.form', ['article' => new Article]);
    }

    public function store(SaveArticleRequest $request, PublishArticle $publish): RedirectResponse
    {
        $article = $publish($request->validated());
        Cache::store(ArticleCache::STORE)->forget(self::PAGE_VERSION_KEY);

        return redirect()->route('articles.show', $article)->with('status', 'Новость создана.');
    }

    public function show(Article $article): View
    {
        $article = $this->cache->lockDetail($article->id)->block(
            5,
            fn () => Cache::store(ArticleCache::STORE)->rememberForever(
                $this->cache->detailKey($article->id),
                fn () => Article::query()->with('approvedComments.user')->findOrFail($article->id),
            ),
        );

        return view('articles.show', ['article' => $article]);
    }

    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);

        return view('articles.form', ['article' => $article]);
    }

    public function update(SaveArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($request->validated());
        $this->flushArticleCache($article);

        return redirect()->route('articles.show', $article)->with('status', 'Новость обновлена.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);
        $article->delete();
        $this->flushArticleCache($article);

        return redirect()->route('articles.index')->with('status', 'Новость удалена.');
    }

    private function flushArticleCache(Article $article): void
    {
        $this->cache->lockDetail($article->id)->block(5, fn () => Cache::store(ArticleCache::STORE)->flush());
    }
}
