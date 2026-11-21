<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::query()->latest('id')->get();

        return view('welcome', ['articles' => $articles]);
    }
}
