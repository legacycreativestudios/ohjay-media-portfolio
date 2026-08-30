<?php
/**
 * Video & Poster Upload API Endpoint (/api/upload.php)
 * Secure file upload handler for portfolio media.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Authentication required
require_admin_auth();

send_cors_headers();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed. Use POST multipart/form-data.'], 405);
}

$uploadedType = null;
$fileInfo = null;

if (isset($_FILES['video']) && $_FILES['video']['error'] !== UPLOAD_ERR_NO_FILE) {
    $uploadedType = 'video';
    $fileInfo = $_FILES['video'];
} elseif (isset($_FILES['poster']) && $_FILES['poster']['error'] !== UPLOAD_ERR_NO_FILE) {
    $uploadedType = 'poster';
    $fileInfo = $_FILES['poster'];
} elseif (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
    $fileInfo = $_FILES['file'];
    $ext = strtolower(pathinfo($fileInfo['name'], PATHINFO_EXTENSION));
    $uploadedType = isset(ALLOWED_VIDEO_MIMES[$ext]) ? 'video' : 'poster';
} else {
    json_response(['error' => 'No file uploaded. Expected field: video, poster, or file.'], 400);
}

// Check PHP upload errors
if ($fileInfo['error'] !== UPLOAD_ERR_OK) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE   => 'The uploaded file exceeds the upload_max_filesize directive in php.ini.',
        UPLOAD_ERR_FORM_SIZE  => 'The uploaded file exceeds the MAX_FILE_SIZE directive.',
        UPLOAD_ERR_PARTIAL    => 'The uploaded file was only partially uploaded.',
        UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder on the server.',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
        UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the file upload.',
    ];
    $msg = $errorMessages[$fileInfo['error']] ?? 'Unknown upload error occurred.';
    json_response(['error' => $msg], 400);
}

$originalName = $fileInfo['name'];
$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$tmpPath = $fileInfo['tmp_name'];
$size = (int) $fileInfo['size'];

if ($uploadedType === 'video') {
    // Validate video extensions & MIME
    if (!isset(ALLOWED_VIDEO_MIMES[$ext])) {
        json_response([
            'error' => "Invalid video format (.{$ext}). Allowed: " . implode(', ', array_keys(ALLOWED_VIDEO_MIMES))
        ], 400);
    }

    // Limit video size (500MB max)
    $maxSize = 500 * 1024 * 1024;
    if ($size > $maxSize) {
        json_response(['error' => 'Video file size exceeds maximum limit of 500MB.'], 400);
    }

    $sanitized = sanitize_filename(pathinfo($originalName, PATHINFO_FILENAME));
    $newFileName = 'reel_' . substr(md5(uniqid('', true)), 0, 8) . '_' . $sanitized . '.' . $ext;
    $destPath = VIDEOS_DIR . DIRECTORY_SEPARATOR . $newFileName;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        json_response(['error' => 'Failed to store video file in storage directory.'], 500);
    }

    // Apply MP4 FastStart (relocate moov atom to byte 0 for instant streaming)
    require_once __DIR__ . '/FastStart.php';
    if ($ext === 'mp4' || $ext === 'mov' || $ext === 'm4v') {
        @FastStart::process($destPath);
    }

    json_response([
        'success'      => true,
        'type'         => 'video',
        'fileName'     => $newFileName,
        'originalName' => $originalName,
        'size'         => $size,
        'mime'         => ALLOWED_VIDEO_MIMES[$ext],
        'streamUrl'    => '/api/stream.php?video=' . urlencode($newFileName),
    ], 200);

} else {
    // Validate image extensions & MIME
    if (!isset(ALLOWED_IMAGE_MIMES[$ext])) {
        json_response([
            'error' => "Invalid image format (.{$ext}). Allowed: " . implode(', ', array_keys(ALLOWED_IMAGE_MIMES))
        ], 400);
    }

    // Limit image size (15MB max)
    $maxSize = 15 * 1024 * 1024;
    if ($size > $maxSize) {
        json_response(['error' => 'Image file size exceeds maximum limit of 15MB.'], 400);
    }

    $sanitized = sanitize_filename(pathinfo($originalName, PATHINFO_FILENAME));
    $newFileName = 'poster_' . substr(md5(uniqid('', true)), 0, 8) . '_' . $sanitized . '.' . $ext;
    $destPath = POSTERS_DIR . DIRECTORY_SEPARATOR . $newFileName;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        json_response(['error' => 'Failed to store poster image in storage directory.'], 500);
    }

    json_response([
        'success'      => true,
        'type'         => 'poster',
        'fileName'     => $newFileName,
        'originalName' => $originalName,
        'size'         => $size,
        'mime'         => ALLOWED_IMAGE_MIMES[$ext],
        'url'          => '/storage/posters/' . urlencode($newFileName),
    ], 200);
}
