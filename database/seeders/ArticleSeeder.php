<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        if (Article::query()->doesntExist()) {
            Article::factory()->count(24)->create();
        }
    }
}
