<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    Route::get('/login', fn () => 'login page')->middleware('web')->name('login');
    Route::get('/protected', fn () => 'protected content')->middleware(['web', 'user.session']);

    Route::getRoutes()->refreshNameLookups();
});

it('redirects guests to the login route', function () {
    $response = get('/protected');

    $response->assertRedirectToRoute('login');
});

it('lets an authenticated user found in the database reach the route', function () {
    $user = User::factory()->create();

    $response = actingAs($user)->get('/protected');

    $response->assertOk();
    $response->assertSee('protected content');
});
