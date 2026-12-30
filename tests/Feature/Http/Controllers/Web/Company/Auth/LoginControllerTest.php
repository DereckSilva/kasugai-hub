<?php

use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\from;
use function Pest\Laravel\get;

it('renders the company login as the default page', function () {
    $response = get('/');

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page->component('Company/Auth/Login'));
});

it('rejects an empty login', function () {
    $response = from('/')->post('/empresa/login', []);

    $response->assertRedirect('/');
    $response->assertSessionHasErrors([
        'cnpj' => 'Informe o CNPJ.',
        'password' => 'Informe a senha.',
    ]);
});

it('rejects a CNPJ with an invalid check digit', function () {
    $response = from('/')->post('/empresa/login', [
        'cnpj' => '11.222.333/0001-82',
        'password' => 'Senha@123',
    ]);

    $response->assertSessionHasErrors(['cnpj' => 'O CNPJ informado não é válido.']);
    $response->assertSessionDoesntHaveErrors('password');
});

it('accepts a masked CNPJ', function () {
    $response = from('/')->post('/empresa/login', [
        'cnpj' => '11.222.333/0001-81',
        'password' => 'Senha@123',
    ]);

    $response->assertRedirect('/');
    $response->assertSessionDoesntHaveErrors(['cnpj', 'password']);
    $response->assertSessionHasErrors(['auth' => 'O login da empresa ainda não está disponível.']);
});

it('rejects a password outside the strong password pattern', function () {
    $response = from('/')->post('/empresa/login', [
        'cnpj' => '11.222.333/0001-81',
        'password' => 'senha123',
    ]);

    $response->assertSessionHasErrors(['password' => 'A senha precisa ter pelo menos 1 letra maiúscula.']);
});
