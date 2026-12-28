<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Core\Env;

final class ImageUrl
{
    public static function resolve(?string $image, string $fallback = ''): string
    {
        $image = trim((string) $image);

        if ($image === '') {
            return $fallback;
        }

        // Existing external image URLs.
        if (preg_match('#^https?://#i', $image)) {
            return $image;
        }

        // Cloudinary image identifier.
        if (str_starts_with($image, 'cloudinary:')) {
            $cloudName = Env::get('CLOUDINARY_CLOUD_NAME');

            if (!$cloudName) {
                return $fallback;
            }

            $publicId = substr($image, strlen('cloudinary:'));

            if ($publicId === '') {
                return $fallback;
            }

            $encodedId = implode(
                '/',
                array_map('rawurlencode', explode('/', $publicId))
            );

            return 'https://res.cloudinary.com/'
                . rawurlencode($cloudName)
                . '/image/upload/f_auto,q_auto/'
                . $encodedId;
        }

        // Existing root-relative image paths.
        if (str_starts_with($image, '/')) {
            return $image;
        }

        // Existing locally stored destination image filenames.
        return '/assets/images/' . rawurlencode(basename($image));
    }
}
