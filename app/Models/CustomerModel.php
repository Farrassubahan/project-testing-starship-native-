<?php
declare(strict_types=1);

class CustomerModel
{
    public function getAll(string $search = ''): array
    {
        $sql = 'SELECT c.*,
                    COUNT(o.id) AS order_count,
                    COALESCE(SUM(CASE WHEN o.status <> "dibatalkan" THEN o.total_amount ELSE 0 END), 0) AS total_spent
                FROM customers c
                LEFT JOIN orders o ON o.customer_id = c.id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (c.name LIKE :q_name OR c.email LIKE :q_email OR c.phone LIKE :q_phone OR c.city LIKE :q_city)';
            $like = '%' . $search . '%';
            $params[':q_name'] = $like;
            $params[':q_email'] = $like;
            $params[':q_phone'] = $like;
            $params[':q_city'] = $like;
        }

        $sql .= ' GROUP BY c.id ORDER BY c.created_at DESC, c.id DESC';

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getListForSelect(): array
    {
        return db()->query('SELECT id, name, city, phone FROM customers ORDER BY name ASC')->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM customers WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsEmail(string $email, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM customers WHERE email = :email';
        $params = [':email' => $email];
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
            'INSERT INTO customers (name, email, phone, city, address)
             VALUES (:name, :email, :phone, :city, :address)'
        );
        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':city' => $data['city'],
            ':address' => $data['address'],
        ]);
        return (int) db()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = db()->prepare(
            'UPDATE customers
             SET name = :name,
                 email = :email,
                 phone = :phone,
                 city = :city,
                 address = :address
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':city' => $data['city'],
            ':address' => $data['address'],
        ]);
    }

    public function hasOrders(int $id): bool
    {
        $stmt = db()->prepare('SELECT COUNT(*) FROM orders WHERE customer_id = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = db()->prepare('DELETE FROM customers WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
