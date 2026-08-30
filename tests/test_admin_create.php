<?php
/**
 * Test Admin Reel Create Action
 */
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['SCRIPT_FILENAME'] = 'c:\\Users\\OPEYEMI\\Documents\\ohjay media\\ohjay-media-portfolio\\api\\admin.php';
$_GET['action'] = 'create';

require_once __DIR__ . '/../api/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_username'] = 'admin';
$_SESSION['csrf_token'] = 'test_token';

$_POST = [
    'title' => 'Test Bridal Reel',
    'category' => 'Brand Film',
    'year' => '2026',
    'videoFile' => 'reel_c04fc634_Bridal_Reel.mp4',
    'posterFile' => 'poster_test.jpg',
    'src' => '/api/stream.php?video=reel_c04fc634_Bridal_Reel.mp4',
    'poster' => '/storage/posters/poster_test.jpg'
];

ob_start();
require __DIR__ . '/../api/admin.php';
$response = ob_get_clean();

$data = json_decode($response, true);
assert($data !== null, "Invalid JSON returned: $response");
assert(($data['success'] ?? false) === true, "Create failed: " . ($data['error'] ?? 'Unknown error'));
echo "✓ admin.php?action=create executed successfully!\n";
echo "Created reel title: " . ($data['reel']['title'] ?? '') . "\n";

// Clean up
$reels = json_decode(file_get_contents(__DIR__ . '/../data/reels.json'), true);
$cleaned = array_values(array_filter($reels, fn($r) => $r['title'] !== 'Test Bridal Reel'));
file_put_contents(__DIR__ . '/../data/reels.json', json_encode($cleaned, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "✓ Cleaned up test record.\n";
