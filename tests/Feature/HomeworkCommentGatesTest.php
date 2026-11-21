<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeworkCommentGatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_reader_is_recorded_as_the_author_and_can_manage_their_own_comment(): void
    {
        $reader = User::factory()->for(Role::factory())->create();
        $moderator = User::factory()->for(Role::factory()->moderator())->create();
        $article = Article::factory()->create();

        $this->actingAs($reader)->get(route('home'))->assertOk()->assertSeeText($article->title);
        $this->get(route('articles.show', $article))->assertOk()->assertSeeText('Новый комментарий');

        $this->post(route('comments.store', $article), ['body' => 'Комментарий автора', 'user_id' => $moderator->id])
            ->assertRedirect(route('articles.show', $article));
        $comment = $article->comments()->sole();
        $this->assertSame($reader->id, $comment->user_id);

        $this->get(route('articles.show', $article))
            ->assertSeeText($reader->name)->assertSeeText('Редактировать комментарий');
        $this->put(route('comments.update', [$article, $comment]), ['body' => 'Исправлено автором'])
            ->assertRedirect(route('articles.show', $article));
        $this->assertDatabaseHas('comments', ['id' => $comment->id, 'body' => 'Исправлено автором']);

        $this->delete(route('comments.destroy', [$article, $comment]))->assertRedirect();
        $this->assertModelMissing($comment);
    }

    public function test_another_reader_sees_the_comment_but_not_its_controls(): void
    {
        $comment = Comment::factory()->create();
        $reader = User::factory()->create();

        $this->actingAs($reader)->get(route('articles.show', $comment->article))
            ->assertSeeText($comment->body)
            ->assertDontSeeText('Редактировать комментарий')
            ->assertDontSeeText('Удалить комментарий');

        $this->put(route('comments.update', [$comment->article, $comment]), ['body' => 'Чужая правка'])
            ->assertForbidden();
        $this->delete(route('comments.destroy', [$comment->article, $comment]))->assertForbidden();
        $this->assertSame($comment->body, $comment->fresh()->body);
    }
}
