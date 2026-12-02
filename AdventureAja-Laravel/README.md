# AdventureAja Laravel

Laravel version of the AdventureAja equipment rental application. This project is kept in its own directory so the original PHP native project remains available in the repository.

## Requirements

- PHP 8.3 or later with the required PDO extension for your chosen database
- Composer
- Node.js and npm
- MySQL/MariaDB, or SQLite

## Local setup

1. Install PHP dependencies with `composer install`.
2. Create a local `.env` file and set the application and database settings for your machine. Do not commit that file.
3. Run `php artisan key:generate`.
4. Install front-end dependencies and build assets with `npm install` and `npm run build`.
5. Run database migrations with `php artisan migrate`.
6. Start the local server with `php artisan serve`.

The repository does not include account data, database dumps, or default admin credentials. Create/register accounts locally and assign the admin role in your local database as needed.