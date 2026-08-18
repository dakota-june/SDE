<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Http;

use function array_filter;
use function array_key_exists;
use function is_array;
use function is_int;
use function is_numeric;
use function is_string;
use function max;
use function preg_match;
use function strtolower;
use function strtotime;
use function time;
use function trim;

/**
 * The cache validators and freshness lifetime we remember for a single URL.
 *
 * CCP's static data endpoints fully support ETag and Last-Modified, so this is
 * what lets us turn a weekly "download the SDE" job into a conditional request
 * that usually comes back as an empty 304.
 */
final readonly class CacheMetadata
{
    public function __construct(
        public ?string $etag = null,
        public ?string $lastModified = null,
        public ?int $expiresAt = null,
        public ?int $buildNumber = null,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            etag: self::stringOrNull($data['etag'] ?? null),
            lastModified: self::stringOrNull($data['last_modified'] ?? null),
            expiresAt: self::intOrNull($data['expires_at'] ?? null),
            buildNumber: self::intOrNull($data['build_number'] ?? null),
        );
    }

    /**
     * Build metadata from a response's headers.
     *
     * Laravel types Response::headers() as a plain array, so this accepts one
     * and normalises defensively rather than forcing a cast at every caller.
     *
     * @param  array<array-key, mixed>  $headers
     */
    public static function fromHeaders(array $headers, ?int $buildNumber = null, ?int $now = null): self
    {
        $now ??= time();

        return new self(
            etag: self::header($headers, 'ETag'),
            lastModified: self::header($headers, 'Last-Modified'),
            expiresAt: self::resolveExpiry($headers, $now),
            buildNumber: $buildNumber,
        );
    }

    /**
     * Headers that ask the origin to only send a body when something changed.
     *
     * @return array<string, string>
     */
    public function conditionalHeaders(): array
    {
        return array_filter([
            'If-None-Match' => $this->etag,
            'If-Modified-Since' => $this->lastModified,
        ], static fn (?string $value): bool => $value !== null && $value !== '');
    }

    public function hasValidators(): bool
    {
        return $this->etag !== null || $this->lastModified !== null;
    }

    /**
     * Is the cached copy still within the lifetime the origin gave us?
     *
     * Re-requesting before this point wastes everybody's bandwidth, and ESI's
     * best practices explicitly ask you not to.
     */
    public function isFresh(?int $now = null): bool
    {
        return $this->expiresAt !== null && $this->expiresAt > ($now ?? time());
    }

    public function withBuildNumber(?int $buildNumber): self
    {
        return new self($this->etag, $this->lastModified, $this->expiresAt, $buildNumber);
    }

    /**
     * Merge a 304 response into what we already had.
     *
     * A 304 may carry a refreshed ETag or Cache-Control, but it will not repeat
     * everything, so anything absent falls back to the stored value.
     */
    public function refreshedWith(self $other): self
    {
        return new self(
            etag: $other->etag ?? $this->etag,
            lastModified: $other->lastModified ?? $this->lastModified,
            expiresAt: $other->expiresAt ?? $this->expiresAt,
            buildNumber: $other->buildNumber ?? $this->buildNumber,
        );
    }

    /**
     * @return array<string, int|string|null>
     */
    public function toArray(): array
    {
        return [
            'etag' => $this->etag,
            'last_modified' => $this->lastModified,
            'expires_at' => $this->expiresAt,
            'build_number' => $this->buildNumber,
        ];
    }

    /**
     * @param  array<array-key, mixed>  $headers
     */
    private static function resolveExpiry(array $headers, int $now): ?int
    {
        $cacheControl = strtolower(self::header($headers, 'Cache-Control') ?? '');

        if ($cacheControl !== '') {
            // no-store / no-cache mean we must revalidate on every use.
            if (preg_match('/\b(no-store|no-cache)\b/', $cacheControl) === 1) {
                return null;
            }

            if (preg_match('/\bs-maxage=(\d+)/', $cacheControl, $matches) === 1
                || preg_match('/\bmax-age=(\d+)/', $cacheControl, $matches) === 1) {
                $age = self::intOrNull(self::header($headers, 'Age')) ?? 0;

                return $now + max(0, (int) $matches[1] - $age);
            }
        }

        $expires = self::header($headers, 'Expires');

        if ($expires !== null) {
            $timestamp = strtotime($expires);

            return $timestamp === false ? null : $timestamp;
        }

        return null;
    }

    /**
     * Case insensitive header lookup, taking the first value.
     *
     * @param  array<array-key, mixed>  $headers
     */
    private static function header(array $headers, string $name): ?string
    {
        $needle = strtolower($name);

        foreach ($headers as $key => $value) {
            if (! is_string($key) || strtolower($key) !== $needle) {
                continue;
            }

            if (is_array($value)) {
                $value = array_key_exists(0, $value) ? $value[0] : null;
            }

            if (! is_string($value)) {
                return null;
            }

            $value = trim($value);

            return $value === '' ? null : $value;
        }

        return null;
    }

    private static function stringOrNull(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }

    private static function intOrNull(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value;
        }

        return is_numeric($value) ? (int) $value : null;
    }
}
