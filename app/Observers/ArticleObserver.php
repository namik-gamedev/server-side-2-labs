<?php

namespace App\Observers;

use App\Models\Article;
use App\Services\ArticleCache;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class ArticleObserver implements ShouldHandleEventsAfterCommit
{
    public function __construct(private readonly ArticleCache $cache) {}

    public function created(Article $article): void
    {
        $this->cache->forgetPages();
    }

    public function updated(Article $article): void
    {
        $this->invalidate($article);
    }

    public function deleted(Article $article): void
    {
        $this->invalidate($article);
    }

    private function invalidate(Article $article): void
    {
        $this->cache->forgetPages();
        $this->cache->forgetDetail($article->id);
    }
}
