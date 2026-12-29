<?php

namespace Tests\Unit;

use App\Support\QrCodeSvg;
use PHPUnit\Framework\TestCase;

class QrCodeSvgTest extends TestCase
{
    public function test_it_generates_valid_svg_with_finder_patterns(): void
    {
        $svg = QrCodeSvg::render('http://aksessehat-web.test/tiket/FTFVHA-9K2M7P', 220, 'QR Tiket FTFVHA');

        $this->assertStringStartsWith('<svg ', $svg);
        $this->assertStringContainsString('role="img"', $svg);
        $this->assertStringContainsString('aria-label="QR Tiket FTFVHA"', $svg);
        $this->assertStringContainsString('viewBox="0 0', $svg);

        $matrix = QrCodeSvg::encode('http://aksessehat-web.test/tiket/FTFVHA-9K2M7P');
        $size = count($matrix);
        $this->assertGreaterThanOrEqual(21, $size);

        // Pastikan finder pattern 7x7 pada pojok kiri atas, kanan atas, dan kiri bawah utuh
        foreach ([[0, 0], [0, $size - 7], [$size - 7, 0]] as [$sy, $sx]) {
            $this->assertSame(1, $matrix[$sy][$sx]);
            $this->assertSame(1, $matrix[$sy + 3][$sx + 3]);
            $this->assertSame(0, $matrix[$sy + 1][$sx + 1]);
        }
    }
}
