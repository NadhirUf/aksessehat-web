<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Menghasilkan QR Code standar ISO/IEC 18004 (Byte mode, ECC Level M, versi 1-8)
 * dalam format SVG tanpa ketergantungan paket eksternal.
 */
class QrCodeSvg
{
    /**
     * Tabel versi 1-8 untuk ECC Level M:
     * [maxBytes, dataCodewords, ecPerBlock, [[blockCount, dataPerBlock], ...], alignmentCenters, remainderBits, versionBits]
     *
     * @var array<int, array{0:int, 1:int, 2:int, 3:array<int, array{0:int, 1:int}>, 4:array<int, int>, 5:int, 6:?int}>
     */
    private const VERSIONS_M = [
        1 => [14, 16, 10, [[1, 16]], [], 0, null],
        2 => [26, 28, 16, [[1, 28]], [6, 18], 7, null],
        3 => [42, 44, 26, [[1, 44]], [6, 22], 7, null],
        4 => [62, 64, 18, [[2, 32]], [6, 26], 7, null],
        5 => [84, 86, 24, [[2, 43]], [6, 30], 7, null],
        6 => [106, 108, 16, [[4, 27]], [6, 34], 7, null],
        7 => [122, 124, 18, [[4, 31]], [6, 22, 38], 0, 0x07C94],
        8 => [152, 154, 22, [[2, 38], [2, 39]], [6, 24, 42], 0, 0x085BC],
    ];

    /** Format info 15-bit untuk ECC Level M (00) + mask 0..7 setelah XOR 0x5412 */
    private const FORMAT_INFO_M = [
        0 => 0x5412,
        1 => 0x5125,
        2 => 0x5E7C,
        3 => 0x5B4B,
        4 => 0x45F9,
        5 => 0x40CE,
        6 => 0x4F97,
        7 => 0x4AA0,
    ];

