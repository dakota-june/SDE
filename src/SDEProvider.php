<?php

declare(strict_types=1);

namespace NicolasKion\SDE;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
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

        $this->app->singleton(MetadataStore::class, function (Application $app): MetadataStore {
            /** @var ConfigRepository $config */
            $config = $app->make(ConfigRepository::class);

            return new MetadataStore(
                path: self::stringConfig($config, 'sde.cache.file') ?? 'sde/http-cache.json',
            );
        });

        $this->app->singleton(SDEClient::class, function (Application $app): SDEClient {
            /** @var ConfigRepository $config */
            $config = $app->make(ConfigRepository::class);

            return new SDEClient(
                configuredUserAgent: self::stringConfig($config, 'sde.user_agent'),
                appName: self::stringConfig($config, 'sde.app_name'),
                contact: self::stringConfig($config, 'sde.contact'),
                requireContact: (bool) $config->get('sde.require_contact', true),
                timeout: self::intConfig($config, 'sde.timeout', 300),
                connectTimeout: self::intConfig($config, 'sde.connect_timeout', 10),
                retryTimes: self::intConfig($config, 'sde.retry.times', 3),
                retrySleepMilliseconds: self::intConfig($config, 'sde.retry.sleep', 1000),
            );
        });
    }

    /**
     * Config values come from the environment, so they arrive as strings or
     * not at all. Coerce them here rather than trusting the config file.
     */
    private static function intConfig(ConfigRepository $config, string $key, int $default): int
    {
        $value = $config->get($key, $default);

        return is_numeric($value) ? (int) $value : $default;
    }

    private static function stringConfig(ConfigRepository $config, string $key): ?string
    {
        $value = $config->get($key);

        return is_string($value) && trim($value) !== '' ? $value : null;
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
