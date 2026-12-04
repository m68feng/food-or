<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Order
{
    /** Create an order + its lines in one transaction. Returns the order code. */
    public static function create(array $order, array $lines): string
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            // Generate a unique order code
            $code = '';
            $stmt = $pdo->prepare('SELECT id FROM orders WHERE code = ?');
            do {
                $code = 'ORD-' . strtoupper(bin2hex(random_bytes(3)));
                $stmt->execute([$code]);
            } while ($stmt->fetch());

            $stmt = $pdo->prepare(
                'INSERT INTO orders (code, customer_name, phone, email, address, notes, payment_method, subtotal, delivery_fee, total, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $code,
                $order['customer_name'], $order['phone'], $order['email'],
                $order['address'], $order['notes'], $order['payment_method'],
                $order['subtotal'], $order['delivery_fee'], $order['total'],
                'pending',
            ]);
            $orderId = (int)$pdo->lastInsertId();

            $lineStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, food_item_id, name, price, quantity)
                 VALUES (?, ?, ?, ?, ?)'
            );
            foreach ($lines as $line) {
                $lineStmt->execute([
                    $orderId, $line['food_item_id'], $line['name'],
                    $line['price'], $line['quantity'],
                ]);
            }

            $pdo->commit();
            return $code;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function findByCode(string $code): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM orders WHERE code = ?');
        $stmt->execute([$code]);
        return $stmt->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM orders WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function items(int $orderId): array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM order_items WHERE order_id = ?');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    /** All orders, newest first, optionally filtered by status. */
    public static function all(string $status = ''): array
    {
        $sql = 'SELECT * FROM orders';
        $params = [];
        if ($status !== '') {
            $sql .= ' WHERE status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY created_at DESC, id DESC LIMIT 200';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function latest(int $limit = 8): array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT ?');
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $id, string $status): void
    {
        $allowed = (array)config('order_statuses');
        if (!in_array($status, $allowed, true)) {
            return;
        }
        $stmt = Database::pdo()->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public static function statusCounts(): array
    {
        $rows = Database::pdo()->query('SELECT status, COUNT(*) c FROM orders GROUP BY status')->fetchAll();
        $counts = [];
        foreach ($rows as $row) {
            $counts[$row['status']] = (int)$row['c'];
        }
        return $counts;
    }

    public static function revenue(): float
    {
        return (float)Database::pdo()
            ->query("SELECT COALESCE(SUM(total), 0) t FROM orders WHERE status <> 'cancelled'")
            ->fetch()['t'];
    }

    public static function countAll(): int
    {
        return (int)Database::pdo()->query('SELECT COUNT(*) c FROM orders')->fetch()['c'];
    }
}
