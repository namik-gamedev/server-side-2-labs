<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class DailySiteStatsMail extends Mailable
{
    public function __construct(
        public string $day,
        public int $views,
        public int $comments,
    ) {}

    public function build(): self
    {
        return $this->subject('Статистика новостного сайта за '.$this->day)->view('mail.daily-site-stats');
    }
}
