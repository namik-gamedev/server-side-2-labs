<?php

namespace App\Http\Controllers\Api;

use App\Actions\RegisterUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Auth\SessionGuard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function register(RegisterUserRequest $request, RegisterUser $register): JsonResponse
    {
        $user = $register($request->validated());

        return response()->json(['user' => $user->only(['id', 'name', 'email'])], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        /** @var SessionGuard $guard */
        $guard = Auth::guard('web');

        if (! $guard->validate($request->validated())) {
            throw ValidationException::withMessages(['email' => 'Неверный email или пароль.']);
        }

        /** @var User $user */
        $user = $guard->getLastAttempted();
        $expiresAt = now()->addDay();
        $token = $user->createToken('news-api', expiresAt: $expiresAt);

        return response()->json([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt->toISOString(),
        ]);
    }

    public function logout(Request $request): Response
    {
        $token = $request->user()->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken, 401);
        $token->delete();

        return response()->noContent();
    }
}
