<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo"></a></p>

# Project README

This repository contains a small Laravel application. The README below will help you set up the project locally on Windows (PowerShell examples included), explain common commands, and list useful tools for development and debugging.

## Quick summary

- Framework: Laravel
- PHP: 8.4.12 (project tested with PHP 8+)
- Laravel: 12.x
- Database: SQLite by default (database/database.sqlite) — MySQL also supported

---

## Prerequisites

Install the following on your machine before you begin:

- PHP (8.0+ recommended; this project uses PHP 8.4.12 in development)
- Composer (dependency manager for PHP)
- Node.js and npm (for frontend build with Vite)
- Git (optional, for cloning)

Useful developer tools:

- DB Browser for SQLite (if using SQLite)
- MySQL / MariaDB (if you prefer MySQL)
- Postman or HTTP client (for testing requests)

---

## Setup (Windows / PowerShell)

1. Clone the repo (if not already local):

```powershell
git clone <repo-url> .
```

2. Install PHP dependencies with Composer:

```powershell
composer install
```

3. Copy the environment file and generate an application key:

```powershell
copy .env.example .env
php artisan key:generate
```

4. Prepare the database.

Option A — SQLite (recommended for quick local setup):

```powershell
# create sqlite file
npm --version > $null # (no-op to ensure PowerShell behaves; optional)
New-Item -Path database -Name "database.sqlite" -ItemType File -Force

# then in .env set
# DB_CONNECTION=sqlite
# DB_DATABASE="${PWD}\database\database.sqlite"
```

Option B — MySQL

Set your DB values in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

If you use MySQL, ensure the database exists and the server is running.

5. Run migrations and seeders (if present):

```powershell
php artisan migrate --seed
```

6. Install frontend dependencies and build assets:

```powershell
npm install
npm run dev   # or `npm run build` for production
```

7. Serve the application locally:

```powershell
php artisan serve --host=127.0.0.1 --port=8000

# Open in browser:
# http://127.0.0.1:8000
```

---

## Common artisan & git commands

- Run tests:

```powershell
php artisan test
# or
vendor\bin\phpunit
```

- View routes:

```powershell
php artisan route:list
```

- Clear caches (useful when debugging environment changes):

```powershell
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

## Troubleshooting

- Database connection refused: Ensure your DB server is running and `.env` settings are correct. For quick testing use SQLite as shown above.
- Route not found in Blade forms: Ensure the route name exists in `routes/web.php` (use `php artisan route:list`).
- Eloquent relationship errors (e.g., undefined method): Make sure relationship methods on models are `public` and return the correct relation (hasMany, belongsTo, etc.).
- Session or permissions problems: check `storage/logs/laravel.log` for detailed stack traces.

---

## Useful links

- Laravel docs: https://laravel.com/docs
- Vite + Laravel: https://laravel.com/docs/vite
- Composer: https://getcomposer.org/
- Node.js: https://nodejs.org/
- DB Browser for SQLite: https://sqlitebrowser.org/

---

## Project structure (high level)

- `app/` — application source (models, controllers, providers)
- `resources/views/` — Blade templates
- `routes/web.php` — web routes
- `database/` — sqlite file, migrations, seeders
- `public/` — web public entry

---

## Contributing

If you plan to change or extend this project:

1. Create a feature branch.
2. Run the test suite and ensure everything passes.
3. Submit a PR describing the change.

---

## License

This project follows the repository license (see repository root). If this is a Laravel skeleton the framework itself is licensed under MIT.

---

If you want, I can also:

- add a `Makefile` or PowerShell script (`scripts/setup.ps1`) to automate setup steps,
- add a short CONTRIBUTING.md with local workflow,
- or wire-up a `.env.example` with default development values.

Tell me which of those you'd like and I'll add it.
