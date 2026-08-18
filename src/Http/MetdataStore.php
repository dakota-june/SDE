<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Http;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use JsonException;

use function is_array;
use function is_string;
use function json_decode;
use function json_encode;

use const JSON_PRETTY_PRINT;
use const JSON_THROW_ON_ERROR;

/**
 * Remembers ETag / Last-Modified / expiry between runs of the command.
 *
 * Stored as a small JSON file on the same disk as the SDE itself, keyed by URL
 * so it stays readable when you need to debug why a download was skipped.
 */
class MetadataStore
{
    public function __construct(
        private readonly string $path = 'sde/http-cache.json',
        private readonly ?string $disk = null,
    ) {}

    public function get(string $url): ?CacheMetadata
    {
        $entry = $this->all()[$url] ?? null;

        return is_array($entry) ? CacheMetadata::fromArray($entry) : null;
    }

    public function put(string $url, CacheMetadata $metadata): void
    {
        $entries = $this->all();
        $entries[$url] = $metadata->toArray();

        $this->write($entries);
    }

    public function forget(string $url): void
    {
        $entries = $this->all();
        unset($entries[$url]);

        $this->write($entries);
    }

    public function flush(): void
    {
        $this->disk()->delete($this->path);
    }

    /**
     * @return array<string, mixed>
     */
    private function all(): array
    {
        $disk = $this->disk();

        if (! $disk->exists($this->path)) {
            return [];
        }

        $contents = $disk->get($this->path);

        if (! is_string($contents) || $contents === '') {
            return [];
        }

        try {
            $decoded = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            // A corrupt cache file should never stop a download; just start over.
            return [];
        }

        /** @var array<string, mixed> */
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param  array<string, mixed>  $entries
     */
    private function write(array $entries): void
    {
        $this->disk()->put($this->path, (string) json_encode($entries, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
    }

    private function disk(): Filesystem
    {
        return Storage::disk($this->disk);
    }
}
