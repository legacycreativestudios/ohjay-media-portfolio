<?php
/**
 * Public Reels API Endpoint (/api/reels.php)
 * Returns the list of video reels and portfolio items.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

send_cors_headers();

// Only allow GET or HEAD
if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'HEAD') {
    json_response(['error' => 'Method not allowed'], 405);
}

$reels = load_json_file(REELS_DATA_FILE, []);

// Sort by order
usort($reels, function ($a, $b) {
    return ($a['order'] ?? 999) <=> ($b['order'] ?? 999);
});

// Category filter
$categoryFilter = $_GET['category'] ?? null;
if ($categoryFilter) {
    $categoryFilter = strtolower(trim((string)$categoryFilter));
    $reels = array_values(array_filter($reels, function ($item) use ($categoryFilter) {
        return strtolower($item['category'] ?? '') === $categoryFilter;
    }));
}

// Process URLs
$hostUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$formatted = array_map(function ($item) {
    $src = $item['src'] ?? '';
    
    // If local video file is linked, ensure streaming endpoint is formatted
    if (!empty($item['videoFile'])) {
        $src = '/api/stream.php?video=' . urlencode($item['videoFile']);
    }

    $poster = $item['poster'] ?? '';
    if (!empty($item['posterFile'])) {
        $poster = '/storage/posters/' . urlencode($item['posterFile']);
    }

    return [
        'id'          => $item['id'] ?? uniqid('reel_'),
        'title'       => $item['title'] ?? 'Untitled Reel',
        'category'    => $item['category'] ?? 'Videography',
        'year'        => $item['year'] ?? (string) date('Y'),
        'src'         => $src,
        'poster'      => $poster,
        'videoFile'   => $item['videoFile'] ?? null,
        'posterFile'  => $item['posterFile'] ?? null,
        'featured'    => $item['featured'] ?? true,
        'order'       => $item['order'] ?? 0,
        'description' => $item['description'] ?? '',
    ];
}, $reels);

header('Cache-Control: public, max-age=60, stale-while-revalidate=300');
json_response($formatted, 200);
