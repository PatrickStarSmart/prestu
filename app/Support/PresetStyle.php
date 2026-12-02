<?php

namespace App\Support;

use Illuminate\Support\Str;

class PresetStyle
{
    public static function forProduct(string $productName): ?string
    {
        return match (Str::slug($productName)) {
            'warm-aesthetic-pack' => 'warm',
            'moody-dark-pack' => 'moody',
            'bright-clean-pack' => 'clean',
            'vintage-film-pack' => 'vintage',
            'golden-hour-pack' => 'golden',
            'pastel-dream-pack' => 'pastel',
            default => null,
        };
    }

    public static function previewFilter(?string $style): string
    {
        return match ($style) {
            'warm' => 'sepia(.12) saturate(1.25) hue-rotate(-6deg) brightness(1.04) contrast(1.03)',
            'moody' => 'brightness(.80) contrast(1.20) saturate(.78) sepia(.08)',
            'clean' => 'brightness(1.10) contrast(.96) saturate(1.08)',
            'vintage' => 'sepia(.22) saturate(.78) contrast(.88) brightness(1.02)',
            'golden' => 'sepia(.24) saturate(1.28) hue-rotate(-7deg) brightness(1.05) contrast(1.04)',
            'pastel' => 'brightness(1.08) contrast(.88) saturate(.84) hue-rotate(7deg)',
            default => 'none',
        };
    }
}
