<?php

declare(strict_types=1);

namespace App\Services\Media;

use App\Core\Env;
use Cloudinary\Cloudinary;
use RuntimeException;
use Throwable;

final class CloudinaryImageStorage
{
    private Cloudinary $cloudinary;

    public function __construct()
    {
        $cloudName = Env::get('CLOUDINARY_CLOUD_NAME');
        $apiKey = Env::get('CLOUDINARY_API_KEY');
        $apiSecret = Env::get('CLOUDINARY_API_SECRET');

        if (!$cloudName || !$apiKey || !$apiSecret) {
            throw new RuntimeException(
                'Cloudinary credentials are not configured.'
            );
        }

        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => $cloudName,
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
            ],
            'url' => [
                'secure' => true,
            ],
        ]);
    }

    public function upload(
        string $temporaryPath,
        string $folder = 'ethiopia-elite/destinations'
    ): string {
        if (!is_file($temporaryPath)) {
            throw new RuntimeException('Uploaded image was not found.');
        }

        try {
            $result = $this->cloudinary->uploadApi()->upload(
                $temporaryPath,
                [
                    'folder' => $folder,
                    'resource_type' => 'image',
                    'unique_filename' => true,
                    'overwrite' => false,
                ]
            );

            $publicId = (string) ($result['public_id'] ?? '');

            if ($publicId === '') {
                throw new RuntimeException(
                    'Cloudinary did not return an image identifier.'
                );
            }

            return 'cloudinary:' . $publicId;
        } catch (Throwable $exception) {
            throw new RuntimeException(
                'Cloudinary image upload failed.',
                0,
                $exception
            );
        }
    }

    public function delete(string $storedIdentifier): bool
    {
        if (!str_starts_with($storedIdentifier, 'cloudinary:')) {
            return false;
        }

        $publicId = substr($storedIdentifier, strlen('cloudinary:'));

        try {
            $result = $this->cloudinary->uploadApi()->destroy(
                $publicId,
                ['resource_type' => 'image']
            );

            return ($result['result'] ?? '') === 'ok';
        } catch (Throwable $exception) {
            throw new RuntimeException(
                'Cloudinary image deletion failed.',
                0,
                $exception
            );
        }
    }
}
