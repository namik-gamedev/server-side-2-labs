<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeworkCommentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_comments_can_be_created_read_updated_and_deleted(): void
    {
        $article = Article::factory()->create();

        $this->post(route('comments.store', $article), [])->assertSessionHasErrors('body');
        $this->assertDatabaseEmpty('comments');
        $this->post(route('comments.store', $article), ['body' => 'Первый комментарий'])
            ->assertRedirect(route('articles.show', $article));
        $comment = $article->comments()->sole();
        $this->get(route('articles.show', $article))->assertSeeText('Первый комментарий');

        $this->put(route('comments.update', [$article, $comment]), ['body' => 'Обновлённый текст'])->assertRedirect();
        $this->get(route('articles.show', $article))->assertSeeText('Обновлённый текст')->assertDontSeeText('Первый комментарий');

        $this->delete(route('comments.destroy', [$article, $comment]))->assertRedirect();
        $this->assertModelMissing($comment);
    }

    public function test_comments_are_scoped_to_the_article_and_deleted_with_it(): void
    {
        $comment = Comment::factory()->create();
        $other = Article::factory()->create();

        $this->delete(route('comments.destroy', [$other, $comment]))->assertNotFound();
        $this->assertModelExists($comment);

        $this->delete(route('articles.destroy', $comment->article))->assertRedirect();
        $this->assertModelMissing($comment);
    }
}
