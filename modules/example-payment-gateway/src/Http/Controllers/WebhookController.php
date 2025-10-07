<?php

declare(strict_types=1);

namespace Splynx\Module\ExamplePaymentGateway\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Splynx\Module\ExamplePaymentGateway\Services\ExampleGatewayClient;

class WebhookController
{
    public function __construct(private readonly ExampleGatewayClient $client)
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = (string) $request->header('X-ExamplePay-Signature', '');
        $secret = (string) config('payments.example_gateway.webhook.secret');

        if ($secret === '' || ! $this->client->verifySignature($payload, $signature, $secret)) {
            return new JsonResponse(['success' => false, 'message' => 'Invalid signature'], 401);
        }

        $data = $request->json()->all();

        // Here you would dispatch an event or update invoice/payment records in Splynx.
        // The implementation is intentionally left lean to keep the example provider focused.

        return new JsonResponse(['success' => true, 'data' => $data]);
    }
}
