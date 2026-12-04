<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MainController extends Controller
{
    // Чтение данных из json-файла
    private function getData(): array
    {
        $path = public_path('data/articles.json');

        if (! file_exists($path)) {
            return [];
        }

        $json = file_get_contents($path);

        return json_decode($json, true) ?? [];
    }

    // Страница gallery: показывает full_image для выбранного элемента
    public function gallery(string $index): View
    {
        $items = $this->getData();

        if (! isset($items[$index])) {
            abort(404);
        }

        $item = $items[$index];

        return view('gallery', [
            'title' => $item['name'],
            'imageUrl' => asset('images/'.$item['full_image']),
            'backUrl' => route('home'),
            'backLabel' => 'К новостям',
        ]);
    }
}
