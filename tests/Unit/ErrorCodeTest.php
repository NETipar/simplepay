<?php

declare(strict_types=1);

use Netipar\SimplePay\Enums\ErrorCode;
use Netipar\SimplePay\Exceptions\SimplePayApiException;

it('has a description for every error code', function () {
    foreach (ErrorCode::cases() as $code) {
        expect($code->description())->not->toBeEmpty();
    }
});

it('resolves the codes that only the English documentation or the developer portal lists', function (int $code) {
    $exception = new SimplePayApiException([$code]);

    expect($exception->getResolvedCodes())->toHaveCount(1);
    expect($exception->getMessage())->not->toContain('Ismeretlen hibakód');
})->with([
    1003, 1200, 1400, 1500, 1600, 1650, 1800, 1900,
    2000, 2001, 2007, 2022, 2065, 2070, 2121,
    3101, 3103, 3201, 3202, 3204, 3301, 3302, 3304, 3305, 3306, 3307, 3405, 3500, 3911, 3912,
    5511, 5512, 5513, 5514, 5515, 5516, 5517, 5518, 5519,
]);

it('keeps the number of a code it does not know in the message', function () {
    $exception = new SimplePayApiException([9999]);

    expect($exception->getResolvedCodes())->toBeEmpty();
    expect($exception->getMessage())->toBe('[9999] Ismeretlen hibakód');
});
