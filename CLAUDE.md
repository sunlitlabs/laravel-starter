<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.4. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== livewire/core rules ===

# Livewire

- Livewire allows you to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

=== volt/core rules ===

# Livewire Volt

- Single-file Livewire components: PHP logic and Blade templates in one file.
- Always check existing Volt components to determine functional vs class-based style.
- IMPORTANT: Always use `search-docs` tool for version-specific Volt documentation and updated code examples.
- IMPORTANT: Activate `volt-development` every time you're working with a Volt or single-file component-related task.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

# Project rules

App-specific rules go here, between the Boost block and the foundation block. Both blocks are regenerated (`boost:update`, `foundation:sync`), but this section is never touched.

- Starter layout: the foundation provides the setup page, the Admin area (People, Site, roles), `Registration` (site name, sign-up mode, approval) and `HasApproval` on User. Add app admin screens with `Admins::link()`; never build an app users or settings page for those. Registration modes are closed (default), open and approval.

<!-- sunlitlabs/foundation:start (managed by `php artisan foundation:sync`; edit outside this block) -->
# Sunlit Labs baseline (from sunlitlabs/foundation)

This app is built on **sunlitlabs/foundation**, the shared baseline for Sunlit Labs Laravel apps. This block is synced from the package on every `composer update`; put app-specific rules outside it. Where the Laravel Boost guidelines conflict with this block, this block wins.

## Use the foundation before writing shared code

Namespace `Sunlit\Foundation`. Before building anything with no domain words in it, open the `sunlit-foundation` skill: it maps every need to the package class, config key or component, and says how to search `vendor/sunlitlabs/foundation` (`CHANGELOG.md`, `README.md`, `src/`, `resources/views/components`).

Never hand-roll: admin checks, a users/approvals screen, site name or sign-up settings, invitations or join codes, SMS, push and notifications, toasts, feedback or bug forms, MCP tokens or OAuth, trusted proxies, security headers, health checks, Docker entrypoint steps. If the package almost fits, improve it instead of forking.

Rules that are easy to get wrong:
- Check abilities (`@can('admin:tickets.reply')`, `ability:` middleware), never `is_admin` or a role name. Grant or revoke admin with `Admins::grant()`/`revoke()`, never by writing the column.
- "Admin" is linked from the account area at the bottom of the sidebar, above Profile and Log out, with a shield icon, for `@can('admin:panel')`. The Admin area has its own shell and menu (`Admin\AdminMenu`): list an app screen with `Admins::link()` and draw its page in `<x-foundation::admin.shell :title="...">`, never in the app layout, and never build an admin menu of your own. Keys and connections go on Admin > Setup (`SystemSetup::group()`), not in `.env` instructions. Default roles are editable on Admin > Roles.
- MCP has two addresses (`/mcp` personal, `/mcp/system` admin) and sign-in, all switched on Admin > AI access. Never add env vars or config that turn MCP or OAuth on.
- Never call `Notification.requestPermission()` cold; use `<x-foundation::push-prompt />`.
- Texts only through `Sms\Sms` (double opt-in); in the homelab through Switchboard (`SMS_DRIVER=switchboard`).
- Feedback is `foundation.feedback.enabled` plus `<x-foundation::feedback />` in the layout. Never build a contact or bug-report page.

## Living on the foundation

- **Don't edit managed files in the app**: this block, `.claude/skills/{sunlit-foundation,feature-tracker,shared-services}/`, or anything under `vendor/sunlitlabs/foundation`. They are overwritten on the next sync. Change the package, or put app rules outside this block.
- **Customise through the seams**: `config/foundation.php` (only the keys that differ; it deep-merges), resolvers such as `Admins::resolveUsing()`, your own gate or middleware alias (the app's wins), subclasses of the extension classes.
- **Stay current**: merge the Dependabot PR after tests pass, or run `composer update sunlitlabs/foundation`, then read `CHANGELOG.md` for anything to adopt.
- `php artisan foundation:doctor` is the first check when something is off.

## Shared first

If the code you are writing is something another Sunlit app has or will need, use the package version; if a sibling has it, extract it when small, otherwise write it at a clean seam and log a `shared-candidate` issue on `sunlitlabs/foundation` (see the `shared-services` skill). End every task summary with a **Shared:** line (used, extracted, logged, or "nothing new").

## Workflow

- Work on a named branch per chunk (`feature/`, `fix/`, `chore/`, `refactor/`), merge into `dev`, delete the branch. When stable, merge `dev` into `main` and push. Every repo has `dev`; `main` is the only release branch; never create `master`. Do this without being asked.
- Commit and push as the last step of every task, only when tests pass. Never commit `.env`, keys or tokens.
- Ask whether a new repository belongs to `sunlitlabs` or a personal account before `gh repo create`.
- Write and update documentation without being asked, in the same change as the code. This replaces the Boost rule "only create documentation files if explicitly requested".
- Track feature work in the feature-tracker artifact when the app has one (see the `feature-tracker` skill).

## Code conventions

- Laravel 12/13 and PHPUnit (not Pest). Use Artisan generators, give each model a factory, use `#[Fillable]`/`#[Hidden]` attributes.
- Every feature ships with tests. Fake outside HTTP (`Http::fake`); never call real services from tests.
- New capabilities are opt-in (per-tenant modules or plugins), so nobody gets features they did not ask for.
- Placeholders only: `example.test`/`example.com` and the RFC 5737 addresses (192.0.2.x, 198.51.100.x, 203.0.113.x). Never a real person's address, hostname, IP or name in code, tests, seeders or docs.
- Demo data comes from a `DemoSeeder` with `@example.test` users and the password `password`.

## Design

- Mobile-first: phones are a primary device. Real tap targets, no hover-only controls.
- Tailwind with a small token set: one brand colour and a neutral. Use `x-…` components over repeated classes. Empty states give a next action.
- Clarity first, with some character. Page titles, plain labels, toasts for saved/failed (`<x-foundation::toasts />`, `SendsToasts`, `Toast::flash()`), undo where deletes are cheap.
- Check UI changes in a real browser (headless Playwright) before calling them done. PHP tests miss JS errors.

## Environment (the developer's Windows machine)

- PHP and Composer come from Herd: run them from PowerShell, not Git Bash. Docker Desktop is available. Apps without local PHP run tests in their Docker `test` target.
- PowerShell: `Set-Content -Encoding utf8` writes a BOM that breaks PHP (use the Write tool); `>` inside `tinker --execute` becomes a redirect (use a scratch file); `git commit -F -` with a here-string fails (write the message to a file).
- `composer` is a `.bat` that strips `^`: `composer require "pkg:^1.9"` saves an exact `1.9`. To take a foundation release run `composer update sunlitlabs/foundation`; to change a constraint, edit `composer.json` by hand.
- Heredocs with apostrophes and `sed` edits containing PHP namespaces fail silently: use the Edit/Write tools for code.
- Don't use the connected Chrome (Claude in Chrome): it is the developer's work browser. Use headless Playwright.
<!-- sunlitlabs/foundation:end -->
