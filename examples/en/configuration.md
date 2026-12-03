# Configuration

## Publish the Configuration File

```bash
php artisan vendor:publish --tag=simplepay-config
```

This publishes the configuration file to `config/simplepay.php`.

## Environment Variables

Add the following variables to your `.env` file:

```env
SIMPLEPAY_SANDBOX=true
SIMPLEPAY_HUF_MERCHANT=your_huf_merchant_id
SIMPLEPAY_HUF_SECRET_KEY=your_huf_secret_key
SIMPLEPAY_EUR_MERCHANT=your_eur_merchant_id
SIMPLEPAY_EUR_SECRET_KEY=your_eur_secret_key
SIMPLEPAY_LOG_CHANNEL=simplepay
SIMPLEPAY_TIMEOUT=600
SIMPLEPAY_GOOGLE_PAY_MERCHANT_ID=your_google_pay_merchant_id
SIMPLEPAY_GOOGLE_PAY_MERCHANT_NAME="Your Shop"
```

## Configuration Structure

```php
// config/simplepay.php

return [
    /*
    |--------------------------------------------------------------------------
    | Sandbox Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, the package uses the SimplePay sandbox API for testing.
    | Set to false in production.
    |
    */
    'sandbox' => env('SIMPLEPAY_SANDBOX', true),

    /*
    |--------------------------------------------------------------------------
    | Merchants per Currency
    |--------------------------------------------------------------------------
    |
    | Each currency requires its own merchant ID and secret key.
    | Configure only the currencies you need.
    |
    */
    'merchants' => [
        'HUF' => [
            'merchant' => env('SIMPLEPAY_HUF_MERCHANT'),
            'secret_key' => env('SIMPLEPAY_HUF_SECRET_KEY'),
        ],
        'EUR' => [
            'merchant' => env('SIMPLEPAY_EUR_MERCHANT'),
            'secret_key' => env('SIMPLEPAY_EUR_SECRET_KEY'),
        ],
        'USD' => [
            'merchant' => env('SIMPLEPAY_USD_MERCHANT'),
            'secret_key' => env('SIMPLEPAY_USD_SECRET_KEY'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | API URLs
    |--------------------------------------------------------------------------
    |
    | The package automatically selects the correct API URL based on the
    | sandbox setting. You typically don't need to change these.
    |
    */
    'api' => [
        'live' => 'https://secure.simplepay.hu/payment',
        'sandbox' => 'https://sandbox.simplepay.hu/payment',
        'live_securepay' => 'https://securepay.simplepay.hu',
        'sandbox_securepay' => 'https://sandbox.simplepay.hu',
    ],

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | The package does not read these values. `back` is a place for your own
    | back URL; `ipn` is the name of the package's IPN route.
    |
    */
    'urls' => [
        'back' => env('SIMPLEPAY_BACK_URL'),
        'ipn' => 'simplepay.ipn',
    ],

    /*
    |--------------------------------------------------------------------------
    | Timeout
    |--------------------------------------------------------------------------
    |
    | Payment timeout in seconds. After this time, the payment session expires.
    | Default: 600 seconds (10 minutes).
    |
    */
    'timeout' => env('SIMPLEPAY_TIMEOUT', 600),

    /*
    |--------------------------------------------------------------------------
    | Log Channel
    |--------------------------------------------------------------------------
    |
    | The log channel used for SimplePay-related logging.
    | Set it to null to disable logging.
    |
    */
    'log_channel' => env('SIMPLEPAY_LOG_CHANNEL'),

    /*
    |--------------------------------------------------------------------------
    | Google Pay
    |--------------------------------------------------------------------------
    |
    | The Google Pay merchant ID and name for the Google Pay button on your
    | own checkout page.
    |
    */
    'google_pay' => [
        'merchant_id' => env('SIMPLEPAY_GOOGLE_PAY_MERCHANT_ID'),
        'merchant_name' => env('SIMPLEPAY_GOOGLE_PAY_MERCHANT_NAME'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Auto Challenge
    |--------------------------------------------------------------------------
    |
    | Not used: the package does not read this value, so it has no effect.
    |
    */
    'auto_challenge' => env('SIMPLEPAY_AUTO_CHALLENGE', true),
];
```

## Merchants per Currency

SimplePay requires separate merchant credentials for each currency. Configure only the currencies your application supports:

- **HUF** -- Hungarian Forint
- **EUR** -- Euro
- **USD** -- US Dollar

Each currency requires a `merchant` ID and a `secret_key` provided by SimplePay.

## Sandbox Mode

When `sandbox` is set to `true`, all API calls are sent to the SimplePay sandbox environment. This is useful for development and testing without processing real payments.

Set `SIMPLEPAY_SANDBOX=false` in your `.env` when deploying to production.

## Dedicated Log Channel

To keep SimplePay logs separate from your application logs, set up a dedicated log channel:

```php
// config/logging.php

'channels' => [
    // ... other channels

    'simplepay' => [
        'driver' => 'daily',
        'path' => storage_path('logs/simplepay.log'),
        'level' => 'debug',
        'days' => 30,
    ],
],
```

Then set the environment variable:

```env
SIMPLEPAY_LOG_CHANNEL=simplepay
```

This writes all SimplePay-related log entries (API requests, IPN notifications, errors) to `storage/logs/simplepay.log`.

## Timeout

The `timeout` value (in seconds) controls how long a payment session remains valid. After this period, if the customer has not completed the payment, the session expires and a `Timeout` event is triggered.

The default value is 600 seconds (10 minutes).

## Unused Settings

Two settings are in the config file, but the package does not read them, so changing them has no effect:

- `urls.back` (`SIMPLEPAY_BACK_URL`): a place for your own back URL. A payment only uses the `url` you pass to its request, such as `route('simplepay.back')`; see [Back URL Handling](back-url.md).
- `auto_challenge` (`SIMPLEPAY_AUTO_CHALLENGE`): the package does not handle a 3DS challenge on its own. SimplePay reports a challenge as error code `3004` with a `redirectUrl`, and your application sends the customer there; see [Card Storage](card-storage.md).

Both keys stay in the config file, so an application that reads them itself (for example `config('simplepay.urls.back')`) keeps working.

## Google Pay

`google_pay.merchant_id` and `google_pay.merchant_name` come from the Google Pay & Wallet Console. They are only needed when the Google Pay button is on your own checkout page; see [Google Pay on Your Checkout Page](google-pay.md).
