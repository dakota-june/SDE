<?php

declare(strict_types=1);

use NicolasKion\SDE\Exceptions\MissingUserAgentException;
use NicolasKion\SDE\Support\UserAgent;

it('keeps a configured user agent and appends the package token', function () {
    $agent = UserAgent::build('MyApp/1.0 (me@example.com)');

    expect($agent)->toStartWith('MyApp/1.0 (me@example.com)')
        ->and($agent)->toContain('NicolasKion-SDE/');
});

it('does not append the package token twice', function () {
    $agent = UserAgent::build('MyApp/1.0 (me@example.com) NicolasKion-SDE/1.2.3');

    expect(substr_count($agent, 'NicolasKion-SDE'))->toBe(1);
});

it('builds a user agent from the app name and contact', function () {
    $agent = UserAgent::build(null, 'My Cool App', 'me@example.com');

    expect($agent)->toStartWith('My-Cool-App (me@example.com)');
});

it('accepts a url as contact details', function () {
    expect(UserAgent::build('MyApp/1.0 (+https://github.com/me/app)'))
        ->toContain('https://github.com/me/app');
});

it('throws when nothing is configured', function () {
    UserAgent::build(null, null, null);
})->throws(MissingUserAgentException::class, 'No User-Agent is configured');

it('throws when only a blank string is configured', function () {
    UserAgent::build('   ', null, null);
})->throws(MissingUserAgentException::class);

it('throws when the app name is set but the contact is missing', function () {
    UserAgent::build(null, 'My Cool App', null);
})->throws(MissingUserAgentException::class);

it('throws when the user agent carries no contact details', function () {
    UserAgent::build('MyApp/1.0');
})->throws(MissingUserAgentException::class, 'contains no contact details');

it('allows opting out of the contact requirement', function () {
    expect(UserAgent::build('MyApp/1.0', requireContact: false))->toStartWith('MyApp/1.0');
});

it('rejects header injection attempts', function () {
    UserAgent::build("MyApp/1.0\r\nX-Evil: yes (me@example.com)");
})->throws(MissingUserAgentException::class, 'control characters');

it('collapses newlines and padding in the configured value', function () {
    expect(UserAgent::build("  MyApp/1.0\t (me@example.com)  "))
        ->toStartWith('MyApp/1.0 (me@example.com)');
});
