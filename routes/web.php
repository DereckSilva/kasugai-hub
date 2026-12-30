<?php

use App\Http\Controllers\Web\Client\Auth\LoginController as ClientLoginController;
use App\Http\Controllers\Web\Company\Auth\LoginController as CompanyLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CompanyLoginController::class, 'create'])->name('login');
Route::post('/empresa/login', [CompanyLoginController::class, 'store'])->name('company.login.store');

Route::get('/cliente/login', [ClientLoginController::class, 'create'])->name('client.login');
Route::post('/cliente/login', [ClientLoginController::class, 'store'])->name('client.login.store');

Route::middleware('user.session')->group(function () {
    //
});
