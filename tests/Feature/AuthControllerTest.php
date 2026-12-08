<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_hashed_user_with_default_role_and_ignores_submitted_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'New Staff Member',
            'email' => 'staff@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));
        $user = User::where('email', 'staff@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->post(route('register.store'), [
            'name' => 'Duplicate User',
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertSessionHasErrors('email');
    }

    public function test_registration_rejects_invalid_email(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Invalid Email User',
            'email' => 'not-an-email',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertSessionHasErrors('email');
    }

    public function test_registration_requires_name_email_and_password(): void
    {
        $this->post(route('register.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_registration_rejects_mismatched_password_confirmation(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Mismatch User',
            'email' => 'mismatch@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Different123!',
        ])->assertSessionHasErrors('password');
    }

    public function test_login_authenticates_user_and_regenerates_session(): void
    {
        $user = User::factory()->create();
        $session = $this->app['session']->driver();
        $session->start();
        $oldSessionId = $session->getId();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldSessionId, $session->getId());
    }

    public function test_login_rejects_unknown_email_with_generic_error(): void
    {
        $this->post(route('login.store'), [
            'email' => 'unknown@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertSame(
            'These credentials do not match our records.',
            session('errors')->first('email'),
        );
    }

    public function test_login_rejects_incorrect_password(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_logout_invalidates_session_and_regenerates_token(): void
    {
        $this->actingAs(User::factory()->create());
        $session = $this->app['session']->driver();
        $session->start();
        $oldSessionId = $session->getId();
        $oldToken = $session->token();

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertNotSame($oldSessionId, $session->getId());
        $this->assertNotSame($oldToken, $session->token());
        $this->get(route('courses.index'))->assertRedirect(route('login'));
    }

    public function test_navigation_shows_links_for_the_current_authentication_state(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('register'));

        $this->actingAs(User::factory()->create())
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Courses')
            ->assertSee('Students')
            ->assertSee('Log Out')
            ->assertSee('method="POST"', false);
    }
}
