<?php
/**
 * Test Admin UI Rendering
 */
$_SERVER['HTTP_HOST'] = 'localhost:8000';
$_SERVER['SCRIPT_FILENAME'] = 'index.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SESSION = [];

ob_start();
include __DIR__ . '/../admin/index.php';
$html = ob_get_clean();

assert(strpos($html, 'Studio Access') !== false, 'Login page title not rendered');
assert(strpos($html, 'admin.css') !== false, 'admin.css link not rendered');
assert(strpos($html, 'usernameInput') !== false, 'Login form input not rendered');
echo "✓ Admin login view renders successfully.\n";

// Test logged in state
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_username'] = 'admin';
$_SESSION['csrf_token'] = 'test_token';

ob_start();
include __DIR__ . '/../admin/index.php';
$authHtml = ob_get_clean();

assert(strpos($authHtml, 'Studio CMS') !== false, 'Dashboard header not rendered');
assert(strpos($authHtml, 'statTotalReels') !== false, 'Stats card not rendered');
assert(strpos($authHtml, 'videoDropzone') !== false, 'Video dropzone not rendered');
echo "✓ Admin dashboard view renders successfully with authenticated session.\n";

echo "\n--- ALL PHASE 3 TESTS PASSED ---\n";
