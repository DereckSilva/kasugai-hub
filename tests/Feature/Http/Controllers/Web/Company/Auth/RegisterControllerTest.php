<?php

use App\Models\Company;
use App\Notifications\AccountCreated;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\assertGuest;
use function Pest\Laravel\from;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

function validCompanyRegistration(array $overrides = []): array
{
    return [
        'name' => 'TechCell Campinas',
        'cnpj' => '11.222.333/0001-81',
        'email' => 'contato@techcell.com.br',
        'password' => 'Senha@123',
        'password_confirmation' => 'Senha@123',
        ...$overrides,
    ];
}

it('renders the company registration page', function () {
    $response = get('/empresa/cadastro');

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page->component('Company/Auth/Register'));
});

it('rejects an empty registration', function () {
    $response = from('/empresa/cadastro')->post('/empresa/cadastro', []);

    $response->assertRedirect('/empresa/cadastro');
    $response->assertSessionHasErrors([
        'name' => 'Informe o nome da empresa.',
        'cnpj' => 'Informe o CNPJ.',
        'email' => 'Informe o e-mail.',
        'password' => 'Informe a senha.',
    ]);
    assertGuest();
});

it('rejects a CNPJ or e-mail already registered', function () {
    Company::factory()->create(['cnpj' => '11222333000181', 'email' => 'contato@techcell.com.br']);

    $response = from('/empresa/cadastro')->post('/empresa/cadastro', validCompanyRegistration([
        'email' => ' Contato@TechCell.com.br ',
    ]));

    $response->assertSessionHasErrors([
        'cnpj' => 'Já existe uma empresa cadastrada com este CNPJ.',
        'email' => 'Já existe uma empresa cadastrada com este e-mail.',
    ]);
    expect(Company::count())->toBe(1);
});

it('rejects a password confirmation that does not match', function () {
    $response = from('/empresa/cadastro')->post('/empresa/cadastro', validCompanyRegistration([
        'password_confirmation' => 'Outra@123',
    ]));

    $response->assertSessionHasErrors(['password' => 'As senhas não conferem.']);
    expect(Company::count())->toBe(0);
});

it('creates the company, keeps the account created alert and sends it back to the login', function () {
    $response = post('/empresa/cadastro', validCompanyRegistration());

    $response->assertRedirect('/');

    $company = Company::sole();
    expect($company->cnpj)->toBe('11222333000181');
    expect(Hash::check('Senha@123', $company->password))->toBeTrue();
    assertGuest();
    expect($company->unreadNotifications)->toHaveCount(1);
    expect($company->unreadNotifications->first()->type)->toBe(AccountCreated::class);
});
