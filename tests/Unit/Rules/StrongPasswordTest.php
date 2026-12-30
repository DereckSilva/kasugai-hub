<?php

use App\Rules\StrongPassword;

/**
 * @return list<string>
 */
function strongPasswordErrors(mixed $value): array
{
    $errors = [];

    (new StrongPassword)->validate('senha', $value, function (string $message) use (&$errors): void {
        $errors[] = str_replace(':attribute', 'senha', $message);
    });

    return $errors;
}

it('accepts a password that meets every requirement', function (string $password) {
    expect(strongPasswordErrors($password))->toBeEmpty();
})->with([
    'exactly 8 characters' => 'Senha@12',
    'accented uppercase letter' => 'Ágil#2026',
    'space as part of a longer password' => 'Minha Senha 1!',
]);

it('reports the requirement the password misses', function (string $password, string $error) {
    expect(strongPasswordErrors($password))->toBe([$error]);
})->with([
    'too short' => ['Sen@12', 'A senha precisa ter pelo menos 8 caracteres.'],
    'no uppercase letter' => ['senha@123', 'A senha precisa ter pelo menos 1 letra maiúscula.'],
    'no number' => ['Senha@abc', 'A senha precisa ter pelo menos 1 número.'],
    'no symbol' => ['Senha1234', 'A senha precisa ter pelo menos 1 símbolo.'],
    'space is not a symbol' => ['Senha 1234', 'A senha precisa ter pelo menos 1 símbolo.'],
]);

it('reports every missing requirement at once', function () {
    expect(strongPasswordErrors('senha'))->toBe([
        'A senha precisa ter pelo menos 8 caracteres.',
        'A senha precisa ter pelo menos 1 letra maiúscula.',
        'A senha precisa ter pelo menos 1 número.',
        'A senha precisa ter pelo menos 1 símbolo.',
    ]);
});

it('rejects a value that is not a string', function () {
    expect(strongPasswordErrors(12345678))->toBe(['A senha informada não é válida.']);
});
