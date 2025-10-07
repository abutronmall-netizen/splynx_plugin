<?php

declare(strict_types=1);

use Splynx\Module\ExamplePaymentGateway\Providers\ExampleGatewayServiceProvider;

return static function (): void {
    \Splynx\App::service()->register(ExampleGatewayServiceProvider::class);
};
