<?php

namespace App\Actions;

use App\Models\Role;
use App\Models\User;

class RegisterUser
{
    /** @param array{name: string, email: string, password: string} $attributes */
    public function __invoke(array $attributes): User
    {
        $user = new User($attributes);
        $user->role()->associate(Role::query()->where('name', Role::READER)->first());
        $user->save();

        return $user;
    }
}
