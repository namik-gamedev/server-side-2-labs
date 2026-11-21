<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\ArticleView;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ArticleView> */
class ArticleViewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'article_id' => Article::factory(),
            'path' => fn (array $attributes): string => '/articles/'.$attributes['article_id'],
        ];
    }
}
