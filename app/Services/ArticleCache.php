<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ArticleCache
{
    private const STORE = 'articles';

    private const PAGE_SIZE = 10;

    private const PAGE_VERSION_KEY = 'svr:articles:page-version';

    /** @return LengthAwarePaginator<int, Article> */
    public function page(int $page): LengthAwarePaginator
    {
        $cache = Cache::store(self::STORE);
        $version = $cache->rememberForever(self::PAGE_VERSION_KEY, fn () => (string) Str::uuid());
        $data = $cache->remember("svr:articles:pages:{$version}:{$page}", now()->addMinutes(10), function () use ($page): array {
            $articles = Article::query()->latest('id')->paginate(self::PAGE_SIZE, ['*'], 'page', $page);

            return ['items' => $articles->items(), 'total' => $articles->total()];
        });

        return new LengthAwarePaginator(
            $data['items'],
            $data['total'],
            self::PAGE_SIZE,
            $page,
            ['path' => Paginator::resolveCurrentPath()],
        );
    }

    public function detail(int $articleId): Article
    {
        return $this->lockDetail($articleId)->block(
            5,
            fn () => Cache::store(self::STORE)->rememberForever(
                $this->detailKey($articleId),
                fn () => Article::query()->with('approvedComments.user')->findOrFail($articleId),
            ),
        );
    }

    public function forgetPages(): void
    {
        Cache::store(self::STORE)->forget(self::PAGE_VERSION_KEY);
    }

    public function flushForArticle(int $articleId): void
    {
        $this->lockDetail($articleId)->block(5, fn () => Cache::store(self::STORE)->flush());
    }

    public function forgetDetail(int $articleId): void
    {
        $this->lockDetail($articleId)->block(
            5,
            fn () => Cache::store(self::STORE)->forget($this->detailKey($articleId)),
        );
    }

    private function detailKey(int $articleId): string
    {
        return "svr:articles:detail:{$articleId}";
    }

    private function lockDetail(int $articleId): Lock
    {
        return Cache::store(self::STORE)->lock($this->detailKey($articleId).':lock', 10);
    }
}
