<?php

use App\Models\ContactLead;
use App\Notifications\NewContactLead;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;

test('a visitor can leave their contact details', function () {
    Notification::fake();

    $response = $this->post(route('contact-leads.store'), [
        'name' => 'Ana Pérez',
        'email' => 'ana@empresa.com',
        'phone' => '3001234567',
        'data_consent' => true,
    ]);

    $response->assertRedirect();

    $lead = ContactLead::sole();

    expect($lead->name)->toBe('Ana Pérez')
        ->and($lead->email)->toBe('ana@empresa.com')
        ->and($lead->phone)->toBe('3001234567')
        ->and($lead->data_consent_at)->not->toBeNull();

    Notification::assertSentOnDemand(
        NewContactLead::class,
        fn (NewContactLead $notification, array $channels, AnonymousNotifiable $notifiable) => $notification->lead->is($lead)
            && $notifiable->routes['mail'] === 'revolutivath@gmail.com',
    );
});

test('the lead email shows the contact details and replies to the visitor', function () {
    $lead = ContactLead::create([
        'name' => 'Ana Pérez',
        'email' => 'ana@empresa.com',
        'phone' => '3001234567',
        'data_consent_at' => now(),
    ]);

    $mail = (new NewContactLead($lead))->toMail(new AnonymousNotifiable);

    expect($mail->subject)->toContain('Ana Pérez')
        ->and($mail->replyTo[0][0])->toBe('ana@empresa.com')
        ->and(implode(' ', $mail->introLines))->toContain('+57 3001234567');
});

test('contact details require data consent', function () {
    Notification::fake();

    $response = $this->post(route('contact-leads.store'), [
        'name' => 'Ana Pérez',
        'email' => 'ana@empresa.com',
        'phone' => '3001234567',
    ]);

    $response->assertSessionHasErrors('data_consent');

    expect(ContactLead::count())->toBe(0);

    Notification::assertNothingSent();
});

test('contact details require a valid colombian mobile number', function (string $phone) {
    $response = $this->post(route('contact-leads.store'), [
        'name' => 'Ana Pérez',
        'email' => 'ana@empresa.com',
        'phone' => $phone,
        'data_consent' => true,
    ]);

    $response->assertSessionHasErrors('phone');
})->with(['12345', '6011234567', '300123456a']);
