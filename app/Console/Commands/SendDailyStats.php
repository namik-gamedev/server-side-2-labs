<?php

namespace App\Console\Commands;

use App\Mail\DailySiteStatsMail;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyStats extends Command
{
    protected $signature = 'svr:send-daily-stats';

    protected $description = 'Отправить модераторам статистику сайта за текущий день';

    public function handle(): int
    {
        $day = now()->startOfDay();
        $end = $day->copy()->addDay();
        $views = ArticleView::query()->where('created_at', '>=', $day)->where('created_at', '<', $end)->count();
        $comments = Comment::query()->where('created_at', '>=', $day)->where('created_at', '<', $end)->count();

        User::query()->moderators()->eachById(
            fn (User $moderator) => Mail::to($moderator->email)
                ->send(new DailySiteStatsMail($day->toDateString(), $views, $comments)),
        );

        $this->info("Статистика за {$day->toDateString()}. Просмотры: {$views}. Комментарии: {$comments}.");

        return self::SUCCESS;
    }
}
