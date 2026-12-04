<?php
/**
 * FoodHub - Application configuration
 * Laragon defaults: MySQL user "root" with no password.
 */
return [
    'app' => [
        'name'     => 'FoodHub',
        'currency' => '$',
        'phone'    => '+1 (555) 010-2020',
    ],
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'food_or',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'delivery_fee'      => 2.99,
    'free_delivery_over'=> 30.00,
    'order_statuses'    => ['pending', 'preparing', 'on_the_way', 'delivered', 'cancelled'],
];
