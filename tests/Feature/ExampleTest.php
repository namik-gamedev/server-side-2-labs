<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_the_original_articles_and_news_shows_the_database_feed(): void
    {
        $news = Article::factory()->create(['title' => 'Новость из базы данных']);

        $this->get(route('home'))->assertOk()
            ->assertSeeText('What is Lorem Ipsum?')
            ->assertSee(asset('images/preview_2.jpg'))
            ->assertSee(route('gallery', ['index' => 0]))
            ->assertDontSeeText($news->title);

        $this->get(route('articles.index'))->assertOk()
            ->assertSeeText($news->title)
            ->assertDontSeeText('What is Lorem Ipsum?');
    }

    public function test_original_gallery_displays_the_full_photo_and_links_back_home(): void
    {
        $this->get(route('gallery', ['index' => 0]))->assertOk()
            ->assertSee(asset('images/full_2.jpeg'))
            ->assertSeeText('Назад на главную');

        $this->get(route('gallery', ['index' => 999]))->assertNotFound();
    }
}
