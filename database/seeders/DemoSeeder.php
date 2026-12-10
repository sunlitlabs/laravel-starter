<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Sunlit\Foundation\Registration\Registration;
use Sunlit\Foundation\Registration\RegistrationMode;

/**
 * Demo data: php artisan migrate:fresh --seed --seeder=DemoSeeder
 * Accounts (password "password"): admin@example.test, member@example.test, waiting@example.test.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create(['name' => 'Ada Admin', 'email' => 'admin@example.test']);
        User::factory()->create(['name' => 'Max Member', 'email' => 'member@example.test']);
        User::factory()->unapproved()->create(['name' => 'Wren Waiting', 'email' => 'waiting@example.test']);

        app(Registration::class)->setName('Starter Demo');
        app(Registration::class)->setMode(RegistrationMode::Approval);
    }
}
