<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizerService
{
    /**
     * Resize (when exceeding maxDimension) and convert uploaded JPEG/PNG/WebP images
     * into WebP format on the given disk. Animated GIFs and unsupported inputs fall
     * back cleanly to Laravel's default store().
     */
    public static function storeAsWebp(
        UploadedFile $file,
        string $disk,
        int $maxDimension = 1200,
        int $quality = 82
    ): string {
        $ext = strtolower($file->getClientOriginalExtension());
        $clientMime = strtolower((string) $file->getMimeType());

        if (!function_exists('imagewebp') || $ext === 'gif' || $clientMime === 'image/gif') {
            return $file->store('', $disk);
        }

        $realPath = $file->getRealPath();
        if ($realPath === false || !is_file($realPath)) {
            return $file->store('', $disk);
        }

        $imageInfo = @getimagesize($realPath);
        if (!is_array($imageInfo) || empty($imageInfo['mime'])) {
            return $file->store('', $disk);
        }

        $mime = strtolower($imageInfo['mime']);
        $src = null;
        $target = null;

        try {
            $src = match ($mime) {
                'image/jpeg', 'image/jpg' => function_exists('imagecreatefromjpeg') ? @imagecreatefromjpeg($realPath) : false,
                'image/png' => function_exists('imagecreatefrompng') ? @imagecreatefrompng($realPath) : false,
                'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realPath) : false,
                default => false,
            };

            if (!$src) {
                return $file->store('', $disk);
            }

            // Correct JPEG orientation based on EXIF header when available
            if (($mime === 'image/jpeg' || $mime === 'image/jpg') && function_exists('exif_read_data')) {
                $exif = @exif_read_data($realPath);
                $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
                $angle = match ($orientation) {
                    3 => 180,
                    6 => -90,
                    8 => 90,
                    default => 0,
                };
                if ($angle !== 0 && function_exists('imagerotate')) {
                    $rotated = @imagerotate($src, $angle, 0);
                    if ($rotated) {
                        $src = $rotated;
                    }
                }
            }

            // Convert palette PNGs to truecolor and preserve alpha transparency
            if (function_exists('imageistruecolor') && !imageistruecolor($src) && function_exists('imagepalettetotruecolor')) {
                @imagepalettetotruecolor($src);
            }
            imagealphablending($src, false);
            imagesavealpha($src, true);

            $origW = imagesx($src);
            $origH = imagesy($src);

            if ($origW <= 0 || $origH <= 0) {
                return $file->store('', $disk);
            }

            $largest = max($origW, $origH);
            if ($largest > $maxDimension) {
                $scale = $maxDimension / $largest;
                $newW = max(1, (int) round($origW * $scale));
                $newH = max(1, (int) round($origH * $scale));

                $target = imagecreatetruecolor($newW, $newH);
                if (!$target) {
                    return $file->store('', $disk);
                }

                imagealphablending($target, false);
                imagesavealpha($target, true);
                $transparent = imagecolorallocatealpha($target, 0, 0, 0, 127);
                imagefilledrectangle($target, 0, 0, $newW, $newH, $transparent);

                imagecopyresampled($target, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                $src = null;
            } else {
                $target = $src;
                $src = null;
            }

            ob_start();
            $ok = imagewebp($target, null, max(1, min(100, $quality)));
            $binary = ob_get_clean();

            $target = null;

            if ($ok && is_string($binary) && $binary !== '') {
                $filename = Str::random(40) . '.webp';
                Storage::disk($disk)->put($filename, $binary);
                return $filename;
            }
        } catch (\Throwable $e) {
            unset($src, $target);
        }

        return $file->store('', $disk);
    }
}
