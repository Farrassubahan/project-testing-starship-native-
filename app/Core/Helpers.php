<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_rupiah(float|int|string $amount): string
{
    $number = (float) $amount;
    return 'Rp ' . number_format($number, 0, ',', '.');
}

function format_tanggal(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return $datetime;
    }

    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $m = (int) date('n', $timestamp);
    return date('d', $timestamp) . ' ' . ($bulan[$m] ?? date('M', $timestamp)) . ' ' . date('Y, H:i', $timestamp);
}

function route_url(string $page = 'dashboard', string $action = 'index', array $params = []): string
{
    $query = array_merge(['page' => $page, 'action' => $action], $params);
    return 'index.php?' . http_build_query($query);
}

function asset_url(string $path): string
{
    $clean = ltrim($path, '/');
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $rawDir = str_replace('\\', '/', dirname($scriptName));
    $baseDir = ($rawDir === '/' || $rawDir === '.') ? '' : rtrim($rawDir, '/');
    $docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
    $publicDir = rtrim(str_replace('\\', '/', realpath(__DIR__ . '/../../public') ?: ''), '/');

    if ($docRoot !== '' && $publicDir !== '' && strcasecmp($docRoot, $publicDir) === 0) {
        return $baseDir . '/' . $clean;
    }

    if (str_ends_with($baseDir, '/public')) {
        return $baseDir . '/' . $clean;
    }

    return $baseDir . '/public/' . $clean;
}

function current_page(): string
{
    return $_GET['page'] ?? 'dashboard';
}

function order_status_label(string $status): string
{
    return match ($status) {
        'menunggu' => 'Menunggu',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
        default => ucfirst($status),
    };
}

function order_status_class(string $status): string
{
    return match ($status) {
        'menunggu' => 'badge-pending',
        'diproses' => 'badge-processing',
        'selesai' => 'badge-done',
        'dibatalkan' => 'badge-cancelled',
        default => 'badge-neutral',
    };
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    return is_string($token) && $sessionToken !== '' && hash_equals($sessionToken, $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
