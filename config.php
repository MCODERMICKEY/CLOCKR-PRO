<?php
// ══════════════════════════════════════════
//  CLOCKR PRO — config.php
//  Edit DB_USER and DB_PASS to match your server
// ══════════════════════════════════════════

define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // ← change if needed
define('DB_PASS', '');       // ← change if needed (XAMPP default is blank)
define('DB_NAME', 'clockr_pro');
define('DB_PORT', 3306);

// ── PDO connection (singleton) ──────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                       DB_HOST, DB_PORT, DB_NAME);
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Always return JSON — never let PHP show an HTML error page
            if (ob_get_level()) ob_clean();
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
            exit;
        }
    }
    return $pdo;
}

// ── Settings helpers ─────────────────────────────────
function getSetting(string $key, string $default = ''): string {
    try {
        $st = getDB()->prepare('SELECT cfg_value FROM settings WHERE cfg_key = ? LIMIT 1');
        $st->execute([$key]);
        $val = $st->fetchColumn();
        return ($val !== false) ? (string)$val : $default;
    } catch (Throwable $e) {
        return $default;
    }
}

function setSetting(string $key, $value): void {
    $v = is_array($value) ? json_encode($value) : (string)$value;
    getDB()->prepare(
        'INSERT INTO settings (cfg_key, cfg_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE cfg_value = VALUES(cfg_value)'
    )->execute([$key, $v]);
}

// ── JSON response — clears any buffered output first ─
function jsonResponse($data, int $code = 200): void {
    if (ob_get_level()) ob_clean();
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// ── Session helpers ──────────────────────────────────
function startAppSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('CLOCKR_PRO');
        session_set_cookie_params([
            'lifetime' => 86400,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function requireSession(): void {
    startAppSession();
    if (empty($_SESSION['role'])) {
        jsonResponse(['error' => 'Not authenticated'], 401);
    }
}

function requireAdmin(): void {
    startAppSession();
    if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        jsonResponse(['error' => 'Admin access required'], 403);
    }
}

/** Writable uploads directory (web-accessible under app root). */
function clockr_uploads_dir(): string {
    $dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $faces = $dir . DIRECTORY_SEPARATOR . 'faces';
    if (!is_dir($faces)) {
        @mkdir($faces, 0755, true);
    }
    return $dir;
}

/**
 * If $data is a data:image/...;base64,... URL, save bytes under uploads/ and return relative path.
 * If already a relative uploads/ path or empty, return as-is.
 */
function clockr_store_image_data(?string $data, string $subdir, string $prefix): string {
    if ($data === null || $data === '') {
        return '';
    }
    $data = trim($data);
    if (strncmp($data, 'uploads/', 9) === 0) {
        return $data;
    }
    if (!preg_match('#^data:(image/(?:png|jpeg|jpg|webp|gif));base64,(.+)$#i', $data, $m)) {
        return $data;
    }
    $raw = base64_decode($m[2], true);
    if ($raw === false || $raw === '') {
        return '';
    }
    $mime = strtolower($m[1]);
    $ext = 'jpg';
    if (stripos($mime, 'png') !== false) {
        $ext = 'png';
    } elseif (stripos($mime, 'webp') !== false) {
        $ext = 'webp';
    } elseif (stripos($mime, 'gif') !== false) {
        $ext = 'gif';
    }
    $base = clockr_uploads_dir() . DIRECTORY_SEPARATOR . $subdir;
    if (!is_dir($base)) {
        @mkdir($base, 0755, true);
    }
    $fn = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $full = $base . DIRECTORY_SEPARATOR . $fn;
    if (file_put_contents($full, $raw) === false) {
        return '';
    }
    return 'uploads/' . $subdir . '/' . $fn;
}

/** Remove a stored uploads/ file if it exists (ignore errors). */
function clockr_unlink_upload(?string $rel): void {
    if ($rel === null || $rel === '' || strncmp($rel, 'uploads/', 9) !== 0) {
        return;
    }
    $full = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
    if (is_file($full)) {
        @unlink($full);
    }
}
