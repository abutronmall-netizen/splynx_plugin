<?php

declare(strict_types=1);

namespace Splynx\Module\ExamplePaymentGateway\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Small wrapper around the ExamplePay REST API.
 */
class ExampleGatewayClient
{
    private Client $http;

    public function __construct(
        private readonly string $baseUrl,
        private readonly string $apiKey,
        private readonly int $timeout
    ) {
        $this->http = new Client([
            'base_uri' => rtrim($this->baseUrl, '/') . '/',
            'timeout' => $this->timeout,
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $this->apiKey,
            ],
        ]);
    }

    /**
     * Creates a payment on ExamplePay.
     *
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    public function createPayment(array $payload): array
    {
        return $this->request('POST', 'payments', $payload);
    }

    /**
     * Confirms an incoming webhook signature.
     */
    public function verifySignature(string $payload, string $signature, string $secret): bool
    {
        $computed = hash_hmac('sha256', $payload, $secret);

        return hash_equals($computed, $signature);
    }

    /**
     * Generic wrapper around ExamplePay API requests.
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function request(string $method, string $uri, array $payload = []): array
    {
        try {
            $response = $this->http->request($method, $uri, ['json' => $payload]);
        } catch (GuzzleException $exception) {
            throw new \RuntimeException('ExamplePay API request failed: ' . $exception->getMessage(), 0, $exception);
        }

        $decoded = json_decode((string) $response->getBody(), true);

        if (! is_array($decoded)) {
            throw new \RuntimeException('Invalid response from ExamplePay API.');
        }

        return $decoded;
    }
}
