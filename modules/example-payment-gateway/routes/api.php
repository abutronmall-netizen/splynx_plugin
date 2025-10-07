<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Splynx\Module\ExamplePaymentGateway\Http\Controllers\WebhookController;

Route::post(
    config('payments.example_gateway.webhook.route', '/api/example-gateway/webhook'),
    WebhookController::class
)->name('example-gateway.webhook');
