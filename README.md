# Web Application Development Rubric System

Laravel 12 and Filament 4 application for rubric-based team project assessment.

## Local setup

- PHP 8.3.36
- Composer 2.11.2
- Node.js 22.12.0 / npm 10.9.0
- MySQL 8.4.3 through Laragon

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Configure `.env` with the Laragon MySQL database:

```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ncimbf7a
DB_USERNAME=root
DB_PASSWORD=
```

Filament is available at `/admin`. Student team results are available at `/results`.

## Verification

```powershell
php artisan migrate:fresh --seed --force
php artisan test
vendor\bin\pint
```
