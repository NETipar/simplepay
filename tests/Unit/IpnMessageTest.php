<?php

declare(strict_types=1);

use Netipar\SimplePay\Dto\IpnMessage;

it('reads the payment method from the method field of the IPN', function () {
    // The IPN of the official developer documentation (3.14 ipn).
    $ipn = IpnMessage::fromArray([
        'salt' => '223G0O18VAqdLhQYbJz73adT36YzLtak',
        'orderRef' => '101010515680292482600',
        'method' => 'CARD',
        'merchant' => 'PUBLICTESTHUF',
        'finishDate' => '2019-09-09T14:46:18+0200',
        'paymentDate' => '2019-09-09T14:41:13+0200',
        'transactionId' => 99844942,
        'status' => 'FINISHED',
    ]);

    expect($ipn->paymentMethod)->toBe('CARD')
        ->and($ipn->transactionId)->toBe(99844942)
        ->and($ipn->merchant)->toBe('PUBLICTESTHUF');
});

it('still reads the payment method from the paymentMethod field', function () {
    $ipn = IpnMessage::fromArray([
        'orderRef' => 'ORD-001',
        'transactionId' => 12345,
        'status' => 'FINISHED',
        'paymentMethod' => 'WIRE',
    ]);

    expect($ipn->paymentMethod)->toBe('WIRE');
});

it('has no payment method when the IPN names none', function () {
    $ipn = IpnMessage::fromArray([
        'orderRef' => 'ORD-001',
        'transactionId' => 12345,
        'status' => 'FINISHED',
    ]);

    expect($ipn->paymentMethod)->toBeNull();
});
