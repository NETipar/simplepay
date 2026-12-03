<?php

declare(strict_types=1);

namespace Netipar\SimplePay\Dto;

use Netipar\SimplePay\Enums\Currency;
use Netipar\SimplePay\Enums\PaymentStatus;

readonly class IpnMessage
{
    /**
     * @param  string|null  $paymentMethod  The `method` field of the IPN, e.g. "CARD".
     */
    public function __construct(
        public string $orderRef,
        public int $transactionId,
        public PaymentStatus $status,
        public ?Currency $currency = null,
        public ?float $total = null,
        public ?string $finishDate = null,
        public ?string $paymentMethod = null,
        public ?string $cardMask = null,
        public ?string $merchant = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            orderRef: $data['orderRef'],
            transactionId: (int) $data['transactionId'],
            status: PaymentStatus::from($data['status']),
            currency: isset($data['currency']) ? Currency::from($data['currency']) : null,
            total: isset($data['total']) ? (float) $data['total'] : null,
            finishDate: $data['finishDate'] ?? null,
            paymentMethod: $data['method'] ?? $data['paymentMethod'] ?? null,
            cardMask: $data['cardMask'] ?? null,
            merchant: $data['merchant'] ?? null,
        );
    }
}
