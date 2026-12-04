<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveArticleRequest;
use App\Models\Article;
use App\Services\ArticleCache;
use App\Services\ArticleWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(
        private ArticleWriter $writer,
        private ArticleCache $cache,
    ) {}

    public function index(): View
    {
        $articles = $this->cache->page(Paginator::resolveCurrentPage());
        $featured = $articles->onFirstPage() ? $articles->getCollection()->first() : null;

        return view('welcome', ['articles' => $articles, 'featured' => $featured]);
    }

    public function create(): View
    {
        Gate::authorize('create', Article::class);

        return view('articles.form', ['article' => new Article]);
    }

    public function store(SaveArticleRequest $request): RedirectResponse
    {
        $article = $this->writer->save($request->articleFields(), $request->file('image'));

        return redirect()->route('articles.show', $article)->with('status', 'Статья создана.');
    }

    public function show(Article $article): View
    {
        $article = $this->cache->detail($article->id);

        return view('articles.show', ['article' => $article]);
    }

    public function image(Request $request, Article $article): View
    {
        $fromArticle = $request->query('from') === 'article' && $request->user() !== null;
        $page = $request->integer('page', 1);
        $backUrl = $fromArticle ? route('articles.show', $article) : route('home', ['page' => $page > 1 ? $page : null]);

        return view('gallery', [
            'title' => $article->title,
            'imageUrl' => $article->imageUrl(),
            'backUrl' => $backUrl,
            'backLabel' => $fromArticle ? 'К статье' : 'К новостям',
        ]);
    }

    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);

        return view('articles.form', ['article' => $article]);
    }

    public function update(SaveArticleRequest $request, Article $article): RedirectResponse
    {
        $article = $this->writer->save($request->articleFields(), $request->file('image'), $article);

        return redirect()->route('articles.show', $article)->with('status', 'Статья обновлена.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);
        $this->writer->delete($article);

        return redirect()->route('home')->with('status', 'Статья удалена.');
    }
}
