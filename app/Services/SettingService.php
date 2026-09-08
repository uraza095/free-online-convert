<?php

namespace App\Services;

class SettingService
{
    protected static ?string $storageFile = null;

    protected static function getFilePath(): string
    {
        if (!self::$storageFile) {
            if (function_exists('storage_path') && app()->bound('path.storage')) {
                self::$storageFile = storage_path('app/settings.json');
            } else {
                self::$storageFile = __DIR__ . '/../../storage/app/settings.json';
            }
        }
        return self::$storageFile;
    }

    public static function all(): array
    {
        $file = self::getFilePath();
        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);
            if (is_array($data)) {
                return array_merge(self::defaults(), $data);
            }
        }

        return self::defaults();
    }

    public static function get(string $key, $default = null)
    {
        $settings = self::all();
        return $settings[$key] ?? $default;
    }

    public static function set(string $key, $value): void
    {
        $settings = self::all();
        $settings[$key] = $value;
        self::save($settings);
    }

    public static function setMany(array $values): void
    {
        $settings = self::all();
        foreach ($values as $k => $v) {
            $settings[$k] = $v;
        }
        self::save($settings);
    }

    public static function save(array $settings): bool
    {
        $file = self::getFilePath();
        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return (bool) file_put_contents($file, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public static function getSocialLinks(): array
    {
        $settings = self::all();
        return [
            'instagram' => $settings['social_instagram'] ?? 'https://www.instagram.com/freeonlineconvert',
            'facebook'  => $settings['social_facebook'] ?? 'https://www.facebook.com/freeonlineconvert',
            'youtube'   => $settings['social_youtube'] ?? 'https://www.youtube.com/@freeonlineconvert',
            'tiktok'    => $settings['social_tiktok'] ?? 'https://www.tiktok.com/@freeonlineconvert',
        ];
    }

    public static function defaults(): array
    {
        return [
            'social_instagram' => 'https://www.instagram.com/freeonlineconvert',
            'social_facebook'  => 'https://www.facebook.com/freeonlineconvert',
            'social_youtube'   => 'https://www.youtube.com/@freeonlineconvert',
            'social_tiktok'    => 'https://www.tiktok.com/@freeonlineconvert',
        ];
    }
}
