# laravel-mysql-car-rental

Laravel MySQL car rental management system with vehicles, customers, rentals, payments, users, roles, dashboard, and activity logs.

## Tech Stack

- PHP 8.5
- Laravel 13
- MySQL / MariaDB (SQLite for tests)
- Blade + Bootstrap 5 + Font Awesome

## Features

- Dashboard with available cars, active rentals, and revenue today
- Vehicle fleet with plate, make, model, year, daily rate, status, and optional photo
- Customer registry with license numbers and rental history
- Rentals: reserve, activate (sets vehicle to rented), complete (sets vehicle to available), cancel
- Simple payments on rentals (amount, method, paid_at)
- Role-based access: owner, agent, desk, viewer
- Search and filter controls on list pages
- Activity logs (owner only)

## Roles

| Role | Access |
|------|--------|
| owner | Everything |
| agent | Vehicles, customers, rentals, payments |
| desk | Rentals, payments, dashboard |
| viewer | Dashboard only (demo account is inactive) |

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create database:

```sql
CREATE DATABASE car_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Set `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=car_rental
DB_USERNAME=root
DB_PASSWORD=
```

Run:

```bash
php artisan migrate --seed
php artisan serve --port=8016
php artisan test
```

## Demo Login

| Email | Role | Password |
|-------|------|----------|
| owner@example.com | Owner | password |
| agent@example.com | Agent | password |
| desk@example.com | Desk | password |
| viewer@example.com | Viewer (inactive account) | password |

## Branching & promote

```
feature/*  →  develop (dev)  →  qa  →  main (production)
```

1. Open a PR from `feature/<name>` into `develop`.
2. After QA sign-off on `develop`, run **Actions → Promote** (`develop` → `qa`).
3. After QA environment verification, run **Promote** (`qa` → `main`).
4. CI (PHPUnit) must pass on every PR to `develop`, `qa`, and `main`.
