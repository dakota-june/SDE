<?php

declare(strict_types=1);

use NicolasKion\SDE\Models\Alliance;
use NicolasKion\SDE\Models\Attribute;
use NicolasKion\SDE\Models\Bloodline;
use NicolasKion\SDE\Models\Category;
use NicolasKion\SDE\Models\Celestial;
use NicolasKion\SDE\Models\Constellation;
use NicolasKion\SDE\Models\Corporation;
use NicolasKion\SDE\Models\Effect;
use NicolasKion\SDE\Models\EffectModifier;
use NicolasKion\SDE\Models\Faction;
use NicolasKion\SDE\Models\Graphic;
use NicolasKion\SDE\Models\Group;
use NicolasKion\SDE\Models\Icon;
use NicolasKion\SDE\Models\MarketGroup;
use NicolasKion\SDE\Models\MetaGroup;
use NicolasKion\SDE\Models\OperationService;
use NicolasKion\SDE\Models\Race;
use NicolasKion\SDE\Models\Region;
use NicolasKion\SDE\Models\Service;
use NicolasKion\SDE\Models\Solarsystem;
use NicolasKion\SDE\Models\SolarsystemConnection;
use NicolasKion\SDE\Models\Stargate;
use NicolasKion\SDE\Models\Station;
use NicolasKion\SDE\Models\StationOperation;
use NicolasKion\SDE\Models\Type;
use NicolasKion\SDE\Models\TypeAttribute;
use NicolasKion\SDE\Models\Unit;

return [
    /*
    |--------------------------------------------------------------------------
    | User-Agent
    |--------------------------------------------------------------------------
    |
    | CCP asks every third party application to identify itself, and to include
    | a way of getting in touch. Requests without one are the first to be rate
    | limited or blocked, so this package refuses to make an anonymous request.
    |
    | Either set a full User-Agent string:
    |
    |     SDE_USER_AGENT="MyApp/1.0 (me@example.com; +https://github.com/me/app)"
    |
    | or set SDE_CONTACT and let the package build one from your app name.
    | Either way, "NicolasKion-SDE/<version>" is appended so CCP can see which
    | library generated the request.
    |
    */

    'user_agent' => env('SDE_USER_AGENT'),

    'app_name' => env('SDE_APP_NAME', env('APP_NAME')),

    'contact' => env('SDE_CONTACT'),

    // Reject a User-Agent that carries no email address or URL.
    'require_contact' => (bool) env('SDE_REQUIRE_CONTACT', true),

    /*
    |--------------------------------------------------------------------------
    | HTTP
    |--------------------------------------------------------------------------
    |
    | The SDE archive is a few hundred megabytes, so the request timeout is
    | generous. Retries only apply to connection failures and 5xx responses.
    | These are coerced to integers when the client is resolved.
    |
    */

    'timeout' => env('SDE_TIMEOUT', 300),

    'connect_timeout' => env('SDE_CONNECT_TIMEOUT', 10),

    'retry' => [
        'times' => env('SDE_RETRY_TIMES', 3),
        'sleep' => env('SDE_RETRY_SLEEP', 1000),
    ],

    /*
    |--------------------------------------------------------------------------
    | Caching
    |--------------------------------------------------------------------------
    |
    | Every static data resource supports ETag and Last-Modified. We remember
    | those validators between runs and send them back as If-None-Match and
    | If-Modified-Since, so an unchanged SDE costs a single empty 304 instead
    | of a full re-download. While the origin's own Cache-Control lifetime has
    | not expired we skip the request entirely.
    |
    | Pass --force to sde:download to ignore all of this.
    |
    */

    'cache' => [
        'enabled' => (bool) env('SDE_CACHE_ENABLED', true),
        'file' => 'sde/http-cache.json',
    ],

    'models' => [
        'Attribute' => Attribute::class,
        'Category' => Category::class,
        'Celestial' => Celestial::class,
        'Constellation' => Constellation::class,
        'Graphic' => Graphic::class,
        'Group' => Group::class,
        'Icon' => Icon::class,
        'MarketGroup' => MarketGroup::class,
        'MetaGroup' => MetaGroup::class,
        'Race' => Race::class,
        'Region' => Region::class,
        'Solarsystem' => Solarsystem::class,
        'Station' => Station::class,
        'Type' => Type::class,
        'TypeAttribute' => TypeAttribute::class,
        'Unit' => Unit::class,
        'Alliance' => Alliance::class,
        'Corporation' => Corporation::class,
        'Bloodline' => Bloodline::class,
        'Faction' => Faction::class,
        'Effect' => Effect::class,
        'EffectModifier' => EffectModifier::class,
        'Stargate' => Stargate::class,
        'SolarsystemConnection' => SolarsystemConnection::class,
        'StationOperation' => StationOperation::class,
        'Service' => Service::class,
        'OperationService' => OperationService::class,
    ],
];
