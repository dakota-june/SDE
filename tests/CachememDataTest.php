<?php

declare(strict_types=1);

use NicolasKion\SDE\Http\CacheMetadata;

it('reads validators from response headers regardless of casing', function () {
    $metadata = CacheMetadata::fromHeaders([
        'etag' => ['"abc123"'],
        'LAST-MODIFIED' => ['Wed, 21 Oct 2025 07:28:00 GMT'],
    ]);

    expect($metadata->etag)->toBe('"abc123"')
        ->and($metadata->lastModified)->toBe('Wed, 21 Oct 2025 07:28:00 GMT')
        ->and($metadata->hasValidators())->toBeTrue();
});

it('turns validators into conditional request headers', function () {
    $headers = (new CacheMetadata(etag: '"abc123"', lastModified: 'Wed, 21 Oct 2025 07:28:00 GMT'))
        ->conditionalHeaders();

    expect($headers)->toBe([
        'If-None-Match' => '"abc123"',
        'If-Modified-Since' => 'Wed, 21 Oct 2025 07:28:00 GMT',
    ]);
});

it('sends no conditional headers when it has no validators', function () {
    expect((new CacheMetadata)->conditionalHeaders())->toBe([]);
});

it('derives an expiry from max-age', function () {
    $metadata = CacheMetadata::fromHeaders(['Cache-Control' => ['public, max-age=3600']], now: 1_000);

    expect($metadata->expiresAt)->toBe(4_600);
});

it('subtracts the age of a cached response from max-age', function () {
    $metadata = CacheMetadata::fromHeaders([
        'Cache-Control' => ['max-age=3600'],
        'Age' => ['600'],
    ], now: 1_000);

    expect($metadata->expiresAt)->toBe(4_000);
});

it('falls back to the expires header', function () {
    $metadata = CacheMetadata::fromHeaders(['Expires' => ['Wed, 21 Oct 2025 07:28:00 GMT']]);

    expect($metadata->expiresAt)->toBe(strtotime('Wed, 21 Oct 2025 07:28:00 GMT'));
});

it('treats no-store and no-cache as never fresh', function () {
    $metadata = CacheMetadata::fromHeaders(['Cache-Control' => ['no-cache, max-age=3600']], now: 1_000);

    expect($metadata->expiresAt)->toBeNull()
        ->and($metadata->isFresh(1_000))->toBeFalse();
});

it('knows whether it is still fresh', function () {
    $metadata = new CacheMetadata(expiresAt: 2_000);

    expect($metadata->isFresh(1_999))->toBeTrue()
        ->and($metadata->isFresh(2_000))->toBeFalse();
});

it('keeps stored values when a 304 omits them', function () {
    $stored = new CacheMetadata(
        etag: '"abc123"',
        lastModified: 'Wed, 21 Oct 2025 07:28:00 GMT',
        expiresAt: 1_000,
        buildNumber: 42,
    );

    $refreshed = $stored->refreshedWith(CacheMetadata::fromHeaders(['Cache-Control' => ['max-age=60']], now: 5_000));

    expect($refreshed->etag)->toBe('"abc123"')
        ->and($refreshed->lastModified)->toBe('Wed, 21 Oct 2025 07:28:00 GMT')
        ->and($refreshed->buildNumber)->toBe(42)
        ->and($refreshed->expiresAt)->toBe(5_060);
});

it('survives a round trip through the store format', function () {
    $metadata = new CacheMetadata('"abc123"', 'Wed, 21 Oct 2025 07:28:00 GMT', 1_700_000_000, 3_014_297);

    expect(CacheMetadata::fromArray($metadata->toArray()))->toEqual($metadata);
});
