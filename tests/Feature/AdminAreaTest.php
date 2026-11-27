<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Sunlit\Foundation\Registration\RegistrationMode;
use Tests\TestCase;

class AdminAreaTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_see_the_admin_area(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/users')->assertNotFound();
        $this->actingAs(User::factory()->admin()->create())->get('/admin/users')->assertOk()->assertSeeVolt('admin.users');
        $this->get('/admin/settings')->assertOk();
    }

    public function test_admins_approve_accounts_and_change_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $waiting = User::factory()->unapproved()->create();
        $member = User::factory()->create();

        $this->actingAs($admin);

        Volt::test('admin.users')->call('approve', $waiting->id)->assertSee('can now sign in');
        $this->assertTrue($waiting->fresh()->isApproved());

        Volt::test('admin.users')->call('toggleAdmin', $member->id);
        $this->assertTrue($member->fresh()->isAdmin());
    }

    public function test_the_last_admin_cannot_be_demoted_and_admins_cannot_delete_themselves(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Volt::test('admin.users')->call('toggleAdmin', $admin->id)->assertHasErrors('users');
        Volt::test('admin.users')->call('delete', $admin->id)->assertHasErrors('users');

        $this->assertTrue($admin->fresh()->isAdmin());
    }

    public function test_admins_change_site_settings(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Volt::test('admin.settings')
            ->set('site_name', 'Renamed')
            ->set('registration_mode', 'open')
            ->call('save')
            ->assertSee('Saved.');

        $this->assertSame('Renamed', Site::name());
        $this->assertSame(RegistrationMode::Open, Site::registrationMode());
    }

    public function test_settings_reject_modes_the_app_does_not_offer(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Volt::test('admin.settings')->set('registration_mode', 'invite')->call('save')->assertHasErrors('registration_mode');
    }
}
