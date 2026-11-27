<?php

use App\Support\Site;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Sunlit\Foundation\Registration\RegistrationMode;

new #[Layout('layouts.app')] #[Title('Settings')] class extends Component
{
    public string $site_name = '';

    public string $registration_mode = '';

    public bool $saved = false;

    public function mount(): void
    {
        $this->site_name = Site::name();
        $this->registration_mode = Site::registrationMode()->value;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'registration_mode' => ['required', Rule::in(array_map(fn (RegistrationMode $m) => $m->value, Site::REGISTRATION_MODES))],
        ]);

        Site::set(Site::NAME, $validated['site_name']);
        Site::set(Site::REGISTRATION, $validated['registration_mode']);

        $this->saved = true;
    }
}; ?>

<div class="py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-xl font-semibold text-gray-900">{{ __('Settings') }}</h1>
        <p class="mb-6 text-sm text-gray-600">{{ __('Install-wide settings. They are stored in the database, so they work on hosts where .env is read-only.') }}</p>

        <form wire:submit="save" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
            <div>
                <x-input-label for="site_name" :value="__('Site name')" />
                <x-text-input wire:model="site_name" id="site_name" class="block mt-1 w-full" type="text" required />
                <x-input-error :messages="$errors->get('site_name')" class="mt-2" />
            </div>

            <fieldset>
                <legend class="block font-medium text-sm text-gray-700">{{ __('Who may create an account?') }}</legend>
                <div class="mt-2 space-y-2">
                    @foreach (\App\Support\Site::REGISTRATION_MODES as $mode)
                        <label class="flex items-center gap-3 rounded-md border border-gray-200 px-3 py-3">
                            <input type="radio" wire:model="registration_mode" value="{{ $mode->value }}" class="text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm text-gray-800">{{ $mode->label() }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('registration_mode')" class="mt-2" />
            </fieldset>

            <div class="flex items-center gap-3">
                <x-primary-button class="py-3">{{ __('Save') }}</x-primary-button>
                @if ($saved)
                    <span class="text-sm text-green-700" role="status">{{ __('Saved.') }}</span>
                @endif
            </div>
        </form>
    </div>
</div>
