<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::query()->latest('id')->paginate(10);

        return view('welcome', ['articles' => $articles]);
    }

    public function create(): View
    {
        return view('articles.form', ['article' => new Article]);
    }

    public function store(SaveArticleRequest $request): RedirectResponse
    {
        $article = Article::query()->create($request->validated());

        return redirect()->route('articles.show', $article)->with('status', 'Статья создана.');
    }

    public function show(Article $article): View
    {
        $article->load('comments');

        return view('articles.show', ['article' => $article]);
    }

    public function edit(Article $article): View
    {
        return view('articles.form', ['article' => $article]);
    }

    public function update(SaveArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($request->validated());

        return redirect()->route('articles.show', $article)->with('status', 'Статья обновлена.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('home')->with('status', 'Статья удалена.');
    }
}
