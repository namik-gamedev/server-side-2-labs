<?php

namespace App\Jobs;

use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendNewArticleMail implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $articleId) {}

    public function handle(): void
    {
        $article = Article::query()->find($this->articleId);

        if ($article === null) {
            return;
        }

        User::query()->moderators()->eachById(
            fn (User $moderator) => Mail::to($moderator->email)->send(new NewArticleMail($article)),
        );
    }
}
