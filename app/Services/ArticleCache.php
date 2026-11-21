<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ArticleCache
{
    private const PAGE_SIZE = 10;

    private const PAGE_VERSION_KEY = 'svr:articles:page-version';

    /** @return LengthAwarePaginator<int, Article> */
    public function page(int $page): LengthAwarePaginator
    {
        $version = Cache::get(self::PAGE_VERSION_KEY, 'initial');
        $data = Cache::remember("svr:articles:pages:{$version}:{$page}", now()->addMinutes(10), function () use ($page): array {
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
        return Cache::lock("svr:articles:detail:{$articleId}:lock", 10)->block(
            5,
            fn () => Cache::rememberForever(
                "svr:articles:detail:{$articleId}",
                fn () => Article::query()->with('approvedComments.user')->findOrFail($articleId),
            ),
        );
    }

    public function forgetPages(): void
    {
        Cache::forever(self::PAGE_VERSION_KEY, (string) Str::uuid());
    }

    public function forgetDetail(int $articleId): void
    {
        Cache::lock("svr:articles:detail:{$articleId}:lock", 10)->block(
            5,
            fn () => Cache::forget("svr:articles:detail:{$articleId}"),
        );
    }
}
