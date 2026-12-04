<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
            ->assertJsonPath('data.comments.0.id', $approved->id)->assertJsonMissing(['body' => $pending->body]);
        $this->patchJson($url, ['title' => 'Обновлено', 'body' => 'Новый текст'], $headers)
            ->assertOk()->assertJsonPath('data.title', 'Обновлено');
        $this->getJson($url, $headers)->assertJsonPath('data.title', 'Обновлено');
        $this->deleteJson($url, [], $headers)->assertNoContent();
        $this->getJson($url, $headers)->assertNotFound();
    }

    public function test_api_article_upload_returns_image_urls_and_delete_removes_the_files(): void
    {
        $disk = Storage::fake('public');
        $moderator = User::factory()->for(Role::factory()->moderator())->create();
        $headers = ['Authorization' => 'Bearer '.$moderator->createToken('test-api')->plainTextToken];

        $response = $this->post('/api/v1/articles', [
            'title' => 'Новость с обложкой из API',
            'body' => 'Текст новости',
            'image' => UploadedFile::fake()->image('cover.png'),
        ], $headers)->assertCreated();

        $article = Article::query()->sole();
        $response->assertJsonPath('data.image_url', asset('storage/'.$article->image_path))
            ->assertJsonPath('data.image_preview_url', asset('storage/'.$article->image_preview_path));
        $disk->assertExists([$article->image_path, $article->image_preview_path]);

        $this->deleteJson('/api/v1/articles/'.$article->id, [], $headers)->assertNoContent();
        $disk->assertMissing([$article->image_path, $article->image_preview_path]);
    }
}
