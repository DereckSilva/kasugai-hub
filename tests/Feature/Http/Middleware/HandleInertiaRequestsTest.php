<?php

use App\Models\Client;
use App\Models\Company;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('shares no alerts with a guest', function () {
    get('/')->assertInertia(fn (Assert $page) => $page->where('notifications', []));
});

it('shares the unread alerts of the signed in company on the company pages', function () {
    $company = Company::factory()->create(['name' => 'TechCell Campinas']);

    $response = actingAs($company, 'company')->get('/');

    $response->assertInertia(fn (Assert $page) => $page
        ->has('notifications', 1)
        ->where('notifications.0.title', 'Conta criada')
        ->where('notifications.0.message', 'Bem-vindo ao Kasugai Hub, TechCell Campinas! Seu cadastro foi concluído.'));
});

it('shares the alerts of the signed in client only on the client pages', function () {
    $client = Client::factory()->create(['name' => 'Maria Souza']);

    actingAs($client, 'client')
        ->get('/cliente/login')
        ->assertInertia(fn (Assert $page) => $page
            ->has('notifications', 1)
            ->where('notifications.0.message', 'Bem-vindo ao Kasugai Hub, Maria Souza! Seu cadastro foi concluído.'));

    actingAs($client, 'client')
        ->get('/')
        ->assertInertia(fn (Assert $page) => $page->where('notifications', []));
});
