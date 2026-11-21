<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $reader = Role::query()->firstOrCreate(['name' => Role::READER]);
        $moderatorRole = Role::query()->firstOrCreate(['name' => Role::MODERATOR]);

        User::query()->whereNull('role_id')->update(['role_id' => $reader->id]);
        $email = config('svr.moderator_email');
        $password = config('svr.moderator_password');

        if (filled($email) && filled($password)) {
            $moderator = User::query()->firstOrCreate(
                ['email' => Str::lower($email)],
                ['name' => 'Модератор', 'password' => $password],
            );
            $moderator->role()->associate($moderatorRole)->save();
        }
    }
}