    public static function render(string $payload, int $size = 200, string $label = 'QR Code'): string
    {
        $matrix = self::encode($payload);
        $count = count($matrix);
        $quiet = 4;
        $total = $count + ($quiet * 2);

        $paths = [];
        for ($y = 0; $y < $count; $y++) {
            $runStart = null;
            for ($x = 0; $x <= $count; $x++) {
                $dark = $x < $count && $matrix[$y][$x] === 1;
                if ($dark && $runStart === null) {
                    $runStart = $x;
                } elseif (! $dark && $runStart !== null) {
                    $w = $x - $runStart;
                    $px = $runStart + $quiet;
                    $py = $y + $quiet;
                    $paths[] = "M{$px},{$py}h{$w}v1h-{$w}z";
                    $runStart = null;
                }
            }
        }

        $d = implode('', $paths);
        $escapedLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$total} {$total}" width="{$size}" height="{$size}" role="img" aria-label="{$escapedLabel}" shape-rendering="crispEdges"><rect width="{$total}" height="{$total}" fill="#FFFFFF"/><path d="{$d}" fill="#0F172A"/></svg>
SVG;
    }

    /**
     * @return array<int, array<int, int>>
     */
    public static function encode(string $payload): array
    {
        $bytes = array_values(unpack('C*', $payload) ?: []);
        $len = count($bytes);

        $version = null;
        foreach (self::VERSIONS_M as $v => $spec) {
            if ($len <= $spec[0]) {
                $version = $v;
                break;
            }
        }

        if ($version === null) {
            throw new InvalidArgumentException('Payload terlalu panjang untuk QR versi 1-8.');
        }

        [, $dataCodewordsCount, $ecPerBlock, $blockGroups, $alignCenters, $remainderBits, $versionBits] = self::VERSIONS_M[$version];
        $size = 17 + (4 * $version);

        // 1. Susun bit stream Byte mode (indicator 0100 + 8-bit length + bytes)
        $bits = [];
        self::pushBits($bits, 0b0100, 4);
        self::pushBits($bits, $len, 8);
        foreach ($bytes as $b) {
            self::pushBits($bits, $b, 8);
        }

        $totalDataBits = $dataCodewordsCount * 8;
        $terminator = min(4, $totalDataBits - count($bits));
        self::pushBits($bits, 0, $terminator);

        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($bits) < $totalDataBits) {
            self::pushBits($bits, $padBytes[$padIdx % 2], 8);
            $padIdx++;
        }

        $dataCodewords = [];
        for ($i = 0; $i < $totalDataBits; $i += 8) {
            $val = 0;
            for ($j = 0; $j < 8; $j++) {
                $val = ($val << 1) | $bits[$i + $j];
            }
            $dataCodewords[] = $val;
        }

        // 2. Bagi ke blok & hitung Reed-Solomon ECC
        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;
        $generator = self::rsGenerator($ecPerBlock);

        foreach ($blockGroups as [$count, $blockLen]) {
            for ($b = 0; $b < $count; $b++) {
                $block = array_slice($dataCodewords, $offset, $blockLen);
                $offset += $blockLen;
                $dataBlocks[] = $block;
                $ecBlocks[] = self::rsRemainder($block, $generator);
            }
        }

        // 3. Interleave data & ECC codewords
        $allCodewords = [];
        $maxDataLen = max(array_map('count', $dataBlocks));
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($dataBlocks as $block) {
                if (isset($block[$i])) {
                    $allCodewords[] = $block[$i];
                }
            }
        }
        for ($i = 0; $i < $ecPerBlock; $i++) {
            foreach ($ecBlocks as $ec) {
                $allCodewords[] = $ec[$i];
            }
        }

        $stream = [];
        foreach ($allCodewords as $cw) {
            self::pushBits($stream, $cw, 8);
        }
        for ($i = 0; $i < $remainderBits; $i++) {
            $stream[] = 0;
        }

        // 4. Bangun template matriks dan tanda fungsi (reserved)
        $base = array_fill(0, $size, array_fill(0, $size, 0));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        self::placeFinder($base, $reserved, 0, 0);
        self::placeFinder($base, $reserved, $size - 7, 0);
        self::placeFinder($base, $reserved, 0, $size - 7);
        self::placeSeparators($reserved, $size);
        self::placeTiming($base, $reserved, $size);

        // Dark module
        $base[(4 * $version) + 9][8] = 1;
        $reserved[(4 * $version) + 9][8] = true;

        // Alignment patterns
        if ($alignCenters !== []) {
            foreach ($alignCenters as $cy) {
                foreach ($alignCenters as $cx) {
                    if (self::overlapsFinder($cx, $cy, $size)) {
                        continue;
                    }
                    self::placeAlignment($base, $reserved, $cx, $cy);
                }
            }
        }

        // Cadangkan area format info (dan version info jika versi >= 7)
        self::reserveFormat($reserved, $size);
        if ($versionBits !== null) {
            self::placeVersionInfo($base, $reserved, $size, $versionBits);
        }

        // 5. Tempatkan bit data zig-zag
        self::placeDataBits($base, $reserved, $stream, $size);

        // 6. Evaluasi 8 mask & pilih penalti terendah
        $bestMatrix = $base;
        $bestScore = PHP_INT_MAX;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = $base;
            for ($y = 0; $y < $size; $y++) {
                for ($x = 0; $x < $size; $x++) {
                    if (! $reserved[$y][$x] && self::maskCondition($mask, $y, $x)) {
                        $candidate[$y][$x] ^= 1;
                    }
                }
            }

            self::placeFormatInfo($candidate, $size, self::FORMAT_INFO_M[$mask]);
            $score = self::evaluatePenalty($candidate, $size);

            if ($score < $bestScore) {
                $bestScore = $score;
                $bestMatrix = $candidate;
            }
        }

        return $bestMatrix;
    }

    /**
     * @param array<int, int> $bits
     */
    private static function pushBits(array &$bits, int $value, int $length): void
    {
        for ($i = $length - 1; $i >= 0; $i--) {
            $bits[] = ($value >> $i) & 1;
        }
    }

    /**
     * @return array<int, int>
     */
    private static function rsGenerator(int $degree): array
    {
        $poly = [1];
        for ($i = 0; $i < $degree; $i++) {
            $poly = self::polyMultiply($poly, [1, self::gfExp($i)]);
        }

        return $poly;
    }

    /**
     * @param array<int, int> $data
     * @param array<int, int> $generator
     * @return array<int, int>
     */
    private static function rsRemainder(array $data, array $generator): array
    {
        $ecLen = count($generator) - 1;
        $buffer = array_merge($data, array_fill(0, $ecLen, 0));

        for ($i = 0; $i < count($data); $i++) {
            $factor = $buffer[$i];
            if ($factor === 0) {
                continue;
            }
            for ($j = 0; $j < count($generator); $j++) {
                $buffer[$i + $j] ^= self::gfMul($generator[$j], $factor);
            }
        }

        return array_slice($buffer, count($data));
    }

    /**
     * @param array<int, int> $a
     * @param array<int, int> $b
     * @return array<int, int>
     */
    private static function polyMultiply(array $a, array $b): array
    {
        $res = array_fill(0, count($a) + count($b) - 1, 0);
        foreach ($a as $i => $va) {
            foreach ($b as $j => $vb) {
                $res[$i + $j] ^= self::gfMul($va, $vb);
            }
        }

        return $res;
    }

    private static function gfExp(int $e): int
    {
        $val = 1;
        for ($i = 0; $i < $e; $i++) {
            $val <<= 1;
            if ($val & 0x100) {
                $val ^= 0x11D;
            }
        }

        return $val;
    }

    private static function gfMul(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }
        $res = 0;
        while ($b > 0) {
            if ($b & 1) {
                $res ^= $a;
            }
            $a <<= 1;
            if ($a & 0x100) {
                $a ^= 0x11D;
            }
            $b >>= 1;
        }

        return $res;
    }

    /**
     * @param array<int, array<int, int>> $matrix
     * @param array<int, array<int, bool>> $reserved
     */
    private static function placeFinder(array &$matrix, array &$reserved, int $startX, int $startY): void
    {
        for ($dy = 0; $dy < 7; $dy++) {
            for ($dx = 0; $dx < 7; $dx++) {
                $isBorder = $dx === 0 || $dx === 6 || $dy === 0 || $dy === 6;
                $isInner = $dx >= 2 && $dx <= 4 && $dy >= 2 && $dy <= 4;
                $matrix[$startY + $dy][$startX + $dx] = ($isBorder || $isInner) ? 1 : 0;
                $reserved[$startY + $dy][$startX + $dx] = true;
            }
        }
    }

    /**
     * @param array<int, array<int, bool>> $reserved
     */
    private static function placeSeparators(array &$reserved, int $size): void
    {
        for ($i = 0; $i < 8; $i++) {
            $reserved[7][$i] = true;
            $reserved[$i][7] = true;
            $reserved[7][$size - 1 - $i] = true;
            $reserved[$i][$size - 8] = true;
            $reserved[$size - 8][$i] = true;
            $reserved[$size - 1 - $i][7] = true;
        }
    }

    /**
     * @param array<int, array<int, int>> $matrix
     * @param array<int, array<int, bool>> $reserved
     */
    private static function placeTiming(array &$matrix, array &$reserved, int $size): void
    {
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2 === 0) ? 1 : 0;
            $matrix[6][$i] = $val;
            $reserved[6][$i] = true;
            $matrix[$i][6] = $val;
            $reserved[$i][6] = true;
        }
    }

    private static function overlapsFinder(int $cx, int $cy, int $size): bool
    {
        if ($cx <= 8 && $cy <= 8) {
            return true;
        }
        if ($cx >= $size - 8 && $cy <= 8) {
            return true;
        }
        if ($cx <= 8 && $cy >= $size - 8) {
            return true;
        }

        return false;
    }

    /**
     * @param array<int, array<int, int>> $matrix
     * @param array<int, array<int, bool>> $reserved
     */
    private static function placeAlignment(array &$matrix, array &$reserved, int $cx, int $cy): void
    {
        for ($dy = -2; $dy <= 2; $dy++) {
            for ($dx = -2; $dx <= 2; $dx++) {
                $val = (abs($dx) === 2 || abs($dy) === 2 || ($dx === 0 && $dy === 0)) ? 1 : 0;
                $matrix[$cy + $dy][$cx + $dx] = $val;
                $reserved[$cy + $dy][$cx + $dx] = true;
            }
        }
    }

    /**
     * @param array<int, array<int, bool>> $reserved
     */
    private static function reserveFormat(array &$reserved, int $size): void
    {
        for ($i = 0; $i < 9; $i++) {
            if ($i !== 6) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $reserved[8][$size - 1 - $i] = true;
        }
        for ($i = 0; $i < 7; $i++) {
            $reserved[$size - 1 - $i][8] = true;
        }
    }

    /**
     * @param array<int, array<int, int>> $matrix
     * @param array<int, array<int, bool>> $reserved
     */
    private static function placeVersionInfo(array &$matrix, array &$reserved, int $size, int $versionBits): void
    {
        for ($i = 0; $i < 18; $i++) {
            $bit = ($versionBits >> $i) & 1;
            $a = intdiv($i, 3);
            $b = $size - 11 + ($i % 3);
            $matrix[$a][$b] = $bit;
            $reserved[$a][$b] = true;
            $matrix[$b][$a] = $bit;
            $reserved[$b][$a] = true;
        }
    }

    /**
     * @param array<int, array<int, int>> $matrix
     * @param array<int, array<int, bool>> $reserved
     * @param array<int, int> $stream
     */
    private static function placeDataBits(array &$matrix, array $reserved, array $stream, int $size): void
    {
        $bitIdx = 0;
        $bitCount = count($stream);
        $upward = true;

        for ($x = $size - 1; $x > 0; $x -= 2) {
            if ($x === 6) {
                $x--;
            }

            for ($i = 0; $i < $size; $i++) {
                $y = $upward ? ($size - 1 - $i) : $i;
                for ($dx = 0; $dx < 2; $dx++) {
                    $col = $x - $dx;
                    if (! $reserved[$y][$col]) {
                        $matrix[$y][$col] = $bitIdx < $bitCount ? $stream[$bitIdx++] : 0;
                    }
                }
            }

            $upward = ! $upward;
        }
    }

    private static function maskCondition(int $mask, int $y, int $x): bool
    {
        return match ($mask) {
            0 => ($y + $x) % 2 === 0,
            1 => $y % 2 === 0,
            2 => $x % 3 === 0,
            3 => ($y + $x) % 3 === 0,
            4 => (intdiv($y, 2) + intdiv($x, 3)) % 2 === 0,
            5 => (($y * $x) % 2) + (($y * $x) % 3) === 0,
            6 => ((($y * $x) % 2) + (($y * $x) % 3)) % 2 === 0,
            7 => ((($y + $x) % 2) + (($y * $x) % 3)) % 2 === 0,
            default => false,
        };
    }

    /**
     * @param array<int, array<int, int>> $matrix
     */
    private static function placeFormatInfo(array &$matrix, int $size, int $formatBits): void
    {
        $coords1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];
        $coords2 = [
            [$size - 1, 8], [$size - 2, 8], [$size - 3, 8], [$size - 4, 8], [$size - 5, 8], [$size - 6, 8], [$size - 7, 8],
            [8, $size - 8], [8, $size - 7], [8, $size - 6], [8, $size - 5], [8, $size - 4], [8, $size - 3], [8, $size - 2], [8, $size - 1],
        ];

        for ($i = 0; $i < 15; $i++) {
            $bit = ($formatBits >> (14 - $i)) & 1;
            [$y1, $x1] = $coords1[$i];
            [$y2, $x2] = $coords2[$i];
            $matrix[$y1][$x1] = $bit;
            $matrix[$y2][$x2] = $bit;
        }
    }

    /**
     * @param array<int, array<int, int>> $matrix
     */
    private static function evaluatePenalty(array $matrix, int $size): int
    {
        $penalty = 0;

        // Penalti 1: 5+ modul berurutan berwarna sama per baris & kolom
        for ($y = 0; $y < $size; $y++) {
            $penalty += self::lineRunPenalty($matrix[$y]);
        }
        for ($x = 0; $x < $size; $x++) {
            $col = [];
            for ($y = 0; $y < $size; $y++) {
                $col[] = $matrix[$y][$x];
            }
            $penalty += self::lineRunPenalty($col);
        }

        // Penalti 2: blok 2x2 berwarna sama
        for ($y = 0; $y < $size - 1; $y++) {
            for ($x = 0; $x < $size - 1; $x++) {
                $v = $matrix[$y][$x];
                if ($matrix[$y][$x + 1] === $v && $matrix[$y + 1][$x] === $v && $matrix[$y + 1][$x + 1] === $v) {
                    $penalty += 3;
                }
            }
        }

        // Penalti 4: keseimbangan rasio gelap/terang
        $dark = 0;
        for ($y = 0; $y < $size; $y++) {
            $dark += array_sum($matrix[$y]);
        }
        $percent = ($dark * 100) / ($size * $size);
        $prev5 = intdiv((int) $percent, 5) * 5;
        $next5 = $prev5 + 5;
        $penalty += min(abs($prev5 - 50), abs($next5 - 50)) * 2;

        return $penalty;
    }

    /**
     * @param array<int, int> $line
     */
    private static function lineRunPenalty(array $line): int
    {
        $penalty = 0;
        $run = 0;
        $prev = -1;
        foreach ($line as $cell) {
            if ($cell === $prev) {
                $run++;
            } else {
                if ($run >= 5) {
                    $penalty += 3 + ($run - 5);
                }
                $prev = $cell;
                $run = 1;
            }
        }
        if ($run >= 5) {
            $penalty += 3 + ($run - 5);
        }

        return $penalty;
    }
}
