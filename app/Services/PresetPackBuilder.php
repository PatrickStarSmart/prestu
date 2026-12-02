<?php

namespace App\Services;

use App\Support\PresetStyle;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use ZipArchive;

class PresetPackBuilder
{
    public function build(string $productName, int $presetCount): string
    {
        if ($presetCount < 1) {
            throw new InvalidArgumentException('A preset pack must contain at least one preset.');
        }

        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('The PHP zip extension is required to build Lightroom preset packs.');
        }

        $slug = Str::slug($productName);
        $style = PresetStyle::forProduct($productName);
        if ($style === null) {
            throw new InvalidArgumentException("No preset style is defined for {$slug}.");
        }

        $path = "presets/{$slug}.zip";
        $temporaryPath = "{$path}.tmp";
        $disk = Storage::disk('local');
        $disk->makeDirectory('presets');

        $archive = new ZipArchive;
        $opened = $archive->open($disk->path($temporaryPath), ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($opened !== true) {
            throw new RuntimeException("Unable to create preset archive for {$productName} (ZIP error {$opened}).");
        }

        for ($number = 1; $number <= $presetCount; $number++) {
            $sequence = str_pad((string) $number, 2, '0', STR_PAD_LEFT);
            $presetName = "{$productName} {$sequence}";
            $entry = "Presets/{$slug}-{$sequence}.xmp";

            if (! $archive->addFromString($entry, $this->xmp($presetName, $style, $number, $presetCount))) {
                $archive->close();
                $disk->delete($temporaryPath);
                throw new RuntimeException("Unable to add {$entry} to the preset archive.");
            }
        }

        if (! $archive->close()) {
            $disk->delete($temporaryPath);
            throw new RuntimeException("Unable to finish preset archive for {$productName}.");
        }

        if (! $disk->move($temporaryPath, $path)) {
            $disk->delete($temporaryPath);
            throw new RuntimeException("Unable to save preset archive for {$productName}.");
        }

        return $path;
    }

