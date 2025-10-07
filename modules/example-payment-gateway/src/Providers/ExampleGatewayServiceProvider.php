<?php

declare(strict_types=1);

namespace Splynx\Module\ExamplePaymentGateway\Providers;

use Illuminate\Support\ServiceProvider;
use Splynx\Module\ExamplePaymentGateway\Services\ExampleGatewayClient;
use Splynx\Module\ExamplePaymentGateway\Services\ExampleGatewayPaymentProcessor;

/**
 * Registers bindings for the ExamplePay gateway integration.
 */
class ExampleGatewayServiceProvider extends ServiceProvider
{
    /**
     * Register bindings in the container.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/gateway.php', 'payments.example_gateway');

        $this->app->singleton(ExampleGatewayClient::class, static function ($app): ExampleGatewayClient {
            $config = $app['config']->get('payments.example_gateway');

            return new ExampleGatewayClient(
                $config['base_url'],
                $config['api_key'],
                $config['timeout']
            );
        });

        $this->app->singleton(ExampleGatewayPaymentProcessor::class, static function ($app): ExampleGatewayPaymentProcessor {
            return new ExampleGatewayPaymentProcessor(
                $app->make(ExampleGatewayClient::class)
            );
        });
    }

    /**
     * Boot any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../../routes/api.php');
        $this->loadTranslationsFrom(__DIR__ . '/../../resources/lang', 'example-gateway');
        $this->publishes([
            __DIR__ . '/../../config/gateway.php' => config_path('payments/example_gateway.php'),
        ], 'config');
    }
}
