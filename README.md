# CaaKaAgriFarm

CaaKaAgriFarm is a Laravel 12 agricultural inventory and sales management application.

## Requirements

- PHP 8.2 or newer
- PostgreSQL
- Node.js and npm
- Composer

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm run dev
```

For a local database, create the initial Admin account and sample workflow records:

```bash
php artisan db:seed --force
```

The seeder adds testing records for ordered and received purchases, batch expiry,
low stock, FEFO allocations, completed and draft sales, and pending/confirmed
payments. The sample records use `TEST-` / `INV-TEST-` / `PUR-TEST-` identifiers
and can be seeded again without duplicating them. To add the sample records
without running the main seeder again, use:

```bash
php artisan db:seed --class="Database\Seeders\TestingDataSeeder"
```

The testing-data seeder refuses to run outside local and testing environments.

Configure PostgreSQL with the database credentials in `.env`.

## Testing

PHPUnit uses the dedicated `caakaagrifarm_test` PostgreSQL database. It must not point to production.

```bash
php artisan test
npm run build
php artisan route:list
php artisan migrate:status
php artisan config:cache
php artisan view:cache
```

## Interface

Shared agricultural-green tokens and Blade controls live in `resources/css/app.css`
and `resources/views/components`. Scrollbars are visually hidden without disabling
native scrolling; overflowing tables remain touch-scrollable and keyboard-accessible.
