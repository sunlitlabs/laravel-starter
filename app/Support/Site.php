<?php

namespace App\Support;

use Sunlit\Foundation\Registration\RegistrationMode;
use Sunlit\Foundation\Settings\SettingsStore;

/**
 * Install-wide settings an admin changes at runtime, stored through sunlitlabs/foundation's
 * SettingsStore (the settings table). Typed helpers live here; storage is the package's.
 */
final class Site
{
    public const NAME = 'site.name';

    public const REGISTRATION = 'registration.mode';

    /** Modes this app offers (invitations are not built yet, so invite-only is not offered). */
    public const REGISTRATION_MODES = [RegistrationMode::Open, RegistrationMode::Approval, RegistrationMode::Closed];

    public static function name(): string
    {
        return (string) self::store()->get(self::NAME, config('app.name'));
    }

    /**
     * A fresh install is closed, so a public deployment never takes sign-ups by accident.
     * A stored mode this app does not offer counts as closed.
     */
    public static function registrationMode(): RegistrationMode
    {
        $mode = RegistrationMode::tryFrom((string) self::store()->get(self::REGISTRATION));

        return in_array($mode, self::REGISTRATION_MODES, true) ? $mode : RegistrationMode::Closed;
    }

    public static function registrationOpen(): bool
    {
        return self::registrationMode() !== RegistrationMode::Closed;
    }

    public static function set(string $key, mixed $value): void
    {
        self::store()->set($key, $value);
    }

    private static function store(): SettingsStore
    {
        return app(SettingsStore::class);
    }
}
