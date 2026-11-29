<?php

use Livewire\Volt\Component;
use Sunlit\Foundation\Sms\ConsentSource;
use Sunlit\Foundation\Sms\PhoneNumber;
use Sunlit\Foundation\Sms\Sms;

/**
 * The account's mobile number and text message opt-in. Ticking the box sends one text asking the
 * person to reply YES; texts start only after they do. Unticking turns texts off at once.
 */
new class extends Component
{
    public string $phone = '';

    public bool $texts = false;

    public ?string $notice = null;

    public function mount(): void
    {
        $user = auth()->user();
        $this->phone = (string) $user->phone;
        $consent = $user->smsConsent();
        $this->texts = (bool) ($consent?->isConfirmed() || $consent?->isPending());
    }

    public function save(Sms $sms): void
    {
        $this->validate([
            'phone' => ['nullable', 'string', 'max:30', 'required_if_accepted:texts', function (string $attribute, mixed $value, \Closure $fail): void {
                if (filled($value) && PhoneNumber::normalize($value) === null) {
                    $fail(__('That does not look like a mobile number. Use 10 digits, or start with + and the country code.'));
                }
            }],
            'texts' => ['boolean'],
        ], ['phone.required_if_accepted' => __('Enter your mobile number to get texts.')]);

        $user = auth()->user();
        $user->update(['phone' => filled($this->phone) ? $this->phone : null]);
        $consent = $user->smsConsent();

        if ($this->texts) {
            $consent = $sms->requestConsent($user->phone, ConsentSource::Profile, owner: $user);
            $this->notice = $consent?->isConfirmed()
                ? __('Saved. Texts are on.')
                : __('We sent a text to :phone. Reply YES (or tap its link) to turn texts on.', ['phone' => $user->phone]);
        } else {
            if ($consent && ! $consent->isOptedOut()) {
                $sms->optOut($consent, 'web');
            }
            $this->notice = __('Saved. Texts are off.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return ['consent' => auth()->user()->smsConsent()];
    }
}; ?>

<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">{{ __('Text messages') }}</h2>
        <p class="mt-1 text-sm text-gray-600">{{ __('Get account notices and reminders by text as well as email. Optional, and you can stop at any time by replying STOP.') }}</p>
    </header>

    <form wire:submit="save" class="mt-6 space-y-4">
        <div>
            <x-input-label for="profile-phone" :value="__('Mobile number')" />
            <x-text-input wire:model="phone" id="profile-phone" type="tel" class="mt-1 block w-full" autocomplete="tel" placeholder="555 123 4567" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <label for="profile-texts" class="flex items-start gap-2 text-xs text-gray-600">
            <input wire:model="texts" id="profile-texts" type="checkbox" class="mt-0.5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            <x-foundation::sms-disclosure />
        </label>

        @if ($consent)
            <p class="text-sm" data-sms-status="{{ $consent->status->value }}">
                @if ($consent->isConfirmed())
                    <span class="font-medium text-green-700">{{ __('Texts are on') }}</span>
                    <span class="text-gray-500">· {{ __('confirmed :date', ['date' => $consent->confirmed_at?->toFormattedDateString()]) }}</span>
                @elseif ($consent->isPending())
                    <span class="font-medium text-amber-700">{{ __('Waiting for your YES') }}</span>
                    <span class="text-gray-500">· {{ __('reply YES to the text we sent, or save again to resend it.') }}</span>
                @else
                    <span class="text-gray-500">{{ __('Texts are off.') }}</span>
                @endif
            </p>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            @if ($notice)
                <p class="text-sm text-gray-600">{{ $notice }}</p>
            @endif
        </div>
    </form>
</section>
