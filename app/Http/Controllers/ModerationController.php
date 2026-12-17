<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function index(): View
    {
        $comments = Comment::query()->whereNull('approved_at')->with(['article', 'user'])->oldest('id')->get();

        return view('comments.moderation', ['comments' => $comments]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $approved = Comment::query()->whereKey($comment)->whereNull('approved_at')->update(['approved_at' => now()]);
        abort_unless($approved, 404);
        $this->forgetCachedArticle($comment->article_id);

        return to_route('moderation.index')->with('status', 'Комментарий одобрен.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $deleted = Comment::query()->whereKey($comment)->whereNull('approved_at')->delete();
        abort_unless($deleted, 404);
        $this->forgetCachedArticle($comment->article_id);

        return to_route('moderation.index')->with('status', 'Комментарий отклонён.');
    }

    private function forgetCachedArticle(int $articleId): void
    {
        $cache = Cache::store('articles');
        $key = "svr:articles:detail:{$articleId}";
        $cache->lock($key.':lock', 10)->block(5, fn () => $cache->forget($key));
    }
}
