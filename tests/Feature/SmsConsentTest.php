<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Sunlit\Foundation\Registration\Registration;
use Sunlit\Foundation\Registration\RegistrationMode;
use Sunlit\Foundation\Sms\SmsConsent;
use Sunlit\Foundation\Sms\SmsManager;
use Tests\TestCase;

class SmsConsentTest extends TestCase
{
    use RefreshDatabase;

    /** @return list<array{to: string, body: string}> */
    private function texts(): array
    {
        return app(SmsManager::class)->provider()->sent;
    }

    public function test_registering_with_the_box_ticked_sends_one_confirmation_text(): void
    {
        app(Registration::class)->setMode(RegistrationMode::Open);

        $page = Volt::test('pages.auth.register')
            ->set('name', 'Bea')
            ->set('email', 'bea@example.test')
            ->set('password', 'password-123')
            ->set('password_confirmation', 'password-123')
            ->set('sms_opt_in', true)
            ->call('register')
            ->assertHasErrors('phone');

        $page->set('phone', '(555) 010-4455')->call('register')->assertHasNoErrors();

        $user = User::where('email', 'bea@example.test')->firstOrFail();
        $consent = $user->smsConsent();
        $this->assertTrue($consent->isPending());
        $this->assertTrue($consent->owner->is($user));
        $this->assertSame('registration', $consent->source->value);
        $this->assertCount(1, $this->texts());
        $this->assertStringContainsString('Reply YES', $this->texts()[0]['body']);
        $this->assertFalse($user->wantsText());
    }

    public function test_registering_without_the_box_keeps_the_number_and_sends_nothing(): void
    {
        app(Registration::class)->setMode(RegistrationMode::Open);

        Volt::test('pages.auth.register')
            ->set('name', 'Cy')
            ->set('email', 'cy@example.test')
            ->set('password', 'password-123')
            ->set('password_confirmation', 'password-123')
            ->set('phone', '555 010 4456')
            ->call('register')
            ->assertHasNoErrors();

        $this->assertSame('555 010 4456', User::where('email', 'cy@example.test')->value('phone'));
        $this->assertSame(0, SmsConsent::count());
        $this->assertSame([], $this->texts());
    }

    public function test_profile_turns_texts_on_with_a_confirmation_and_off_at_once(): void
    {
        config(['foundation.sms.log.inbound_secret' => 'shh']);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('Text messages');

        Volt::actingAs($user)->test('profile.text-messages')
            ->set('phone', '555-010-7788')
            ->set('texts', true)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Reply YES');

        $this->assertTrue($user->fresh()->smsConsent()->isPending());

        $this->post('/sms/inbound', ['From' => '+15550107788', 'Body' => 'YES'], ['X-Sms-Secret' => 'shh'])->assertOk();
        $this->assertTrue($user->fresh()->wantsText());

        Volt::actingAs($user)->test('profile.text-messages')
            ->assertSet('texts', true)
            ->set('texts', false)
            ->call('save');

        $this->assertTrue($user->fresh()->smsConsent()->isOptedOut());
        $this->assertFalse($user->fresh()->wantsText());
    }

    public function test_privacy_policy_and_sms_terms_are_public_and_linked_from_sign_up(): void
    {
        $this->get('/privacy')->assertOk()->assertSee('Privacy Policy');
        $this->get('/sms-terms')->assertOk()->assertSee('STOP');

        app(Registration::class)->setMode(RegistrationMode::Open);
        $this->get('/register')->assertOk()->assertSee(route('foundation.privacy'));
    }
}
