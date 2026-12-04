<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_publishing_stores_the_original_and_a_smaller_preview(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->for(Role::factory()->moderator())->create());
        $original = UploadedFile::fake()->image('cover.jpg', 1600, 900);

        $this->post(route('articles.store'), [
            'title' => 'Статья с обложкой',
            'body' => 'Текст новости',
            'image' => $original,
        ])->assertRedirect();

        $article = Article::query()->sole();
        $disk->assertExists([$article->image_path, $article->image_preview_path]);
        $this->assertSame($original->get(), $disk->get($article->image_path));
        $preview = getimagesize($disk->path($article->image_preview_path));
        $this->assertSame(960, $preview[0]);
        $this->assertSame(540, $preview[1]);
        $this->assertSame('image/webp', $preview['mime']);

        $this->get(route('articles.index'))->assertOk()
            ->assertSee(asset('storage/'.$article->image_preview_path))
            ->assertSee(route('articles.image', $article))
            ->assertDontSee(asset('storage/'.$article->image_path));
    }

    public function test_guests_can_open_the_full_image_of_an_article_without_an_upload(): void
    {
        $article = Article::factory()->create();

        $this->get(route('articles.index'))->assertOk()
            ->assertSee($article->imageUrl(preview: true))
            ->assertSee(route('articles.image', $article));
        $this->get(route('articles.image', ['article' => $article, 'page' => 2]))->assertOk()
            ->assertSee($article->imageUrl())
            ->assertDontSee($article->imageUrl(preview: true))
            ->assertSeeText('К новостям')
            ->assertSee(route('articles.index', ['page' => 2]));
    }

    public function test_updating_the_text_keeps_the_image_replacing_removes_old_files_and_deletion_cleans_up(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->for(Role::factory()->moderator())->create());
        $article = Article::factory()->create([
            'image_path' => 'articles/old.jpg',
            'image_preview_path' => 'articles/old-preview.webp',
        ]);
        $oldPaths = [$article->image_path, $article->image_preview_path];
        foreach ($oldPaths as $path) {
            $disk->put($path, 'previous image');
        }

        $this->put(route('articles.update', $article), [
            'title' => 'Новый заголовок',
            'body' => $article->body,
        ])->assertRedirect(route('articles.show', $article));
        $article->refresh();
        $this->assertSame($oldPaths, [$article->image_path, $article->image_preview_path]);
        $disk->assertExists($oldPaths);

        $this->post(route('articles.update', $article), [
            '_method' => 'PUT',
            'title' => $article->title,
            'body' => $article->body,
            'image' => UploadedFile::fake()->image('new.png', 240, 160),
        ])->assertRedirect(route('articles.show', $article));
        $article->refresh();
        $newPaths = [$article->image_path, $article->image_preview_path];
        $disk->assertMissing($oldPaths);
        $disk->assertExists($newPaths);
        $this->get(route('articles.show', $article))->assertOk()
            ->assertSee(asset('storage/'.$article->image_preview_path))
            ->assertSee(route('articles.image', ['article' => $article, 'from' => 'article']));

        $this->delete(route('articles.destroy', $article))->assertRedirect(route('articles.index'));
        $disk->assertMissing($newPaths);
    }

    public function test_an_invalid_upload_is_rejected_without_creating_an_article(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->for(Role::factory()->moderator())->create());

        $this->post(route('articles.store'), [
            'title' => 'Статья с документом',
            'body' => 'Текст новости',
            'image' => UploadedFile::fake()->create('document.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors(['image' => 'Выберите изображение в формате JPG, PNG или WebP.']);

        $this->assertDatabaseEmpty('articles');
        $disk->assertDirectoryEmpty('articles');
    }
}
