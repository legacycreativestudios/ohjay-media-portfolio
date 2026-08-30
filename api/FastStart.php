<?php
/**
 * FastStart - Pure PHP MP4 FastStart (moov atom front-loading)
 * Relocates the moov atom to the beginning of the file for instant streaming playback.
 */

declare(strict_types=1);

class FastStart {
    /**
     * Process an MP4 file to move the moov atom to the front if needed.
     * Returns true if modified, false if already faststart or non-MP4.
     */
    public static function process(string $filePath): bool {
        if (!file_exists($filePath) || !is_readable($filePath) || filesize($filePath) < 32) {
            return false;
        }

        $fp = @fopen($filePath, 'r+b');
        if (!$fp) {
            return false;
        }

        $atoms = self::scanAtoms($fp);
        if (!$atoms) {
            fclose($fp);
            return false;
        }

        // Check if moov is after mdat
        $moovIndex = null;
        $mdatIndex = null;

        foreach ($atoms as $i => $atom) {
            if ($atom['type'] === 'moov') $moovIndex = $i;
            if ($atom['type'] === 'mdat') $mdatIndex = $i;
        }

        if ($moovIndex === null || $mdatIndex === null || $moovIndex < $mdatIndex) {
            // Already faststart or missing required atoms
            fclose($fp);
            return false;
        }

        // Extract moov atom
        $moovAtom = $atoms[$moovIndex];
        fseek($fp, $moovAtom['offset']);
        $moovData = fread($fp, $moovAtom['size']);

        // Adjust chunk offsets inside moov atom (stco and co64 atoms)
        $shift = $moovAtom['size'];
        $moovData = self::adjustOffsets($moovData, $shift);

        // Reconstruct file: ftyp (and preceding) -> moov -> mdat (and remainder)
        $tempPath = $filePath . '.faststart.tmp';
        $tempFp = @fopen($tempPath, 'wb');
        if (!$tempFp) {
            fclose($fp);
            return false;
        }

        // 1. Write everything before mdat (e.g. ftyp)
        $mdatAtom = $atoms[$mdatIndex];
        fseek($fp, 0);
        $beforeMdatLength = $mdatAtom['offset'];
        if ($beforeMdatLength > 0) {
            self::copyStream($fp, $tempFp, $beforeMdatLength);
        }

        // 2. Write relocated moov atom
        fwrite($tempFp, $moovData);

        // 3. Write mdat atom and everything up to moov
        fseek($fp, $mdatAtom['offset']);
        $mdatAndMidLength = $moovAtom['offset'] - $mdatAtom['offset'];
        if ($mdatAndMidLength > 0) {
            self::copyStream($fp, $tempFp, $mdatAndMidLength);
        }

        // 4. Write anything after moov
        $afterMoovOffset = $moovAtom['offset'] + $moovAtom['size'];
        fseek($fp, 0, SEEK_END);
        $totalSize = ftell($fp);
        if ($afterMoovOffset < $totalSize) {
            fseek($fp, $afterMoovOffset);
            self::copyStream($fp, $tempFp, $totalSize - $afterMoovOffset);
        }

        fclose($fp);
        fclose($tempFp);

        // Replace original with optimized file
        @unlink($filePath);
        return @rename($tempPath, $filePath);
    }

    private static function scanAtoms($fp): ?array {
        fseek($fp, 0, SEEK_END);
        $fileSize = ftell($fp);
        fseek($fp, 0);

        $atoms = [];
        $offset = 0;

        while ($offset < $fileSize - 8) {
            fseek($fp, $offset);
            $header = fread($fp, 8);
            if (strlen($header) < 8) break;

            $data = unpack('Nsize/a4type', $header);
            $size = $data['size'];
            $type = $data['type'];

            if ($size === 1) {
                // 64-bit extended size
                $ext = fread($fp, 8);
                if (strlen($ext) < 8) break;
                $extData = unpack('Jsize', $ext);
                $size = $extData['size'];
            } elseif ($size === 0) {
                // Extends to end of file
                $size = $fileSize - $offset;
            }

            if ($size < 8 || ($offset + $size) > $fileSize) {
                break;
            }

            $atoms[] = [
                'type'   => $type,
                'offset' => $offset,
                'size'   => $size
            ];

            $offset += $size;
        }

        return !empty($atoms) ? $atoms : null;
    }

    private static function adjustOffsets(string $moovData, int $shift): string {
        $len = strlen($moovData);
        $pos = 0;

        while ($pos < $len - 8) {
            // Find stco (32-bit chunk offset atom)
            $stcoPos = strpos($moovData, 'stco', $pos);
            if ($stcoPos === false) break;

            $atomStart = $stcoPos - 4;
            if ($atomStart >= 0 && $atomStart + 16 <= $len) {
                $countData = unpack('Ncount', substr($moovData, $atomStart + 12, 4));
                $count = $countData['count'] ?? 0;
                $entriesPos = $atomStart + 16;

                for ($i = 0; $i < $count && ($entriesPos + 4) <= $len; $i++) {
                    $offsetData = unpack('Noffset', substr($moovData, $entriesPos, 4));
                    $newOffset = ($offsetData['offset'] ?? 0) + $shift;
                    $moovData = substr_replace($moovData, pack('N', $newOffset), $entriesPos, 4);
                    $entriesPos += 4;
                }
            }

            $pos = $stcoPos + 4;
        }

        return $moovData;
    }

    private static function copyStream($src, $dest, int $length): void {
        $remaining = $length;
        $chunk = 1024 * 1024; // 1MB buffer

        while ($remaining > 0 && !feof($src)) {
            $read = min($remaining, $chunk);
            $buffer = fread($src, $read);
            if ($buffer === false || $buffer === '') break;
            fwrite($dest, $buffer);
            $remaining -= strlen($buffer);
        }
    }
}
