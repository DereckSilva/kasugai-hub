<?php

use App\Http\Controllers\Web\Client\Auth\LoginController as ClientLoginController;
use App\Http\Controllers\Web\Client\Auth\RegisterController as ClientRegisterController;
use App\Http\Controllers\Web\Client\NotificationController as ClientNotificationController;
use App\Http\Controllers\Web\Company\Auth\LoginController as CompanyLoginController;
use App\Http\Controllers\Web\Company\Auth\RegisterController as CompanyRegisterController;
use App\Http\Controllers\Web\Company\NotificationController as CompanyNotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CompanyLoginController::class, 'create'])->name('login');
Route::post('/empresa/login', [CompanyLoginController::class, 'store'])->name('company.login.store');

Route::get('/empresa/cadastro', [CompanyRegisterController::class, 'create'])->name('company.register');
Route::post('/empresa/cadastro', [CompanyRegisterController::class, 'store'])->name('company.register.store');

Route::get('/cliente/login', [ClientLoginController::class, 'create'])->name('client.login');
Route::post('/cliente/login', [ClientLoginController::class, 'store'])->name('client.login.store');

Route::get('/cliente/cadastro', [ClientRegisterController::class, 'create'])->name('client.register');
Route::post('/cliente/cadastro', [ClientRegisterController::class, 'store'])->name('client.register.store');

Route::middleware('user.session:company')->group(function () {
    Route::patch('/empresa/notificacoes/{notification}/lida', [CompanyNotificationController::class, 'markAsRead'])
        ->name('company.notifications.read');
});

Route::middleware('user.session:client')->group(function () {
    Route::patch('/cliente/notificacoes/{notification}/lida', [ClientNotificationController::class, 'markAsRead'])
        ->name('client.notifications.read');
});
