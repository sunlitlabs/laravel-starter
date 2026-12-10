<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Volt\Volt;
use Sunlit\Foundation\Registration\Registration;
use Sunlit\Foundation\Registration\RegistrationMode;
use Tests\TestCase;

class RegistrationModeTest extends TestCase
{
    use RefreshDatabase;

    private function register(string $email = 'new@example.test'): Testable
    {
        return Volt::test('pages.auth.register')
            ->set('name', 'New Person')
            ->set('email', $email)
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->call('register');
    }

    public function test_a_fresh_install_is_closed(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/')->assertDontSee(route('register'));
    }

    public function test_open_registration_signs_people_straight_in(): void
    {
        app(Registration::class)->setMode(RegistrationMode::Open);

        $this->register()->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
        $this->assertTrue(User::firstWhere('email', 'new@example.test')->isApproved());
    }

    public function test_approval_mode_waits_for_an_admin(): void
    {
        app(Registration::class)->setMode(RegistrationMode::Approval);

        $this->register()->assertRedirect(route('login', absolute: false));

        $this->assertGuest();
        $user = User::firstWhere('email', 'new@example.test');
        $this->assertFalse($user->isApproved());

        Volt::test('pages.auth.login')
            ->set('form.email', 'new@example.test')
            ->set('form.password', 'password')
            ->call('login')
            ->assertHasErrors('form.email');

        $this->assertGuest();
    }
}
