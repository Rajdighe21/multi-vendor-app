# Multi-Vendor Checkout & Order Engine

## Tech Stack
- Laravel 11 / PHP 8.2
- MySQL
- Bootstrap 5 + jQuery (AJAX)
- Laravel Sanctum (API auth)

## Setup Instructions
```bash
git clone <repo-url>
cd multi-vendor-app
composer install

cp .env.example .env




DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multi_vendor
DB_USERNAME=root
DB_PASSWORD=


php artisan migrate
php artisan db:seed
php artisan serve
```


## Sample Credentials

| Role     | Email                  | Password |
|----------|------------------------|----------|
| Admin    | admin@example.com      | password |
| Customer | customer@example.com   | password |
| Customer | rajdighe16@gmail.com   |  123456  |

## Architecture Decisions

- **Service Layer**: CartService and CheckoutService contain all business logic, keeping controllers thin.
- **Events/Listeners**: Decoupled post-order actions (email logging, inventory updates).
- **DB Transactions**: Entire checkout wrapped in DB::transaction() to ensure atomicity.
- **lockForUpdate()**: Prevents race conditions on stock during concurrent checkouts.
- **Snapshot Pattern**: OrderItems store product_name and product_price at time of order so price changes don't affect historical records.

## Trade-offs & Assumptions

- Payment is simulated (always marked as paid instantly).
- No actual email is sent — uses Laravel log driver.
- Cart is DB-based (not session), tied to authenticated user.
- One Payment record per Order (one per vendor).