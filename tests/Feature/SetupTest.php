<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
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
        $this->get('/setup')->assertOk()->assertSeeVolt('pages.setup');
        $this->get('/up')->assertOk();
    }

    public function test_the_wizard_creates_the_first_admin_and_settings(): void
    {
        Volt::test('pages.setup')
            ->set('site_name', 'Acme')
            ->set('name', 'Ada')
            ->set('email', 'ada@example.test')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->set('registration_mode', 'approval')
            ->call('finish')
            ->assertRedirect(route('dashboard', absolute: false));

        $admin = User::firstWhere('email', 'ada@example.test');
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->isApproved());
        $this->assertAuthenticatedAs($admin);
        $this->assertSame('Acme', Site::name());
        $this->assertSame(RegistrationMode::Approval, Site::registrationMode());
    }

    public function test_setup_is_gone_once_an_admin_exists(): void
    {
        User::factory()->admin()->create();

        $this->get('/setup')->assertNotFound();
        $this->get('/')->assertOk();
    }
}
