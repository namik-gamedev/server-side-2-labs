<?php

namespace App\Services;

use App\Actions\PublishArticle;
use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class ArticleWriter
{
    public function __construct(
        private ArticleImageStorage $images,
        private PublishArticle $publish,
    ) {}

    /** @param array{title: string, body: string} $fields */
    public function save(array $fields, ?UploadedFile $file = null, ?Article $article = null): Article
    {
        $newImages = $file === null ? [] : $this->images->store($file);

        try {
            if ($article === null) {
                return ($this->publish)($fields + $newImages);
            }

            [$saved, $previousImages] = DB::transaction(function () use ($article, $fields, $newImages) {
                $current = Article::query()->lockForUpdate()->findOrFail($article->getKey());
                $previousImages = $newImages === [] ? [] : $current->only(['image_path', 'image_preview_path']);
                $current->fill($fields + $newImages)->save();

                return [$current, $previousImages];
            }, 3);
        } catch (Throwable $exception) {
            // A listener can fail after the database has already committed.
            if ($newImages !== [] && rescue(
                fn () => Article::query()->where('image_path', $newImages['image_path'])->doesntExist(),
                false,
                report: false,
            )) {
                $this->images->delete($newImages);
            }

            throw $exception;
        }

        $this->images->delete($previousImages);

        return $saved;
    }

    public function delete(Article $article): void
    {
        $previousImages = DB::transaction(function () use ($article) {
            $current = Article::query()->lockForUpdate()->findOrFail($article->getKey());
            $current->delete();

            return $current->only(['image_path', 'image_preview_path']);
        }, 3);

        $this->images->delete($previousImages);
    }
}
