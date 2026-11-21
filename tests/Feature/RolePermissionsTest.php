<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_readers_can_comment_but_cannot_create_or_edit_articles(): void
    {
        $reader = User::factory()->for(Role::factory())->create();
        $article = Article::factory()->create();

        $this->actingAs($reader)->get(route('articles.show', $article))
            ->assertOk()->assertDontSeeText('Создать новость');
        $this->post(route('articles.store'), [])->assertForbidden();
        $this->put(route('articles.update', $article), [])->assertForbidden();

        $this->post(route('comments.store', $article), ['body' => 'Мой комментарий'])->assertRedirect();
        $this->assertDatabaseHas('comments', ['article_id' => $article->id, 'user_id' => $reader->id, 'body' => 'Мой комментарий']);
    }

    public function test_another_reader_cannot_change_a_comment_but_a_moderator_can(): void
    {
        $comment = Comment::factory()->create();
        $this->actingAs(User::factory()->create())
            ->put(route('comments.update', [$comment->article, $comment]), ['body' => 'Попытка изменения'])->assertForbidden();

        $this->delete(route('comments.destroy', [$comment->article, $comment]))->assertForbidden();

        $moderator = User::factory()->for(Role::factory()->moderator())->create();
        $this->actingAs($moderator)
            ->delete(route('comments.destroy', [$comment->article, $comment]))->assertRedirect();
        $this->assertModelMissing($comment);
    }
}
