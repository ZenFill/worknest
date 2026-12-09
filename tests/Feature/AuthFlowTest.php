<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_register_pages_render_correct_initial_mode(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-initial-mode="login"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('data-initial-mode="register"', false);
    }

    public function test_guest_can_register_and_logout(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Dimas Pratama',
            'email' => 'dimas@worknest.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('spaces.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'dimas@worknest.test',
            'role' => 'member',
        ]);

        $this->post(route('logout'))->assertRedirect(route('spaces.index'));
        $this->assertGuest();
    }

    public function test_login_rejects_wrong_password_and_redirects_admin_to_dashboard(): void
    {
        User::factory()->create([
            'email' => 'boss@worknest.test',
            'password' => Hash::make('correct-pass'),
            'role' => 'admin',
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'boss@worknest.test',
            'password' => 'wrong-pass',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => 'boss@worknest.test',
            'password' => 'correct-pass',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_is_rate_limited_after_repeated_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'ratelimit@worknest.test',
            'password' => Hash::make('correct-pass'),
            'role' => 'member',
        ]);

        for ($i = 0; $i < 6; $i++) {
            $this->post(route('login.attempt'), [
                'email' => 'ratelimit@worknest.test',
                'password' => 'wrong-pass',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.attempt'), [
            'email' => 'ratelimit@worknest.test',
            'password' => 'wrong-pass',
        ])->assertTooManyRequests();
    }
}
