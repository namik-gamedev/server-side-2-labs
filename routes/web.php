<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::resource('articles', ArticleController::class)->except('index');
Route::resource('articles.comments', CommentController::class)->only(['store', 'update', 'destroy'])->scoped()
    ->names(['store' => 'comments.store', 'update' => 'comments.update', 'destroy' => 'comments.destroy']);

// Страница gallery
Route::get('/gallery/{index}', [MainController::class, 'gallery'])->name('gallery');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Контакты: передаём массив данных в шаблон
Route::get('/contacts', function () {
    $contacts = [
        'address' => 'г. Москва, ул. Ленина, д. 1',
        'phone' => '+7 (495) 123-45-67',
        'email' => 'info@example.com',
        'hours' => 'Пн-Пт: 9:00-18:00',
    ];

    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');

// Регистрация
Route::get('/signin', [AuthController::class, 'create'])->name('signin');
Route::post('/signin', [AuthController::class, 'registration'])->name('signin.registration');
