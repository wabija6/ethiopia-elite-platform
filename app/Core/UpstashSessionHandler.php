<?php

declare(strict_types=1);

namespace App\Core;

use SessionHandlerInterface;
use SessionUpdateTimestampHandlerInterface;

final class UpstashSessionHandler implements
    SessionHandlerInterface,
    SessionUpdateTimestampHandlerInterface
{
    private string $url;
    private string $token;

    private string $prefix = 'ethiopia_elite:session:';
    private string $lockKey = '';
    private string $lockToken = '';

    private ?\CurlHandle $curl = null;

    private int $ttl = 1440;

    public function __construct()
    {
        $url = Env::get('ETHIOPIA_ELITE_REDIS_KV_REST_API_URL');
        $token = Env::get('ETHIOPIA_ELITE_REDIS_KV_REST_API_TOKEN');

        if (!$url || !$token) {
            throw new \RuntimeException(
                'Upstash session configuration is missing.'
            );
        }

        if (!str_starts_with($url, 'https://')) {
            throw new \RuntimeException(
                'Upstash session URL must use HTTPS.'
            );
        }

        if (!extension_loaded('curl')) {
            throw new \RuntimeException(
                'The PHP cURL extension is required for sessions.'
            );
        }

        $this->url = rtrim($url, '/');
        $this->token = $token;
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        try {
            $this->releaseLock();
        } finally {
            if ($this->curl !== null) {
                curl_close($this->curl);
                $this->curl = null;
            }
        }

        return true;
    }

    public function read(string $id): string|false
    {
        $this->acquireLock($id);

        $result = $this->command([
            'GET',
            $this->sessionKey($id),
        ]);

        if ($result === null) {
            return '';
        }

        if (!is_string($result)) {
            throw new \RuntimeException(
                'Invalid session data returned by Upstash.'
            );
        }

        return $result;
    }

    public function write(string $id, string $data): bool
    {
        $result = $this->command([
            'SET',
            $this->sessionKey($id),
            $data,
            'EX',
            $this->ttl,
        ]);

        return $result === 'OK';
    }

    public function destroy(string $id): bool
    {
        $this->command([
            'DEL',
            $this->sessionKey($id),
        ]);

        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        // Upstash automatically expires sessions using their TTL.
        return 0;
    }

    public function validateId(string $id): bool
    {
        return $this->command([
            'EXISTS',
            $this->sessionKey($id),
        ]) === 1;
    }

    public function updateTimestamp(string $id, string $data): bool
    {
        $result = $this->command([
            'SET',
            $this->sessionKey($id),
            $data,
            'EX',
            $this->ttl,
        ]);

        return $result === 'OK';
    }

    private function sessionKey(string $id): string
    {
        return $this->prefix . $id;
    }

    private function acquireLock(string $id): void
    {
        $this->lockKey = $this->prefix . 'lock:' . $id;
        $this->lockToken = bin2hex(random_bytes(16));

        for ($attempt = 0; $attempt < 100; $attempt++) {
            $result = $this->command([
                'SET',
                $this->lockKey,
                $this->lockToken,
                'NX',
                'EX',
                60,
            ]);

            if ($result === 'OK') {
                return;
            }

            usleep(50000);
        }

        throw new \RuntimeException(
            'Unable to acquire the session lock. Please retry.'
        );
    }

    private function releaseLock(): void
    {
        if ($this->lockKey === '' || $this->lockToken === '') {
            return;
        }

        $script = <<<'LUA'
if redis.call("GET", KEYS[1]) == ARGV[1] then
    return redis.call("DEL", KEYS[1])
end
return 0
LUA;

        $this->command([
            'EVAL',
            $script,
            1,
            $this->lockKey,
            $this->lockToken,
        ]);

        $this->lockKey = '';
        $this->lockToken = '';
    }

    private function command(array $arguments): mixed
    {
        $body = json_encode(
            $arguments,
            JSON_THROW_ON_ERROR
        );

        if ($this->curl === null) {
            $this->curl = curl_init($this->url);

            if ($this->curl === false) {
                $this->curl = null;

                throw new \RuntimeException(
                    'Unable to initialize the session connection.'
                );
            }
        }

        curl_setopt_array($this->curl, [
            CURLOPT_URL => $this->url,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_TCP_KEEPALIVE => 1,
        ]);

        $response = false;
        $curlError = '';

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $response = curl_exec($this->curl);

            if ($response !== false) {
                break;
            }

            $curlError = curl_error($this->curl);

            if ($attempt < 3) {
                usleep(500000 * $attempt);
            }
        }

        if ($response === false) {
            throw new \RuntimeException(
                'Session connection failed after retries: ' . $curlError
            );
        }

        $httpStatus = (int) curl_getinfo(
            $this->curl,
            CURLINFO_HTTP_CODE
        );

        if ($httpStatus < 200 || $httpStatus >= 300) {
            throw new \RuntimeException(
                'Session service returned HTTP ' . $httpStatus . '.'
            );
        }

        $decoded = json_decode($response, true);

        if (
            !is_array($decoded) ||
            array_key_exists('error', $decoded)
        ) {
            throw new \RuntimeException(
                'The session service returned an invalid response.'
            );
        }

        if (!array_key_exists('result', $decoded)) {
            throw new \RuntimeException(
                'The session service returned an invalid response.'
            );
        }

        return $decoded['result'];
    }
}
