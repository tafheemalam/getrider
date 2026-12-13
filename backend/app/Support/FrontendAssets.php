<?php

namespace App\Support;

/**
 * Reads the React build manifest (frontend → backend/public/site) so the
 * server-rendered page can include the hashed JS/CSS files.
 */
class FrontendAssets
{
    public const BUILD_DIR = 'site';

    public static function manifest(): ?array
    {
        static $manifest = false;

        if ($manifest === false) {
            $path = public_path(self::BUILD_DIR.'/.vite/manifest.json');
            $manifest = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;
        }

        return $manifest;
    }

    /** @return array{js: string[], css: string[], preload: string[]}|null */
    public static function entry(string $name = 'index.html'): ?array
    {
        $manifest = static::manifest();
        if (! $manifest || ! isset($manifest[$name])) {
            return null;
        }

        $chunk = $manifest[$name];
        $base = '/'.self::BUILD_DIR.'/';
        $css = array_map(fn ($f) => $base.$f, $chunk['css'] ?? []);
        $preload = [];

        foreach ($chunk['imports'] ?? [] as $import) {
            if (isset($manifest[$import])) {
                $preload[] = $base.$manifest[$import]['file'];
                foreach ($manifest[$import]['css'] ?? [] as $file) {
                    $css[] = $base.$file;
                }
            }
        }

        return [
            'js' => [$base.$chunk['file']],
            'css' => array_values(array_unique($css)),
            'preload' => $preload,
        ];
    }
}
