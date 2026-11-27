<?php

use App\Models\User;
use App\Support\Site;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Sunlit\Foundation\Registration\RegistrationMode;
use Sunlit\Foundation\Setup\SetupState;

new #[Layout('layouts.guest')] class extends Component
{
    public string $site_name = '';

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $registration_mode = 'closed';

    public function mount(): void
    {
        $this->site_name = config('app.name');
    }

    /**
     * Create the first admin, save the site settings, sign in.
     */
    public function finish(SetupState $setup): void
    {
        abort_if($setup->isComplete(), 404);

        $validated = $this->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'registration_mode' => ['required', Rule::in(array_map(fn (RegistrationMode $m) => $m->value, Site::REGISTRATION_MODES))],
        ]);

        $admin = DB::transaction(function () use ($validated): User {
            // Re-check inside the transaction: the first admin wins.
            abort_if(User::query()->where('is_admin', true)->exists(), 404);

            $admin = new User(['name' => $validated['name'], 'email' => $validated['email'], 'password' => $validated['password']]);
            $admin->is_admin = true;
            $admin->approved_at = now();
            $admin->email_verified_at = now();
            $admin->save();

            Site::set(Site::NAME, $validated['site_name']);
            Site::set(Site::REGISTRATION, $validated['registration_mode']);

            return $admin;
        });

        $setup->markComplete();
        Auth::login($admin);
        session()->regenerate();

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <h1 class="text-lg font-semibold text-gray-900">{{ __('Welcome! Let\'s set things up') }}</h1>
    <p class="mt-1 mb-6 text-sm text-gray-600">{{ __('Create the first administrator account. This page disappears once it exists.') }}</p>

    <form wire:submit="finish" class="space-y-4">
        <div>
            <x-input-label for="site_name" :value="__('Site name')" />
            <x-text-input wire:model="site_name" id="site_name" class="block mt-1 w-full" type="text" required autofocus />
            <x-input-error :messages="$errors->get('site_name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Your name')" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm password')" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full" type="password" required autocomplete="new-password" />
        </div>

        <div>
            <x-input-label for="registration_mode" :value="__('Who may create an account?')" />
            <select wire:model="registration_mode" id="registration_mode" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @foreach (\App\Support\Site::REGISTRATION_MODES as $mode)
                    <option value="{{ $mode->value }}">{{ $mode->label() }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-gray-500">{{ __('You can change this later in Admin → Settings.') }}</p>
            <x-input-error :messages="$errors->get('registration_mode')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center py-3">{{ __('Create admin and finish') }}</x-primary-button>
    </form>
</div>
