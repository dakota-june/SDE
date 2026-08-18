<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Http;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use NicolasKion\SDE\Exceptions\MissingUserAgentException;
use NicolasKion\SDE\Support\UserAgent;
use Throwable;

use function max;

/**
 * The only place in the package that talks to CCP.
 *
 * Every request made through here carries a validated User-Agent, and any
 * cache validators we hold for the URL, so the origin can answer with a 304.
 */
class SDEClient
{
    private ?string $userAgent = null;

    public function __construct(
        private readonly ?string $configuredUserAgent = null,
        private readonly ?string $appName = null,
        private readonly ?string $contact = null,
        private readonly bool $requireContact = true,
        private readonly int $timeout = 300,
        private readonly int $connectTimeout = 10,
        private readonly int $retryTimes = 3,
        private readonly int $retrySleepMilliseconds = 1000,
    ) {}

    /**
     * Resolve (and cache) the User-Agent, failing when there isn't a usable one.
     *
     * @throws MissingUserAgentException
     */
    public function userAgent(): string
    {
        return $this->userAgent ??= UserAgent::build(
            $this->configuredUserAgent,
            $this->appName,
            $this->contact,
            $this->requireContact,
        );
    }

    /**
     * @throws MissingUserAgentException
     */
    public function get(string $url, ?CacheMetadata $metadata = null): Response
    {
        return $this->pending($metadata)->get($url);
    }

    /**
     * Stream a response straight to disk instead of buffering it in memory.
     *
     * @param  string  $path  Absolute path to write to
     *
     * @throws MissingUserAgentException
     */
    public function download(string $url, string $path, ?CacheMetadata $metadata = null): Response
    {
        return $this->pending($metadata)->sink($path)->get($url);
    }

    /**
     * @throws MissingUserAgentException
     */
    public function pending(?CacheMetadata $metadata = null): PendingRequest
    {
        return Http::withUserAgent($this->userAgent())
            ->withHeaders($metadata?->conditionalHeaders() ?? [])
            ->timeout($this->timeout)
            ->connectTimeout($this->connectTimeout)
            ->retry(
                max(1, $this->retryTimes),
                $this->retrySleepMilliseconds,
                $this->shouldRetry(...),
                throw: false,
            );
    }

    /**
     * Only retry things that are worth retrying.
     *
     * Laravel invokes this with the response's exception, which is null when
     * the response did not fail — a 2xx, or the 304 we are hoping for.
     *
     * Notably not 4xx or a 420 error-limited response: repeating those is
     * exactly the behaviour that gets applications banned.
     */
    private function shouldRetry(?Throwable $exception = null, mixed $request = null): bool
    {
        if ($exception === null) {
            return false;
        }

        if ($exception instanceof ConnectionException) {
            return true;
        }

        return $exception instanceof RequestException
            && $exception->response->serverError();
    }
}
