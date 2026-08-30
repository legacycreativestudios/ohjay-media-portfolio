<?php
/**
 * VideoStream - RFC 7233 Compliant Video Streaming Engine for PHP
 * Handles HTTP Range Requests (206 Partial Content) for seamless scrubbing and buffering.
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

class VideoStream {
    private string $path;
    private $stream = null;
    private int $buffer;
    private int $start = 0;
    private int $end = 0;
    private int $size = 0;
    private string $mime = 'video/mp4';

    public function __construct(string $filePath, int $bufferSize = STREAM_BUFFER_SIZE) {
        $this->path = $filePath;
        $this->buffer = $bufferSize;
    }

    /**
     * Start video stream with range support
     */
    public function start(): void {
        if (!file_exists($this->path) || !is_readable($this->path)) {
            http_response_code(404);
            header('Content-Type: text/plain');
            echo 'Video file not found.';
            exit;
        }

        $this->size = (int) filesize($this->path);
        $this->mime = $this->detectMimeType();
        $this->start = 0;
        $this->end = $this->size - 1;

        // ETag based on file modification and size
        $lastModified = filemtime($this->path);
        $etag = sprintf('"%x-%x"', $lastModified, $this->size);

        // Check conditional headers (304 Not Modified)
        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
            http_response_code(304);
            exit;
        }

        $isRange = false;
        if (isset($_SERVER['HTTP_RANGE'])) {
            $isRange = $this->parseRangeHeader();
        }

        // Set response headers
        send_cors_headers();
        header('Content-Type: ' . $this->mime);
        header('Accept-Ranges: bytes');
        header('ETag: ' . $etag);
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $lastModified) . ' GMT');
        header('Cache-Control: public, max-age=604800, stale-while-revalidate=86400, immutable');

        // Adaptive chunk sizing: fast burst for initial connection, 1MB for sustained playback
        if ($this->start === 0) {
            $this->buffer = 384 * 1024; // 384KB initial burst
        } else {
            $this->buffer = 1024 * 1024; // 1MB sustained
        }

        if ($isRange) {
            http_response_code(206);
            header("Content-Range: bytes {$this->start}-{$this->end}/{$this->size}");
            $length = $this->end - $this->start + 1;
            header("Content-Length: {$length}");
        } else {
            http_response_code(200);
            header("Content-Length: {$this->size}");
        }

        // If client only requested HEAD, stop before sending body
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') {
            exit;
        }

        $this->streamBytes();
    }

    /**
     * Parse the HTTP Range header
     */
    private function parseRangeHeader(): bool {
        $rangeHeader = $_SERVER['HTTP_RANGE'];
        if (!preg_match('/^bytes=\s*(\d*)-(\d*)$/i', $rangeHeader, $matches)) {
            // Invalid range format
            http_response_code(416);
            header("Content-Range: bytes */{$this->size}");
            exit;
        }

        $startStr = $matches[1];
        $endStr = $matches[2];

        if ($startStr === '' && $endStr === '') {
            return false;
        }

        if ($startStr === '') {
            // Suffix range: e.g. bytes=-500 (last 500 bytes)
            $suffix = (int) $endStr;
            $this->start = max(0, $this->size - $suffix);
            $this->end = $this->size - 1;
        } elseif ($endStr === '') {
            // Start range: e.g. bytes=500- (from 500 to end)
            $this->start = (int) $startStr;
            $this->end = $this->size - 1;
        } else {
            // Full range: e.g. bytes=500-1000
            $this->start = (int) $startStr;
            $this->end = (int) $endStr;
        }

        // Validate range bounds
        if ($this->start > $this->end || $this->start >= $this->size) {
            http_response_code(416);
            header("Content-Range: bytes */{$this->size}");
            exit;
        }

        // Clamp end if larger than file size
        if ($this->end >= $this->size) {
            $this->end = $this->size - 1;
        }

        return true;
    }

    /**
     * Stream binary bytes to client
     */
    private function streamBytes(): void {
        // Disable output buffering to send chunks directly
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        $this->stream = @fopen($this->path, 'rb');
        if (!$this->stream) {
            http_response_code(500);
            exit;
        }

        // Seek to start position
        fseek($this->stream, $this->start);
        $remaining = $this->end - $this->start + 1;

        while ($remaining > 0 && !feof($this->stream) && !connection_aborted()) {
            $chunkSize = min($this->buffer, $remaining);
            $data = fread($this->stream, $chunkSize);
            if ($data === false) {
                break;
            }

            echo $data;
            @flush();
            $remaining -= strlen($data);
        }

        fclose($this->stream);
        exit;
    }

    /**
     * Detect MIME type from extension or file info
     */
    private function detectMimeType(): string {
        $ext = strtolower(pathinfo($this->path, PATHINFO_EXTENSION));
        if (isset(ALLOWED_VIDEO_MIMES[$ext])) {
            return ALLOWED_VIDEO_MIMES[$ext];
        }

        if (function_exists('mime_content_type')) {
            $mime = @mime_content_type($this->path);
            if ($mime && str_starts_with($mime, 'video/')) {
                return $mime;
            }
        }

        return 'video/mp4';
    }
}
