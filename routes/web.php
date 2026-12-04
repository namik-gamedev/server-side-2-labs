<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\RecordArticleView;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/news', [ArticleController::class, 'index'])->name('articles.index');
Route::resource('articles', ArticleController::class)->except(['index', 'show'])->middleware('auth:sanctum');
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->middleware(['auth:sanctum', RecordArticleView::class])->name('articles.show');
Route::middleware('auth:sanctum')->scopeBindings()->group(function () {
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::put('/articles/{article}/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/articles/{article}/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

Route::get('/articles/{article}/image', [ArticleController::class, 'image'])->name('articles.image');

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

Route::middleware('guest')->group(function () {
    Route::get('/signin', [AuthController::class, 'create'])->name('signin');
    Route::post('/signin', [AuthController::class, 'registration'])->name('signin.registration');
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth:sanctum', 'can:moderate-comments'])->prefix('moderation')->name('moderation.')->group(function () {
    Route::get('/comments', [ModerationController::class, 'index'])->name('index');
    Route::patch('/comments/{comment}', [ModerationController::class, 'approve'])->name('approve');
    Route::delete('/comments/{comment}', [ModerationController::class, 'reject'])->name('reject');
});

Route::post('/notifications/{notification}/open', [NotificationController::class, 'open'])
    ->whereUuid('notification')->middleware('auth:sanctum')->name('notifications.open');
