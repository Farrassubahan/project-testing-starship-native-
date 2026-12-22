<?php
declare(strict_types=1);

class DashboardModel
{
    public function getSummary(): array
    {
        $pdo = db();

        $orderStats = $pdo->query(
            "SELECT
                COUNT(*) AS total_orders,
                COALESCE(SUM(CASE WHEN status <> 'dibatalkan' THEN total_amount ELSE 0 END), 0) AS active_revenue,
                SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) AS pending_orders,
                SUM(CASE WHEN status = 'diproses' THEN 1 ELSE 0 END) AS processing_orders,
                SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) AS completed_orders,
                SUM(CASE WHEN status = 'dibatalkan' THEN 1 ELSE 0 END) AS cancelled_orders
             FROM orders"
        )->fetch();

        $productStats = $pdo->query(
            "SELECT
                COUNT(*) AS total_products,
                SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END) AS active_products,
                SUM(CASE WHEN status = 'aktif' AND stock <= 10 THEN 1 ELSE 0 END) AS low_stock_count
             FROM products"
        )->fetch();

        $customerCount = (int) $pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn();

        return [
            'total_orders' => (int) ($orderStats['total_orders'] ?? 0),
            'active_revenue' => (float) ($orderStats['active_revenue'] ?? 0),
            'pending_orders' => (int) ($orderStats['pending_orders'] ?? 0),
            'processing_orders' => (int) ($orderStats['processing_orders'] ?? 0),
            'completed_orders' => (int) ($orderStats['completed_orders'] ?? 0),
            'cancelled_orders' => (int) ($orderStats['cancelled_orders'] ?? 0),
            'total_products' => (int) ($productStats['total_products'] ?? 0),
            'active_products' => (int) ($productStats['active_products'] ?? 0),
            'low_stock_count' => (int) ($productStats['low_stock_count'] ?? 0),
            'total_customers' => $customerCount,
        ];
    }

    public function getActionableOrders(int $limit = 8): array
    {
        $stmt = db()->prepare(
            "SELECT o.id, o.order_code, o.order_date, o.status, o.total_amount,
                    c.name AS customer_name, c.city AS customer_city,
                    (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.id) AS item_count
             FROM orders o
             JOIN customers c ON c.id = o.customer_id
             ORDER BY
                CASE o.status
                    WHEN 'menunggu' THEN 1
                    WHEN 'diproses' THEN 2
                    WHEN 'selesai' THEN 3
                    ELSE 4
                END,
                o.order_date DESC, o.id DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getLowStockProducts(int $threshold = 10, int $limit = 6): array
    {
        $stmt = db()->prepare(
            "SELECT id, sku, name, category, stock, unit, price
             FROM products
             WHERE status = 'aktif' AND stock <= :threshold
             ORDER BY stock ASC, name ASC
             LIMIT :limit"
        );
        $stmt->bindValue(':threshold', $threshold, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTopProducts(int $limit = 5): array
    {
        $stmt = db()->prepare(
            "SELECT p.id, p.sku, p.name, p.category,
                    COALESCE(SUM(CASE WHEN o.status <> 'dibatalkan' THEN oi.quantity ELSE 0 END), 0) AS total_sold,
                    COALESCE(SUM(CASE WHEN o.status <> 'dibatalkan' THEN oi.subtotal ELSE 0 END), 0) AS revenue
             FROM products p
             LEFT JOIN order_items oi ON oi.product_id = p.id
             LEFT JOIN orders o ON o.id = oi.order_id
             GROUP BY p.id, p.sku, p.name, p.category
             HAVING total_sold > 0
             ORDER BY total_sold DESC, revenue DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
