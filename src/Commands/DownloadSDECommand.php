<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Commands;

use Illuminate\Console\Command;
use Illuminate\Container\Attributes\Config;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Storage;
use NicolasKion\SDE\Exceptions\MissingUserAgentException;
use NicolasKion\SDE\Http\CacheMetadata;
use NicolasKion\SDE\Http\MetdataStore;
use NicolasKion\SDE\Http\SDEClient;
use ZipArchive;

use function date;
use function is_array;
use function is_numeric;
use function is_string;
use function json_decode;
use function Laravel\Prompts\spin;
use function number_format;
use function preg_split;
use function sprintf;
use function trim;

class DownloadSDECommand extends Command
{
    protected const string SDE_LATEST_URL = 'https://developers.eveonline.com/static-data/tranquility/latest.jsonl';

    protected const string SDE_DATA_URL = 'https://developers.eveonline.com/static-data/tranquility/eve-online-static-data-%s-jsonl.zip';

    /**
     * The archive lives at a build specific URL, so its validators are stored
     * under a stable key rather than under the URL of one particular build.
     */
    protected const string ARCHIVE_CACHE_KEY = 'sde:archive';

    protected const string EXTRACTED_CACHE_KEY = 'sde:extracted';

    protected const string ARCHIVE_PATH = 'sde/sde.zip';

    protected const string PARTIAL_PATH = 'sde/sde.zip.part';

    protected $signature = 'sde:download
        {--force : Ignore stored ETags and cache lifetimes and download the SDE again}';

    protected $description = "Download EVE Online's Static Data Export";

    public function handle(
        SDEClient                                 $client,
        MetdataStore                              $store,
        #[Config('sde.cache.enabled', true)] bool $cacheEnabled,
    ): int {
        $force = (bool) $this->option('force');
        $useCache = $cacheEnabled && ! $force;

        // Resolving the User-Agent up front means a misconfigured app fails
        // here, with an actionable message, rather than out at CCP's edge.
        try {
            $userAgent = $client->userAgent();
        } catch (MissingUserAgentException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        if ($this->output->isVerbose()) {
            $this->line(sprintf('User-Agent: <comment>%s</comment>', $userAgent));
        }

        $latestMetadata = $useCache ? $store->get(self::SDE_LATEST_URL) : null;

        // Nothing to do if the origin told us how long its answer stays good
        // for and we are still inside that window.
        if ($useCache && $latestMetadata?->isFresh() === true && $this->isExtracted($store, $latestMetadata->buildNumber)) {
            $this->info(sprintf(
                'SDE build %s is up to date (cached until %s). Use --force to download it again.',
                $latestMetadata->buildNumber ?? 'unknown',
                date('Y-m-d H:i:s', (int) $latestMetadata->expiresAt),
            ));

            return self::SUCCESS;
        }

        try {
            $build = spin(
                fn (): ?int => $this->resolveBuildNumber($client, $store, $latestMetadata),
                'Checking for a new SDE build',
            );

            if ($build === null) {
                $this->error('Could not determine the latest SDE build number. Try again with --force.');

                return self::FAILURE;
            }

            $this->info(sprintf('Latest SDE build number is %d', $build));

            $archiveMetadata = $useCache ? $store->get(self::ARCHIVE_CACHE_KEY) : null;

            if ($useCache
                && $archiveMetadata?->buildNumber === $build
                && Storage::exists(self::ARCHIVE_PATH)
                && $this->isExtracted($store, $build)) {
                $this->info('Already on the latest build, nothing to download.');

                return self::SUCCESS;
            }

            $downloaded = spin(
                fn (): ?bool => $this->downloadArchive($client, $store, $build, $archiveMetadata),
                'Downloading SDE...',
            );

            if ($downloaded === null) {
                $this->error('Failed to download the SDE archive.');

                return self::FAILURE;
            }
        } catch (ConnectionException $exception) {
            $this->error(sprintf('Could not reach the SDE service: %s', $exception->getMessage()));

            return self::FAILURE;
        }

        if (! $downloaded) {
            $this->info('The SDE archive has not changed since the last download.');

            if ($this->isExtracted($store, $build)) {
                return self::SUCCESS;
            }
        }

        if (! spin($this->extractArchive(...), 'Extracting SDE...')) {
            $this->error('Failed to extract SDE zip file.');

            return self::FAILURE;
        }

        $store->put(self::EXTRACTED_CACHE_KEY, new CacheMetadata(buildNumber: $build));

        $this->info(sprintf(
            'Successfully downloaded and extracted SDE build %d (%s MB).',
            $build,
            number_format(Storage::size(self::ARCHIVE_PATH) / 1024 / 1024, 1),
        ));

        return self::SUCCESS;
    }

    /**
     * Conditionally fetch the manifest and return the latest build number.
     *
     * A 304 here means the manifest is byte for byte what we saw last time, so
     * the build number stored alongside it is still the current one.
     *
     * @throws ConnectionException|MissingUserAgentException
     */
    private function resolveBuildNumber(SDEClient $client, MetdataStore $store, ?CacheMetadata $metadata): ?int
    {
        $response = $client->get(self::SDE_LATEST_URL, $metadata);

        if ($response->status() === 304 && $metadata instanceof CacheMetadata) {
            $store->put(
                self::SDE_LATEST_URL,
                $metadata->refreshedWith(CacheMetadata::fromHeaders($response->headers())),
            );

            return $metadata->buildNumber;
        }

        if (! $response->successful()) {
            return null;
        }

        $build = $this->parseBuildNumber($response);

        if ($build === null) {
            return null;
        }

        $store->put(self::SDE_LATEST_URL, CacheMetadata::fromHeaders($response->headers(), $build));

        return $build;
    }

    /**
     * The manifest is JSON Lines; the build number lives on the `sde` record.
     */
    private function parseBuildNumber(Response $response): ?int
    {
        $body = trim($response->body());

        if ($body === '') {
            return null;
        }

        $lines = preg_split('/\R/', $body) ?: [];

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $record = json_decode($line, true);

            if (! is_array($record)) {
                continue;
            }

            $key = $record['_key'] ?? null;
            $build = $record['buildNumber'] ?? null;

            if (! is_numeric($build)) {
                continue;
            }

            // Prefer the `sde` record, but fall back to any record carrying a
            // build number so a schema tweak does not break the download.
            if (! is_string($key) || $key === 'sde') {
                return (int) $build;
            }
        }

        return null;
    }

