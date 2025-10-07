# ExamplePay payment gateway module for Splynx 5.1.8554

This repository contains a reference implementation of a payment gateway plugin
compatible with **Splynx 5.1.8554**. The module exposes a configurable
integration with a fictional processor called **ExamplePay** and demonstrates
how to structure a modern Splynx payment gateway.

## Features

- Service provider that registers the gateway services with the Splynx
  container.
- Configurable API credentials and webhook settings via environment variables.
- Example payment processor that creates payments on the external API using
  Guzzle.
- Secure webhook endpoint with signature validation.
- Translation file and module metadata prepared for packaging.

## Repository structure

```
modules/
  example-payment-gateway/
    bootstrap.php        # Entry point executed by Splynx during module boot.
    module.json          # Module metadata required by the Splynx marketplace.
    composer.json        # Composer manifest defining dependencies and autoloading.
    config/
      gateway.php        # Default configuration published into Splynx.
    routes/
      api.php            # Registers the webhook endpoint.
    resources/lang/en/
      messages.php       # Translation strings for the module.
    src/
      Providers/
        ExampleGatewayServiceProvider.php
      Services/
        ExampleGatewayClient.php
        ExampleGatewayPaymentProcessor.php
      Http/Controllers/
        WebhookController.php
```

## Installation

1. Copy the `modules/example-payment-gateway` directory into your Splynx server
   under `splynx/modules/`.
2. Install PHP dependencies from your Splynx root directory:

   ```bash
   composer install --working-dir=modules/example-payment-gateway
   ```

3. Enable the module within Splynx and publish the configuration file:

   ```bash
   php artisan vendor:publish --tag=config --provider="Splynx\\Module\\ExamplePaymentGateway\\Providers\\ExampleGatewayServiceProvider"
   ```

4. Configure the `.env` file in Splynx with the credentials provided by your
   ExamplePay account:

   ```env
   EXAMPLE_GATEWAY_ENABLED=true
   EXAMPLE_GATEWAY_BASE_URL="https://api.examplepay.com"
   EXAMPLE_GATEWAY_API_KEY="sk_live_..."
   EXAMPLE_GATEWAY_TIMEOUT=10
   EXAMPLE_GATEWAY_WEBHOOK_SECRET="whsec_..."
   ```

5. Set up the webhook endpoint in the ExamplePay dashboard to point to:

   ```
   https://your-splynx-domain/api/example-gateway/webhook
   ```

   Ensure that you provide the same webhook secret configured in the `.env`
   file.

## Usage

Once enabled, invoices processed through the ExamplePay gateway will be created
by calling the `ExampleGatewayPaymentProcessor::charge()` method. The webhook
controller is prepared to validate signatures and can be extended to update
invoice states or trigger additional business logic.

Feel free to adapt the service classes to match the real payment provider you
intend to integrate.
