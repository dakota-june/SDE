<?php

declare(strict_types=1);

namespace NicolasKion\SDE;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use NicolasKion\SDE\Commands\DownloadSDECommand;
use NicolasKion\SDE\Commands\Seed\SeedAttributesCommand;
use NicolasKion\SDE\Commands\Seed\SeedCategoriesCommand;
use NicolasKion\SDE\Commands\Seed\SeedDynamicItemAttributesCommand;
use NicolasKion\SDE\Commands\Seed\SeedEffectsCommand;
use NicolasKion\SDE\Commands\Seed\SeedGraphicsCommand;
use NicolasKion\SDE\Commands\Seed\SeedGroupsCommand;
use NicolasKion\SDE\Commands\Seed\SeedIconsCommand;
use NicolasKion\SDE\Commands\Seed\SeedMarketGroupsCommand;
use NicolasKion\SDE\Commands\Seed\SeedMetaGroupsCommand;
use NicolasKion\SDE\Commands\Seed\SeedRacesCommand;
use NicolasKion\SDE\Commands\Seed\SeedSocialsCommand;
use NicolasKion\SDE\Commands\Seed\SeedTypeAttributesCommand;
use NicolasKion\SDE\Commands\Seed\SeedTypeEffectsCommand;
use NicolasKion\SDE\Commands\Seed\SeedTypesCommand;
use NicolasKion\SDE\Commands\Seed\SeedUnitsCommand;
use NicolasKion\SDE\Commands\Seed\SeedUniverseCommand;
use NicolasKion\SDE\Commands\SeedCommand;
use NicolasKion\SDE\Http\MetadataStore;
use NicolasKion\SDE\Http\SDEClient;

class SDEProvider extends ServiceProvider
{
    public function register(): void
    {
        // Merging means SDE_USER_AGENT and friends work out of the box,
        // without the config file having to be published first.
        $this->mergeConfigFrom(__DIR__.'/Config/sde.php', 'sde');

        $this->app->singleton(MetadataStore::class, fn (Application $app): MetadataStore => new MetadataStore(
            path: (string) $app->make('config')->get('sde.cache.file', 'sde/http-cache.json'),
        ));

        $this->app->singleton(SDEClient::class, function (Application $app): SDEClient {
            $config = $app->make('config');

            /** @var array{user_agent?: string|null, app_name?: string|null, contact?: string|null, require_contact?: bool, timeout?: int, connect_timeout?: int, retry?: array{times?: int, sleep?: int}} $sde */
            $sde = $config->get('sde', []);

            return new SDEClient(
                configuredUserAgent: $sde['user_agent'] ?? null,
                appName: $sde['app_name'] ?? null,
                contact: $sde['contact'] ?? null,
                requireContact: $sde['require_contact'] ?? true,
                timeout: $sde['timeout'] ?? 300,
                connectTimeout: $sde['connect_timeout'] ?? 10,
                retryTimes: $sde['retry']['times'] ?? 3,
                retrySleepMilliseconds: $sde['retry']['sleep'] ?? 1000,
            );
        });
    }

    public function boot(): void
    {
        $this->publishesMigrations([
            __DIR__.'/migrations' => database_path('migrations'),
        ], 'sde-migrations');

        $this->publishes([
            __DIR__.'/Models' => app_path('Models'),
        ], 'sde-models');

        $this->publishes([
            __DIR__.'/Config/sde.php' => config_path('sde.php'),
        ], 'sde-config');

        if ($this->app->runningInConsole()) {
            $this->commands([
                DownloadSDECommand::class,
                SeedCommand::class,
                SeedIconsCommand::class,
                SeedUnitsCommand::class,
                SeedAttributesCommand::class,
                SeedMarketGroupsCommand::class,
                SeedMetaGroupsCommand::class,
                SeedCategoriesCommand::class,
                SeedGroupsCommand::class,
                SeedGraphicsCommand::class,
                SeedRacesCommand::class,
                SeedTypesCommand::class,
                SeedTypeAttributesCommand::class,
                SeedTypeEffectsCommand::class,
                SeedUniverseCommand::class,
                SeedSocialsCommand::class,
                SeedEffectsCommand::class,
                SeedDynamicItemAttributesCommand::class,
            ]);
        }
    }
}
