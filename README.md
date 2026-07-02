# laravel-tender-mvp

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

Tender platform MVP: clients publish procurement requests, suppliers submit offers, clients accept or reject them. Server-rendered Blade UI, built-in session auth.

## Stack

- PHP 8.2, Laravel 12, Eloquent ORM
- MySQL / PostgreSQL / SQLite (configured via `.env`)
- Blade templates, built-in auth (register / login / logout)
- Form Requests for validation, implicit route model binding
- PHPUnit feature tests

## Domain

- `User` — role `client` or `supplier`
- `Client` — company profile linked to a user
- `ProcurementRequest` — tender published by a client (`open` / `closed` / `cancelled`)
- `Offer` — supplier's bid (`pending` / `accepted` / `rejected`)

## Features

- Registration with role selection; clients also provide a company name
- Clients: full CRUD on their own procurement requests
- Suppliers: see open requests, submit one offer per request
- Client accepts an offer — it becomes `accepted`, competing offers are `rejected`, the request is `closed` (in a DB transaction)
- Validation via Form Requests (`StoreProcurementRequestRequest`, `UpdateProcurementRequestRequest`, `StoreOfferRequest`)
- Migrations with foreign keys and a unique `(request, supplier)` constraint on offers

## Run locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

By default the app uses SQLite (`database/database.sqlite`). For MySQL or PostgreSQL set `DB_CONNECTION` and credentials in `.env`, then re-run `php artisan migrate`.

## Tests

```bash
php artisan test
```

Feature tests cover request creation, offer submission, accept/reject status flow and access control.
