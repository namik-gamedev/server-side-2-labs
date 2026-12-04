<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ArticleCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_editing_an_article_refreshes_both_the_list_and_the_article(): void
    {
        config(['cache.default' => 'database']);
        Cache::put('unrelated-key', 'still here', 60);

        $article = Article::factory()->create(['title' => 'Старый заголовок']);
        Article::factory()->count(10)->create();
        $moderator = User::factory()->for(Role::factory()->moderator())->create();

        $this->actingAs($moderator)->get(route('articles.index', ['page' => 2]))->assertSeeText($article->title);
        $this->get(route('articles.show', $article))->assertSeeText($article->title);

        $this->put(route('articles.update', $article), ['title' => 'Новый заголовок', 'body' => $article->body])->assertRedirect();
        $this->get(route('articles.index', ['page' => 2]))->assertSeeText('Новый заголовок')->assertDontSeeText($article->title);
        $this->get(route('articles.show', $article))->assertSeeText('Новый заголовок');
        $this->assertSame('still here', Cache::get('unrelated-key'));
    }
}
