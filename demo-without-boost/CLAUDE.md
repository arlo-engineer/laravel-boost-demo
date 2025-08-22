# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 12 application with Laravel Breeze authentication, using SQLite as the default database. The project includes Japanese localization support via BreezeJP, Docker configuration for development, and includes a custom Team model for multi-tenancy features.

## Key Architecture

- **Laravel Breeze**: Provides authentication scaffolding with login, registration, password reset, and email verification
- **Frontend**: Blade templates with Tailwind CSS, Alpine.js, and Vite for asset compilation
- **Database**: SQLite by default, with migrations for users, teams, cache, and job queues
- **Queue System**: Database-based queue driver for background job processing
- **Team Model**: Custom many-to-many relationship between users and teams for multi-tenancy

## Development Commands

### Starting Development Server
```bash
# Start all development services (server, queue, logs, Vite)
composer dev
```
This command runs:
- `php artisan serve` (web server on port 8000)
- `php artisan queue:listen --tries=1` (queue worker)
- `php artisan pail --timeout=0` (log viewer)
- `npm run dev` (Vite development server)

### Testing
```bash
# Run all tests with config clearing
composer test

# Run PHPUnit directly
php artisan test

# Run specific test
php artisan test --filter=ExampleTest
```

### Asset Management
```bash
# Development asset compilation with hot reload
npm run dev

# Production asset build
npm run build
```

### Code Quality
```bash
# Run Laravel Pint (PHP CS Fixer)
./vendor/bin/pint

# Check code style without fixing
./vendor/bin/pint --test
```

### Database Operations
```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Fresh migrate with seeders
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_table_name
```

### Docker Development
```bash
# Start Docker containers
docker-compose up -d

# Access application container
docker-compose exec app bash

# View logs
docker-compose logs -f app
```

**Important**: When running php artisan commands, use `docker exec -it demo-without-boost-php php artisan`.

Services available:
- Web server: http://localhost (Nginx)
- Database: MySQL on port 3306
- phpMyAdmin: http://localhost:8080
- Vite dev server: port 5173

## Key Directories

- `app/Http/Controllers/Auth/`: Laravel Breeze authentication controllers
- `app/Models/`: Eloquent models (User, Team)
- `resources/views/auth/`: Authentication Blade templates
- `resources/views/components/`: Reusable Blade components
- `database/migrations/`: Database schema migrations
- `tests/Feature/Auth/`: Authentication feature tests
- `lang/ja/`: Japanese language files

## Environment Setup

1. Copy `.env.example` to `.env`
2. Generate application key: `php artisan key:generate`
3. Create SQLite database: `touch database/database.sqlite`
4. Run migrations: `php artisan migrate`
5. Install frontend dependencies: `npm install`

## Special Features

- **Multi-language support**: English and Japanese localization
- **Team functionality**: Users can belong to multiple teams via pivot table
- **Laravel Debugbar**: Available in development for debugging
- **Queue system**: Background job processing with database driver
- **Log monitoring**: Real-time log viewing with Laravel Pail