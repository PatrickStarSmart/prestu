<?php

namespace App\Support;

/**
 * Decorative QR-like pattern for the simulation checkout only.
 * It does not encode payment data and cannot be scanned to make a payment.
 */
class PaymentQr
{
    private const MODULES = 33;
    private const QUIET = 4;

    public static function svg(string $seed): string
    {
        $grid = self::matrix($seed);
        $size = count($grid) + self::QUIET * 2;

        $path = '';
        foreach ($grid as $r => $row) {
            foreach ($row as $c => $on) {
                if ($on) {
                    $x = $c + self::QUIET;
                    $y = $r + self::QUIET;
                    $path .= 'M' . $x . ' ' . $y . 'h1v1h-1z';
                }
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $size . ' ' . $size . '"'
            . ' shape-rendering="crispEdges" role="img" aria-label="Kode QR pembayaran">'
            . '<rect width="' . $size . '" height="' . $size . '" fill="#ffffff"/>'
            . '<path d="' . $path . '" fill="#0f172a"/>'
            . '</svg>';
    }

    /**
     * @return array<int, array<int, bool>>
     */
    public static function matrix(string $seed): array
    {
        $size = self::MODULES;
        $grid = array_fill(0, $size, array_fill(0, $size, false));
        $fixed = array_fill(0, $size, array_fill(0, $size, false));

        foreach ([[0, 0], [0, $size - 7], [$size - 7, 0]] as [$top, $left]) {
            for ($r = -1; $r <= 7; $r++) {
                for ($c = -1; $c <= 7; $c++) {
                    $y = $top + $r;
                    $x = $left + $c;
                    if ($y < 0 || $x < 0 || $y >= $size || $x >= $size) {
                        continue;
                    }
                    $fixed[$y][$x] = true;
                    $grid[$y][$x] = self::finderModule($r, $c);
                }
            }
        }

        for ($i = 8; $i < $size - 8; $i++) {
            $fixed[6][$i] = true;
            $grid[6][$i] = $i % 2 === 0;
            $fixed[$i][6] = true;
            $grid[$i][6] = $i % 2 === 0;
        }

        $align = $size - 9;
        for ($r = 0; $r < 5; $r++) {
            for ($c = 0; $c < 5; $c++) {
                $y = $align + $r;
                $x = $align + $c;
                if ($fixed[$y][$x]) {
                    continue;
                }
                $fixed[$y][$x] = true;
                $grid[$y][$x] = $r === 0 || $r === 4 || $c === 0 || $c === 4 || ($r === 2 && $c === 2);
            }
        }

        $state = self::seed($seed);
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($fixed[$r][$c]) {
                    continue;
                }
                $state = self::next($state);
                $grid[$r][$c] = ($state & 0x3) !== 0;
            }
        }

        return $grid;
    }

    private static function finderModule(int $r, int $c): bool
    {
        if ($r < 0 || $r > 6 || $c < 0 || $c > 6) {
            return false;
        }

        $edge = $r === 0 || $r === 6 || $c === 0 || $c === 6;
        $core = $r >= 2 && $r <= 4 && $c >= 2 && $c <= 4;

        return $edge || $core;
    }

    private static function seed(string $seed): int
    {
        ['a' => $a, 'b' => $b] = unpack('Na/Nb', hash('sha256', $seed, true));

        return (($a ^ $b) & 0x7fffffff) ?: 1;
    }

    private static function next(int $state): int
    {
        $state ^= ($state << 13) & 0xffffffff;
        $state ^= $state >> 17;
        $state ^= ($state << 5) & 0xffffffff;

        return $state & 0x7fffffff;
    }
}
