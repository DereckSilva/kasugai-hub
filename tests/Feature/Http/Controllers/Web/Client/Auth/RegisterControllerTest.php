<?php

use App\Models\Client;
use App\Models\ClientPreRegistration;
use App\Models\ServiceOrder;
use App\Notifications\AccountCreated;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\assertGuest;
use function Pest\Laravel\from;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

function validClientRegistration(array $overrides = []): array
{
    return [
        'name' => 'Maria Souza',
        'email' => 'maria@email.com',
        'phone' => '(11) 98765-4321',
        'password' => 'Senha@123',
        'password_confirmation' => 'Senha@123',
        ...$overrides,
    ];
}

it('renders the client registration page', function () {
    $response = get('/cliente/cadastro');

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page->component('Client/Auth/Register'));
});

it('rejects an empty registration', function () {
    $response = from('/cliente/cadastro')->post('/cliente/cadastro', []);

    $response->assertRedirect('/cliente/cadastro');
    $response->assertSessionHasErrors([
        'name' => 'Informe o seu nome.',
        'email' => 'Informe o e-mail.',
        'phone' => 'Informe o telefone.',
        'password' => 'Informe a senha.',
    ]);
});

it('rejects a phone or e-mail that already has an account', function () {
    Client::factory()->create(['phone' => '11987654321', 'email' => 'maria@email.com']);

    $response = from('/cliente/cadastro')->post('/cliente/cadastro', validClientRegistration([
        'email' => ' Maria@Email.com ',
    ]));

    $response->assertSessionHasErrors([
        'phone' => 'Já existe uma conta com este telefone.',
        'email' => 'Já existe uma conta com este e-mail.',
    ]);
    expect(Client::count())->toBe(1);
});

it('rejects an invalid e-mail', function () {
    $response = from('/cliente/cadastro')->post('/cliente/cadastro', validClientRegistration(['email' => 'maria']));

    $response->assertSessionHasErrors(['email' => 'Informe um e-mail válido.']);
});

it('creates the client, keeps the account created alert and sends it back to the login', function () {
    $response = post('/cliente/cadastro', validClientRegistration());

    $response->assertRedirect('/cliente/login');

    $client = Client::sole();
    expect($client->phone)->toBe('11987654321');
    expect($client->first_access_completed_at)->not->toBeNull();
    assertGuest();
    expect($client->unreadNotifications)->toHaveCount(1);
    expect($client->unreadNotifications->first()->type)->toBe(AccountCreated::class);
});

it('absorbs the pre-registration with the same phone and e-mail, moving its orders to the client', function () {
    $preRegistration = ClientPreRegistration::factory()->create(['phone' => '11987654321', 'email' => 'maria@email.com']);
    $orders = ServiceOrder::factory()->count(2)->forPreRegistration($preRegistration)->create();
    $otherPreRegistration = ClientPreRegistration::factory()->create(['phone' => '11987654321', 'email' => 'outra@email.com']);

    post('/cliente/cadastro', validClientRegistration());

    $client = Client::sole();
    expect(ClientPreRegistration::pluck('id')->all())->toBe([$otherPreRegistration->id]);
    expect($client->serviceOrders()->pluck('id')->sort()->values()->all())->toBe($orders->pluck('id')->sort()->values()->all());
    expect(ServiceOrder::whereNotNull('client_pre_registration_id')->exists())->toBeFalse();
});
