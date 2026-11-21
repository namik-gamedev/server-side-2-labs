<?php

namespace App\Http\Controllers;

use App\Actions\RegisterUser;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterUserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.signin');
    }

    public function registration(RegisterUserRequest $request, RegisterUser $register): RedirectResponse
    {
        $register($request->validated());

        return redirect()->route('login')->with('status', 'Аккаунт создан. Войдите в систему.');
    }

    public function loginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt($request->validated())) {
            throw ValidationException::withMessages(['email' => 'Неверный email или пароль.']);
        }

        $request->session()->regenerate();
        $token = $request->user()->createToken('web-session');
        $request->session()->put('sanctum_token_id', $token->accessToken->getKey());

        return redirect()->route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        $tokenId = $request->session()->pull('sanctum_token_id');

        if ($tokenId !== null) {
            $request->user()->tokens()->whereKey($tokenId)->delete();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
