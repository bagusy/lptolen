<?php
/**
 * Konfigurasi koneksi database & helper umum.
 * Sesuaikan kredensial DB sesuai environment Anda (XAMPP/Laragon/cPanel).
 */

// ====== Pengaturan koneksi MySQL ======
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'landingpage_produk');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ====== URL dasar (kosong jika di root domain) ======
// Contoh isi: '/landingpageproduk' jika diakses via http://localhost/landingpageproduk
define('BASE_URL', '');

// ====== Folder upload (relatif terhadap root project) ======
define('UPLOAD_DIR', __DIR__ . '/assets/uploads');
define('UPLOAD_URL', BASE_URL . '/assets/uploads');

// ====== Mulai session sekali saja ======
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ====== Koneksi PDO ======
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// ====== Helper umum ======
function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function rupiah($n): string {
    return 'Rp ' . number_format((float)$n, 0, ',', '.');
}

function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}

function setting(string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (db()->query('SELECT key_name, value FROM site_settings') as $row) {
                $cache[$row['key_name']] = $row['value'];
            }
        } catch (Throwable $e) {
            // fall back diam-diam
        }
    }
    return $cache[$key] ?? $default;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(?string $token): bool {
    return !empty($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function flash(string $key, ?string $msg = null) {
    if ($msg === null) {
        $val = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $val;
    }
    $_SESSION['flash'][$key] = $msg;
}
