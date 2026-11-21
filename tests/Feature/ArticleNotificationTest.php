<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_readers_receive_their_own_notification_and_can_open_it(): void
    {
        $moderator = User::factory()->for(Role::factory()->moderator())->create();
        $reader = User::factory()->for(Role::factory())->create();
        $anotherReader = User::factory()->create();

        $this->actingAs($moderator)->post(route('articles.store'), [
            'title' => 'Уведомление читателю',
            'body' => 'Новая статья',
        ])->assertRedirect();

        $notice = $reader->unreadNotifications()->sole();
        $article = Article::query()->sole();
        $this->assertSame($article->id, $notice->data['article_id']);
        $this->assertTrue($moderator->notifications()->doesntExist());
        $this->assertTrue($anotherReader->unreadNotifications()->exists());

        $this->actingAs($anotherReader)->post(route('notifications.open', $notice->id))->assertNotFound();
        $this->assertNull($notice->fresh()->read_at);

        $this->actingAs($reader)->get(route('home'))->assertSeeText('Уведомления (1)');
        $this->post(route('notifications.open', $notice->id))->assertRedirect(route('articles.show', $article));
        $this->assertNotNull($notice->fresh()->read_at);
        $this->get(route('home'))->assertSeeText('Уведомления (0)');
    }
}
