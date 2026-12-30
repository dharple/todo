# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with
code in this repository.

## Project Overview

This is a Laravel web app, designed to keep track of a user's open tasks, and
to report on completed tasks.  Each user has their own set of tasks, and their
own set of sections, used to group the tasks.  This is the 3rd iteration of
this project.  It was written in 2007 with no framework, then converted to a
Symfony project, and finally converted to use Laravel.

## Commands

### Setup

```bash
composer install
./artisan key:generate
./artisan migrate
```

### Running

```bash
composer go     # Flush caches and start PHP dev server on localhost:8000
```

### Manage Users

```bash
./artisan user:add      username password
./artisan user:password username
```

### Cleanup Tools

```bash
./artisan items:closed:list
./artisan items:closed:purge
./artisan items:deleted:list
./artisan items:deleted:purge
```

### Database

```bash
./artisan migrate         # Apply migrations
./artisan migrate:fresh   # Drop and recreate database
```

### Dev Tools

```bash
# All of these commands can take one or more filenames or directories on the
# command line, to narrow the scope of their execution

composer phpstan    # Static Analysis
composer phpcs      # Check Code Style
composer phpcbf     # Fix Code Style
composer rector     # Show Opportunities for Automatic Refactoring
composer test       # Run unit tests

# Direct access tools

vendor/bin/rector   # Do Automatic Refactoring
vendor/bin/phpunit --filter <pattern> # Run unit tests matching a given pattern
```

## Tech Stack

- **PHP** 8.3, **Laravel** 13
- **Eloquent ORM** with migrations
- **Blade** templates, **Bootstrap** 5
- **Database**: MySQL, PostgreSQL, or SQLite

## Architecture

**Laravel Controllers**: All pages are handled by controllers in `app/Http/Controllers/`. Routes are defined in `routes/web.php`.

**Authentication**: Laravel's standard `Auth::attempt()` with the `web` guard against `App\Models\User`. The User model overrides `getAuthIdentifierName()` to return `'username'` instead of `'email'`. Passwords are hashed with the `Hash` facade before calling `setPassword()`, which stores the value as is.

**Timezone**: `App\Http\Middleware\SetTimezone` sets `date_default_timezone_set()` on every authenticated request via the web middleware stack (registered in `bootstrap/app.php`).

**Login throttling**: `POST /login` uses the `login` rate limiter defined in `AppServiceProvider`: 3/minute per IP and 5/minute per username, configured under `custom.throttling.login` in `config/custom.php`. The username limit is the backstop if the client IP is forged or rotated. `POST /password` checks the current password, so it uses the `password-change` limiter: 5/minute per user, configured under `custom.throttling.password_change`.

**Password rules**: `Password::defaults()` is set in `AppServiceProvider`: a minimum length from `custom.password.min` in `config/custom.php`, plus a Have I Been Pwned check (skipped if the service is unreachable). It applies to the password page (`App\Http\Requests\PasswordRequest`), `user:add`, and `user:password`. Tests that set a password must fake `api.pwnedpasswords.com`.

**Proxies**: `App\Http\Middleware\TrustProxies` replaces the framework's middleware. `config/trustedproxy.php` reads `TRUSTED_PROXIES` and `TRUSTED_PROXY_CLIENT_IP_HEADER`. With neither set, the framework trusts all proxies on Laravel Cloud (also Forge and Vapor), and Laravel Cloud uses `CF-Connecting-IP` as the visitor's IP. When moving to another host behind a proxy, set `TRUSTED_PROXIES`, or every visitor shares the proxy's IP.

**Content Security Policy**: `App\Http\Middleware\ContentSecurityPolicy` is prepended to the `web` group (so it also covers auth redirects and CSRF errors). Directives live under `custom.csp.directives` in `config/custom.php`. `CSP_REPORT_ONLY=true` sends `Content-Security-Policy-Report-Only` instead, which `.env.example` uses for local development (Laravel's debug error pages need inline scripts). The policy has no `'unsafe-inline'`, so views must not use inline `<script>`, `<style>`, `on*=` handlers, or `style=""` attributes; put behavior in `public/assets/todo.js`, styles in `public/assets/todo.css`, and pass data to scripts through `data-*` attributes. Fonts may also come from `cdnjs.cloudflare.com`. The middleware adds a random `'nonce-…'` to `script-src` and `style-src` on every response, set before the page renders. Neither lists cdnjs, so `<script>` and `<link rel="stylesheet">` tags for other sites need `nonce="{{ Vite::cspNonce() }}"` (this works without a Vite build).

**Session / DisplayConfig**: `App\Renderer\DisplayConfig` is stored in Laravel's session under the key `display-config`. Sessions use JSON serialization, so it comes back as an array. Load and save it with `loadDisplayConfig()` / `saveDisplayConfig()` in `ItemController`.

**Data model**: Three Eloquent models — `User` owns `Section[]` and `Item[]`; each `Item` belongs to a `Section` and a `User`. Item status is a plain string column (`Open`, `Closed`, `Deleted`). All three have `created_at`/`updated_at` columns, with `$timestamps = true`.

**Rendering**: `App\Renderer\BaseDisplay` → `ListDisplay` / `SectionDisplay` render Blade templates and expose `getOutput()` / `getOutputCount()`. `App\Analytics\*` runs Eloquent queries against closed items for stats (this week, last month, by year, etc.).

## Code Standards

- `declare(strict_types=1)` on every PHP file
- Copyright header block required on every new file (see existing files for exact format)
- PHPDoc required: class-level doc comment, `@param` with description, `@return` tag, properties in alphabetical order
- Run `composer phpcs` and `composer phpstan` before committing

## Environment

Copy `.env.example` to `.env` and set:
- `DB_CONNECTION` / `DB_HOST` / `DB_PORT` / `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD`
- `APP_KEY` — generate with `php artisan key:generate`
- `APP_ENV` — `local` for local development
