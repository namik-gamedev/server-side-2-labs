<?php

use Illuminate\Support\Facades\Route;

// Главная и "О нас": просто рендерим шаблон
Route::get('/', function () {
    return view('welcome');
})->name('home');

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