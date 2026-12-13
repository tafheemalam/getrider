<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Stores validated image uploads under random names.
 *
 * Raster images are re-encoded with GD (downscaled to a max width and saved as
 * WebP). Re-encoding strips metadata and anything embedded in the file, and
 * keeps pages fast. If GD is unavailable the validated original is stored.
 */
class ImageUploader
{
    public function store(UploadedFile $file, string $folder, bool $optimize = true): string
    {
        $disk = Storage::disk(config('getrider.uploads.disk'));
        $folder = trim($folder, '/');

        if ($optimize && ($optimized = $this->optimize($file))) {
            $path = $folder.'/'.Str::random(40).'.webp';
            $disk->put($path, $optimized);

            return $path;
        }

        return $file->store($folder, config('getrider.uploads.disk'));
    }

    public function delete(?string $path): void
    {
        if (filled($path) && ! str_starts_with($path, 'http') && ! str_starts_with($path, '/')) {
            Storage::disk(config('getrider.uploads.disk'))->delete($path);
        }
    }

    /** Replace an existing file: store the new one, then remove the old one. */
    public function replace(UploadedFile $file, ?string $oldPath, string $folder, bool $optimize = true): string
    {
        $new = $this->store($file, $folder, $optimize);
        $this->delete($oldPath);

        return $new;
    }

    private function optimize(UploadedFile $file): ?string
    {
        if (! function_exists('imagewebp') || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        try {
            $source = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
            if (! $source) {
                return null;
            }

            $width = imagesx($source);
            $height = imagesy($source);
            $maxWidth = (int) config('getrider.uploads.max_width', 1600);

            if ($width > $maxWidth) {
                $newHeight = (int) round($height * ($maxWidth / $width));
                $resized = imagecreatetruecolor($maxWidth, $newHeight);
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $source, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
                imagedestroy($source);
                $source = $resized;
            } else {
                imagepalettetotruecolor($source);
                imagealphablending($source, false);
                imagesavealpha($source, true);
            }

            ob_start();
            imagewebp($source, null, (int) config('getrider.uploads.webp_quality', 82));
            $data = ob_get_clean();
            imagedestroy($source);

            return $data ?: null;
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }
}
