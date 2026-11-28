<?php

declare(strict_types=1);

/**
 * Bootstrap aplikasi PesanMenu.
 *
 * Dimuat oleh public/index.php, tests/*, dan bin/*.php.
 * Mengembalikan instance PesanMenu\Core\App yang siap dijalankan.
 */

$root = dirname(__DIR__);

// ---------------------------------------------------------------------------
// 1. Muat .env (jika ada) TANPA menimpa environment yang sudah di-set di server.
// ---------------------------------------------------------------------------
$envFile = $root . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (str_starts_with($line, 'export ')) {
            $line = substr($line, 7);
        }
        $pos = strpos($line, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($line, 0, $pos));
        $value = trim(substr($line, $pos + 1));
        if ($key === '' || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $key)) {
            continue;
        }
        // Buang kutip pembungkus bila ada.
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = $value[strlen($value) - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }
        if (getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

// ---------------------------------------------------------------------------
// 2. Zona waktu & mode error aman.
// ---------------------------------------------------------------------------
$timezone = (string) (getenv('APP_TIMEZONE') ?: 'Asia/Jakarta');
try {
    new DateTimeZone($timezone);
} catch (\Throwable) {
    $timezone = 'Asia/Jakarta';
}
date_default_timezone_set($timezone);

$debug = filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN);
$production = strtolower((string) (getenv('APP_ENV') ?: 'development')) === 'production';

error_reporting(E_ALL);
// Jangan bocorkan detail error ke pengguna di produksi.
ini_set('display_errors', (!$production && $debug) ? '1' : '0');
ini_set('display_startup_errors', (!$production && $debug) ? '1' : '0');
ini_set('log_errors', '1');
if (ini_get('zend.exception_ignore_args') !== false) {
    // Kurangi kebocoran argumen (mis. password) di stack trace.
    ini_set('zend.exception_ignore_args', '1');
}

// ---------------------------------------------------------------------------
// 3. Autoloader (Composer bila ada, plus fallback PSR-4 tanpa vendor).
// ---------------------------------------------------------------------------
$vendorAutoload = $root . '/vendor/autoload.php';
if (is_file($vendorAutoload)) {
    require $vendorAutoload;
}

spl_autoload_register(static function (string $class) use ($root): void {
    $prefix = 'PesanMenu\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = $root . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// ---------------------------------------------------------------------------
// 4. Sesi server-side yang kuat (CSRF, flash, auth, keranjang).
// ---------------------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = $root . '/storage/sessions';
    if (!is_dir($sessionPath)) {
        @mkdir($sessionPath, 0775, true);
    }
    $secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (getenv('TRUST_PROXY') === 'true' && strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
    session_name((string) (getenv('SESSION_NAME') ?: 'pesanmenu_session'));
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.sid_length', '48');
    ini_set('session.sid_bits_per_character', '5');
    ini_set('session.gc_maxlifetime', (string) max(300, (int) (getenv('SESSION_IDLE_TIMEOUT') ?: 3600)));
    if (is_dir($sessionPath) && is_writable($sessionPath)) {
        session_save_path($sessionPath);
    }
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ---------------------------------------------------------------------------
// 5. Helper global aman (didefinisikan sekali).
// ---------------------------------------------------------------------------

if (!function_exists('e')) {
    /**
     * Escape output untuk HTML. Wajib untuk SEMUA output berasal dari user/DB.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return \PesanMenu\Core\App::instance()->url($path);
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return \PesanMenu\Core\App::instance()->asset($path);
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect internal-only (tidak ada open redirect).
     */
    function redirect(string $path): void
    {
        // Hanya izinkan path internal yang diawali '/' (bukan //host, http(s)://).
        if (!str_starts_with($path, '/') || str_starts_with($path, '//')) {
            $path = '/';
        }
        header('Location: ' . $path, true, 303);
        exit;
    }
}

if (!function_exists('remember_old')) {
    /**
     * Simpan input lama untuk repopulate form setelah validasi gagal.
     *
     * @param array<string,mixed> $values
     */
    function remember_old(array $values): void
    {
        $_SESSION['_flash']['old'] = $values;
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        $old = $_SESSION['_flash']['old'][$key] ?? null;
        if ($old === null) {
            return $default;
        }
        return is_scalar($old) ? (string) $old : $default;
    }
}

if (!function_exists('clear_old')) {
    function clear_old(): void
    {
        unset($_SESSION['_flash']['old']);
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="'
            . e(\PesanMenu\Core\Csrf::token()) . '">';
    }
}

if (!function_exists('menu_image')) {
    /** Resolve image_key menu: uploaded /media/menu, aset statis, atau placeholder. */
    function menu_image(?string $key): string
    {
        $key = trim((string) $key);
        $app = \PesanMenu\Core\App::instance();
        if ($key === '') {
            return $app->asset('img/menu-placeholder.svg');
        }
        // aset statis yang dikirim repo (mis. assets/img/menu/foo.svg)
        if (str_starts_with($key, 'assets/')) {
            return $app->url($key);
        }
        // upload tersimpan di storage/uploads/menu/<32hex>.(jpg|png|webp)
        if (preg_match('#^menu/[a-f0-9]{32}\.(jpg|png|webp)$#', $key)) {
            return $app->url('/media/menu/' . rawurlencode(basename($key)));
        }
        return $app->asset(ltrim($key, '/'));
    }
}
if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return \PesanMenu\Core\Csrf::token();
    }
}

// ---------------------------------------------------------------------------
// 6. Bangun aplikasi.
// ---------------------------------------------------------------------------
$config = require $root . '/config/app.php';

return new \PesanMenu\Core\App($config, $root);
