<?php
declare(strict_types=1);

class ProductModel
{
    public function getAll(string $search = '', string $category = '', string $status = ''): array
    {
        $sql = 'SELECT * FROM products WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (name LIKE :q_name OR sku LIKE :q_sku OR description LIKE :q_desc)';
            $like = '%' . $search . '%';
            $params[':q_name'] = $like;
            $params[':q_sku'] = $like;
            $params[':q_desc'] = $like;
        }

        if ($category !== '') {
            $sql .= ' AND category = :category';
            $params[':category'] = $category;
        }

        if ($status !== '') {
            $sql .= ' AND status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getActiveForOrder(): array
    {
        return db()->query(
            "SELECT id, sku, name, price, stock, unit
             FROM products
             WHERE status = 'aktif' AND stock > 0
             ORDER BY name ASC"
        )->fetchAll();
    }

    public function getCategories(): array
    {
        return db()->query(
            'SELECT DISTINCT category FROM products ORDER BY category ASC'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public function findById(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsSku(string $sku, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE sku = :sku';
        $params = [':sku' => $sku];
        if ($excludeId !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params[':exclude_id'] = $excludeId;
        }
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = db()->prepare(
            'INSERT INTO products (sku, name, category, price, stock, unit, status, description)
             VALUES (:sku, :name, :category, :price, :stock, :unit, :status, :description)'
        );
        $stmt->execute([
            ':sku' => $data['sku'],
            ':name' => $data['name'],
            ':category' => $data['category'],
            ':price' => $data['price'],
            ':stock' => $data['stock'],
            ':unit' => $data['unit'],
            ':status' => $data['status'],
            ':description' => $data['description'],
        ]);
        return (int) db()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = db()->prepare(
            'UPDATE products
             SET sku = :sku,
                 name = :name,
                 category = :category,
                 price = :price,
                 stock = :stock,
                 unit = :unit,
                 status = :status,
                 description = :description
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':sku' => $data['sku'],
            ':name' => $data['name'],
            ':category' => $data['category'],
            ':price' => $data['price'],
            ':stock' => $data['stock'],
            ':unit' => $data['unit'],
            ':status' => $data['status'],
            ':description' => $data['description'],
        ]);
    }

    public function isUsedInOrders(int $id): bool
    {
        $stmt = db()->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = db()->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
