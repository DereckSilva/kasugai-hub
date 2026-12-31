<?php

use App\Models\Client;
use App\Models\ClientPreRegistration;
use App\Models\ServiceOrder;
use App\Repositories\ServiceOrderRepository;

it('detaches the pre-registration only from its own orders and returns them', function () {
    $preRegistration = ClientPreRegistration::factory()->create();
    $orders = ServiceOrder::factory()->count(2)->forPreRegistration($preRegistration)->create();
    $otherOrder = ServiceOrder::factory()->forPreRegistration()->create();

    $detached = app(ServiceOrderRepository::class)->detachPreRegistration($preRegistration);

    expect($detached)->toBe($orders->pluck('id')->all());
    expect($preRegistration->serviceOrders()->exists())->toBeFalse();
    expect($otherOrder->fresh()->client_pre_registration_id)->not->toBeNull();
});

it('attaches the client only to the given orders', function () {
    $client = Client::factory()->create();
    $order = ServiceOrder::factory()->forPreRegistration()->create();
    $otherOrder = ServiceOrder::factory()->forPreRegistration()->create();

    app(ServiceOrderRepository::class)->attachClient([$order->id], $client);

    expect($order->fresh()->only(['client_id', 'client_pre_registration_id']))
        ->toBe(['client_id' => $client->id, 'client_pre_registration_id' => null]);
    expect($otherOrder->fresh()->client_id)->toBeNull();
});
