<?php
declare(strict_types=1);

class OrderModel
{
    public const VALID_STATUSES = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];

    public function getAll(string $search = '', string $status = ''): array
    {
        $sql = 'SELECT o.*, c.name AS customer_name, c.city AS customer_city,
                    (SELECT COALESCE(SUM(oi.quantity), 0) FROM order_items oi WHERE oi.order_id = o.id) AS total_qty
                FROM orders o
                JOIN customers c ON c.id = o.customer_id
                WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (o.order_code LIKE :q_code OR c.name LIKE :q_cust OR o.notes LIKE :q_notes)';
            $like = '%' . $search . '%';
            $params[':q_code'] = $like;
            $params[':q_cust'] = $like;
            $params[':q_notes'] = $like;
        }

        if ($status !== '' && in_array($status, self::VALID_STATUSES, true)) {
            $sql .= ' AND o.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY o.order_date DESC, o.id DESC';

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findWithItems(int $id): ?array
    {
        $stmt = db()->prepare(
            'SELECT o.*, c.name AS customer_name, c.email AS customer_email,
                    c.phone AS customer_phone, c.city AS customer_city, c.address AS customer_address
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             WHERE o.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $order = $stmt->fetch();
        if (!$order) {
            return null;
        }

        $itemStmt = db()->prepare(
            'SELECT oi.*, p.sku, p.name AS product_name, p.unit
             FROM order_items oi
             JOIN products p ON p.id = oi.product_id
             WHERE oi.order_id = :order_id
             ORDER BY oi.id ASC'
        );
        $itemStmt->execute([':order_id' => $id]);
        $order['items'] = $itemStmt->fetchAll();

        return $order;
    }

    public function createOrder(int $customerId, array $itemsInput, string $status, string $notes): int
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $mergedItems = [];
            foreach ($itemsInput as $row) {
                $pid = (int) ($row['product_id'] ?? 0);
                $qty = (int) ($row['quantity'] ?? 0);
                if ($pid > 0 && $qty > 0) {
                    $mergedItems[$pid] = ($mergedItems[$pid] ?? 0) + $qty;
                }
            }

            if ($mergedItems === []) {
                throw new RuntimeException('Minimal satu produk dengan jumlah lebih dari 0 wajib dipilih.');
            }

            $totalAmount = 0.0;
            $preparedLines = [];

            $lockProductStmt = $pdo->prepare(
                "SELECT id, name, price, stock, status FROM products WHERE id = :id FOR UPDATE"
            );
            $deductStockStmt = $pdo->prepare(
                'UPDATE products SET stock = stock - :qty WHERE id = :id'
            );

            foreach ($mergedItems as $productId => $qty) {
                $lockProductStmt->execute([':id' => $productId]);
                $product = $lockProductStmt->fetch();

                if (!$product) {
                    throw new RuntimeException("Produk dengan ID {$productId} tidak ditemukan.");
                }
                if ($product['status'] !== 'aktif') {
                    throw new RuntimeException("Produk {$product['name']} sedang nonaktif.");
                }
                if ((int) $product['stock'] < $qty) {
                    throw new RuntimeException(
                        "Stok {$product['name']} tidak mencukupi (tersedia {$product['stock']}, diminta {$qty})."
                    );
                }

                $unitPrice = (float) $product['price'];
                $subtotal = $unitPrice * $qty;
                $totalAmount += $subtotal;

                $preparedLines[] = [
                    'product_id' => $productId,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];

                if ($status !== 'dibatalkan') {
                    $deductStockStmt->execute([
                        ':qty' => $qty,
                        ':id' => $productId,
                    ]);
                }
            }

            $orderCode = $this->generateOrderCode($pdo);

            $insertOrder = $pdo->prepare(
                'INSERT INTO orders (order_code, customer_id, order_date, status, total_amount, notes)
                 VALUES (:order_code, :customer_id, NOW(), :status, :total_amount, :notes)'
            );
            $insertOrder->execute([
                ':order_code' => $orderCode,
                ':customer_id' => $customerId,
                ':status' => $status,
                ':total_amount' => $totalAmount,
                ':notes' => $notes,
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $insertItem = $pdo->prepare(
                'INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal)
                 VALUES (:order_id, :product_id, :quantity, :unit_price, :subtotal)'
            );

            foreach ($preparedLines as $line) {
                $insertItem->execute([
                    ':order_id' => $orderId,
                    ':product_id' => $line['product_id'],
                    ':quantity' => $line['quantity'],
                    ':unit_price' => $line['unit_price'],
                    ':subtotal' => $line['subtotal'],
                ]);
            }

            $pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function updateStatusAndNotes(int $id, string $newStatus, ?string $notes = null): void
    {
        if (!in_array($newStatus, self::VALID_STATUSES, true)) {
            throw new RuntimeException('Status order tidak valid.');
        }

        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('SELECT id, status, notes FROM orders WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $id]);
            $order = $stmt->fetch();

            if (!$order) {
                throw new RuntimeException('Order tidak ditemukan.');
            }

            $oldStatus = $order['status'];
            $itemsStmt = $pdo->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = :order_id');
            $itemsStmt->execute([':order_id' => $id]);
            $items = $itemsStmt->fetchAll();

            if ($oldStatus !== 'dibatalkan' && $newStatus === 'dibatalkan') {
                $restore = $pdo->prepare('UPDATE products SET stock = stock + :qty WHERE id = :id');
                foreach ($items as $item) {
                    $restore->execute([':qty' => (int) $item['quantity'], ':id' => (int) $item['product_id']]);
                }
            } elseif ($oldStatus === 'dibatalkan' && $newStatus !== 'dibatalkan') {
                $check = $pdo->prepare('SELECT name, stock FROM products WHERE id = :id FOR UPDATE');
                $deduct = $pdo->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id');
                foreach ($items as $item) {
                    $check->execute([':id' => (int) $item['product_id']]);
                    $prod = $check->fetch();
                    if (!$prod || (int) $prod['stock'] < (int) $item['quantity']) {
                        $prodName = $prod['name'] ?? 'Produk';
                        throw new RuntimeException("Stok {$prodName} tidak cukup untuk mengaktifkan ulang order ini.");
                    }
                    $deduct->execute([':qty' => (int) $item['quantity'], ':id' => (int) $item['product_id']]);
                }
            }

            $finalNotes = $notes === null ? $order['notes'] : $notes;
            $update = $pdo->prepare('UPDATE orders SET status = :status, notes = :notes WHERE id = :id');
            $update->execute([
                ':status' => $newStatus,
                ':notes' => $finalNotes,
                ':id' => $id,
            ]);

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function deleteOrder(int $id): void
    {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('SELECT id, status FROM orders WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $id]);
            $order = $stmt->fetch();

            if (!$order) {
                throw new RuntimeException('Order tidak ditemukan.');
            }

            if ($order['status'] !== 'dibatalkan') {
                $itemsStmt = $pdo->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = :order_id');
                $itemsStmt->execute([':order_id' => $id]);
                $restore = $pdo->prepare('UPDATE products SET stock = stock + :qty WHERE id = :id');
                foreach ($itemsStmt->fetchAll() as $item) {
                    $restore->execute([':qty' => (int) $item['quantity'], ':id' => (int) $item['product_id']]);
                }
            }

            $del = $pdo->prepare('DELETE FROM orders WHERE id = :id');
            $del->execute([':id' => $id]);

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private function generateOrderCode(PDO $pdo): string
    {
        $prefix = 'ORD-' . date('Ym') . '-';
        $stmt = $pdo->prepare('SELECT order_code FROM orders WHERE order_code LIKE :prefix ORDER BY id DESC LIMIT 1');
        $stmt->execute([':prefix' => $prefix . '%']);
        $lastCode = $stmt->fetchColumn();

        $nextNum = 1;
        if (is_string($lastCode) && preg_match('/-(\d+)$/', $lastCode, $m)) {
            $nextNum = (int) $m[1] + 1;
        }

        return $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
    }
}
