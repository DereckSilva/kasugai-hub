<?php

use App\Models\Company;
use App\Notifications\AccountCreated;
use Illuminate\Support\Facades\Notification;

it('sends the account created alert to the new company', function () {
    Notification::fake();

    $company = Company::factory()->create();

    Notification::assertSentTo($company, AccountCreated::class, function (AccountCreated $notification, array $channels) {
        return $channels === ['database'];
    });
});

it('does not send the alert again when the company is updated', function () {
    $company = Company::factory()->create();
    Notification::fake();

    $company->update(['name' => 'Outro nome']);

    Notification::assertNothingSent();
});
