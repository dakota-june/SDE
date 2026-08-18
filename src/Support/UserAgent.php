<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Support;

use Composer\InstalledVersions;
use NicolasKion\SDE\Exceptions\MissingUserAgentException;
use OutOfBoundsException;

use function preg_match;
use function preg_replace;
use function sprintf;
use function str_contains;
use function strtolower;
use function trim;

/**
 * Builds the User-Agent header sent with every request to CCP.
 *
 * This is deliberately a pure helper: it takes values instead of reading
 * config, so it can be unit tested without booting an application.
 */
final class UserAgent
{
    /**
     * Composer package that identifies this library to CCP.
     */
    public const string PACKAGE_NAME = 'nicolaskion/sde';

    /**
     * Token appended to every User-Agent, so CCP can see which library
     * generated the request even when the app sets its own string.
     */
    public const string PACKAGE_TOKEN = 'NicolasKion-SDE';

    /**
     * @param  string|null  $configured  An explicit User-Agent (config: sde.user_agent)
     * @param  string|null  $appName  Falls back to building one from the app name (config: sde.app_name)
     * @param  string|null  $contact  Email address or URL CCP can reach you on (config: sde.contact)
     * @param  bool  $requireContact  Reject User-Agents without an email address or URL
     *
     * @throws MissingUserAgentException
     */
    public static function build(
        ?string $configured = null,
        ?string $appName = null,
        ?string $contact = null,
        bool $requireContact = true,
    ): string {
        $agent = self::clean($configured) ?? self::fromParts($appName, $contact);

        if ($agent === null) {
            throw MissingUserAgentException::notConfigured();
        }

        if ($requireContact && ! self::hasContactDetails($agent)) {
            throw MissingUserAgentException::missingContact($agent);
        }

        return self::withPackageToken($agent);
    }

    /**
     * Normalise a configured value, returning null when it is effectively empty.
     *
     * @throws MissingUserAgentException
     */
    private static function clean(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        // A header value cannot span lines, and smuggling a CRLF into one is a
        // response splitting attempt rather than a typo. Tabs are tolerated
        // and folded below.
        if (preg_match('/[\x00-\x08\x0A-\x1F\x7F]/', $value) === 1) {
            throw MissingUserAgentException::invalid('it contains line breaks or other control characters.');
        }

        return (string) preg_replace('/\s+/', ' ', $value);
    }

    /**
     * @throws MissingUserAgentException
     */
    private static function fromParts(?string $appName, ?string $contact): ?string
    {
        $appName = self::clean($appName);
        $contact = self::clean($contact);

        if ($appName === null || $contact === null) {
            return null;
        }

        return sprintf('%s (%s)', self::token($appName), $contact);
    }

    /**
     * Turn an application name into a token that is safe inside a header.
     */
    private static function token(string $appName): string
    {
        $token = (string) preg_replace('/[^A-Za-z0-9._-]+/', '-', $appName);
        $token = trim($token, '-');

        return $token === '' ? 'Laravel-App' : $token;
    }

    /**
     * CCP wants a way to contact you: an email address or a URL.
     */
    public static function hasContactDetails(string $agent): bool
    {
        return preg_match('/[^\s@()<>,;:"]+@[^\s@()<>,;:"]+\.[A-Za-z]{2,}/', $agent) === 1
            || preg_match('#https?://\S+#i', $agent) === 1;
    }

    private static function withPackageToken(string $agent): string
    {
        if (str_contains(strtolower($agent), strtolower(self::PACKAGE_TOKEN))) {
            return $agent;
        }

        return sprintf('%s %s/%s', $agent, self::PACKAGE_TOKEN, self::packageVersion());
    }

    /**
     * Best effort lookup of the installed package version.
     */
    public static function packageVersion(): string
    {
        if (! class_exists(InstalledVersions::class)) {
            return 'dev';
        }

        try {
            return InstalledVersions::getPrettyVersion(self::PACKAGE_NAME) ?? 'dev';
        } catch (OutOfBoundsException) {
            // Running from a checkout of the package itself.
            return 'dev';
        }
    }
}
