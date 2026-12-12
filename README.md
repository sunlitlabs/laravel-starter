# Sunlit Labs Laravel Starter

The boilerplate for new Sunlit Labs apps. It's a ready-to-run Laravel 13 app with everything the existing apps share, wired through [sunlitlabs/foundation](https://github.com/sunlitlabs/foundation), so fixes to that shared code reach every app on `composer update`.

## What you get

- **Laravel 13 + Livewire 3 + Volt + Tailwind** (Breeze), with PHPUnit tests.
- **First-run setup**: until an admin exists, every page goes to `/setup` (the foundation's page), which creates the first admin, names the site and picks a registration mode. Afterwards `/setup` returns 404.
- **Admin area** (the foundation's, at `/admin/system`): people (add, approve, delete, roles), site name and sign-up mode (Admin → Site), health checks and links to your own admin screens. Levels: System Admin (`users.is_admin`), Admin and Support. Add your own screens with `Admins::link()`. There is no app-level users page to maintain.
- **Registration modes**: closed (default), invite only, open, or open with admin approval, with invitations. Unapproved accounts can't sign in.
- **Install-wide settings** in the database through the foundation `SettingsStore` (`app(Registration::class)` reads the site name and sign-up mode), so they work on hosts with a read-only `.env`.
- **Text messages** with double opt-in (sign-up and profile), plus a privacy policy and SMS terms. See [Text messages](#text-messages).
- **Security headers**, plus **trusted proxies** from `TRUSTED_PROXIES`.
- **Docker**: FrankenPHP image (`deploy/Dockerfile`) with `assets`, `vendor`, `test` and `runtime` stages. Runs as non-root, keeps data in `/data` (SQLite, generated APP_KEY, uploads), and supervises the queue worker and scheduler.
- **Claude Code**: `CLAUDE.md` (Laravel Boost guidelines plus the shared Sunlit Labs block), the Boost MCP server in `.mcp.json`, and the `sunlit-foundation` and `feature-tracker` skills.
- **Dependabot** opens a PR when the foundation releases.

## Start a new app

```bash
gh repo create sunlitlabs/my-app --private --template sunlitlabs/laravel-starter --clone
cd my-app
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate
php artisan serve          # open http://localhost:8000; you land on /setup
```

Then make it yours:

1. Set `APP_NAME` in `.env.example`, the `docker-compose.yml` service name and volume, and `FDN_NAME`/the user name in `deploy/` (search for `app`).
2. Replace this README, and add your app's rules to `CLAUDE.md` *outside* the `sunlitlabs/foundation` block.
3. Ask Claude to *"set up the feature tracker"* to get a claude.ai page where you list features and Claude records progress.

Demo data: `php artisan migrate:fresh --seed --seeder=DemoSeeder` creates `admin@example.test`, `member@example.test` and `waiting@example.test`, all with the password `password`.

## Text messages

Texting is wired in with double opt-in (from `sunlitlabs/foundation`), so a new app can pass carrier review without extra work:

- Sign-up and the profile page have an optional mobile number and an **unchecked** opt-in box with the required disclosure. Ticking it sends one text asking the person to reply YES. Nothing else is texted until they do, and STOP turns texts off.
- `/privacy` and `/sms-terms` are generic pages; set `LEGAL_COMPANY` and `LEGAL_CONTACT_EMAIL`.
- Send texts with `app(Sunlit\Foundation\Sms\Sms::class)->send($user->phone, '...')` or a notification whose `via()` includes `Sunlit\Foundation\Sms\SmsChannel::class`; both skip anyone who hasn't confirmed. `$user->wantsText()` tells you if they have.
- The `log` driver (default) writes texts to the log. For real texts set `SMS_DRIVER=twilio` with `TWILIO_SID`, `TWILIO_TOKEN` and `TWILIO_MESSAGING_SERVICE_SID`, and point Twilio's incoming-message webhook at `POST /sms/inbound`.
- Don't want texts? Set `'sms' => ['routes' => false]` in `config/foundation.php`; the number field and opt-in disappear.

## Docker

```bash
docker compose up -d --build          # http://localhost:8080
docker build -f deploy/Dockerfile --target test -t app-test . && docker run --rm app-test
docker exec <container> sh /app/vendor/sunlitlabs/foundation/docker/artisan foundation:doctor
```

Put a TLS-terminating proxy in front and set `APP_URL` and `TRUSTED_PROXIES`.

## Where things are

| What | Where |
|---|---|
| Admin area, setup, site settings | the foundation (`config/foundation.php` switches them on) |
| Approval check at login | `app/Livewire/Forms/LoginForm.php` |
| Foundation overrides | `config/foundation.php` (only the keys you change) |
| Middleware wiring | `bootstrap/app.php` |
| Text messages | `resources/views/livewire/profile/text-messages.blade.php`, the opt-in on `pages/auth/register.blade.php`, `ReceivesTexts` on `User` |

## Sign-up and invitations

Admin → Site sets who may sign up (closed, invite only, approval or open; closed to start) and who may invite
(admins to start). Invitations are single-use links sent by email or text, or shared any way you like: "Invite
someone" in the menu, or Admin → Invitations. All of it is sunlitlabs/foundation's (`config/foundation.php`).
