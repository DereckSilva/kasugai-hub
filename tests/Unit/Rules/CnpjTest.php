<?php

use App\Rules\Cnpj;

function cnpjFails(mixed $value): bool
{
    $failed = false;

    (new Cnpj)->validate('cnpj', $value, function () use (&$failed): void {
        $failed = true;
    });

    return $failed;
}

it('accepts a valid CNPJ', function (string $cnpj) {
    expect(cnpjFails($cnpj))->toBeFalse();
})->with([
    'numeric' => '11222333000181',
    'alphanumeric (Receita Federal example)' => '12ABC34501DE35',
]);

it('rejects an invalid CNPJ', function (mixed $cnpj) {
    expect(cnpjFails($cnpj))->toBeTrue();
})->with([
    'wrong check digit' => '11222333000182',
    'all characters equal' => '11111111111111',
    'too short' => '1122233300018',
    'too long' => '112223330001811',
    'letter in a check digit' => '12ABC34501DE3A',
    'lowercase letters' => '12abc34501de35',
    'still masked' => '11.222.333/0001-81',
    'not a string' => 11222333000181,
]);
