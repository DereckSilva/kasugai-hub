<?php

use App\Models\Client;
use App\Models\Company;
use App\Notifications\AccountCreated;
use App\Repositories\NotificationRepository;
use Illuminate\Support\Carbon;

it('returns only the unread notifications of the notifiable, newest first', function () {
    Carbon::setTestNow('2026-12-31 10:00:00');
    $company = Company::factory()->create();
    $company->notifications()->sole()->markAsRead();
    Carbon::setTestNow('2026-12-31 11:00:00');
    $company->notify(new AccountCreated);
    Carbon::setTestNow('2026-12-31 12:00:00');
    $company->notify(new AccountCreated);
    Client::factory()->create(['id' => $company->id]);

    $unread = app(NotificationRepository::class)->unreadFor($company);

    expect($unread->map(fn ($notification) => $notification->created_at->toDateTimeString())->all())
        ->toBe(['2026-12-31 12:00:00', '2026-12-31 11:00:00']);
    expect($unread->pluck('notifiable_type')->unique()->all())->toBe([Company::class]);
});

it('does not mark as read a notification of another notifiable', function () {
    $company = Company::factory()->create();
    $notification = Company::factory()->create()->notifications()->sole();

    $marked = app(NotificationRepository::class)->markAsReadFor($company, $notification->id);

    expect($marked)->toBeFalse();
    expect($notification->fresh()->read_at)->toBeNull();
});