    private function xmp(string $presetName, string $style, int $number, int $count): string
    {
        [$settings, $curve] = $this->settings($style, $number, $count);
        $settings = [
            'crs:Version' => '15.0',
            'crs:ProcessVersion' => '11.0',
            'crs:PresetType' => 'Normal',
            'crs:Cluster' => 'Preset Studio',
            'crs:UUID' => $this->uuid($presetName),
            'crs:SupportsAmount' => 'True',
            'crs:Name' => $presetName,
            'crs:Group' => 'Preset Studio',
            'crs:HasSettings' => 'True',
            'crs:WhiteBalance' => 'As Shot',
            'crs:ToneCurveName2012' => 'Custom',
        ] + $settings;

        $attributes = '';
        foreach ($settings as $key => $value) {
            $attributes .= '    ' . $key . '="' . htmlspecialchars((string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8') . '"' . "\n";
        }

        $points = '';
        foreach ($curve as [$input, $output]) {
            $points .= '        <rdf:li>' . $input . ', ' . $output . "</rdf:li>\n";
        }

        return "<?xpacket begin=\"﻿\" id=\"W5M0MpCehiHzreSzNTczkc9d\"?>\n"
            . "<x:xmpmeta xmlns:x=\"adobe:ns:meta/\">\n"
            . "  <rdf:RDF xmlns:rdf=\"http://www.w3.org/1999/02/22-rdf-syntax-ns#\">\n"
            . "    <rdf:Description rdf:about=\"\"\n"
            . "      xmlns:crs=\"http://ns.adobe.com/camera-raw-settings/1.0/\"\n"
            . $attributes
            . "    >\n"
            . "      <crs:ToneCurvePV2012>\n"
            . "        <rdf:Seq>\n"
            . $points
            . "        </rdf:Seq>\n"
            . "      </crs:ToneCurvePV2012>\n"
            . "    </rdf:Description>\n"
            . "  </rdf:RDF>\n"
            . "</x:xmpmeta>\n"
            . "<?xpacket end=\"w\"?>\n";
    }

    private function settings(string $style, int $number, int $count): array
    {
        $strength = $count > 1 ? (($number - 1) / ($count - 1)) * 2 - 1 : 0;

        [$settings, $curve] = match ($style) {
            'warm' => [[
                'crs:Exposure2012' => 0.05,
                'crs:Contrast2012' => 7,
                'crs:Highlights2012' => -24,
                'crs:Shadows2012' => 13,
                'crs:Whites2012' => 7,
                'crs:Blacks2012' => -10,
                'crs:Texture' => 2,
                'crs:Clarity2012' => 2,
                'crs:Dehaze' => 0,
                'crs:Vibrance' => 14,
                'crs:Saturation' => 3,
                'crs:HueAdjustmentOrange' => -3,
                'crs:HueAdjustmentYellow' => -10,
                'crs:SaturationAdjustmentOrange' => 6,
                'crs:SaturationAdjustmentYellow' => 4,
                'crs:LuminanceAdjustmentOrange' => 6,
                'crs:LuminanceAdjustmentYellow' => 5,
                'crs:SplitToningShadowHue' => 215,
                'crs:SplitToningShadowSaturation' => 5,
                'crs:SplitToningHighlightHue' => 42,
                'crs:SplitToningHighlightSaturation' => 13,
                'crs:SplitToningBalance' => 22,
                'crs:GrainAmount' => 0,
                'crs:PostCropVignetteAmount' => -4,
            ], [[0, 0], [32, 25], [64, 61], [128, 130], [192, 199], [255, 255]]],
            'moody' => [[
                'crs:Exposure2012' => -0.15,
                'crs:Contrast2012' => 20,
                'crs:Highlights2012' => -35,
                'crs:Shadows2012' => -18,
                'crs:Whites2012' => -8,
                'crs:Blacks2012' => -20,
                'crs:Texture' => 5,
                'crs:Clarity2012' => 8,
                'crs:Dehaze' => 5,
                'crs:Vibrance' => -5,
                'crs:Saturation' => -7,
                'crs:HueAdjustmentOrange' => -2,
                'crs:HueAdjustmentYellow' => -18,
                'crs:SaturationAdjustmentOrange' => 4,
                'crs:SaturationAdjustmentYellow' => -18,
                'crs:LuminanceAdjustmentOrange' => -3,
                'crs:LuminanceAdjustmentYellow' => -12,
                'crs:SplitToningShadowHue' => 210,
                'crs:SplitToningShadowSaturation' => 17,
                'crs:SplitToningHighlightHue' => 38,
                'crs:SplitToningHighlightSaturation' => 6,
                'crs:SplitToningBalance' => -12,
                'crs:GrainAmount' => 8,
                'crs:PostCropVignetteAmount' => -12,
            ], [[0, 0], [32, 18], [64, 51], [128, 128], [192, 207], [255, 255]]],
            'clean' => [[
                'crs:Exposure2012' => 0.20,
                'crs:Contrast2012' => -7,
                'crs:Highlights2012' => -18,
                'crs:Shadows2012' => 27,
                'crs:Whites2012' => 12,
                'crs:Blacks2012' => 3,
                'crs:Texture' => -3,
                'crs:Clarity2012' => -4,
                'crs:Dehaze' => 0,
                'crs:Vibrance' => 10,
                'crs:Saturation' => 2,
                'crs:HueAdjustmentOrange' => 0,
                'crs:HueAdjustmentYellow' => -5,
                'crs:SaturationAdjustmentOrange' => 2,
                'crs:SaturationAdjustmentYellow' => -4,
                'crs:LuminanceAdjustmentOrange' => 8,
                'crs:LuminanceAdjustmentYellow' => 7,
                'crs:SplitToningShadowHue' => 0,
                'crs:SplitToningShadowSaturation' => 0,
                'crs:SplitToningHighlightHue' => 45,
                'crs:SplitToningHighlightSaturation' => 3,
                'crs:SplitToningBalance' => 15,
                'crs:GrainAmount' => 0,
                'crs:PostCropVignetteAmount' => 0,
            ], [[0, 7], [32, 35], [64, 69], [128, 131], [192, 196], [255, 255]]],
            'vintage' => [[
                'crs:Exposure2012' => 0.02,
                'crs:Contrast2012' => -10,
                'crs:Highlights2012' => -20,
                'crs:Shadows2012' => 10,
                'crs:Whites2012' => -5,
                'crs:Blacks2012' => 13,
                'crs:Texture' => -2,
                'crs:Clarity2012' => -3,
                'crs:Dehaze' => -2,
                'crs:Vibrance' => -4,
                'crs:Saturation' => -12,
                'crs:HueAdjustmentOrange' => 3,
                'crs:HueAdjustmentYellow' => -12,
                'crs:SaturationAdjustmentOrange' => -3,
                'crs:SaturationAdjustmentYellow' => -10,
                'crs:LuminanceAdjustmentOrange' => 5,
                'crs:LuminanceAdjustmentYellow' => 4,
                'crs:SplitToningShadowHue' => 215,
                'crs:SplitToningShadowSaturation' => 10,
                'crs:SplitToningHighlightHue' => 38,
                'crs:SplitToningHighlightSaturation' => 12,
                'crs:SplitToningBalance' => 8,
                'crs:GrainAmount' => 24,
                'crs:GrainSize' => 26,
                'crs:GrainFrequency' => 48,
                'crs:PostCropVignetteAmount' => -8,
            ], [[0, 14], [32, 37], [64, 72], [128, 132], [192, 198], [255, 246]]],
            'golden' => [[
                'crs:Exposure2012' => 0.10,
                'crs:Contrast2012' => 8,
                'crs:Highlights2012' => -28,
                'crs:Shadows2012' => 15,
                'crs:Whites2012' => 8,
                'crs:Blacks2012' => -9,
                'crs:Texture' => 0,
                'crs:Clarity2012' => 1,
                'crs:Dehaze' => 1,
                'crs:Vibrance' => 17,
                'crs:Saturation' => 5,
                'crs:HueAdjustmentOrange' => -4,
                'crs:HueAdjustmentYellow' => -15,
                'crs:SaturationAdjustmentOrange' => 10,
                'crs:SaturationAdjustmentYellow' => 8,
                'crs:LuminanceAdjustmentOrange' => 10,
                'crs:LuminanceAdjustmentYellow' => 8,
                'crs:SplitToningShadowHue' => 215,
                'crs:SplitToningShadowSaturation' => 4,
                'crs:SplitToningHighlightHue' => 38,
                'crs:SplitToningHighlightSaturation' => 20,
                'crs:SplitToningBalance' => 32,
                'crs:GrainAmount' => 0,
                'crs:PostCropVignetteAmount' => -5,
            ], [[0, 0], [32, 26], [64, 62], [128, 130], [192, 198], [255, 255]]],
            'pastel' => [[
                'crs:Exposure2012' => 0.12,
                'crs:Contrast2012' => -12,
                'crs:Highlights2012' => -8,
                'crs:Shadows2012' => 22,
                'crs:Whites2012' => 5,
                'crs:Blacks2012' => 12,
                'crs:Texture' => -4,
                'crs:Clarity2012' => -6,
                'crs:Dehaze' => -1,
                'crs:Vibrance' => 13,
                'crs:Saturation' => -5,
                'crs:HueAdjustmentOrange' => 2,
                'crs:HueAdjustmentYellow' => -8,
                'crs:SaturationAdjustmentOrange' => -2,
                'crs:SaturationAdjustmentYellow' => -12,
                'crs:LuminanceAdjustmentOrange' => 8,
                'crs:LuminanceAdjustmentYellow' => 10,
                'crs:SplitToningShadowHue' => 210,
                'crs:SplitToningShadowSaturation' => 8,
                'crs:SplitToningHighlightHue' => 315,
                'crs:SplitToningHighlightSaturation' => 8,
                'crs:SplitToningBalance' => 25,
                'crs:GrainAmount' => 0,
                'crs:PostCropVignetteAmount' => -3,
            ], [[0, 13], [32, 40], [64, 76], [128, 132], [192, 195], [255, 248]]],
        };

        $settings['crs:Exposure2012'] = round($settings['crs:Exposure2012'] + ($strength * 0.18), 2);
        $settings['crs:Contrast2012'] += (int) round($strength * 8);
        $settings['crs:Vibrance'] += (int) round($strength * 8);

        return [$settings, $curve];
    }

    private function uuid(string $presetName): string
    {
        $hash = md5($presetName);

        return substr($hash, 0, 8) . '-' . substr($hash, 8, 4) . '-4' . substr($hash, 13, 3)
            . '-a' . substr($hash, 17, 3) . '-' . substr($hash, 20, 12);
    }
}
