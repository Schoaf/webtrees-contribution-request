<?php

declare(strict_types=1);

namespace WebtreesShare;

use GdImage;

use function base64_encode;
use function exif_read_data;
use function function_exists;
use function imagecreatefromstring;
use function imageflip;
use function imagegif;
use function imagejpeg;
use function imagepng;
use function imagerotate;
use function imagewebp;
use function ob_get_clean;
use function ob_start;
use function strtolower;

use const IMG_FLIP_HORIZONTAL;

/**
 * Turns a photo clockwise by quarter turns with GD. The camera's orientation (EXIF) is applied first,
 * because the new file has no EXIF data any more.
 */
final class PhotoTurner
{
    private const int JPEG_QUALITY = 90;

    /**
     * @return string|null the turned photo, or null if GD cannot read or write it
     */
    public static function turn(string $binary, string $extension, int $turns): string|null
    {
        $image = @imagecreatefromstring($binary);

        if (!$image instanceof GdImage) {
            return null;
        }

        $image = self::applyExifOrientation($image, $binary);
        $angle = (-90 * $turns) % 360;

        if ($angle !== 0) {
            // GD turns counter-clockwise.
            $turned = imagerotate($image, $angle, 0);

            if (!$turned instanceof GdImage) {
                return null;
            }

            $image = $turned;
        }

        ob_start();

        $is_written = match (strtolower($extension)) {
            'png'   => imagepng($image),
            'gif'   => imagegif($image),
            'webp'  => imagewebp($image, null, self::JPEG_QUALITY),
            default => imagejpeg($image, null, self::JPEG_QUALITY),
        };

        $output = ob_get_clean();

        return $is_written && $output !== false ? $output : null;
    }

    private static function applyExifOrientation(GdImage $image, string $binary): GdImage
    {
        if (!function_exists('exif_read_data')) {
            return $image;
        }

        $exif        = @exif_read_data('data://image/jpeg;base64,' . base64_encode($binary));
        $orientation = (int) ($exif['Orientation'] ?? 1);

        // EXIF orientations 2-8: turn (counter-clockwise, as GD does) and then mirror, so that the picture stands upright.
        $angle = match ($orientation) {
            3, 4    => 180,
            5, 6    => 270,
            7, 8    => 90,
            default => 0,
        };

        if ($angle !== 0) {
            $turned = imagerotate($image, $angle, 0);
            $image  = $turned instanceof GdImage ? $turned : $image;
        }

        if ($orientation === 2 || $orientation === 4 || $orientation === 5 || $orientation === 7) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        return $image;
    }
}
