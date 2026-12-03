# Request to Pay (RTP)

A `SimplePay::rtp()` metódusain keresztül kezelheted a Request to Pay (azonnali fizetési kérés) funkciókat. Az RTP lehetővé teszi, hogy fizetési kérést küldj a vásárlónak, aki azt az online bankján keresztül fogadja el.

## RTP indítás

Egyedi fizetési kérés indítása. A kérés a `deadline` időpontban (ISO 8601) jár le; ha nincs megadva, az indítás után 2 óra 5 perccel, ahogy a hivatalos SDK mintája, vagy `timeout` megadása esetén annyi másodperccel később.

```php
use Netipar\SimplePay\Facades\SimplePay;
use Netipar\SimplePay\Enums\Currency;
use Netipar\SimplePay\Dto\RtpStartRequest;

$response = SimplePay::rtp()->start(new RtpStartRequest(
    currency: Currency::HUF,
    total: 5000,
    orderRef: 'RTP-ORDER-001',
    customerEmail: 'vasarlo@example.com',
    url: route('simplepay.back'),
    customer: 'Teszt Vásárló',
));

// Response data
$response->paymentUrl;    // Payment page URL
$response->transactionId; // SimplePay transaction ID
$response->timeout;       // null: RTP start responses have no timeout
```

### Eseményenkénti visszairányítási címek

A Request to Pay a kártyás események mellé egy `pending` eseményt is ad: a vásárló már megadta a bankszámlaszámát, de az utalás még nem érkezett meg. Ha az `urls` szerepel a kérésben, a SimplePay figyelmen kívül hagyja az `url`-t.

```php
use Netipar\SimplePay\Dto\RedirectUrls;

$response = SimplePay::rtp()->start(new RtpStartRequest(
    currency: Currency::HUF,
    total: 5000,
    orderRef: 'RTP-ORDER-002',
    customerEmail: 'vasarlo@example.com',
    url: route('simplepay.back'),
    customer: 'Teszt Vásárló',
    urls: new RedirectUrls(
        success: route('payment.success'),
        fail: route('payment.failed'),
        cancel: route('checkout'),
        timeout: route('payment.timeout'),
        pending: route('payment.pending'),
    ),
));
```

A csomag `simplepay.back` route-ján a pending visszairányítás `BackEvent::Pending` eseményként érkezik.

## Kötegelt RTP

Több fizetési kérés egyidejűleg történő küldése. A köteg csomagként megy: a `packageRef` azonosítja a rendszeredben (ha nem adod meg, a csomag generál egyet), a `deadline` pedig fizetési kérésenként adható meg (alapértéke 30 nap).

```php
use Netipar\SimplePay\Dto\RtpDoRequest;
use Netipar\SimplePay\Dto\RtpPayment;

SimplePay::rtp()->do(new RtpDoRequest(
    currency: Currency::HUF,
    payments: [
        new RtpPayment(
            orderRef: 'RTP-001',
            total: 1000,
            customerEmail: 'a@example.com',
            customer: 'Vásárló A',
        ),
        new RtpPayment(
            orderRef: 'RTP-002',
            total: 2000,
            customerEmail: 'b@example.com',
            customer: 'Vásárló B',
        ),
        new RtpPayment(
            orderRef: 'RTP-003',
            total: 3500,
            customerEmail: 'c@example.com',
            customer: 'Vásárló C',
        ),
    ],
));
```

## RTP lekérdezés

Egy RTP tranzakció állapotának lekérdezése:

```php
$query = SimplePay::rtp()->query(Currency::HUF, transactionId: '12345');

// By your order reference, or by the package reference of a batch
$query = SimplePay::rtp()->query(Currency::HUF, orderRef: 'RTP-ORDER-001');
$query = SimplePay::rtp()->query(Currency::HUF, packageRef: 'PKG-2026-10');
```

## RTP visszatérítés (refund)

Teljesült RTP tranzakció visszatérítése. Az `originalTotal`-t, vagyis az eredeti tranzakció összegét mindig add meg: a paraméter a metódus szignatúrájában opcionális, de nélküle a SimplePay `5020`-as hibával (`OriginalTotalCheckFailed`) elutasítja a visszatérítést. A következő major verzióban kötelező paraméter lesz.

```php
// Partial refund: the refund total, then the original total of the transaction
SimplePay::rtp()->refund(Currency::HUF, '12345', 1000, originalTotal: 5000);

// Full refund
SimplePay::rtp()->refund(Currency::HUF, '12345', 5000, originalTotal: 5000);
```

A harmadik paraméter a visszatérítendő összeg; részleges visszatérítés is lehetséges.

## RTP sztornó (reverse)

RTP tranzakció teljes visszavonása:

```php
SimplePay::rtp()->reverse(Currency::HUF, '12345');
```

## Összefoglaló

| Művelet          | Metódus     | Leírás                                             |
|------------------|-------------|-----------------------------------------------------|
| RTP indítás      | `start()`   | Egyedi fizetési kérés küldése                       |
| Kötegelt RTP     | `do()`      | Több fizetési kérés egyidejűleg                     |
| Lekérdezés       | `query()`   | Tranzakció állapotának lekérdezése                  |
| Visszatérítés    | `refund()`  | Részleges vagy teljes visszatérítés                 |
| Sztornó          | `reverse()` | Tranzakció teljes visszavonása                      |
