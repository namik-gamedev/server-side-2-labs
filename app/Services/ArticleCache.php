<?php

namespace App\Services;

use Illuminate\Contracts\Cache\Lock;
use Illuminate\Support\Facades\Cache;

class ArticleCache
{
    public const STORE = 'articles';

    public function detailKey(int $articleId): string
    {
        return "svr:articles:detail:{$articleId}";
    }

    public function lockDetail(int $articleId): Lock
    {
        return Cache::store(self::STORE)->lock($this->detailKey($articleId).':lock', 10);
    }

    public function forgetDetail(int $articleId): void
    {
        $this->lockDetail($articleId)->block(
            5,
            fn () => Cache::store(self::STORE)->forget($this->detailKey($articleId)),
        );
    }
}
