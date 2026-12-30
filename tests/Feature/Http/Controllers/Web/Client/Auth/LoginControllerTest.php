<?php

use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\from;
use function Pest\Laravel\get;

it('renders the client login', function () {
    $response = get('/cliente/login');

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page->component('Client/Auth/Login'));
});

it('rejects an empty login', function () {
    $response = from('/cliente/login')->post('/cliente/login', []);

    $response->assertRedirect('/cliente/login');
    $response->assertSessionHasErrors([
        'phone' => 'Informe o telefone.',
        'password' => 'Informe a senha.',
    ]);
});

it('rejects a phone that is not a mobile number with area code', function (string $phone) {
    $response = from('/cliente/login')->post('/cliente/login', [
        'phone' => $phone,
        'password' => 'Senha@123',
    ]);

    $response->assertSessionHasErrors(['phone' => 'Informe um celular válido com DDD.']);
})->with([
    'landline' => '(11) 3456-7890',
    'without area code' => '98765-4321',
    'area code starting with zero' => '(01) 98765-4321',
    'too many digits' => '(11) 98765-43210',
]);

it('accepts a masked mobile number', function () {
    $response = from('/cliente/login')->post('/cliente/login', [
        'phone' => '(11) 98765-4321',
        'password' => 'Senha@123',
    ]);

    $response->assertRedirect('/cliente/login');
    $response->assertSessionDoesntHaveErrors(['phone', 'password']);
    $response->assertSessionHasErrors(['auth' => 'O login do cliente ainda não está disponível.']);
});

it('rejects a password outside the strong password pattern', function () {
    $response = from('/cliente/login')->post('/cliente/login', [
        'phone' => '(11) 98765-4321',
        'password' => 'senha123',
    ]);

    $response->assertSessionHasErrors(['password' => 'A senha precisa ter pelo menos 1 letra maiúscula.']);
});
