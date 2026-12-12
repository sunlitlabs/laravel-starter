<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Volt\Volt;
use Sunlit\Foundation\Invitations\Invitations;
use Sunlit\Foundation\Registration\Registration;
use Sunlit\Foundation\Registration\RegistrationMode;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    private function register(): Testable
    {
        return Volt::test('pages.auth.register')
            ->set('name', 'New Person')
            ->set('email', 'new@example.test')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->call('register');
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    public function test_an_administrators_invitation_link_opens_sign_up_even_when_closed(): void
    {
        $admin = $this->admin();
        app(Registration::class)->setMode(RegistrationMode::Closed);
        $invitation = app(Invitations::class)->create($admin, ['name' => 'New Person']);

        $this->get($invitation->url())->assertRedirect(route('register'));
        $this->register()->assertHasNoErrors();

        $this->assertAuthenticated();
        $this->assertNotNull($invitation->fresh()->accepted_at);
    }

    public function test_a_new_account_waits_for_approval_and_cannot_log_in_until_then(): void
    {
        $this->admin();
        app(Registration::class)->setMode(RegistrationMode::Approval);

        $this->register()->assertRedirect(route('login', absolute: false));
        $this->assertGuest();

        Volt::test('pages.auth.login')
            ->set('form.email', 'new@example.test')
            ->set('form.password', 'password')
            ->call('login')
            ->assertHasErrors('form.email');
        $this->assertGuest();
    }
}
