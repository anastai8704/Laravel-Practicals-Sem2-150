# Laravel Web Development Practicals

MCA Semester 2 coursework in PHP, Laravel, Blade templates, routing, controllers, database operations and web application security fundamentals.

## Project index

| Project | Focus |
| --- | --- |
| [Practical 2](practical2/) | Student registration |
| [Student management](studentms3/) | Student management project |
| [Practical 4](practical4/) | Student CRUD routes |
| [Practical 5](practical5/) | Authentication and role middleware |
| [Practical 6](practical6/) | Student file upload |
| [Practical 7](practical7/) | Form validation |
| [System reports](laravel%20practice%20A/system_reports_app/) | Report CRUD |

## Local setup

Each directory is a separate Laravel project. Consult its `composer.json` for the exact PHP version and framework requirements (Practical 2 uses Laravel 12 and PHP 8.2+). Install Composer and Node.js where the project includes frontend assets.

```bash
cd practical2
composer install
cp .env.example .env
php artisan key:generate
# Configure a disposable local database in .env
php artisan migrate
php artisan serve
```

For projects using Vite assets, run `npm ci` if a lockfile exists (otherwise `npm install`), then `npm run dev` in a separate terminal. On Windows, use the equivalent file-copy command.

These are academic examples, not production services. Review authorization, uploads and database settings before deploying. No runtime verification was performed as part of this documentation update.
