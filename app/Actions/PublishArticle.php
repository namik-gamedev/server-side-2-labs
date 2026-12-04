<?php

namespace App\Actions;

use App\Jobs\SendNewArticleMail;
use App\Models\Article;

class PublishArticle
{
    /** @param array{title: string, body: string, image_path?: string, image_preview_path?: string} $attributes */
    public function __invoke(array $attributes): Article
    {
        $article = Article::query()->create($attributes);
        SendNewArticleMail::dispatch($article->id)->afterCommit();

        return $article;
    }
}
