<?php

use App\Models\Client;
use App\Models\ClientPreRegistration;
use App\Notifications\AccountCreated;
use Illuminate\Support\Facades\Notification;

it('sends the account created alert to the new client', function () {
    Notification::fake();

    $client = Client::factory()->create();

    Notification::assertSentTo($client, AccountCreated::class, function (AccountCreated $notification, array $channels) {
        return $channels === ['database'];
    });
});

it('does not send an alert for a pre-registration', function () {
    Notification::fake();

    ClientPreRegistration::factory()->create();

    Notification::assertNothingSent();
});
