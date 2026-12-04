<?php

namespace App\Actions;

use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class PublishArticle
{
    /** @param array{title: string, body: string, image_path?: string, image_preview_path?: string} $attributes */
    public function __invoke(array $attributes): Article
    {
        $article = Article::query()->create($attributes);

        User::query()->moderators()->eachById(
            fn (User $moderator) => Mail::to($moderator->email)->send(new NewArticleMail($article)),
        );

        return $article;
    }
}
