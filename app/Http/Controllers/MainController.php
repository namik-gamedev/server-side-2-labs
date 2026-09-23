<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    // Чтение данных из json-файла
    private function getData(): array
    {
        $path = public_path('data/articles.json');

        if (!file_exists($path)) {
            return [];
        }

        $json = file_get_contents($path);

        return json_decode($json, true) ?? [];
    }

    // Главная страница: список данных
    public function index()
    {
        $items = $this->getData();

        return view('welcome', ['items' => $items]);
    }

    // Страница gallery: показывает full_image для выбранного элемента
    public function gallery($index)
    {
        $items = $this->getData();

        if (!isset($items[$index])) {
            abort(404);
        }

        return view('gallery', ['item' => $items[$index]]);
    }
}