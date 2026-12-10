<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Sunlit\Foundation\Registration\Registration;
use Sunlit\Foundation\Registration\RegistrationMode;
use Tests\TestCase;

class AdminAreaTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_see_the_admin_area(): void
    {
        $pages = [route('foundation.admin'), route('foundation.admin.users'), route('foundation.admin.site')];

        $this->get(route('foundation.admin'))->assertRedirect('/login');
        $this->actingAs(User::factory()->create());

        foreach ($pages as $page) {
            $this->get($page)->assertNotFound();
        }

        $this->actingAs(User::factory()->admin()->create());

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_the_menu_links_admins_to_the_admin_area(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get(route('dashboard'))->assertSee(route('foundation.admin'));
        $this->actingAs(User::factory()->create())->get(route('dashboard'))->assertDontSee(route('foundation.admin'));
    }

    public function test_admins_approve_a_waiting_account_on_the_people_page(): void
    {
        $waiting = User::factory()->unapproved()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('foundation.admin.users.approve', $waiting))
            ->assertRedirect();

        $this->assertTrue($waiting->fresh()->isApproved());
    }

    public function test_admins_change_the_site_name_and_sign_up_mode(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('foundation.admin.site.save'), ['site_name' => 'Renamed', 'registration_mode' => 'open'])
            ->assertRedirect(route('foundation.admin.site'));

        $this->assertSame('Renamed', app(Registration::class)->name());
        $this->assertSame(RegistrationMode::Open, app(Registration::class)->mode());
    }

    public function test_sign_up_modes_the_app_does_not_offer_are_refused(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('foundation.admin.site.save'), ['site_name' => 'X', 'registration_mode' => 'invite'])
            ->assertSessionHasErrors('registration_mode');
    }
}
