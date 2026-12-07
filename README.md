# ArchHire

ArchHire is a Laravel 12 application. The existing Vietnamese UI pages are available through Laravel routes while the backend is being built.

## Run locally

1. Open a terminal in `archhire`.
2. Install PHP dependencies with `composer install`.
3. Copy `.env.example` to `.env` if needed, then set the MySQL host, database, username, and password. The example uses `localhost`, database `jobhub`, and username `root`.
4. Generate the application key with `php artisan key:generate`.
5. Start Laravel with `php artisan serve`.

The app uses file-based sessions/cache and a synchronous queue so the existing MySQL database does not need Laravel's default support tables just to render pages.

## UI routes

- `/` and `/index.php`: home page.
- `/views/{area}/{page}.php`: pages copied from the original UI, for example `/views/auth/login.php` and `/views/employer/jobs.php`.
- UI templates are under `resources/views/legacy`; static files are under `public/css`, `public/images`, and `public/js`.
- Original PHP pages remain in the project-root `views` folder as a fallback while the Laravel copies are integrated.

The copied templates currently use Laravel's plain PHP view engine to preserve existing markup and scripts. Their forms are not yet connected to Laravel controllers or database operations.

## Database caution

The configured `jobhub` database already contains application tables such as `users`, `jobs`, `companies`, and `applications`. Do not run `php artisan migrate` until the existing schema has been reviewed and the Laravel starter migrations have been aligned; the starter migrations also create tables named `users` and `jobs`.

## Tests

Run `php artisan test` from this directory. The feature tests check the home page and rendering of every migrated UI page.
