<?php
/**
 * Ohjay Media Portfolio - Backend Configuration & Utilities
 */

// Prevent direct execution notices
declare(strict_types=1);

// Error reporting
error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', '0');

// Base Paths
define('BASE_DIR', realpath(__DIR__ . '/..') ?: dirname(__DIR__));
define('DATA_DIR', BASE_DIR . DIRECTORY_SEPARATOR . 'data');
define('STORAGE_DIR', BASE_DIR . DIRECTORY_SEPARATOR . 'storage');
define('VIDEOS_DIR', STORAGE_DIR . DIRECTORY_SEPARATOR . 'videos');
define('POSTERS_DIR', STORAGE_DIR . DIRECTORY_SEPARATOR . 'posters');
define('REELS_DATA_FILE', DATA_DIR . DIRECTORY_SEPARATOR . 'reels.json');
define('MESSAGES_DATA_FILE', DATA_DIR . DIRECTORY_SEPARATOR . 'messages.json');

// Streaming Settings
define('STREAM_BUFFER_SIZE', 256 * 1024); // 256KB per chunk for smooth, responsive playback

// Admin Credentials
// Default password hash for 'OhjayMedia2026!'
// Hash generated with password_hash('OhjayMedia2026!', PASSWORD_DEFAULT)
define('ADMIN_USERNAME', getenv('ADMIN_USERNAME') ?: 'admin');
define('ADMIN_PASSWORD_HASH', getenv('ADMIN_PASSWORD_HASH') ?: '$2y$10$b6yjOWbYxq8yoeQmkyAB4uKXmlXmOkEppmTz7cnmocO39vJiz/Sb2'); // Default: 'OhjayMedia2026!'
define('SESSION_NAME', 'ohjay_admin_session');

// Allowed Video & Image MIME types
define('ALLOWED_VIDEO_MIMES', [
    'mp4'  => 'video/mp4',
    'webm' => 'video/webm',
    'mov'  => 'video/quicktime',
    'm4v'  => 'video/x-m4v',
    'ogv'  => 'video/ogg',
]);

define('ALLOWED_IMAGE_MIMES', [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp',
    'gif'  => 'image/gif',
]);

// Initialize storage directories if they do not exist
function init_storage_directories(): void {
    $dirs = [DATA_DIR, STORAGE_DIR, VIDEOS_DIR, POSTERS_DIR];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }
}

// Call directory initializer
init_storage_directories();

/**
 * Send standard CORS headers
 */
function send_cors_headers(): void {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '*';
    header("Access-Control-Allow-Origin: $origin");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, Range, X-Requested-With, X-CSRF-Token");
    header("Access-Control-Expose-Headers: Content-Range, Content-Length, Accept-Ranges, ETag");

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

/**
 * Return JSON response and exit
 */
function json_response(array $data, int $status = 200): void {
    send_cors_headers();
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Sanitize filename to prevent directory traversal and special character issues
 */
function sanitize_filename(string $filename): string {
    $filename = basename($filename);
    $filename = preg_replace('/[\x00-\x1F\x7F]/', '', $filename);
    $filename = preg_replace('/[^a-zA-Z0-9\._-]/', '_', $filename);
    return trim($filename, '._-') ?: 'file_' . uniqid();
}

/**
 * Safe JSON load helper
 */
function load_json_file(string $filePath, array $default = []): array {
    if (!file_exists($filePath)) {
        return $default;
    }
    $content = @file_get_contents($filePath);
    if ($content === false || trim($content) === '') {
        return $default;
    }
    $decoded = json_decode($content, true);
    return is_array($decoded) ? $decoded : $default;
}

/**
 * Safe JSON save helper with atomic file writing
 */
function save_json_file(string $filePath, array $data): bool {
    $tempFile = $filePath . '.' . uniqid('tmp_', true);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }
    if (@file_put_contents($tempFile, $json) === false) {
        return false;
    }
    return @rename($tempFile, $filePath);
}
