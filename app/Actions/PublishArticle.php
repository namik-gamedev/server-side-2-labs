<?php

namespace App\Actions;

use App\Events\ArticlePublished;
use App\Jobs\VeryLongJob;
use App\Models\Article;

class PublishArticle
{
    /** @param array{title: string, body: string} $attributes */
    public function __invoke(array $attributes): Article
    {
        $article = Article::query()->create($attributes);
        VeryLongJob::dispatch($article->id)->afterCommit();
        ArticlePublished::dispatch($article->id, $article->title);

        return $article;
    }
}
