<?php

use App\Models\Client;
use App\Models\Company;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patch;

it('redirects a guest to the login', function () {
    patch('/cliente/notificacoes/qualquer/lida')->assertRedirect('/cliente/login');
});

it('marks the alert of the signed in account as read', function () {
    $account = Client::factory()->create();
    $notification = $account->unreadNotifications()->sole();

    $response = actingAs($account, 'client')
        ->from('/cliente/login')
        ->patch("/cliente/notificacoes/{$notification->id}/lida");

    $response->assertRedirect('/cliente/login');
    expect($notification->fresh()->read_at)->not->toBeNull();
});

it('returns 404 for an alert of another account', function () {
    $notification = Client::factory()->create()->unreadNotifications()->sole();

    $response = actingAs(Client::factory()->create(), 'client')
        ->patch("/cliente/notificacoes/{$notification->id}/lida");

    $response->assertNotFound();
    expect($notification->fresh()->read_at)->toBeNull();
});

it('returns 404 for an alert of a company with the same id', function () {
    $client = Client::factory()->create();
    $company = Company::factory()->create(['id' => $client->id]);
    $notification = $company->unreadNotifications()->sole();

    $response = actingAs($client, 'client')->patch("/cliente/notificacoes/{$notification->id}/lida");

    $response->assertNotFound();
    expect($notification->fresh()->read_at)->toBeNull();
});
