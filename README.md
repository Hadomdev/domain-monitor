# Domain Monitor

![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3-38B2AC?logo=tailwind-css&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

Admin panel for automated domain availability monitoring built with Laravel 10 and Tailwind CSS.

![Dashboard](screen/dashboard.png)

## Features

- **Authentication** — registration, login/logout, protected routes (Laravel Breeze)
- **Domain management** — add, edit, delete domains; per-user isolation
- **Check settings** — configurable interval (minutes), request timeout, HTTP method (GET/HEAD)
- **Automated checks** — Laravel Scheduler runs `domains:check` every minute; each domain is checked based on its individual interval
- **Check history** — every check stores date, status (up/down), HTTP response code, response time, and error message if any
- **Uptime stats** — percentage uptime calculated from full history
- **Manual check** — "Check Now" button for instant on-demand verification
- **Dashboard** — overview stats (total, up, down, unknown) + recent log table
- **Docker** — single-container setup (PHP-FPM + Nginx + Supervisor) with MySQL

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 10, PHP 8.1+ |
| Frontend | Blade + Tailwind CSS (via Breeze) |
| Database | MySQL 8+ / PostgreSQL 14+ |
| HTTP checks | Laravel HTTP Client (Guzzle) |
| Scheduler | Laravel Console Kernel |
| Containerization | Docker + Docker Compose |

## Local Setup

### Requirements

- PHP 8.1+
- Composer 2+
- Node.js 18+
- MySQL 8+ or PostgreSQL 14+

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/Hadomdev/domain-monitor.git
cd domain-monitor

# 2. Install PHP dependencies
composer install

# 3. Install and build frontend assets
npm install && npm run build

# 4. Configure environment
cp .env.example .env
php artisan key:generate

# 5. Edit .env — set DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 6. Run migrations
php artisan migrate

# 7. Start the development server
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000), register an account, and start adding domains.

### Running the Scheduler

In a separate terminal:

```bash
php artisan schedule:work
```

Or add to cron (production):

```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

### Manual Domain Check

```bash
# Check all due domains
php artisan domains:check

# Check a specific domain by ID
php artisan domains:check --domain_id=1
```

## Docker Setup

```bash
# 1. Copy and configure environment
cp .env.example .env
# Edit .env if needed (defaults work with docker-compose)

# 2. Start containers
docker-compose up -d --build

# 3. Access the app
open http://localhost:8080
```

The container runs PHP-FPM + Nginx + Laravel Scheduler via Supervisor. Migrations run automatically on startup.

## Database Schema

```
users
  id, name, email, password, ...

domains
  id, user_id, name, url, is_active, last_checked_at, last_status

domain_settings
  id, domain_id, check_interval (min), request_timeout (sec), check_method

check_logs
  id, domain_id, status, response_code, response_time, error_message, checked_at
```

## Project Structure

```
app/
  Console/Commands/CheckDomains.php   — Artisan command for domain checks
  Http/Controllers/
    DashboardController.php           — Overview stats
    DomainController.php              — CRUD + manual check
    CheckLogController.php            — Log history
  Models/
    Domain.php
    DomainSetting.php
    CheckLog.php
  Policies/DomainPolicy.php           — Authorization (owner only)
  Services/DomainChecker.php          — Core HTTP check logic
docker/
  nginx.conf
  supervisord.conf
  start.sh
```

## Deployment (Railway / Render / Fly.io)

### Render

1. Create a new Web Service, connect GitHub
2. Set build command: `composer install --no-dev && npm install && npm run build && php artisan migrate --force`
3. Set start command: `php artisan serve --host=0.0.0.0 --port=$PORT`
4. Add a PostgreSQL database and configure `DB_*` environment variables
5. Add a Cron Job: `php artisan schedule:run` every minute

### Railway

1. Connect GitHub repository
2. Add a MySQL plugin
3. Set environment variables (APP_KEY, APP_ENV, DB_*, etc.)
4. Railway auto-detects PHP and runs via Nixpacks

### Fly.io

1. Install flyctl and run `fly launch`
2. Attach a Postgres database
3. Set secrets: `fly secrets set APP_KEY=... DB_PASSWORD=...`
4. Deploy: `fly deploy`

## License

MIT
