<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactLeadRequest;
use App\Models\ContactLead;
use App\Notifications\NewContactLead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;

class ContactLeadController extends Controller
{
    /**
     * Store the contact details sent from the landing page form
     * and notify the Revolutiva inbox.
     */
    public function store(StoreContactLeadRequest $request): RedirectResponse
    {
        $lead = ContactLead::create([
            ...$request->safe()->only(['name', 'email', 'phone']),
            'data_consent_at' => now(),
            'ip_address' => $request->ip(),
        ]);

        Notification::route('mail', config('services.revolutiva.leads_email'))
            ->notify(new NewContactLead($lead));

        return back();
    }
}
