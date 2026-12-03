# Konfiguráció

A `netipar/simplepay` package konfigurációjának beállítása.

## Konfigurációs fájl publikálása

```bash
php artisan vendor:publish --tag=simplepay-config
```

Ez létrehozza a `config/simplepay.php` fájlt.

## Környezeti változók (.env)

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

## Konfigurációs struktúra

```php
// config/simplepay.php
return [

    /*
    |--------------------------------------------------------------------------
    | Sandbox Mode
    |--------------------------------------------------------------------------
    |
    | In sandbox mode the SimplePay test environment is used.
    | Set it to false in production.
    |
    */
    'sandbox' => env('SIMPLEPAY_SANDBOX', true),

    /*
    |--------------------------------------------------------------------------
    | Merchant Accounts per Currency
    |--------------------------------------------------------------------------
    |
    | Each currency has its own merchant ID and secret key.
    | Only configure the currencies you use.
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
    | The package selects the API URL by the sandbox setting.
    | Usually there is no need to change them.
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
    | Log Channel
    |--------------------------------------------------------------------------
    |
    | The log channel of the SimplePay communication.
    | Set it to null to disable logging.
    |
    */
    'log_channel' => env('SIMPLEPAY_LOG_CHANNEL'),

    /*
    |--------------------------------------------------------------------------
    | Timeout
    |--------------------------------------------------------------------------
    |
    | The payment window timeout in seconds.
    | The default is 600 seconds (10 minutes).
    |
    */
    'timeout' => env('SIMPLEPAY_TIMEOUT', 600),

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
    | Auto Challenge (3DS)
    |--------------------------------------------------------------------------
    |
    | Not used: the package does not read this value, so it has no effect.
    |
    */
    'auto_challenge' => env('SIMPLEPAY_AUTO_CHALLENGE', true),

];
```

## Pénznemenként kereskedői fiókok

A SimplePay rendszerben minden pénznemhez külön kereskedői fiók tartozik. Csak azokat kell beállítanod, amelyeket használni kívánod:

```env
# If you only accept HUF payments:
SIMPLEPAY_HUF_MERCHANT=your_huf_merchant_id
SIMPLEPAY_HUF_SECRET_KEY=your_huf_secret_key

# If you also accept EUR:
SIMPLEPAY_EUR_MERCHANT=your_eur_merchant_id
SIMPLEPAY_EUR_SECRET_KEY=your_eur_secret_key
```

## Sandbox mód

Fejlesztés és tesztelés során a sandbox módot használd:

```env
SIMPLEPAY_SANDBOX=true
```

Az éles rendszerre való átálláskor egyszerűen állítsd `false`-ra:

```env
SIMPLEPAY_SANDBOX=false
```

Sandbox módban a SimplePay teszt API-ját használja a package (`sandbox.simplepay.hu`), éles módban a `secure.simplepay.hu` címre küldi a kéréseket.

## Dedikált log csatorna beállítása

Ha külön log fájlba szeretnéd gyűjteni a SimplePay kommunikációt, hozz létre egy dedikált csatornát:

```php
// config/logging.php
'channels' => [
    // ...existing channels...

    'simplepay' => [
        'driver' => 'daily',
        'path' => storage_path('logs/simplepay.log'),
        'level' => 'debug',
        'days' => 30,
    ],
],
```

Ezután állítsd be a `.env` fájlban:

```env
SIMPLEPAY_LOG_CHANNEL=simplepay
```

Így a SimplePay API kommunikáció külön fájlba kerül (`storage/logs/simplepay.log`), és nem keveredik az alkalmazás többi logjaival.

## Időtúllépés

Az alapértelmezett időtúllépés 600 másodperc (10 perc). Ha módosítani szeretnéd:

```env
SIMPLEPAY_TIMEOUT=900  # 15 minutes
```

Ez azt jelenti, hogy a vásárlónak ennyi ideje van befejezni a fizetést a SimplePay oldalán.

## Nem használt beállítások

Két beállítás szerepel a konfigurációs fájlban, de a package nem olvassa őket, ezért a módosításuknak nincs hatása:

- `urls.back` (`SIMPLEPAY_BACK_URL`): hely a saját back URL-ednek. Egy fizetés csak azt a címet használja, amelyet a kérés `url` paraméterében átadsz, például `route('simplepay.back')`; lásd [Back URL kezelése](visszaterites.md).
- `auto_challenge` (`SIMPLEPAY_AUTO_CHALLENGE`): a package nem kezeli magától a 3DS challenge-et. A SimplePay a challenge-et `3004`-es hibakóddal és egy `redirectUrl` címmel jelzi, a vásárlót az alkalmazásod irányítja oda; lásd [Kártyatárolás](kartya-tarolas.md).

Mindkét kulcs a konfigurációs fájlban marad, így az az alkalmazás, amelyik maga olvassa őket (például `config('simplepay.urls.back')`), továbbra is működik.

## Google Pay

A `google_pay.merchant_id` és a `google_pay.merchant_name` értéke a Google Pay & Wallet Console-ból származik. Csak akkor kell, ha a Google Pay gomb a saját fizetési oldaladon jelenik meg; lásd [Google Pay a saját fizetési oldalon](google-pay.md).
