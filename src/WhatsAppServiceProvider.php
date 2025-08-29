<?php

declare(strict_types=1);

namespace LeoAlmar\WhatsApp;

use LeoAlmar\WhatsApp\Console\Commands\SyncWhatsAppTemplatesCommand;
use LeoAlmar\WhatsApp\Repositories\Contracts\WhatsAppMessageRepositoryInterface;
use LeoAlmar\WhatsApp\Repositories\Contracts\WhatsAppTemplateRepositoryInterface;
use LeoAlmar\WhatsApp\Repositories\WhatsAppMessageRepository;
use LeoAlmar\WhatsApp\Repositories\WhatsAppTemplateRepository;
use LeoAlmar\WhatsApp\Services\WhatsAppApiService;
use Illuminate\Support\ServiceProvider;

class WhatsAppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/whatsapp.php',
            'whatsapp'
        );

        // Bind repositories
        $this->app->bind(
            WhatsAppTemplateRepositoryInterface::class,
            WhatsAppTemplateRepository::class
        );

        $this->app->bind(
            WhatsAppMessageRepositoryInterface::class,
            WhatsAppMessageRepository::class
        );

        // Bind services
        $this->app->singleton(WhatsAppApiService::class);
    }

    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../config/whatsapp.php' => config_path('whatsapp.php'),
        ], 'whatsapp-config');

        // Publish migrations
        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'whatsapp-migrations');

        // Load migrations in production only if needed
        if (! $this->app->environment('production')) {
            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }

        // Register commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                SyncWhatsAppTemplatesCommand::class,
            ]);
        }
    }
}