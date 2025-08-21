# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Development Commands

### Backend (Laravel)
- `composer dev` - Start development environment (Laravel server, queue worker, logs, and Vite)
- `composer test` - Run PHPUnit tests with config clearing
- `php artisan test` - Run PHPUnit tests directly
- `php artisan serve` - Start Laravel development server
- `php artisan queue:listen --tries=1` - Start queue worker
- `php artisan pail --timeout=0` - View application logs in real-time
- `php artisan migrate` - Run database migrations
- `php artisan make:*` - Generate Laravel components (controllers, models, migrations, etc.)
- `vendor/bin/pint` - Format PHP code using Laravel Pint

### Frontend (Vite + TailwindCSS)
- `npm run dev` - Start Vite development server
- `npm run build` - Build for production

### Docker Environment
- `docker-compose up -d` - Start containerized environment
- Services run on modified ports to avoid conflicts:
  - Web: port 81 (nginx)
  - Vite: port 5174
  - MySQL: port 3307
  - phpMyAdmin: port 8081

## Architecture Overview

This is a Laravel 12 application with Laravel Breeze authentication, featuring:

### Backend Structure
- **Framework**: Laravel 12 with PHP 8.2+
- **Authentication**: Laravel Breeze with Japanese localization (askdkc/breezejp)
- **Database**: MySQL with Eloquent ORM
- **Queue System**: Built-in Laravel queues
- **Testing**: PHPUnit with Feature and Unit test suites

### Frontend Stack
- **Build Tool**: Vite 7 with Laravel plugin
- **Styling**: TailwindCSS 3 with forms plugin and Tailwind Vite plugin
- **JavaScript**: AlpineJS 3 for interactivity
- **HTTP Client**: Axios for API requests

### Key Models and Relationships
- **User**: Standard Laravel user model with authentication
- **Team**: Simple team model with many-to-many relationship to users
- Database uses migrations with pivot table `team_user` for the relationship

### Development Tools
- **Debug**: Laravel Debugbar for development debugging
- **Logs**: Laravel Pail for real-time log viewing
- **Code Style**: Laravel Pint for PHP formatting
- **Process Management**: Concurrently for running multiple development processes

### Directory Structure
- `app/Http/Controllers/` - Application controllers including auth controllers
- `app/Models/` - Eloquent models (User, Team)
- `resources/views/` - Blade templates with component-based structure
- `resources/js/` - Frontend JavaScript with Alpine.js
- `resources/css/` - TailwindCSS styles
- `database/migrations/` - Database schema migrations
- `tests/Feature/` - Feature tests including authentication tests
- `tests/Unit/` - Unit tests

### Testing Configuration
- Uses SQLite in-memory database for testing
- Separate test suites for Unit and Feature tests
- Authentication tests included for registration, login, password reset, etc.

### Container Setup
The application is containerized with Docker Compose including:
- PHP-FPM container with custom configuration
- Nginx web server
- MySQL database
- phpMyAdmin for database management