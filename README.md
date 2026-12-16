# ShopMate: E-commerce Web Application

A full-featured online shop built with **Laravel** and **MySQL**. It has a customer storefront and an admin panel.

> This is a learning project. All products, users and orders are demo data.

![Home page](docs/screenshots/home.png)

## Features

**Storefront**
- Product catalog with search, category/brand/price filters, sorting and pagination
- Product page with image gallery, size and color options, stock status
- Session-based shopping cart and wishlist (no page reload, using the fetch API)
- Coupon codes (percent or fixed, minimum order, usage limits, expiry dates)
- Checkout with cash on delivery and delivery charge by area (inside/outside Dhaka)
- User registration, login, password reset, profile and order history
- Verified-buyer reviews and ratings (only customers with a delivered order can review)
- Contact form

**Admin panel**
- Dashboard with sales, orders and low stock products
- Order management: status updates, stock is restored when an order is cancelled
- Products (with multiple images), categories, brands, home banners, coupons
- Customers, contact messages, review moderation, shop settings (delivery charges, contact info)

**Emails** (order confirmation, order status updates, new order and message alerts) are sent with Laravel Mailables. By default they are written to `storage/logs/laravel.log`.


## Tech stack

- PHP 8.3, Laravel <version from php artisan --version>, MySQL
- Blade templates, Bootstrap 5, vanilla JavaScript
- PHPUnit tests

## Screenshots

| Shop | Product |
|---|---|
| ![Shop](docs/screenshots/shop.png) | ![Product](docs/screenshots/product.png) |

| Cart | Checkout |
|---|---|
| ![Cart](docs/screenshots/cart.png) | ![Checkout](docs/screenshots/checkout.png) |

| Admin dashboard | Admin orders |
|---|---|
| ![Dashboard](docs/screenshots/admin-dashboard.png) | ![Orders](docs/screenshots/admin-orders.png) |

## Getting started

Requirements: PHP 8.3, Composer, MySQL.

```bash
git clone https://github.com/<your-username>/shopmate.git
cd shopmate
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database named `shopmate`, check the `DB_` values in `.env`, then run:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000

**Demo accounts** (created by the seeder, not created in production)

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Customer | customer@example.com | password |

Admin panel: http://127.0.0.1:8000/admin

**Run the tests**

```bash
php artisan test
```

The tests use an in-memory SQLite database, so they never touch your real data. The `pdo_sqlite` PHP extension must be enabled.

## Some design decisions

- **Prices always come from the database**, never from the browser, so a customer can not change a price.
- **Checkout runs in a database transaction** and locks the product rows (`lockForUpdate`), so two customers can not buy the last item at the same time.
- **Order items keep a copy of the product name and price**, so old orders stay correct even if the product changes later.
- **Order pages check the owner** and admin pages use a middleware, so users can not open other people's orders or the admin area.
- **Image uploads** are limited to JPG, PNG and WebP (no SVG), checked by real file type, and saved with random names.
- Login, contact form and coupon routes are rate limited.

## Known limitations

<- Online payment code exists for the aamarPay sandbox, but the full payment flow was not verified end to end. Only cash on delivery is tested.
- Cart and wishlist are stored in the session, not tied to a user account.
- The site is in English only.>

## What I would add next

- Webhook (IPN) handling for online payments, and automatic cancelling of unpaid online orders
- Saving the wishlist to the database for logged-in users
- Bangla language support
