<?php

namespace App\Services;

/**
 * Pure PHP deterministic QR-like SVG matrix generator for crisp ticket & certificate previews.
 * For production scanning with standard camera apps, swap with Endroid\QrCode or simple-qrcode.
 */
class QrSvgService
{
    public static function generate(string $code, int $size = 160): string
    {
        $hash = hash('sha256', $code);
        $grid = 21;
        $cell = $size / $grid;
        $rects = '';

        $isFinder = function (int $r, int $c) use ($grid): bool {
            return ($r < 7 && $c < 7)
                || ($r < 7 && $c >= $grid - 7)
                || ($r >= $grid - 7 && $c < 7);
        };

        $drawFinder = function (int $ox, int $oy) use ($cell, &$rects): void {
            $x = $ox * $cell;
            $y = $oy * $cell;
            $s7 = 7 * $cell;
            $s5 = 5 * $cell;
            $s3 = 3 * $cell;
            $rects .= "<rect x='{$x}' y='{$y}' width='{$s7}' height='{$s7}' fill='#071D40' rx='2'/>";
            $rects .= "<rect x='" . ($x + $cell) . "' y='" . ($y + $cell) . "' width='{$s5}' height='{$s5}' fill='#FFFFFF' rx='1'/>";
            $rects .= "<rect x='" . ($x + 2 * $cell) . "' y='" . ($y + 2 * $cell) . "' width='{$s3}' height='{$s3}' fill='#009E9C' rx='1'/>";
        };

        $drawFinder(0, 0);
        $drawFinder($grid - 7, 0);
        $drawFinder(0, $grid - 7);

        for ($r = 0; $r < $grid; $r++) {
            for ($c = 0; $c < $grid; $c++) {
                if ($isFinder($r, $c)) {
                    continue;
                }
                if (($r === 7 && ($c < 8 || $c >= $grid - 8)) || ($c === 7 && ($r < 8 || $r >= $grid - 8))) {
                    continue;
                }
                $idx = ($r * $grid + $c) % strlen($hash);
                $val = hexdec($hash[$idx]);
                if (($val + $r + $c) % 2 === 0 || ($r === 6 && $c % 2 === 0) || ($c === 6 && $r % 2 === 0)) {
                    $x = round($c * $cell, 2);
                    $y = round($r * $cell, 2);
                    $w = round($cell - 0.3, 2);
                    $rects .= "<rect x='{$x}' y='{$y}' width='{$w}' height='{$w}' fill='#071D40' rx='0.6'/>";
                }
            }
        }

        return "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 {$size} {$size}' width='{$size}' height='{$size}' class='rounded-lg bg-white p-1.5 border border-slate-200'>{$rects}</svg>";
    }
}
