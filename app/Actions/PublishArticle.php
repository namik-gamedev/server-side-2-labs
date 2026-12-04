<?php

namespace App\Actions;

use App\Events\ArticlePublished;
use App\Jobs\SendNewArticleMail;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class PublishArticle
{
    /** @param array{title: string, body: string, image_path?: string, image_preview_path?: string} $attributes */
    public function __invoke(array $attributes): Article
    {
        return DB::transaction(function () use ($attributes): Article {
            $article = Article::query()->create($attributes);
            User::query()->readers()->chunkById(
                100,
                fn (Collection $readers) => Notification::send($readers, new NewArticleNotification($article)),
            );

            SendNewArticleMail::dispatch($article->id)->afterCommit();
            ArticlePublished::dispatch($article->id, $article->title);

            return $article;
        });
    }
}
