<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MainController extends Controller
{
    private function getData(): array
    {
        $path = public_path('data/articles.json');

        if (! file_exists($path)) {
            return [];
        }

        $json = file_get_contents($path);

        return json_decode($json, true) ?? [];
    }

    public function index(): View
    {
        return view('welcome', ['items' => $this->getData()]);
    }

    public function gallery(string $index): View
    {
        $items = $this->getData();

        if (! isset($items[$index])) {
            abort(404);
        }

        return view('gallery', ['item' => $items[$index]]);
    }
}
