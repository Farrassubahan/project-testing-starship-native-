-- Schema database untuk project PHP Native MVC: Katalog Produk & Order
-- Jalankan di Laragon (HeidiSQL / phpMyAdmin / MySQL CLI)

CREATE DATABASE IF NOT EXISTS katalog_order_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE katalog_order_db;

x`

CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    city VARCHAR(80) NOT NULL,
    address TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(40) NOT NULL UNIQUE,
    customer_id INT NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('menunggu', 'diproses', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'menunggu',
    total_amount DECIMAL(14, 2) NOT NULL DEFAULT 0.00,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(12, 2) NOT NULL,
    subtotal DECIMAL(14, 2) NOT NULL,
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data awal contoh untuk pengujian CRUD dan Dashboard
INSERT INTO products (sku, name, category, price, stock, unit, status, description) VALUES
('KOP-001', 'Biji Kopi Arabika Gayo 250g', 'Minuman', 78000.00, 34, 'pack', 'aktif', 'Roast medium untuk seduhan manual dan espresso.'),
('KOP-002', 'Kopi Susu Botol 1 Liter', 'Minuman', 65000.00, 8, 'botol', 'aktif', 'Siap saji dalam kemasan botol kaca dingin.'),
('TEH-001', 'Teh Hijau Melati Kaleng 100g', 'Minuman', 45000.00, 22, 'kaleng', 'aktif', 'Daun teh pilihan dengan aroma melati alami.'),
('MER-001', 'Tumbler Stainless 500ml', 'Merchandise', 125000.00, 6, 'pcs', 'aktif', 'Dinding ganda tahan panas dan dingin hingga 8 jam.'),
('MER-002', 'Tote Bag Kanvas Tebal', 'Merchandise', 55000.00, 19, 'pcs', 'aktif', 'Kanvas natural 12 oz dengan jahitan rapi.'),
('KMS-001', 'Box Kraft Pengiriman 25x20x10', 'Kemasan', 4500.00, 120, 'pcs', 'aktif', 'Kardus lipat E-flute untuk pengiriman paket.'),
('SNK-001', 'Cookies Cokelat Kacang 180g', 'Makanan Ringan', 38000.00, 4, 'toples', 'aktif', 'Dipanggang harian dalam batch kecil.'),
('MER-003', 'Gelas Kaca Sablon Edisi Lama', 'Merchandise', 32000.00, 0, 'pcs', 'nonaktif', 'Stok edisi lama sudah habis dan diarsipkan.')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO customers (name, email, phone, city, address) VALUES
('Kedai Sore Bandung', 'order@kedaisore.id', '081223344556', 'Bandung', 'Jl. Cihapit No. 18, Bandung Wetan'),
('Toko Bahan Pangan Sejahtera', 'pengadaan@pangansejahtera.id', '081398765432', 'Jakarta Selatan', 'Jl. Fatmawati Raya No. 42, Cilandak'),
('Dapur Seduh Nusantara', 'halo@dapurseduh.id', '085611223344', 'Yogyakarta', 'Jl. Kaliurang KM 6, Sleman'),
('Raka Pratama', 'raka.pratama@surat.id', '087855667788', 'Surabaya', 'Jl. Dharmahusada Indah No. 9'),
('Nadia Kusuma', 'nadia.kusuma@surat.id', '082199887766', 'Semarang', 'Jl. Pandanaran No. 105')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO orders (order_code, customer_id, order_date, status, total_amount, notes) VALUES
('ORD-202612-001', 1, '2026-12-20 09:30:00', 'selesai', 446000.00, 'Dikirim via kurir reguler, sudah diterima.'),
('ORD-202612-002', 2, '2026-12-21 14:15:00', 'diproses', 515000.00, 'Minta packing tambahan box kraft.'),
('ORD-202612-003', 3, '2026-12-22 10:45:00', 'menunggu', 306000.00, 'Menunggu konfirmasi transfer bank.'),
('ORD-202612-004', 4, '2026-12-22 16:20:00', 'menunggu', 190000.00, 'Catatan: kirim sore hari.'),
('ORD-202612-005', 5, '2026-12-19 11:00:00', 'dibatalkan', 110000.00, 'Dibatalkan oleh pelanggan sebelum kirim.')
ON DUPLICATE KEY UPDATE status = VALUES(status);

INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal)
SELECT o.id, p.id, v.qty, v.price, v.qty * v.price
FROM (
    SELECT 'ORD-202612-001' AS code, 'KOP-001' AS sku, 4 AS qty, 78000.00 AS price
    UNION ALL SELECT 'ORD-202612-001', 'KOP-002', 2, 65000.00
    UNION ALL SELECT 'ORD-202612-001', 'KMS-001', 1, 4000.00
    UNION ALL SELECT 'ORD-202612-002', 'MER-001', 3, 125000.00
    UNION ALL SELECT 'ORD-202612-002', 'TEH-001', 2, 45000.00
    UNION ALL SELECT 'ORD-202612-002', 'KMS-001', 10, 5000.00
    UNION ALL SELECT 'ORD-202612-003', 'KOP-001', 3, 78000.00
    UNION ALL SELECT 'ORD-202612-003', 'SNK-001', 2, 36000.00
    UNION ALL SELECT 'ORD-202612-004', 'KOP-002', 2, 65000.00
    UNION ALL SELECT 'ORD-202612-004', 'MER-002', 1, 60000.00
    UNION ALL SELECT 'ORD-202612-005', 'MER-002', 2, 55000.00
) AS v
JOIN orders o ON o.order_code = v.code
JOIN products p ON p.sku = v.sku
WHERE NOT EXISTS (
    SELECT 1 FROM order_items oi WHERE oi.order_id = o.id AND oi.product_id = p.id
);
