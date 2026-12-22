<?php

declare(strict_types=1);

namespace App\Core;

final class Response
{
    public function __construct(
        private string $content = '',
        private int $statusCode = 200,
        private array $headers = [],
        private ?string $filePath = null
    ) {
    }

    public static function html(
        string $content,
        int $statusCode = 200
    ): self {
        return new self(
            $content,
            $statusCode,
            ['Content-Type' => 'text/html; charset=UTF-8']
        );
    }

    public static function json(
        array $data,
        int $statusCode = 200
    ): self {
        return new self(
            json_encode($data, JSON_THROW_ON_ERROR),
            $statusCode,
            ['Content-Type' => 'application/json; charset=UTF-8']
        );
    }

    public static function redirect(
        string $url,
        int $statusCode = 302
    ): self {
        return new self(
            '',
            $statusCode,
            ['Location' => $url]
        );
    }

    /**
     * Stream a private file with secure response headers.
     */
    public static function file(
        string $path,
        string $mimeType,
        string $filename
    ): self {
        $safeFilename = basename($filename);

        $fallbackFilename = preg_replace(
            '/[^A-Za-z0-9._-]/',
            '_',
            $safeFilename
        );

        if ($fallbackFilename === null || $fallbackFilename === '') {
            $fallbackFilename = 'document';
        }

        $headers = [
            'Content-Type' => $mimeType,
            'Content-Disposition' =>
                'inline; filename="' . $fallbackFilename .
                '"; filename*=UTF-8\'\'' . rawurlencode($safeFilename),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'Referrer-Policy' => 'no-referrer',
            'Cross-Origin-Resource-Policy' => 'same-origin',
        ];

        $fileSize = filesize($path);

        if ($fileSize !== false) {
            $headers['Content-Length'] = (string) $fileSize;
        }

        return new self(
            '',
            200,
            $headers,
            $path
        );
    }

    public function send(): void
    {
        http_response_code($this->statusCode);

        foreach ($this->headers as $name => $value) {
            header($name . ': ' . $value);
        }

        if ($this->filePath !== null) {
            readfile($this->filePath);
            return;
        }

        echo $this->content;
    }
}
