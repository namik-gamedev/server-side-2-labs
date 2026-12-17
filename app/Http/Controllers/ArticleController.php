<?php

namespace App\Http\Controllers;

use App\Actions\PublishArticle;
use App\Http\Requests\SaveArticleRequest;
use App\Models\Article;
use App\Services\ArticleCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(private ArticleCache $cache) {}

    public function index(): View
    {
        $articles = $this->cache->page(Paginator::resolveCurrentPage());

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
        $this->cache->forgetPages();

        return redirect()->route('articles.show', $article)->with('status', 'Новость создана.');
    }

    public function show(Article $article): View
    {
        $article = $this->cache->detail($article->id);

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
        $this->cache->flushForArticle($article->id);

        return redirect()->route('articles.show', $article)->with('status', 'Новость обновлена.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);
        $article->delete();
        $this->cache->flushForArticle($article->id);

        return redirect()->route('articles.index')->with('status', 'Новость удалена.');
    }
}
