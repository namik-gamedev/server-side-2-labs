<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Services\ArticleCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function __construct(private readonly ArticleCache $cache) {}

    public function index(): View
    {
        $comments = Comment::query()->whereNull('approved_at')->with(['article', 'user'])->oldest('id')->get();

        return view('comments.moderation', ['comments' => $comments]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $approved = Comment::query()->whereKey($comment)->whereNull('approved_at')->update(['approved_at' => now()]);
        abort_unless($approved, 404);
        $this->cache->forgetDetail($comment->article_id);

        return to_route('moderation.index')->with('status', 'Комментарий одобрен.');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $deleted = Comment::query()->whereKey($comment)->whereNull('approved_at')->delete();
        abort_unless($deleted, 404);
        $this->cache->forgetDetail($comment->article_id);

        return to_route('moderation.index')->with('status', 'Комментарий отклонён.');
    }
}
