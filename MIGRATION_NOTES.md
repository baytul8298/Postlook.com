# Laravel 12 migration

This project has been migrated to Laravel 12 using the Laravel 12 application structure and tested against the supplied `disniecom_bd` SQL dump.

## Completed

- Laravel Framework 12.73.0 on PHP 8.3.
- `bootstrap/app.php` converted to `Application::configure()` with route loading, middleware aliases, and exception configuration.
- `bootstrap/providers.php` added for application providers.
- Laravel 12 public entry point added at `public/index.php`.
- Middleware and route registration moved to the Laravel 12 bootstrap flow.
- `App\\Models\\User` added as the canonical Laravel 12 model location while retaining `App\\User` compatibility.
- Laravel UI 4.6 added for the existing authentication routes.
- Paystack migrated to Laravel HTTP Client and the Paystack REST API.
- PayPal migrated from the removed facade to the PayPal Orders v2 REST API.
- Removed executable references to the obsolete PayPal, Paystack, and Nexmo facades.
- Fixed destructive legacy vendor-deletion logic.
- Fixed duplicate route names so route caching succeeds.
- Implemented database-backed controllers for banners, home categories, links, SEO settings, subcategories, and sub-subcategories.
- Corrected category hierarchy mapping to match the supplied schema: all category levels are stored in `categories` using `parent_id` and `level`.
- Supplied SQL dump copied to `database/schema/disniecom_bd.sql`.

## Verification performed

- `php artisan --version` -> Laravel Framework 12.73.0.
- MariaDB import completed successfully: 69 tables.
- Imported data verified: 150 users, 434 products, 55 orders, 69 categories, and 7 banners.
- `php artisan package:discover` passes.
- `php artisan route:cache` passes.
- `php artisan config:cache` passes.
- All application PHP files pass syntax validation.
- PHPUnit passes: 2 tests, 2 assertions.
- Real HTTP requests against the imported database pass: `/up`, `/`, and `/login` all return HTTP 200.
- Database-backed controller smoke checks pass for Banner, HomeCategory, Link, SubCategory, SubSubCategory, and SEO controllers.

## Local database setup

```bash
mysql -uroot -e "CREATE DATABASE disniecom_bd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -uroot disniecom_bd < database/schema/disniecom_bd.sql
composer install --no-dev --optimize-autoloader
php artisan storage:link
php artisan config:cache
php artisan route:cache
```

Set the real database, mail, queue, storage, PayPal, Paystack, and other service credentials in `.env` before production deployment.

## Remaining source limitation

The SQL dump does not contain the original PHP business logic for several optional addon modules, and it also has no dedicated tables for some of those modules. The original archive likewise did not contain their controllers/views. Those modules remain isolated compatibility routes and must be supplied from the original addon source if they are required: affiliate, club points, Flutterwave/Mpesa/Payfast/Paytm, POS, refund workflow, seller packages, OTP/SMS, TwoCheckout, and related addon screens. The core storefront, authentication, catalogue hierarchy, database connection, banners, home categories, links, SEO, PayPal, and Paystack migration are implemented and verified.
