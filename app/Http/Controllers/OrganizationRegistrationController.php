<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompleteOrganizationRegistrationRequest;
use App\Http\Requests\StoreOrganizationRegistrationRequest;
use App\Models\OrganizationRegistrationRequest as Registration;
use App\Models\User;
use App\Notifications\OrganizationRegistrationLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class OrganizationRegistrationController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('organizations/Register');
    }

    public function store(StoreOrganizationRegistrationRequest $request): RedirectResponse
    {
        $registration = Registration::query()->create([
            ...$request->validated(),
            'email' => Str::lower($request->validated('email')),
        ]);

        $url = URL::temporarySignedRoute('organizations.register.complete.show', now()->addDay(), [
            'organizationRegistration' => $registration->id,
        ], absolute: false);

        try {
            Notification::route('mail', $registration->email)
                ->notify(new OrganizationRegistrationLink($registration, url($url)));
        } catch (Throwable $exception) {
            report($exception);
            $registration->delete();

            return back()->withErrors(['email' => 'No fue posible enviar el correo. Revisa el dato e inténtalo de nuevo.']);
        }

        return to_route('organizations.register.sent');
    }

    public function sent(Request $request): Response
    {
        return Inertia::render('organizations/RegistrationSent', [
            'status' => $request->session()->get('status'),
        ]);
    }

    public function resend(Request $request): RedirectResponse
    {
        $validated = $request->validate(['email' => ['required', 'email', 'max:255']]);
        $registration = Registration::query()
            ->where('email', Str::lower($validated['email']))
            ->where('status', 'pending_email_verification')
            ->first();

        if ($registration) {
            $url = URL::temporarySignedRoute('organizations.register.complete.show', now()->addDay(), [
                'organizationRegistration' => $registration->id,
            ], absolute: false);

            try {
                Notification::route('mail', $registration->email)
                    ->notify(new OrganizationRegistrationLink($registration, url($url)));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return to_route('organizations.register.sent')->with('status', 'Si hay una solicitud pendiente con ese correo, enviaremos un nuevo enlace.');
    }

    public function complete(Registration $organizationRegistration): Response
    {
        abort_unless($organizationRegistration->status === 'pending_email_verification', 410);
        abort_if(User::query()->where('email', $organizationRegistration->email)->exists(), 410);

        return Inertia::render('organizations/CompleteRegistration', [
            'organizationName' => $organizationRegistration->organization_name,
            'ownerName' => $organizationRegistration->owner_name,
            'email' => $organizationRegistration->email,
            'completionUrl' => request()->fullUrl(),
        ]);
    }

    public function storeCompletion(
        CompleteOrganizationRegistrationRequest $request,
        Registration $organizationRegistration,
    ): RedirectResponse {
        abort_unless($organizationRegistration->status === 'pending_email_verification', 410);
        abort_if(User::query()->where('email', $organizationRegistration->email)->exists(), 410);

        DB::transaction(function () use ($organizationRegistration, $request): void {
            $registration = Registration::query()->lockForUpdate()->findOrFail($organizationRegistration->id);
            abort_unless($registration->status === 'pending_email_verification', 410);
            abort_if(User::query()->where('email', $registration->email)->exists(), 410);

            $user = User::query()->create([
                'name' => $registration->owner_name,
                'email' => $registration->email,
                'password' => $request->validated('password'),
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();

            $registration->update([
                'status' => 'pending_review',
                'email_verified_at' => now(),
                'user_id' => $user->id,
            ]);
        });

        return to_route('organizations.register.pending');
    }

    public function pending(): Response
    {
        return Inertia::render('organizations/RegistrationPending');
    }
}
