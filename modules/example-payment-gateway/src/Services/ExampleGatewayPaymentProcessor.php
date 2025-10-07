<?php

declare(strict_types=1);

namespace Splynx\Module\ExamplePaymentGateway\Services;

use DateTimeImmutable;

/**
 * Orchestrates the payment creation flow and prepares the payload consumed by Splynx.
 */
class ExampleGatewayPaymentProcessor
{
    public function __construct(private readonly ExampleGatewayClient $client)
    {
    }

    /**
     * Creates a payment in ExamplePay and returns a normalized structure for Splynx.
     *
     * @param array<string, mixed> $paymentData
     * @return array<string, mixed>
     */
    public function charge(array $paymentData): array
    {
        $response = $this->client->createPayment([
            'amount' => $paymentData['amount'],
            'currency' => $paymentData['currency'],
            'customer' => [
                'id' => $paymentData['customer_id'],
                'email' => $paymentData['customer_email'] ?? null,
            ],
            'metadata' => $paymentData['metadata'] ?? [],
            'return_url' => $paymentData['return_url'] ?? null,
            'webhook_url' => $paymentData['webhook_url'] ?? null,
        ]);

        return [
            'reference' => $response['id'] ?? null,
            'status' => $response['status'] ?? 'unknown',
            'redirect_url' => $response['redirect_url'] ?? null,
            'created_at' => isset($response['created_at'])
                ? new DateTimeImmutable($response['created_at'])
                : new DateTimeImmutable(),
            'raw' => $response,
        ];
    }
}
