<?php
// declare(strict_types=1);

/**
 * Satu-satunya file koneksi database (PDO MySQL) untuk seluruh aplikasi MVC.
 * Default disesuaikan dengan Laragon (host 127.0.0.1, user root, tanpa password).
 */
// function db(): PDO
// {
//     static $pdo = null;
 
//     if ($pdo instanceof PDO) {
//         return $pdo;
//     }

//     $host = getenv('DB_HOST') ?: '127.0.0.1';
//     $port = getenv('DB_PORT') ?: '3306';
//     $dbName = getenv('DB_NAME') ?: 'katalog_order_db';
//     $username = getenv('DB_USER') ?: 'root';
//     $password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
//     $charset = 'utf8mb4';

//     $dsn = sprintf(
//         'mysql:host=%s;port=%s;dbname=%s;charset=%s',
//         $host,
//         $port,
//         $dbName,
//         $charset
//     );

//     $options = [
//         PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//         PDO::ATTR_EMULATE_PREPARES => false,
//     ];

//     $pdo = new PDO($dsn, $username, $password, $options);

//     return $pdo;
// }

declare(strict_types=1);

/**
 * Satu-satunya file koneksi database (PDO MySQL) untuk seluruh aplikasi MVC.
 * Default disesuaikan dengan Laragon (host 127.0.0.1, user root, tanpa password).
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = 'db.starshipcloud.my.id';
    $port = '32190';
    $dbName = 'db_34f0acab';
    $username = 'usr_34f0acab';
    $password = 'KoD6yc5Jq3V7nKORzJ2dP04b';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;port=$port;dbname=$dbName;charset=$charset";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, $username, $password, $options);

    return $pdo;
}
