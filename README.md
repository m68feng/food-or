# 🍔 FoodHub — Food Ordering System (Laravel)

A complete food ordering system built with **Laravel 13, Blade, Eloquent, HTML, vanilla JavaScript and custom CSS** — no frontend or CSS framework.

> This is the Laravel/Blade edition of FoodHub (previously a slim MVC with BladeOne).

## Features

### Customer
- 🍕 Menu with category filter chips, live search, per-category card styling
- 🛒 AJAX add-to-cart (`fetch`) with toast notifications and a live cart badge
- Quantity steppers, line update/remove, totals with a free-delivery threshold
- 💳 Checkout with Laravel validation — cash on delivery or (demo) card payment
- 📦 Order confirmation with a unique order code (`ORD-XXXXXX`)
- 🛵 Order tracking by code with a visual status timeline

### Admin (`/admin` — login `admin` / `admin123`)
- 📊 Dashboard: totals, pending / in-progress counts, revenue, latest orders
- 📦 Order management: filter by status, details, status updates
- 🍕 Menu item CRUD (category, price, emoji/image, availability)
- 🗂️ Category CRUD (protected against deleting non-empty categories)
- Session auth via a custom `admin` middleware (`EnsureAdmin`)

## Security
- Eloquent with bound queries everywhere (no SQL injection)
- Blade `{{ }}` escaping (XSS), `@csrf` on every form, Laravel CSRF verification
- Laravel validator for all input; order totals recalculated server-side from the DB
- Card data validated but never stored; `.env` unreachable through the web root rewrite

## Setup (Laragon / XAMPP / artisan)

```bash
composer install
cp .env.example .env        # MySQL defaults: 127.0.0.1 / root / empty / food_or
php artisan key:generate
php artisan migrate --seed  # creates tables + demo menu + admin account
```

- Laragon: open **http://localhost/food-or/** (root `index.php` + `.htaccess` map into `public/`)
- Or run `php artisan serve` → http://127.0.0.1:8000

## Project structure

```
food-or/
├── index.php                 # Subfolder entry (shared-hosting style) → bootstrap/app.php
├── .htaccess                 # Maps /assets/* into public/, routes the rest to index.php
├── public/                   # Canonical Laravel web root (index.php + .htaccess + assets)
│   └── assets/{css,js}       # Custom stylesheet + vanilla JS (AJAX cart, toasts)
├── routes/web.php            # All routes (named)
├── app/
│   ├── Http/Controllers/     # Home, Cart, Checkout, Order
│   │   └── Admin/            # Auth, Dashboard, Menu management
│   ├── Http/Middleware/      # EnsureAdmin
│   ├── Models/               # Category, FoodItem, Order, OrderItem, AdminUser (Eloquent)
│   └── Support/helpers.php   # money(), cart helpers, status labels, food_visual()
├── resources/views/          # Blade views (layouts, partials, storefront, admin)
├── database/
│   ├── migrations/           # categories, food_items, orders + order_items, admin_users
│   └── seeders/              # Demo menu (19 items, 5 categories) + admin account
└── config/foodhub.php        # Delivery fee, free-delivery threshold, statuses
```

## Routes

| Method | Path                      | Name                     | Purpose                     |
|--------|---------------------------|--------------------------|-----------------------------|
| GET    | `/`                       | `home`                   | Menu (search + category)    |
| POST   | `/cart/add`               | `cart.add`               | Add to cart (AJAX JSON)     |
| GET    | `/cart`                   | `cart.index`             | Cart page                   |
| POST   | `/cart/update·remove·clear` |                        | Cart operations             |
| GET    | `/checkout`               | `checkout.index`         | Checkout form               |
| POST   | `/checkout`               | `checkout.store`         | Place order                 |
| GET    | `/order/confirm/{code}`   | `orders.confirm`         | Confirmation page           |
| GET    | `/order/{code}` · `/track`| `orders.details`, `track`| Track an order              |
| GET    | `/admin`                  | `admin.dashboard`        | Admin panel (`admin` mw)    |

## Order status flow

`pending → preparing → on_the_way → delivered` (or `cancelled`)
