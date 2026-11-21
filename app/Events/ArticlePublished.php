<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

class ArticlePublished implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(
        public readonly int $articleId,
        public readonly string $title,
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel('articles');
    }

    public function broadcastAs(): string
    {
        return 'article.published';
    }

    /** @return array{id: int, title: string, url: string} */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->articleId,
            'title' => $this->title,
            'url' => route('articles.show', ['article' => $this->articleId], absolute: false),
        ];
    }
}
