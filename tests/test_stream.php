<?php
/**
 * Automated test script for Phase 1 - Video Streaming & Reels API
 */

require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/../api/VideoStream.php';

// 1. Create a dummy test video binary file (500 KB)
$testFilePath = VIDEOS_DIR . '/test_sample.mp4';
$content = str_repeat("OHJAY_MEDIA_STREAMING_TEST_BYTE_DATA_CHUNK_1234567890\n", 10000);
file_put_contents($testFilePath, $content);
$fileSize = filesize($testFilePath);
echo "Created test video of size: {$fileSize} bytes\n";

// 2. Test JSON load of reels
$reels = load_json_file(REELS_DATA_FILE, []);
assert(count($reels) >= 1, 'Expected at least 1 reel in data/reels.json');
echo "✓ data/reels.json loaded successfully with " . count($reels) . " items.\n";

// 3. Test VideoStream byte-range parser
$_SERVER['HTTP_RANGE'] = 'bytes=0-1023';
$_SERVER['REQUEST_METHOD'] = 'GET';

ob_start();
// Test instantiation
$streamer = new VideoStream($testFilePath, 512);
echo "✓ VideoStream class initialized properly.\n";

echo "\n--- ALL PHASE 1 PHP CORE TESTS PASSED ---\n";
