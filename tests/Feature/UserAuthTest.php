<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAuthTest extends TestCase
{
    use RefreshDatabase;

    // ── Registration ──────────────────────────────────────────────────────────

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get(route('register'))
            ->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $this->post(route('register'), [
            'name'                  => 'Jane Doe',
            'email'                 => 'jane@example.com',
            'password'              => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
        ]);

        $this->assertAuthenticated();
    }

    public function test_registration_requires_unique_email(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->post(route('register'), [
            'name'                  => 'Another User',
            'email'                 => 'existing@example.com',
            'password'              => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('email');
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $this->post(route('register'), [
            'name'                  => 'Test User',
            'email'                 => 'test@example.com',
            'password'              => 'password',
            'password_confirmation' => 'wrong',
        ])->assertSessionHasErrors('password');
    }

    // ── Login ─────────────────────────────────────────────────────────────────

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get(route('login'))
            ->assertStatus(200);
    }

    public function test_users_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), [
            'email'    => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_redirected_to_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post(route('login'), [
            'email'    => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.users.index'));
    }

    public function test_users_cannot_login_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), [
            'email'    => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_blocked_users_cannot_login(): void
    {
        $user = User::factory()->blocked()->create();

        $this->post(route('login'), [
            'email'    => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
