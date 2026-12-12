<?php

use App\Models\User;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Sunlit\Foundation\Invitations\InvitationException;
use Sunlit\Foundation\Invitations\Invitations;
use Sunlit\Foundation\Invitations\Signup;
use Sunlit\Foundation\Sms\ConsentSource;
use Sunlit\Foundation\Sms\PhoneNumber;
use Sunlit\Foundation\Sms\Sms;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $phone = '';
    public bool $sms_opt_in = false;

    public function mount(Signup $signup, Invitations $invitations): void
    {
        abort_unless($signup->allowed(), 404);

        // What their invitation already says about them.
        if ($invitation = $invitations->waiting()) {
            $this->name = $invitation->name ?? '';
            $this->email = $invitation->email ?? '';
            $this->phone = $invitation->phone ?? '';
        }
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(Signup $signup, Sms $sms): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:30', 'required_if_accepted:sms_opt_in', function (string $attribute, mixed $value, \Closure $fail): void {
                if (filled($value) && PhoneNumber::normalize($value) === null) {
                    $fail(__('That does not look like a mobile number. Use 10 digits, or start with + and the country code.'));
                }
            }],
            'sms_opt_in' => ['boolean'],
        ], ['phone.required_if_accepted' => __('Enter your mobile number to get texts.')]);

        abort_unless($signup->allowed(), 404);

        try {
            $result = $signup->register($validated);
        } catch (InvitationException $e) {
            $this->addError('email', $e->getMessage());

            return;
        }

        // Opted in: one text asks them to reply YES. Nothing else is texted until they do.
        if ($this->sms_opt_in && config('foundation.sms.routes')) {
            $sms->requestConsent($result->user->phone, ConsentSource::Registration, owner: $result->user);
        }

        if (! $result->approved) {
            session()->flash('status', __('Thanks! An administrator will approve your account, then you can sign in.'));
            $this->redirect(route('login', absolute: false), navigate: true);

            return;
        }

        $this->redirect($result->url, navigate: true);
    }
}; ?>

<div>
    <x-foundation::invite-banner />

    <form wire:submit="register">
        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" name="name" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input wire:model="password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        @if (config('foundation.sms.routes'))
            <!-- Optional text messages (double opt-in: the box starts unchecked) -->
            <div class="mt-4">
                <x-input-label for="phone" :value="__('Mobile number (optional)')" />
                <x-text-input wire:model="phone" id="phone" class="block mt-1 w-full" type="tel" name="phone" autocomplete="tel" placeholder="555 123 4567" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                <label for="sms_opt_in" class="mt-3 flex items-start gap-2 text-xs text-gray-600">
                    <input wire:model="sms_opt_in" id="sms_opt_in" type="checkbox" name="sms_opt_in" class="mt-0.5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <x-foundation::sms-disclosure />
                </label>
            </div>
        @endif

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}" wire:navigate>
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</div>
