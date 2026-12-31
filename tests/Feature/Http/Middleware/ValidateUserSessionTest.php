<?php

use App\Models\Client;
use App\Models\Company;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    Route::get('/company-area', fn () => 'company content')->middleware(['web', 'user.session:company']);
    Route::get('/client-area', fn () => 'client content')->middleware(['web', 'user.session:client']);
});

it('redirects a guest to the login of the area', function (string $uri, string $loginRoute) {
    get($uri)->assertRedirectToRoute($loginRoute);
})->with([
    'company area' => ['/company-area', 'login'],
    'client area' => ['/client-area', 'client.login'],
]);

it('lets a signed in company reach the company area', function () {
    actingAs(Company::factory()->create(), 'company')
        ->get('/company-area')
        ->assertOk()
        ->assertSee('company content');
});

it('lets a signed in client reach the client area', function () {
    actingAs(Client::factory()->create(), 'client')
        ->get('/client-area')
        ->assertOk()
        ->assertSee('client content');
});

it('does not let a signed in client reach the company area', function () {
    actingAs(Client::factory()->create(), 'client')
        ->get('/company-area')
        ->assertRedirectToRoute('login');
});
