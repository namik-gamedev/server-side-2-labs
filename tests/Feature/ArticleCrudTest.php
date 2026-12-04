<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_articles_can_be_created_updated_and_deleted(): void
    {
        $this->actingAs(User::factory()->for(Role::factory()->moderator())->create());

        $this->post(route('articles.store'), [
            'title' => 'Первая новость',
            'body' => 'Текст новости',
        ])->assertRedirect();

        $article = Article::query()->sole();
        $this->get(route('articles.edit', $article))->assertOk()->assertDontSee('type="file"', false);
        $this->get(route('articles.show', $article))->assertOk()->assertSeeText('Текст новости')->assertDontSee('<img', false);

        $this->put(route('articles.update', $article), [
            'title' => 'Уточнённый заголовок',
            'body' => $article->body,
        ])->assertRedirect(route('articles.show', $article));
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'title' => 'Уточнённый заголовок']);

        $this->delete(route('articles.destroy', $article))->assertRedirect(route('articles.index'));
        $this->assertModelMissing($article);
    }

    public function test_article_write_requires_a_title_and_body(): void
    {
        $this->actingAs(User::factory()->for(Role::factory()->moderator())->create());

        $this->post(route('articles.store'), [])->assertSessionHasErrors(['title', 'body']);
        $this->assertDatabaseEmpty('articles');
    }

    public function test_the_news_feed_is_paginated(): void
    {
        $first = Article::factory()->create();
        Article::factory()->count(10)->create();

        $this->get(route('articles.index'))->assertOk()->assertDontSeeText($first->title)
            ->assertSee(route('articles.index', ['page' => 2]));
        $this->get(route('articles.index', ['page' => 2]))->assertOk()->assertSeeText($first->title);
    }
}
