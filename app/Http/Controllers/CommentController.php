<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveCommentRequest;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(SaveCommentRequest $request, Article $article): RedirectResponse
    {
        $article->comments()->create($request->validated());

        return to_route('articles.show', $article)->with('status', 'Комментарий добавлен.');
    }

    public function update(SaveCommentRequest $request, Article $article, Comment $comment): RedirectResponse
    {
        $comment->update($request->validated());

        return to_route('articles.show', $article)->with('status', 'Комментарий обновлён.');
    }

    public function destroy(Article $article, Comment $comment): RedirectResponse
    {
        $comment->delete();

        return to_route('articles.show', $article)->with('status', 'Комментарий удалён.');
    }
}
