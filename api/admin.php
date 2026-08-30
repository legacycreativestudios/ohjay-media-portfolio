<?php
/**
 * Admin Management API Endpoint (/api/admin.php)
 * Full CRUD operations for Reels and Contact Inquiries.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Authentication required
require_admin_auth();

send_cors_headers();

$action = $_GET['action'] ?? 'list';
$method = $_SERVER['REQUEST_METHOD'];

// Helper to get request body (JSON or POST)
function get_request_data(): array {
    $raw = file_get_contents('php://input');
    if ($raw) {
        $json = json_decode($raw, true);
        if (is_array($json)) {
            return $json;
        }
    }
    return $_POST;
}

switch ($action) {
    // -------------------------------------------------------------
    // List all reels for admin panel
    // -------------------------------------------------------------
    case 'list':
        $reels = load_json_file(REELS_DATA_FILE, []);
        usort($reels, fn($a, $b) => ($a['order'] ?? 999) <=> ($b['order'] ?? 999));
        json_response(['success' => true, 'reels' => $reels], 200);
        break;

    // -------------------------------------------------------------
    // Create new reel item
    // -------------------------------------------------------------
    case 'create':
        if ($method !== 'POST') {
            json_response(['error' => 'Method not allowed'], 405);
        }
        $data = get_request_data();
        $title = trim((string)($data['title'] ?? ''));
        $category = trim((string)($data['category'] ?? 'Videography'));
        $year = trim((string)($data['year'] ?? date('Y')));

        if ($title === '') {
            json_response(['error' => 'Reel title is required'], 400);
        }

        $reels = load_json_file(REELS_DATA_FILE, []);
        $maxOrder = 0;
        foreach ($reels as $r) {
            if (($r['order'] ?? 0) > $maxOrder) {
                $maxOrder = (int)$r['order'];
            }
        }

        $newReel = [
            'id'          => 'reel_' . substr(md5(uniqid('', true)), 0, 8),
            'title'       => $title,
            'category'    => $category,
            'year'        => $year,
            'src'         => trim((string)($data['src'] ?? '')),
            'poster'      => trim((string)($data['poster'] ?? '')),
            'videoFile'   => $data['videoFile'] ?? null,
            'posterFile'  => $data['posterFile'] ?? null,
            'featured'    => (bool)($data['featured'] ?? true),
            'order'       => $maxOrder + 1,
            'description' => trim((string)($data['description'] ?? '')),
            'created_at'  => date('c'),
        ];

        // Format src if videoFile is set
        if (!empty($newReel['videoFile']) && empty($newReel['src'])) {
            $newReel['src'] = '/api/stream.php?video=' . urlencode($newReel['videoFile']);
        }

        // Format poster if posterFile is set
        if (!empty($newReel['posterFile']) && empty($newReel['poster'])) {
            $newReel['poster'] = '/storage/posters/' . urlencode($newReel['posterFile']);
        }

        $reels[] = $newReel;
        if (!save_json_file(REELS_DATA_FILE, $reels)) {
            json_response(['error' => 'Failed to save reel data to disk'], 500);
        }

        json_response(['success' => true, 'reel' => $newReel, 'message' => 'Reel created successfully'], 201);
        break;

    // -------------------------------------------------------------
    // Update existing reel
    // -------------------------------------------------------------
    case 'update':
        if ($method !== 'POST') {
            json_response(['error' => 'Method not allowed'], 405);
        }
        $data = get_request_data();
        $id = $data['id'] ?? null;
        if (!$id) {
            json_response(['error' => 'Reel ID is required for update'], 400);
        }

        $reels = load_json_file(REELS_DATA_FILE, []);
        $index = -1;
        foreach ($reels as $i => $r) {
            if (($r['id'] ?? '') === $id) {
                $index = $i;
                break;
            }
        }

        if ($index === -1) {
            json_response(['error' => 'Reel not found'], 404);
        }

        $current = $reels[$index];

        if (isset($data['title'])) $current['title'] = trim((string)$data['title']);
        if (isset($data['category'])) $current['category'] = trim((string)$data['category']);
        if (isset($data['year'])) $current['year'] = trim((string)$data['year']);
        if (isset($data['src'])) $current['src'] = trim((string)$data['src']);
        if (isset($data['poster'])) $current['poster'] = trim((string)$data['poster']);
        if (isset($data['videoFile'])) $current['videoFile'] = $data['videoFile'];
        if (isset($data['posterFile'])) $current['posterFile'] = $data['posterFile'];
        if (isset($data['featured'])) $current['featured'] = (bool)$data['featured'];
        if (isset($data['order'])) $current['order'] = (int)$data['order'];
        if (isset($data['description'])) $current['description'] = trim((string)$data['description']);
        $current['updated_at'] = date('c');

        // Refresh links if file updated
        if (!empty($current['videoFile'])) {
            $current['src'] = '/api/stream.php?video=' . urlencode($current['videoFile']);
        }
        if (!empty($current['posterFile'])) {
            $current['poster'] = '/storage/posters/' . urlencode($current['posterFile']);
        }

        $reels[$index] = $current;
        if (!save_json_file(REELS_DATA_FILE, $reels)) {
            json_response(['error' => 'Failed to save updated reel data'], 500);
        }

        json_response(['success' => true, 'reel' => $current, 'message' => 'Reel updated successfully'], 200);
        break;

    // -------------------------------------------------------------
    // Delete reel
    // -------------------------------------------------------------
    case 'delete':
        if ($method !== 'POST') {
            json_response(['error' => 'Method not allowed'], 405);
        }
        $data = get_request_data();
        $id = $data['id'] ?? null;
        if (!$id) {
            json_response(['error' => 'Reel ID is required'], 400);
        }

        $reels = load_json_file(REELS_DATA_FILE, []);
        $found = null;
        $filtered = [];

        foreach ($reels as $r) {
            if (($r['id'] ?? '') === $id) {
                $found = $r;
            } else {
                $filtered[] = $r;
            }
        }

        if (!$found) {
            json_response(['error' => 'Reel not found'], 404);
        }

        // Delete associated files if requested and local
        if (!empty($data['deleteFiles'])) {
            if (!empty($found['videoFile'])) {
                $vPath = VIDEOS_DIR . DIRECTORY_SEPARATOR . sanitize_filename($found['videoFile']);
                if (file_exists($vPath)) @unlink($vPath);
            }
            if (!empty($found['posterFile'])) {
                $pPath = POSTERS_DIR . DIRECTORY_SEPARATOR . sanitize_filename($found['posterFile']);
                if (file_exists($pPath)) @unlink($pPath);
            }
        }

        save_json_file(REELS_DATA_FILE, array_values($filtered));
        json_response(['success' => true, 'message' => 'Reel deleted successfully'], 200);
        break;

    // -------------------------------------------------------------
    // Reorder reels
    // -------------------------------------------------------------
    case 'reorder':
        if ($method !== 'POST') {
            json_response(['error' => 'Method not allowed'], 405);
        }
        $data = get_request_data();
        $orderedIds = $data['ids'] ?? [];
        if (!is_array($orderedIds) || empty($orderedIds)) {
            json_response(['error' => 'Array of reel IDs is required'], 400);
        }

        $reels = load_json_file(REELS_DATA_FILE, []);
        $reelsById = [];
        foreach ($reels as $r) {
            $reelsById[$r['id']] = $r;
        }

        $newReels = [];
        $order = 1;
        foreach ($orderedIds as $id) {
            if (isset($reelsById[$id])) {
                $item = $reelsById[$id];
                $item['order'] = $order++;
                $newReels[] = $item;
                unset($reelsById[$id]);
            }
        }

        // Append any remaining items
        foreach ($reelsById as $item) {
            $item['order'] = $order++;
            $newReels[] = $item;
        }

        save_json_file(REELS_DATA_FILE, $newReels);
        json_response(['success' => true, 'reels' => $newReels, 'message' => 'Reels reordered successfully'], 200);
        break;

    // -------------------------------------------------------------
    // Contact Messages Management
    // -------------------------------------------------------------
    case 'messages':
        $messages = load_json_file(MESSAGES_DATA_FILE, []);
        json_response(['success' => true, 'messages' => array_reverse($messages)], 200);
        break;

    case 'delete_message':
        if ($method !== 'POST') {
            json_response(['error' => 'Method not allowed'], 405);
        }
        $data = get_request_data();
        $id = $data['id'] ?? null;
        $messages = load_json_file(MESSAGES_DATA_FILE, []);
        $filtered = array_values(array_filter($messages, fn($m) => ($m['id'] ?? '') !== $id));
        save_json_file(MESSAGES_DATA_FILE, $filtered);
        json_response(['success' => true, 'message' => 'Message deleted'], 200);
        break;

    default:
        json_response(['error' => 'Invalid action'], 400);
}
