<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ArticleCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_publishing_an_article_refreshes_all_cached_news_pages(): void
    {
        $oldest = Article::factory()->create(['title' => 'Первая статья из списка']);
        Article::factory()->count(9)->create();
        $moderator = User::factory()->for(Role::factory()->moderator())->create();

        $this->actingAs($moderator)->get(route('articles.index'))->assertSeeText($oldest->title);
        $this->get(route('articles.index', ['page' => 2]))->assertDontSeeText($oldest->title);

        $this->post(route('articles.store'), ['title' => 'Новая публикация для проверки кеша', 'body' => 'Текст статьи'])
            ->assertRedirect();

        $this->get(route('articles.index'))->assertSeeText('Новая публикация для проверки кеша');
        $this->get(route('articles.index', ['page' => 2]))->assertSeeText($oldest->title);
    }

    public function test_editing_an_article_refreshes_both_the_list_and_the_article(): void
    {
        config(['cache.default' => 'database']);
        Cache::put('unrelated-key', 'still here', 60);

        $article = Article::factory()->create(['title' => 'Старый заголовок']);
        $comment = Comment::factory()->for($article)->create(['approved_at' => now()]);
        Article::factory()->count(10)->create();
        $moderator = User::factory()->for(Role::factory()->moderator())->create();

        $this->actingAs($moderator)->get(route('articles.index', ['page' => 2]))->assertSeeText($article->title);
        $this->get(route('articles.show', $article))->assertSeeText($article->title);
        $this->get(route('articles.show', $article))->assertOk()->assertSeeText($comment->body);

        $this->put(route('articles.update', $article), ['title' => 'Новый заголовок', 'body' => $article->body])->assertRedirect();
        $this->get(route('articles.index', ['page' => 2]))->assertSeeText('Новый заголовок')->assertDontSeeText($article->title);
        $this->get(route('articles.show', $article))->assertSeeText('Новый заголовок');
        $this->assertSame('still here', Cache::get('unrelated-key'));
    }

    public function test_deleting_an_article_refreshes_the_cached_news_list(): void
    {
        $article = Article::factory()->create(['title' => 'Статья для удаления из кеша']);
        $moderator = User::factory()->for(Role::factory()->moderator())->create();

        $this->actingAs($moderator)->get(route('articles.index'))->assertSeeText($article->title);
        $this->get(route('articles.show', $article))->assertSeeText($article->title);

        $this->delete(route('articles.destroy', $article))->assertRedirect(route('articles.index'));

        $this->get(route('articles.index'))->assertDontSeeText($article->title);
        $this->get(route('articles.show', $article))->assertNotFound();
    }
}
