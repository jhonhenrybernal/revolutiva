<?php

use App\Models\LaunchSubscriber;
use App\Notifications\NewLaunchSubscriber;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;

test('a visitor can join the think os launch list', function () {
    Notification::fake();

    $response = $this->post(route('launch-subscribers.store'), [
        'name' => 'Ana Pérez',
        'email' => 'Ana@Empresa.com',
        'data_consent' => true,
    ]);

    $response->assertRedirect();

    $subscriber = LaunchSubscriber::sole();

    expect($subscriber->name)->toBe('Ana Pérez')
        ->and($subscriber->email)->toBe('ana@empresa.com')
        ->and($subscriber->data_consent_at)->not->toBeNull();

    Notification::assertSentOnDemand(
        NewLaunchSubscriber::class,
        fn (NewLaunchSubscriber $notification, array $channels, AnonymousNotifiable $notifiable) => $notification->subscriber->is($subscriber)
            && $notifiable->routes['mail'] === 'revolutivath@gmail.com',
    );
});

test('signing up twice with the same email does not duplicate the entry', function () {
    Notification::fake();

    $data = ['name' => 'Ana Pérez', 'email' => 'ana@empresa.com', 'data_consent' => true];

    $this->post(route('launch-subscribers.store'), $data)->assertRedirect();
    $this->post(route('launch-subscribers.store'), [...$data, 'email' => 'ANA@empresa.com'])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(LaunchSubscriber::count())->toBe(1);

    Notification::assertSentOnDemandTimes(NewLaunchSubscriber::class, 1);
});

test('joining the launch list requires data consent', function () {
    Notification::fake();

    $this->post(route('launch-subscribers.store'), [
        'name' => 'Ana Pérez',
        'email' => 'ana@empresa.com',
    ])->assertSessionHasErrors('data_consent');

    expect(LaunchSubscriber::count())->toBe(0);

    Notification::assertNothingSent();
});
