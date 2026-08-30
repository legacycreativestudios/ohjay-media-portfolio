<?php
/**
 * Image Optimizer - Converts public JPG/PNG images to modern, fast WebP
 */
$dirs = [
    __DIR__ . '/../public',
    __DIR__ . '/../src/assets'
];

foreach ($dirs as $dir) {
    $files = glob($dir . '/*.{jpg,JPG,jpeg,JPEG,png,PNG}', GLOB_BRACE);
    echo "Optimizing images in $dir...\n";

foreach ($files as $file) {
    $basename = basename($file);
    if ($basename === 'favicon.png' || $basename === 'logo.png') continue;

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $origSize = filesize($file);

    if ($ext === 'jpg' || $ext === 'jpeg') {
        $img = @imagecreatefromjpeg($file);
    } else {
        $img = @imagecreatefrompng($file);
    }

    if (!$img) continue;

    $width = imagesx($img);
    $height = imagesy($img);

    // Max 1800px width/height for web performance
    $maxDim = 1800;
    if ($width > $maxDim || $height > $maxDim) {
        $ratio = min($maxDim / $width, $maxDim / $height);
        $newW = (int)($width * $ratio);
        $newH = (int)($height * $ratio);

        $resized = imagecreatetruecolor($newW, $newH);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $width, $height);
        imagedestroy($img);
        $img = $resized;
    }

    // Save as optimized WebP
    $webpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $file);
    imagewebp($img, $webpPath, 84);

    // Also re-save the JPG with high efficiency
    imagejpeg($img, $file, 84);

    imagedestroy($img);

    $newSize = filesize($file);
    $webpSize = file_exists($webpPath) ? filesize($webpPath) : 0;

    echo sprintf("✓ %s: %s -> JPG %s / WebP %s (Saved %d%%)\n",
        $basename,
        formatBytes($origSize),
        formatBytes($newSize),
        formatBytes($webpSize),
        round((1 - $webpSize / $origSize) * 100)
    );
  }
}

function formatBytes($bytes) {
    if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
    return $bytes . ' B';
}
