<?php

declare(strict_types=1);

namespace NicolasKion\SDE\Exceptions;

use RuntimeException;

/**
 * Thrown when the package is asked to talk to CCP without a usable User-Agent.
 *
 * CCP requires third party applications to identify themselves, and to include
 * a way of getting in touch, so they can reach out before they start blocking
 * traffic. Rather than quietly sending an anonymous request, we fail loudly.
 */
final class MissingUserAgentException extends RuntimeException
{
    public static function notConfigured(): self
    {
        return new self(
            'No User-Agent is configured for SDE requests. CCP requires every third party '
            .'application to identify itself when calling developers.eveonline.com.'.PHP_EOL
            .PHP_EOL
            .'Set SDE_USER_AGENT in your .env file, for example:'.PHP_EOL
            .'    SDE_USER_AGENT="MyApp/1.0 (contact@example.com; +https://github.com/me/my-app)"'.PHP_EOL
            .PHP_EOL
            .'Alternatively, set SDE_CONTACT (an email address or URL) and the package will '
            .'build a User-Agent from your APP_NAME.'
        );
    }

    public static function missingContact(string $userAgent): self
    {
        return new self(
            sprintf('The configured SDE User-Agent (%s) contains no contact details.', $userAgent).PHP_EOL
            .PHP_EOL
            .'CCP needs to be able to reach you about your traffic, so include an email address '
            .'or a URL, for example:'.PHP_EOL
            .'    SDE_USER_AGENT="MyApp/1.0 (contact@example.com; +https://github.com/me/my-app)"'.PHP_EOL
            .PHP_EOL
            .'Set sde.require_contact to false if you really want to opt out of this check.'
        );
    }

    public static function invalid(string $reason): self
    {
        return new self(sprintf('The configured SDE User-Agent is invalid: %s', $reason));
    }
}
