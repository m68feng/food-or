<?php

namespace App\Models;

use App\Core\Database;

class FoodItem
{
    public static function search(string $q = '', string $categorySlug = ''): array
    {
        $sql = 'SELECT f.*, c.name AS category_name, c.slug AS category_slug, c.icon AS category_icon
                FROM food_items f
                JOIN categories c ON c.id = f.category_id
                WHERE 1 = 1';
        $params = [];

        if ($q !== '') {
            $sql .= ' AND (f.name LIKE ? OR f.description LIKE ?)';
            $params[] = "%{$q}%";
            $params[] = "%{$q}%";
        }
        if ($categorySlug !== '') {
            $sql .= ' AND c.slug = ?';
            $params[] = $categorySlug;
        }
        $sql .= ' ORDER BY f.name';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function allWithCategory(): array
    {
        return self::search();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT f.*, c.name AS category_name
             FROM food_items f JOIN categories c ON c.id = f.category_id
             WHERE f.id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO food_items (category_id, name, description, price, image, is_available)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['category_id'], $data['name'], $data['description'],
            $data['price'], $data['image'], $data['is_available'],
        ]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE food_items
             SET category_id = ?, name = ?, description = ?, price = ?, image = ?, is_available = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['category_id'], $data['name'], $data['description'],
            $data['price'], $data['image'], $data['is_available'], $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM food_items WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function countAvailable(): int
    {
        return (int)Database::pdo()
            ->query('SELECT COUNT(*) c FROM food_items WHERE is_available = 1')
            ->fetch()['c'];
    }
}