    /**
     * Download the archive, streaming it straight to disk.
     *
     * @return bool|null true when a new archive was written, false when the
     *                   origin answered 304, null on failure.
     *
     * @throws ConnectionException|MissingUserAgentException
     */
    private function downloadArchive(SDEClient $client, MetdataStore $store, int $build, ?CacheMetadata $metadata): ?bool
    {
        Storage::makeDirectory('sde');

        // Only send validators while we still hold the file they describe.
        if (! Storage::exists(self::ARCHIVE_PATH)) {
            $metadata = null;
        }

        $response = $client->download(
            sprintf(self::SDE_DATA_URL, $build),
            Storage::path(self::PARTIAL_PATH),
            $metadata,
        );

        if ($response->status() === 304 && $metadata instanceof CacheMetadata) {
            // A 304 has an empty body, which the sink has already written to
            // the partial file. Throw it away and keep what we have.
            Storage::delete(self::PARTIAL_PATH);

            $store->put(
                self::ARCHIVE_CACHE_KEY,
                $metadata->refreshedWith(CacheMetadata::fromHeaders($response->headers()))->withBuildNumber($build),
            );

            return false;
        }

        if (! $response->successful()) {
            Storage::delete(self::PARTIAL_PATH);

            return null;
        }

        Storage::delete(self::ARCHIVE_PATH);
        Storage::move(self::PARTIAL_PATH, self::ARCHIVE_PATH);

        $store->put(self::ARCHIVE_CACHE_KEY, CacheMetadata::fromHeaders($response->headers(), $build));

        return true;
    }

    private function extractArchive(): bool
    {
        $zip = new ZipArchive;

        if ($zip->open(Storage::path(self::ARCHIVE_PATH)) !== true) {
            return false;
        }

        $extracted = $zip->extractTo(Storage::path('sde'));
        $zip->close();

        return $extracted;
    }

    /**
     * Have we already unpacked this build?
     */
    private function isExtracted(MetdataStore $store, ?int $build): bool
    {
        if ($build === null) {
            return false;
        }

        return $store->get(self::EXTRACTED_CACHE_KEY)?->buildNumber === $build;
    }
}
