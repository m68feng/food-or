# 🍔 FoodHub — Food Ordering System

A complete food ordering system built with **PHP 8, Blade (BladeOne), HTML, JavaScript and CSS** — no frontend framework, no CSS framework. Runs out of the box on Laragon.

## Features

### Customer
- 🍕 Menu with category filter chips, live search, and per-category styling
- 🛒 AJAX add-to-cart with toast notifications and a live cart badge (vanilla `fetch`)
- Quantity steppers, line update/remove, cart totals with free-delivery threshold
- 💳 Checkout with validation, cash-on-delivery or (demo) card payment
- 📦 Order confirmation with a unique order code (`ORD-XXXXXX`)
- 🛵 Order tracking by code with a visual status timeline

### Admin (`/admin` — login `admin` / `admin123`)
- 📊 Dashboard: totals, pending/in-progress counts, revenue, latest orders
- 📦 Order management: filter by status, view details, update status
- 🍕 Menu item CRUD (name, category, price, emoji/image, availability)
- 🗂️ Category CRUD (protected against deleting non-empty categories)
- Session-based auth with hashed passwords (`password_hash` / `password_verify`)

## Security
- PDO **prepared statements everywhere** (no SQL injection)
- Output escaped via Blade `{{ }}` (XSS)
- **CSRF tokens** on every POST form and AJAX call
- Order totals recalculated server-side from the DB (no price tampering)
- Card data validated but never stored; `app/`, `config/`, `storage/` blocked via `.htaccess`

## Setup (Laragon)

1. MySQL running (Laragon default `root` with empty password — see `config/config.php`)
2. Install + seed:
   ```bash
   composer install
   php setup.php
   ```
3. Open **http://localhost/food-or/** (or `http://food-or.test` with Laragon vhosts)

Quick test without Apache: `php -S localhost:8080 index.php`

## Project structure

```
food-or/
├── index.php              # Front controller (all routes)
├── setup.php              # DB installer + demo data
├── config/config.php      # App + database config
├── app/
│   ├── Core/              # Router, Database (PDO), base Controller
│   ├── Controllers/       # Home, Cart, Checkout, Order
│   │   └── Admin/         # Auth, Dashboard, Menu management
│   ├── Models/            # Category, FoodItem, Order
│   └── Views/             # Blade templates (BladeOne)
├── assets/
│   ├── css/style.css      # Custom stylesheet (no framework)
│   └── js/app.js          # AJAX cart, steppers, toasts, toggles
├── storage/cache/         # Compiled Blade templates
└── vendor/                # Composer (eftec/bladeone)
```

## Routes

| Method | Path                        | Purpose                        |
|--------|-----------------------------|--------------------------------|
| GET    | `/`                         | Menu (search + `?category=`)   |
| POST   | `/cart/add`                 | Add to cart (AJAX JSON)        |
| GET    | `/cart`                     | Cart page                      |
| POST   | `/cart/update·remove·clear` | Cart operations                |
| GET    | `/checkout`                 | Checkout form                  |
| POST   | `/checkout`                 | Place order                    |
| GET    | `/order/confirm/{code}`     | Confirmation page              |
| GET    | `/order/{code}` · `/track`  | Track an order                 |
| GET    | `/admin` …                  | Admin panel (auth required)    |

## Tech notes
- Blade templates compiled by [BladeOne](https://github.com/EFTEC/BladeOne) (same syntax as Laravel Blade: `@extends`, `@section`, `@include`, `{{ }}`, `{!! !!}`)
- Cart stored in the PHP session; orders in MySQL (`food_or`) with a transactional order + order-lines insert
- Order status flow: `pending → preparing → on_the_way → delivered` (or `cancelled`)
