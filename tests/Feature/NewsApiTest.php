<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class NewsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_login_and_logout_issue_and_revoke_a_real_bearer_token(): void
    {
        $moderatorRole = Role::factory()->moderator()->create();
        $readerRole = Role::factory()->create();
        $credentials = ['email' => 'reader@example.test', 'password' => 'reader-password'];

        $this->getJson('/api/v1/articles')->assertUnauthorized();
        $this->postJson('/api/v1/register', $credentials + [
            'name' => 'Читатель API',
            'password_confirmation' => $credentials['password'],
            'role_id' => $moderatorRole->id,
        ])->assertCreated()->assertJsonMissingPath('user.password');
        $this->assertDatabaseHas('users', ['email' => $credentials['email'], 'role_id' => $readerRole->id]);

        $token = $this->postJson('/api/v1/login', $credentials)
            ->assertOk()->assertJsonPath('token_type', 'Bearer')->json('token');
        $headers = ['Authorization' => 'Bearer '.$token];

        $this->getJson('/api/v1/articles', $headers)->assertOk()->assertJsonStructure(['data', 'links', 'meta']);
        $this->postJson('/api/v1/articles', [], $headers)->assertForbidden();
        $this->postJson('/api/v1/logout', [], $headers)->assertNoContent();
        $this->assertDatabaseEmpty('personal_access_tokens');

        Auth::forgetGuards();
        $this->getJson('/api/v1/articles', $headers)->assertUnauthorized();
    }

    public function test_a_moderator_can_manage_articles_using_json(): void
    {
        $moderator = User::factory()->for(Role::factory()->moderator())->create();
        $headers = ['Authorization' => 'Bearer '.$moderator->createToken('test-api')->plainTextToken];

        $this->postJson('/api/v1/articles', [], $headers)
            ->assertUnprocessable()->assertJsonValidationErrors(['title', 'body']);

        $id = $this->postJson('/api/v1/articles', ['title' => 'API-новость', 'body' => 'Текст'], $headers)
            ->assertCreated()->assertJsonPath('data.title', 'API-новость')->json('data.id');
        $url = '/api/v1/articles/'.$id;
        $article = Article::query()->findOrFail($id);
        $approved = Comment::factory()->for($article)->create(['approved_at' => now()]);
        $pending = Comment::factory()->for($article)->create();

        $this->getJson($url, $headers)->assertOk()
            ->assertJsonPath('data.comments.0.id', $approved->id)
            ->assertJsonMissingPath('data.image_url')
            ->assertJsonMissingPath('data.image_preview_url')
            ->assertJsonMissing(['body' => $pending->body]);
        $this->patchJson($url, ['title' => 'Обновлено', 'body' => 'Новый текст'], $headers)
            ->assertOk()->assertJsonPath('data.title', 'Обновлено');
        $this->getJson($url, $headers)->assertJsonPath('data.title', 'Обновлено');
        $this->deleteJson($url, [], $headers)->assertNoContent();
        $this->getJson($url, $headers)->assertNotFound();
    }

    public function test_api_changes_refresh_cached_news_on_the_site_and_in_the_api(): void
    {
        $moderator = User::factory()->for(Role::factory()->moderator())->create();
        $headers = ['Authorization' => 'Bearer '.$moderator->createToken('cache-test')->plainTextToken];
        $apiList = '/api/v1/articles';
        $webList = route('articles.index');

        $this->get($webList)->assertOk()->assertSeeText('Новостей пока нет.');
        $this->getJson($apiList, $headers)->assertOk()->assertJsonCount(0, 'data');

        $id = $this->postJson($apiList, ['title' => 'Новая статья', 'body' => 'Начальный текст'], $headers)
            ->assertCreated()->json('data.id');
        $apiDetail = $apiList.'/'.$id;
        $webDetail = route('articles.show', $id);

        $this->get($webList)->assertOk()->assertSeeText('Новая статья');
        $this->getJson($apiList, $headers)->assertOk()->assertJsonPath('data.0.title', 'Новая статья');
        $this->getJson($apiDetail, $headers)->assertOk()->assertJsonPath('data.body', 'Начальный текст');
        $this->get($webDetail, $headers)->assertOk()->assertSeeText('Начальный текст');

        $this->patchJson($apiDetail, ['title' => 'Обновлённая статья', 'body' => 'Обновлённый текст'], $headers)
            ->assertOk();

        $this->get($webList)->assertOk()->assertSeeText('Обновлённая статья');
        $this->getJson($apiList, $headers)->assertOk()->assertJsonPath('data.0.title', 'Обновлённая статья');
        $this->get($webDetail, $headers)->assertOk()->assertSeeText('Обновлённый текст');
        $this->getJson($apiDetail, $headers)->assertOk()->assertJsonPath('data.body', 'Обновлённый текст');

        $this->deleteJson($apiDetail, [], $headers)->assertNoContent();

        $this->get($webList)->assertOk()->assertSeeText('Новостей пока нет.');
        $this->getJson($apiList, $headers)->assertOk()->assertJsonCount(0, 'data');
    }
}
