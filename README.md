# Portfolio

Personal portfolio built with Laravel, Blade, Tailwind CSS and SQLite. Public pages show the profile and projects; a single-user admin at `/admin` manages the projects.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`, then:

```bash
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

The site runs at http://localhost:8000 and the admin at http://localhost:8000/admin/login.

## Tests

```bash
php artisan test --compact
```
