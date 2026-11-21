<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_persists_a_hashed_password(): void
    {
        $this->post(route('signin.registration'), [
            'name' => 'Читатель',
            'email' => 'reader@example.test',
            'password' => 'reader-password',
            'password_confirmation' => 'reader-password',
        ])->assertRedirect(route('login'));

        $reader = User::query()->where('email', 'reader@example.test')->sole();
        $this->assertNotSame('reader-password', $reader->password);
        $this->assertTrue(Hash::check('reader-password', $reader->password));
        $this->assertGuest();
    }

    public function test_only_the_current_session_token_is_revoked_on_logout(): void
    {
        $user = User::factory()->create();
        $otherToken = $user->createToken('other-device');

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('home'))->assertSessionHas('sanctum_token_id');

        $this->assertAuthenticatedAs($user);
        $this->assertSame(2, $user->tokens()->count());

        $this->post(route('logout'))->assertRedirect(route('home'));

        $this->assertGuest();
        $this->assertSame([$otherToken->accessToken->id], $user->tokens()->pluck('id')->all());
    }

    public function test_a_guest_cannot_open_the_article_editor(): void
    {
        $this->get(route('articles.create'))->assertRedirect(route('login'));
    }
}
