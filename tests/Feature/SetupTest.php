<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Sunlit\Foundation\Registration\Registration;
use Sunlit\Foundation\Registration\RegistrationMode;
use Sunlit\Foundation\Setup\SetupState;
use Tests\TestCase;

class SetupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(SetupState::class)->reset();
    }

    public function test_every_page_goes_to_setup_on_a_fresh_install(): void
    {
        $this->get('/')->assertRedirect('/setup');
        $this->get('/login')->assertRedirect('/setup');
        $this->get('/setup')->assertOk()->assertSee('Site name');
        $this->get('/up')->assertOk();
    }

    public function test_the_wizard_creates_the_first_admin_and_settings(): void
    {
        $this->post(route('foundation.setup.store'), [
            'site_name' => 'Acme',
            'name' => 'Ada',
            'email' => 'ada@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'registration_mode' => 'approval',
        ])->assertRedirect(route('dashboard', absolute: false));

        $admin = User::firstWhere('email', 'ada@example.test');
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->isApproved());
        $this->assertAuthenticatedAs($admin);
        $this->assertSame('Acme', app(Registration::class)->name());
        $this->assertSame(RegistrationMode::Approval, app(Registration::class)->mode());
    }

    public function test_setup_is_gone_once_an_admin_exists(): void
    {
        User::factory()->admin()->create();

        $this->get('/setup')->assertNotFound();
        $this->get('/')->assertOk();
    }
}
