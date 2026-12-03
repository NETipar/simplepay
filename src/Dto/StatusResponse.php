<?php

declare(strict_types=1);

namespace Netipar\SimplePay\Dto;

use Netipar\SimplePay\Enums\PaymentStatus;

readonly class StatusResponse
{
    /**
     * @param  bool  $endState  True when the status is final and will not change any more.
     */
    public function __construct(
        public int $transactionId,
        public string $orderRef,
        public PaymentStatus $status,
        public bool $endState,
        public string $merchant,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            transactionId: (int) $data['transactionId'],
            orderRef: (string) $data['orderRef'],
            status: PaymentStatus::from($data['status']),
            endState: (bool) $data['endState'],
            merchant: (string) $data['merchant'],
        );
    }
}
