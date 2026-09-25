<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    // Отдаёт страницу с формой
    public function create()
    {
        return view('auth.signin');
    }

    // Валидирует данные и возвращает JSON-ответ
    public function registration(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Пользователь успешно зарегистрирован',
            'data' => [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ],
        ]);
    }
}