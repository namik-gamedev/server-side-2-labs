<?php

namespace App\Notifications;

use App\Models\Article;
use App\Models\User;
use Illuminate\Notifications\Notification;

class NewArticleNotification extends Notification
{
    public function __construct(public Article $article) {}

    /** @return list<string> */
    public function via(User $notifiable): array
    {
        return ['database'];
    }

    /** @return array{article_id: int, title: string} */
    public function toDatabase(User $notifiable): array
    {
        return ['article_id' => $this->article->id, 'title' => $this->article->title];
    }
}
