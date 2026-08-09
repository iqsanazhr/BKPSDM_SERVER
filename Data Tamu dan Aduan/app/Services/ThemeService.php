<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class ThemeService
{
    protected static string $settingsPath = 'app/settings.json';

    public static function getPresets(): array
    {
        return [
            'royal' => [
                'key' => 'royal',
                'name' => 'Royal Blue (Layanan Online Default)',
                'hex' => '#2b4bab',
                'hover' => '#1e3b8a',
                'light' => '#dbeafe',
                'dark_light' => 'rgba(43, 75, 171, 0.15)',
                'gradient_from' => '#2b4bab',
                'gradient_to' => '#1e3b8a',
            ],
            'indigo' => [
                'key' => 'indigo',
                'name' => 'Indigo Blue',
                'hex' => '#4f46e5',
                'hover' => '#4338ca',
                'light' => '#e0e7ff',
                'dark_light' => 'rgba(79, 70, 229, 0.15)',
                'gradient_from' => '#6366f1',
                'gradient_to' => '#2563eb',
            ],
            'emerald' => [
                'key' => 'emerald',
                'name' => 'Emerald Green',
                'hex' => '#059669',
                'hover' => '#047857',
                'light' => '#d1fae5',
                'dark_light' => 'rgba(5, 150, 105, 0.15)',
                'gradient_from' => '#10b981',
                'gradient_to' => '#0d9488',
            ],
            'rose' => [
                'key' => 'rose',
                'name' => 'Crimson Rose',
                'hex' => '#e11d48',
                'hover' => '#be123c',
                'light' => '#ffe4e6',
                'dark_light' => 'rgba(225, 29, 72, 0.15)',
                'gradient_from' => '#f43f5e',
                'gradient_to' => '#ec4899',
            ],
            'amber' => [
                'key' => 'amber',
                'name' => 'Warm Amber',
                'hex' => '#d97706',
                'hover' => '#b45309',
                'light' => '#fef3c7',
                'dark_light' => 'rgba(217, 119, 6, 0.15)',
                'gradient_from' => '#f59e0b',
                'gradient_to' => '#ea580c',
            ],
            'violet' => [
                'key' => 'violet',
                'name' => 'Royal Purple',
                'hex' => '#7c3aed',
                'hover' => '#6d28d9',
                'light' => '#ede9fe',
                'dark_light' => 'rgba(124, 58, 237, 0.15)',
                'gradient_from' => '#8b5cf6',
                'gradient_to' => '#a855f7',
            ],
            'cyan' => [
                'key' => 'cyan',
                'name' => 'Ocean Cyan',
                'hex' => '#0891b2',
                'hover' => '#0e7490',
                'light' => '#cffaff',
                'dark_light' => 'rgba(8, 145, 178, 0.15)',
                'gradient_from' => '#06b6d4',
                'gradient_to' => '#2563eb',
            ],
            'slate' => [
                'key' => 'slate',
                'name' => 'Dark Slate',
                'hex' => '#334155',
                'hover' => '#1e293b',
                'light' => '#f1f5f9',
                'dark_light' => 'rgba(51, 65, 85, 0.25)',
                'gradient_from' => '#475569',
                'gradient_to' => '#0f172a',
            ],
        ];
    }

    public static function getThemeConfig(): array
    {
        $filePath = storage_path(self::$settingsPath);
        $presets = self::getPresets();
        $defaultTheme = $presets['royal'];

        if (!File::exists($filePath)) {
            return $defaultTheme;
        }

        try {
            $data = json_decode(File::get($filePath), true);
            $key = $data['theme_color'] ?? 'royal';

            if ($key === 'custom' && !empty($data['custom_hex'])) {
                $hex = $data['custom_hex'];
                return [
                    'key' => 'custom',
                    'name' => 'Custom Color (' . strtoupper($hex) . ')',
                    'hex' => $hex,
                    'hover' => self::adjustBrightness($hex, -20),
                    'light' => self::hexToRgba($hex, 0.15),
                    'dark_light' => self::hexToRgba($hex, 0.2),
                    'gradient_from' => $hex,
                    'gradient_to' => self::adjustBrightness($hex, -15),
                ];
            }

            return $presets[$key] ?? $defaultTheme;
        } catch (\Exception $e) {
            return $defaultTheme;
        }
    }

    public static function saveTheme(string $themeKey, ?string $customHex = null): void
    {
        $filePath = storage_path(self::$settingsPath);
        $directory = dirname($filePath);

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $existing = [];
        if (File::exists($filePath)) {
            $existing = json_decode(File::get($filePath), true) ?: [];
        }

        $existing['theme_color'] = $themeKey;
        if ($themeKey === 'custom' && !empty($customHex)) {
            $existing['custom_hex'] = $customHex;
        }

        File::put($filePath, json_encode($existing, JSON_PRETTY_PRINT));
    }

    public static function resetTheme(): void
    {
        $filePath = storage_path(self::$settingsPath);
        if (File::exists($filePath)) {
            $existing = json_decode(File::get($filePath), true) ?: [];
            unset($existing['theme_color'], $existing['custom_hex']);
            File::put($filePath, json_encode($existing, JSON_PRETTY_PRINT));
        }
    }

    protected static function adjustBrightness(string $hex, int $steps): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $r = max(0, min(255, $r + $steps));
        $g = max(0, min(255, $g + $steps));
        $b = max(0, min(255, $b + $steps));

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    protected static function hexToRgba(string $hex, float $alpha = 1.0): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        return "rgba({$r}, {$g}, {$b}, {$alpha})";
    }
}
