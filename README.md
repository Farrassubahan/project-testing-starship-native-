# NiagaDesk (PHP Native MVC + 1 File Koneksi Database)

Aplikasi web **Katalog Produk & Order** berbasis PHP Native dengan pola **MVC (Model-View-Controller)** dan **satu file koneksi database PDO MySQL** (`config/database.php`).

## Fitur Utama

1. **Dashboard Operasional (`?page=dashboard`)**
   - Ringkasan omzet order non-batal, jumlah order aktif, produk aktif, dan pelanggan terdaftar langsung dari query MySQL.
   - Antrean order terbaru dengan tombol cepat ubah status (`Proses`, `Selesaikan`) langsung dari dashboard.
   - Daftar produk dengan stok menipis (`<= 10` unit) beserta tautan cepat ke halaman edit stok.
   - Distribusi status order saat ini dan produk paling sering dipesan.
2. **CRUD Produk (`?page=products`)**
   - Tambah, ubah, cari, filter kategori/status, dan hapus produk (dilindungi pengecekan riwayat order).
3. **CRUD Pelanggan (`?page=customers`)**
   - Tambah, ubah, cari pelanggan, melihat jumlah order serta total belanja per pelanggan, dan hapus data.
4. **CRUD Order / Transaksi (`?page=orders`)**
   - Buat order multi-item dalam satu transaksi SQL (`beginTransaction`) yang otomatis menghitung total tagihan dan mengurangi stok produk.
   - Lihat detail rincian item order, perbarui status/catatan (pembatalan order otomatis mengembalikan stok), dan hapus order.

## Struktur Folder MVC

```text
katalog-order-mvc/
├── config/
│   └── database.php          # Satu-satunya file koneksi database (PDO MySQL)
├── database/
│   └── schema.sql            # DDL tabel & data awal contoh
├── app/
│   ├── Core/
│   │   ├── Controller.php    # Base controller (render, redirect, CSRF)
│   │   └── Helpers.php       # Formatter Rupiah/tanggal, URL helper, flash message
│   ├── Models/
│   │   ├── DashboardModel.php
│   │   ├── ProductModel.php
│   │   ├── CustomerModel.php
│   │   └── OrderModel.php
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── CustomerController.php
│   │   └── OrderController.php
│   └── Views/
│       ├── layouts/main.php
│       ├── dashboard/index.php
│       ├── products/{index,form}.php
│       ├── customers/{index,form}.php
│       ├── orders/{index,create,detail}.php
│       └── errors/db_error.php
├── public/
│   ├── index.php             # Front controller / router
│   ├── css/app.css
│   └── js/app.js
└── index.php                 # Entry point agar bisa dijalankan dari root atau Laragon
```

## Cara Menjalankan (Laragon / PHP Built-in Server)

1. Jalankan **MySQL** di Laragon (`Start All` atau start service MySQL di port `3306`).
2. Impor file `database/schema.sql` ke MySQL (via HeidiSQL, phpMyAdmin, atau CLI):
   ```powershell
   mysql -u root < database/schema.sql
   ```
3. Cek `config/database.php` jika username/password/port MySQL Anda berbeda (default: host `127.0.0.1`, port `3306`, db `katalog_order_db`, user `root`, password kosong).
4. Jalankan server PHP dari folder `katalog-order-mvc`:
   ```powershell
   php -S localhost:8080 -t public
   ```
   Lalu buka `http://localhost:8080` di browser.
