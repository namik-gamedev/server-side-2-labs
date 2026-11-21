<?php

namespace Tests\Feature;

use App\Events\ArticlePublished;
use App\Jobs\SendNewArticleMail;
use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ArticlePublicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_article_is_emailed_to_moderators_only(): void
    {
        Mail::fake();
        $moderator = User::factory()->for(Role::factory()->moderator())->create();
        $reader = User::factory()->for(Role::factory())->create();

        $this->actingAs($moderator)->post(route('articles.store'), [
            'title' => 'Публикация',
            'body' => 'Новость для сайта',
        ])->assertRedirect();

        $article = Article::query()->sole();
        Mail::assertSent(NewArticleMail::class, fn (NewArticleMail $mail) => $mail->hasTo($moderator->email) && $mail->article->is($article));
        Mail::assertNotSent(NewArticleMail::class, fn (NewArticleMail $mail) => $mail->hasTo($reader->email));
    }

    public function test_publication_adds_a_job_for_the_saved_article(): void
    {
        Queue::fake();
        Event::fake([ArticlePublished::class]);
        $moderator = User::factory()->for(Role::factory()->moderator())->create();

        $this->actingAs($moderator)->post(route('articles.store'), [
            'title' => 'Фоновое письмо',
            'body' => 'Почта уходит после публикации',
        ])->assertRedirect();

        $article = Article::query()->sole();
        Queue::assertPushed(SendNewArticleMail::class, fn (SendNewArticleMail $job) => $job->articleId === $article->id);
        Event::assertDispatched(ArticlePublished::class, fn (ArticlePublished $event) => $event->broadcastWith() === [
            'id' => $article->id,
            'title' => $article->title,
            'url' => route('articles.show', $article, absolute: false),
        ]);
    }
}
