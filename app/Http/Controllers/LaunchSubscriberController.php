<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaunchSubscriberRequest;
use App\Models\LaunchSubscriber;
use App\Notifications\NewLaunchSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;

class LaunchSubscriberController extends Controller
{
    /**
     * Add a visitor to the THiNK OS launch list and notify the Revolutiva inbox.
     * A repeated email updates the existing entry instead of failing.
     */
    public function store(StoreLaunchSubscriberRequest $request): RedirectResponse
    {
        $subscriber = LaunchSubscriber::updateOrCreate(
            ['email' => mb_strtolower($request->validated('email'))],
            [
                'name' => $request->validated('name'),
                'data_consent_at' => now(),
                'ip_address' => $request->ip(),
            ],
        );

        if ($subscriber->wasRecentlyCreated) {
            Notification::route('mail', config('services.revolutiva.leads_email'))
                ->notify(new NewLaunchSubscriber($subscriber));
        }

        return back();
    }
}
