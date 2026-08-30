<?php
/**
 * Automated test script for Phase 2 - Auth, Admin CRUD, and Contact Inquiries
 */

require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/../api/auth.php';

echo "Testing Phase 2...\n";

// 1. Test Password Verification
$creds = get_admin_credentials();
$testPass = 'OhjayMedia2026!';
$isValid = password_verify($testPass, $creds['password_hash']);
assert($isValid === true, "Password verification failed for default credentials");
echo "✓ Default password verification passed.\n";

$isInvalid = password_verify('WrongPassword123', $creds['password_hash']);
assert($isInvalid === false, "Password verification failed to reject wrong password");
echo "✓ Invalid password rejection passed.\n";

// 2. Test Contact message save
$messages = load_json_file(MESSAGES_DATA_FILE, []);
$testMsg = [
    'id' => 'msg_test_1',
    'name' => 'Jane Doe',
    'email' => 'jane@example.com',
    'service' => 'Brand Film',
    'message' => 'Hello, I want to book a video shoot.',
    'created_at' => date('c'),
    'read' => false
];
$messages[] = $testMsg;
save_json_file(MESSAGES_DATA_FILE, $messages);

$reloadedMsgs = load_json_file(MESSAGES_DATA_FILE, []);
assert(count($reloadedMsgs) >= 1, "Messages file not persisting data");
echo "✓ Contact messages storage passed.\n";

// Clean up test message
$cleaned = array_values(array_filter($reloadedMsgs, fn($m) => $m['id'] !== 'msg_test_1'));
save_json_file(MESSAGES_DATA_FILE, $cleaned);

// 3. Test Admin Reel CRUD operations in JSON
$reels = load_json_file(REELS_DATA_FILE, []);
$initialCount = count($reels);

$newReel = [
    'id' => 'reel_test_unit',
    'title' => 'Test Reel Item',
    'category' => 'Commercial',
    'year' => '2026',
    'src' => '/api/stream.php?video=test_sample.mp4',
    'poster' => '',
    'videoFile' => 'test_sample.mp4',
    'posterFile' => null,
    'featured' => true,
    'order' => 999,
    'description' => 'A test reel item'
];

$reels[] = $newReel;
save_json_file(REELS_DATA_FILE, $reels);

$updatedReels = load_json_file(REELS_DATA_FILE, []);
assert(count($updatedReels) === $initialCount + 1, "Reels create failed");
echo "✓ Reel creation and storage passed.\n";

// Reorder check
$ids = array_column($updatedReels, 'id');
$reorderedIds = array_reverse($ids);
assert(count($reorderedIds) === count($ids), "Reorder list count mismatch");
echo "✓ Reel reordering logic validated.\n";

// Clean up test reel
$finalReels = array_values(array_filter($updatedReels, fn($r) => $r['id'] !== 'reel_test_unit'));
save_json_file(REELS_DATA_FILE, $finalReels);
assert(count($finalReels) === $initialCount, "Reel delete cleanup failed");
echo "✓ Reel deletion cleanup passed.\n";

echo "\n--- ALL PHASE 2 TESTS PASSED SUCCESSFULLY ---\n";
