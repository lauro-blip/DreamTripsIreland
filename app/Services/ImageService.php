<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Admin image uploads: validates, converts to WebP (GD), creates responsive widths
 * (480/960/1600 — same convention as the imported images) and records a Media row.
 */
class ImageService
{
    public const MAX_WIDTH = 2400;

    public function store(UploadedFile $file, string $alt, ?int $adminId = null): Media
    {
        $info = @getimagesize($file->getRealPath());
        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) {
            throw new RuntimeException('Unsupported image type.');
        }
        $src = match ($info[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($file->getRealPath()),
            IMAGETYPE_PNG => imagecreatefrompng($file->getRealPath()),
            IMAGETYPE_WEBP => imagecreatefromwebp($file->getRealPath()),
            IMAGETYPE_GIF => imagecreatefromgif($file->getRealPath()),
        };
        if (! $src) {
            throw new RuntimeException('Could not read the image.');
        }
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $src = $this->orient($src, @exif_read_data($file->getRealPath()) ?: []);
        }
        imagepalettetotruecolor($src);
        imagealphablending($src, true);
        imagesavealpha($src, true);

        $dir = 'images/uploads/'.date('Y/m');
        @mkdir(public_path($dir), 0755, true);
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $name = Str::limit($name, 60, '').'-'.Str::lower(Str::random(6));
        $base = $dir.'/'.$name;

        $w = imagesx($src);
        $h = imagesy($src);
        $fullW = min($w, self::MAX_WIDTH);
        $this->writeWebp($src, $fullW, (int) round($h * $fullW / $w), public_path($base.'.webp'), 82);
        $variants = [];
        foreach (\App\Support\Media::WIDTHS as $vw) {
            if ($vw < $fullW) {
                $this->writeWebp($src, $vw, (int) round($h * $vw / $w), public_path("{$base}-{$vw}w.webp"), 78);
                $variants[] = $vw;
            }
        }
        imagedestroy($src);

        return Media::create([
            'path' => $base.'.webp',
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 250),
            'mime' => 'image/webp',
            'size' => filesize(public_path($base.'.webp')),
            'width' => $fullW,
            'height' => (int) round($h * $fullW / $w),
            'variants' => $variants,
            'alt' => $alt,
            'uploaded_by' => $adminId,
        ]);
    }

    public function delete(Media $media): void
    {
        $base = substr($media->path, 0, -5);
        @unlink(public_path($media->path));
        foreach ((array) $media->variants as $w) {
            @unlink(public_path("{$base}-{$w}w.webp"));
        }
        $media->delete();
    }

    private function writeWebp(\GdImage $src, int $w, int $h, string $path, int $quality): void
    {
        $dst = imagecreatetruecolor($w, $h);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, imagesx($src), imagesy($src));
        imagewebp($dst, $path, $quality);
        imagedestroy($dst);
    }

    private function orient(\GdImage $img, array $exif): \GdImage
    {
        return match ($exif['Orientation'] ?? 1) {
            3 => imagerotate($img, 180, 0),
            6 => imagerotate($img, -90, 0),
            8 => imagerotate($img, 90, 0),
            default => $img,
        };
    }
}
