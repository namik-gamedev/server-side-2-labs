<?php

namespace App\Http\Middleware;

use App\Models\Article;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordArticleView
{
    /** @param Closure(Request): Response $next */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $article = $request->route('article');

        if ($response->isSuccessful() && $request->isMethod('GET') && $article instanceof Article) {
            $article->views()->create(['path' => '/'.$request->path()]);
        }

        return $response;
    }
}
