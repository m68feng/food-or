<?php

/**
 * FoodHub installer - creates the database, tables and demo data.
 *
 * Run from the project folder:  php setup.php
 */

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

$cfg = require __DIR__ . '/config/config.php';
$db  = $cfg['db'];

echo "FoodHub installer\n";
echo "=================\n";
echo "MySQL server : {$db['host']}:{$db['port']}\n";
echo "Database     : {$db['name']}\n\n";

try {
    // Connect without selecting a database first.
    $pdo = new PDO(
        "mysql:host={$db['host']};port={$db['port']};charset={$db['charset']}",
        $db['user'],
        $db['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$db['name']}`");
    echo "[ok] Database `{$db['name']}` is ready\n";

    /* ------------------------------- Schema -------------------------------- */
    $pdo->exec('
        DROP TABLE IF EXISTS order_items;
        DROP TABLE IF EXISTS orders;
        DROP TABLE IF EXISTS food_items;
        DROP TABLE IF EXISTS categories;
        DROP TABLE IF EXISTS admin_users;

        CREATE TABLE categories (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name       VARCHAR(80)  NOT NULL,
            slug       VARCHAR(80)  NOT NULL UNIQUE,
            icon       VARCHAR(16)  NOT NULL DEFAULT "🍽️",
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE food_items (
            id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            category_id INT UNSIGNED NOT NULL,
            name        VARCHAR(120) NOT NULL,
            description VARCHAR(500) NOT NULL DEFAULT "",
            price       DECIMAL(8,2) NOT NULL,
            image       VARCHAR(255) NOT NULL DEFAULT "🍽️",
            is_available TINYINT(1)  NOT NULL DEFAULT 1,
            created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE orders (
            id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            code           VARCHAR(20)  NOT NULL UNIQUE,
            customer_name  VARCHAR(120) NOT NULL,
            phone          VARCHAR(30)  NOT NULL,
            email          VARCHAR(120) NOT NULL DEFAULT "",
            address        VARCHAR(255) NOT NULL,
            notes          VARCHAR(500) NOT NULL DEFAULT "",
            payment_method VARCHAR(20)  NOT NULL DEFAULT "cod",
            subtotal       DECIMAL(8,2) NOT NULL,
            delivery_fee   DECIMAL(8,2) NOT NULL,
            total          DECIMAL(8,2) NOT NULL,
            status         VARCHAR(20)  NOT NULL DEFAULT "pending",
            created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE order_items (
            id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            order_id     INT UNSIGNED NOT NULL,
            food_item_id INT UNSIGNED NULL,
            name         VARCHAR(120) NOT NULL,
            price        DECIMAL(8,2) NOT NULL,
            quantity     INT UNSIGNED NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE admin_users (
            id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username      VARCHAR(60)  NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ');
    echo "[ok] Tables created\n";

    /* ----------------------------- Demo data ------------------------------- */
    $categories = [
        ['Pizza',    'pizza',    '🍕'],
        ['Burgers',  'burgers',  '🍔'],
        ['Noodles',  'noodles',  '🍜'],
        ['Desserts', 'desserts', '🍰'],
        ['Drinks',   'drinks',   '🥤'],
    ];
    $stmt = $pdo->prepare('INSERT INTO categories (name, slug, icon) VALUES (?, ?, ?)');
    $catIds = [];
    foreach ($categories as [$name, $slug, $icon]) {
        $stmt->execute([$name, $slug, $icon]);
        $catIds[$slug] = (int)$pdo->lastInsertId();
    }
    echo "[ok] " . count($categories) . " categories\n";

    $items = [
        ['pizza', 'Margherita Classic',      'Hand-tossed dough, San Marzano tomato sauce, fresh mozzarella and basil.',        9.99,  '🍕'],
        ['pizza', 'Pepperoni Feast',         'Loaded with double pepperoni, mozzarella and a hint of oregano.',                12.99,  '🍕'],
        ['pizza', 'BBQ Chicken Ranch',       'Grilled chicken, smoky BBQ sauce, red onion and ranch drizzle.',                 13.49,  '🍕'],
        ['pizza', 'Veggie Supreme',          'Bell peppers, mushrooms, olives, onion and sweet corn on a thin crust.',         11.49,  '🍕'],
        ['burgers', 'Classic Cheeseburger',  'Flame-grilled beef patty, cheddar, lettuce, tomato and secret sauce.',            7.49,  '🍔'],
        ['burgers', 'Double Smash Burger',   'Two smashed patties, double cheese, pickles and caramelized onion.',              9.99,  '🍔'],
        ['burgers', 'Crispy Chicken Burger', 'Buttermilk-fried chicken thigh, slaw, mayo and brioche bun.',                     8.49,  '🍔'],
        ['burgers', 'Truffle Mushroom Burger', 'Beef patty, sautéed mushrooms, swiss cheese and truffle mayo.',                10.49,  '🍔'],
        ['noodles', 'Chicken Ramen',         'Rich chicken broth, egg noodles, soft egg, corn and spring onion.',               10.49, '🍜'],
        ['noodles', 'Spicy Miso Ramen',      'Fiery miso broth, chili oil, ground pork and a soft-boiled egg.',                 11.49, '🍜'],
        ['noodles', 'Beef Pad Thai',         'Wok-tossed rice noodles, beef, peanuts, bean sprouts and lime.',                  11.99, '🍜'],
        ['noodles', 'Veggie Chow Mein',      'Stir-fried noodles with seasonal vegetables in soy-garlic sauce.',                 9.49, '🍜'],
        ['desserts', 'Chocolate Lava Cake',  'Warm molten chocolate center with a scoop of vanilla ice cream.',                  5.99, '🍰'],
        ['desserts', 'New York Cheesecake',  'Classic baked cheesecake with strawberry compote.',                                5.49, '🍰'],
        ['desserts', 'Tiramisu Cup',         'Espresso-soaked ladyfingers layered with mascarpone cream.',                       6.49, '🍰'],
        ['drinks', 'Fresh Lemonade',         'Hand-squeezed lemons, mint leaves and crushed ice.',                               3.49, '🥤'],
        ['drinks', 'Iced Caramel Latte',     'Double espresso, cold milk and house-made caramel syrup.',                         4.49, '🥤'],
        ['drinks', 'Mango Smoothie',         'Fresh mango blended with yogurt and a touch of honey.',                            4.99, '🥤'],
        ['drinks', 'Craft Cola',             'Ice-cold artisanal cola with real cane sugar.',                                    1.99, '🥤'],
    ];
    $stmt = $pdo->prepare(
        'INSERT INTO food_items (category_id, name, description, price, image, is_available)
         VALUES (?, ?, ?, ?, ?, 1)'
    );
    foreach ($items as [$cat, $name, $desc, $price, $emoji]) {
        $stmt->execute([$catIds[$cat], $name, $desc, $price, $emoji]);
    }
    echo "[ok] " . count($items) . " menu items\n";

    $pdo->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)')
        ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT)]);
    echo "[ok] Admin account created (admin / admin123)\n";

    echo "\n🎉 Done! Open the site and start ordering.\n";
    echo "   Admin panel: " . 'http://your-host/admin  (admin / admin123)' . "\n";
} catch (Throwable $e) {
    echo "\n[error] " . $e->getMessage() . "\n";
    echo "Check that MySQL is running in Laragon and the credentials in config/config.php are correct.\n";
    exit(1);
}
