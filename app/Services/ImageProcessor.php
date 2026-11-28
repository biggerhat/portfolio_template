<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Optimizes uploads with GD: fixes phone-photo rotation, strips EXIF (incl. GPS),
 * caps size, and re-encodes to WebP plus a small thumbnail. GIFs are stored untouched
 * (to keep animation) and reuse themselves as the thumbnail.
 */
class ImageProcessor
{
    public const MAX_SIDE = 2400;

    public const THUMB_SIDE = 800;

    /** @return array{path: string, thumb: string} paths on the public disk */
    public function store(UploadedFile $file, string $dir): array
    {
        $disk = Storage::disk('public');

        if (strtolower($file->getClientOriginalExtension()) === 'gif' || ! function_exists('imagewebp')) {
            $path = $file->store($dir, 'public');

            return ['path' => $path, 'thumb' => $path];
        }

        $src = $this->load($file);
        if (! $src) {
            $path = $file->store($dir, 'public');

            return ['path' => $path, 'thumb' => $path];
        }

        $name = Str::random(32);
        $main = $this->fit($src, self::MAX_SIDE);
        $thumb = $this->fit($src, self::THUMB_SIDE);

        $disk->put("$dir/$name.webp", $this->encode($main, 85));
        $disk->put("$dir/{$name}_thumb.webp", $this->encode($thumb, 78));

        return ['path' => "$dir/$name.webp", 'thumb' => "$dir/{$name}_thumb.webp"];
    }

    private function load(UploadedFile $file): ?\GdImage
    {
        $data = @file_get_contents($file->getRealPath());
        $img = $data ? @imagecreatefromstring($data) : false;
        if (! $img) {
            return null;
        }

        // Respect EXIF orientation for JPEGs
        if (function_exists('exif_read_data') && in_array(strtolower($file->getClientOriginalExtension()), ['jpg', 'jpeg'])) {
            $exif = @exif_read_data($file->getRealPath());
            $angle = match ($exif['Orientation'] ?? 1) {
                3 => 180, 6 => -90, 8 => 90, default => 0
            };
            if ($angle) {
                $img = imagerotate($img, $angle, 0) ?: $img;
            }
        }

        imagealphablending($img, false);
        imagesavealpha($img, true);

        return $img;
    }

    private function fit(\GdImage $img, int $max): \GdImage
    {
        $w = imagesx($img);
        $h = imagesy($img);
        $scale = min(1, $max / max($w, $h));
        if ($scale === 1) {
            return $img;
        }

        $out = imagescale($img, (int) round($w * $scale), (int) round($h * $scale), IMG_BICUBIC);
        imagealphablending($out, false);
        imagesavealpha($out, true);

        return $out;
    }

    private function encode(\GdImage $img, int $quality): string
    {
        ob_start();
        imagewebp($img, null, $quality);

        return ob_get_clean();
    }

    /** Delete a stored image and its thumbnail (if different). */
    public function delete(?string $path, ?string $thumb = null): void
    {
        $paths = array_unique(array_filter([$path, $thumb]));
        if ($paths) {
            Storage::disk('public')->delete($paths);
        }
    }
}
