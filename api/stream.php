<?php
/**
 * Video Streaming Endpoint (/api/stream.php)
 * Streams uploaded video files with RFC 7233 byte-range support.
 * Usage:
 *   /api/stream.php?video=my_video.mp4
 *   /api/stream.php?id=reel-1
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/VideoStream.php';

// Check for video filename or reel ID
$videoName = $_GET['video'] ?? null;
$reelId = $_GET['id'] ?? null;

if (!$videoName && !$reelId) {
    http_response_code(400);
    header('Content-Type: text/plain');
    echo 'Missing video parameter. Provide ?video=filename.mp4 or ?id=reel-id';
    exit;
}

$targetPath = null;

// If reel ID provided, lookup in reels.json
if ($reelId) {
    $reels = load_json_file(REELS_DATA_FILE, []);
    $found = null;
    foreach ($reels as $reel) {
        if (($reel['id'] ?? '') === $reelId) {
            $found = $reel;
            break;
        }
    }

    if ($found) {
        if (!empty($found['videoFile'])) {
            $videoName = $found['videoFile'];
        } elseif (!empty($found['src']) && preg_match('/^https?:\/\//i', $found['src'])) {
            // Redirect to remote URL if external CDN
            header('Location: ' . $found['src'], true, 302);
            exit;
        }
    }
}

if ($videoName) {
    // Sanitize to prevent path traversal
    $safeName = sanitize_filename($videoName);
    $possiblePath = VIDEOS_DIR . DIRECTORY_SEPARATOR . $safeName;

    if (file_exists($possiblePath) && is_file($possiblePath)) {
        $targetPath = $possiblePath;
    }
}

if (!$targetPath || !file_exists($targetPath)) {
    http_response_code(404);
    header('Content-Type: text/plain');
    echo 'Requested video not found.';
    exit;
}

// Stream video with full byte-range support
$stream = new VideoStream($targetPath);
$stream->start();
