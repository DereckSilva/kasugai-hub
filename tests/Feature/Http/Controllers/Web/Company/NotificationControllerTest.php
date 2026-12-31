<?php

use App\Models\Company;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patch;

it('redirects a guest to the login', function () {
    patch('/empresa/notificacoes/qualquer/lida')->assertRedirect('/');
});

it('marks the alert of the signed in account as read', function () {
    $account = Company::factory()->create();
    $notification = $account->unreadNotifications()->sole();

    $response = actingAs($account, 'company')
        ->from('/')
        ->patch("/empresa/notificacoes/{$notification->id}/lida");

    $response->assertRedirect('/');
    expect($notification->fresh()->read_at)->not->toBeNull();
});

it('returns 404 for an alert of another account', function () {
    $notification = Company::factory()->create()->unreadNotifications()->sole();

    $response = actingAs(Company::factory()->create(), 'company')
        ->patch("/empresa/notificacoes/{$notification->id}/lida");

    $response->assertNotFound();
    expect($notification->fresh()->read_at)->toBeNull();
});
