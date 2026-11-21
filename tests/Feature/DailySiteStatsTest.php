<?php

namespace Tests\Feature;

use App\Mail\DailySiteStatsMail;
use App\Models\Article;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DailySiteStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_views_are_recorded_and_only_todays_counts_are_emailed(): void
    {
        Mail::fake();
        $reader = User::factory()->create();
        $moderator = User::factory()->for(Role::factory()->moderator())->create();
        $article = Article::factory()->create();
        ArticleView::factory()->for($article)->create(['created_at' => now()->subDay()]);
        Comment::factory()->for($article)->create(['created_at' => now()->subDay()]);
        Comment::factory()->for($article)->create();

        $this->get(route('articles.show', $article))->assertRedirect(route('login'));
        $this->actingAs($reader)->get(route('articles.show', $article, absolute: false).'?source=feed')->assertOk();
        $this->get(route('articles.show', $article))->assertOk();
        $this->head(route('articles.show', $article))->assertOk();

        $this->assertDatabaseCount('article_views', 3);
        $this->assertDatabaseHas('article_views', ['article_id' => $article->id, 'path' => '/articles/'.$article->id]);

        $this->artisan('svr:send-daily-stats')->assertSuccessful();

        Mail::assertSent(DailySiteStatsMail::class, fn (DailySiteStatsMail $mail) => $mail->hasTo($moderator->email) && $mail->views === 2 && $mail->comments === 1);
        Mail::assertNotSent(DailySiteStatsMail::class, fn (DailySiteStatsMail $mail) => $mail->hasTo($reader->email));
    }
}
