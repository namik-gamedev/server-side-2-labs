<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function open(Request $request, string $notification): RedirectResponse
    {
        $notice = $request->user()->notifications()
            ->where('type', NewArticleNotification::class)
            ->findOrFail($notification);

        $notice->markAsRead();
        $article = Article::query()->find($notice->data['article_id']);

        if ($article === null) {
            return to_route('articles.index')->with('status', 'Эта статья уже удалена.');
        }

        return to_route('articles.show', $article);
    }
}
