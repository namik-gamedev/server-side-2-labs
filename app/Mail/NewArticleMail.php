<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Mail\Mailable;

class NewArticleMail extends Mailable
{
    public function __construct(public Article $article) {}

    public function build(): self
    {
        return $this->subject('Опубликована новость')->view('mail.new-article');
    }
}
