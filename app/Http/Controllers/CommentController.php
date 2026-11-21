<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Services\ArticleCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function __construct(private readonly ArticleCache $cache) {}

    public function store(Request $request, Article $article): RedirectResponse
    {
        Gate::authorize('create', Comment::class);
        $comment = $article->comments()->make($request->validate($this->rules()));
        $comment->user()->associate($request->user())->save();

        return redirect()->route('articles.show', $article)->with('status', 'Комментарий ожидает модерации.');
    }

    public function update(Request $request, Article $article, Comment $comment): RedirectResponse
    {
        Gate::authorize('update', $comment);
        $comment->update($request->validate($this->rules()));
        $this->cache->forgetDetail($article->id);

        return redirect()->route('articles.show', $article)->with('status', 'Комментарий обновлён.');
    }

    public function destroy(Article $article, Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);
        $comment->delete();
        $this->cache->forgetDetail($article->id);

        return redirect()->route('articles.show', $article)->with('status', 'Комментарий удалён.');
    }

    /** @return array{body: list<string>} */
    private function rules(): array
    {
        return ['body' => ['required', 'string', 'max:3000']];
    }
}
