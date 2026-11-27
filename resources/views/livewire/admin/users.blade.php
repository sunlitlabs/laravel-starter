<?php

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Sunlit\Foundation\Admin\Admins;

new #[Layout('layouts.app')] #[Title('Users')] class extends Component
{
    use WithPagination;

    public string $search = '';

    public ?string $status = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function approve(int $id): void
    {
        $user = User::findOrFail($id);
        $user->approved_at = now();
        $user->save();

        $this->status = __(':name can now sign in.', ['name' => $user->name]);
    }

    public function toggleAdmin(int $id, Admins $admins): void
    {
        $user = User::findOrFail($id);

        if ($user->is_admin && $admins->isLast($user, User::class)) {
            $this->addError('users', __('There must always be at least one admin.'));

            return;
        }

        $user->is_admin = ! $user->is_admin;
        $user->approved_at ??= now();
        $user->save();

        $this->status = $user->is_admin ? __(':name is now an admin.', ['name' => $user->name]) : __(':name is no longer an admin.', ['name' => $user->name]);
    }

    public function delete(int $id): void
    {
        $user = User::findOrFail($id);

        if ($user->is(auth()->user())) {
            $this->addError('users', __('You cannot delete your own account here; use your profile page.'));

            return;
        }

        $user->delete();
        $this->status = __(':name was deleted.', ['name' => $user->name]);
    }

    public function with(): array
    {
        return [
            'users' => User::query()
                ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('email', 'like', "%{$this->search}%")))
                ->orderByRaw('approved_at is null desc')
                ->orderBy('name')
                ->paginate(25),
            'waiting' => User::query()->whereNull('approved_at')->where('is_admin', false)->count(),
        ];
    }
}; ?>

<div class="py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">{{ __('Users') }}</h1>
                @if ($waiting > 0)
                    <p class="text-sm text-amber-700">{{ trans_choice(':count account is waiting for approval.|:count accounts are waiting for approval.', $waiting) }}</p>
                @endif
            </div>
            <x-text-input wire:model.live.debounce.300ms="search" type="search" placeholder="{{ __('Search name or email') }}" class="w-full sm:w-72" />
        </div>

        @if ($status)
            <div class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ $status }}</div>
        @endif
        <x-input-error :messages="$errors->get('users')" />

        <ul class="divide-y divide-gray-100 rounded-lg bg-white shadow-sm">
            @forelse ($users as $user)
                <li wire:key="user-{{ $user->id }}" class="flex flex-wrap items-center gap-3 px-4 py-3">
                    <div class="min-w-0 flex-1">
                        <p class="font-medium text-gray-900 truncate">
                            {{ $user->name }}
                            @if ($user->is_admin)
                                <span class="ms-1 rounded bg-indigo-50 px-1.5 py-0.5 text-xs font-medium text-indigo-700">{{ __('Admin') }}</span>
                            @endif
                            @unless ($user->isApproved())
                                <span class="ms-1 rounded bg-amber-50 px-1.5 py-0.5 text-xs font-medium text-amber-700">{{ __('Waiting') }}</span>
                            @endunless
                        </p>
                        <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
                    </div>
                    <div class="flex gap-2">
                        @unless ($user->isApproved())
                            <x-primary-button type="button" wire:click="approve({{ $user->id }})" class="py-2">{{ __('Approve') }}</x-primary-button>
                        @endunless
                        <x-secondary-button type="button" wire:click="toggleAdmin({{ $user->id }})" class="py-2">
                            {{ $user->is_admin ? __('Remove admin') : __('Make admin') }}
                        </x-secondary-button>
                        @unless ($user->is(auth()->user()))
                            <x-danger-button type="button" wire:click="delete({{ $user->id }})" wire:confirm="{{ __('Delete :name? This cannot be undone.', ['name' => $user->name]) }}" class="py-2">{{ __('Delete') }}</x-danger-button>
                        @endunless
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-sm text-gray-500">{{ __('No users match that search.') }}</li>
            @endforelse
        </ul>

        {{ $users->links() }}
    </div>
</div>
