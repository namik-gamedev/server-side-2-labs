<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_approved_comments_appear_on_an_article(): void
    {
        $article = Article::factory()->create();
        $reader = User::factory()->create();
        $this->actingAs($reader)->post(route('comments.store', $article), ['body' => 'Этот текст проходит проверку'])
            ->assertSessionHas('status', 'Комментарий ожидает модерации.');
        $pending = Comment::query()->sole();
        $rejected = Comment::factory()->for($article)->create(['body' => 'Будет отклонён']);

        $this->get(route('articles.show', $article))->assertDontSeeText($pending->body);
        $this->patch(route('moderation.approve', $pending))->assertForbidden();

        $moderator = User::factory()->for(Role::factory()->moderator())->create();
        $this->actingAs($moderator)->get(route('moderation.index'))->assertSeeText($pending->body);
        $this->patch(route('moderation.approve', $pending))->assertRedirect();
        $this->delete(route('moderation.reject', $rejected))->assertRedirect();
        $this->assertModelMissing($rejected);

        $this->actingAs($reader)->get(route('articles.show', $article))
            ->assertSeeText($pending->body)->assertDontSeeText($rejected->body);
    }
}
