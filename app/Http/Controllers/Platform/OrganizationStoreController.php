<?php

namespace App\Http\Controllers\Platform;

use App\Actions\Organizations\CreateClientOrganization;
use App\Http\Requests\Platform\StoreOrganizationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Inertia\Inertia;
use Throwable;

class OrganizationStoreController
{
    public function __invoke(StoreOrganizationRequest $request, CreateClientOrganization $create): RedirectResponse
    {
        [$organization, $owner] = $create->handle($request->validated('name'), $request->validated('owner_name'), $request->validated('owner_email'));
        $message = 'Organización activa.';

        if (! $owner->hasVerifiedEmail()) {
            try {
                $status = Password::sendResetLink(['email' => $owner->email]);
                $message = match ($status) {
                    Password::RESET_LINK_SENT => 'Organización activa. Se solicitó el envío del enlace para definir la contraseña.',
                    Password::RESET_THROTTLED => 'Organización activa. Ya se solicitó un enlace recientemente.',
                    default => 'Organización activa. El administrador puede solicitar su enlace en «Olvidé mi contraseña».',
                };
            } catch (Throwable $exception) {
                report($exception);
                $message = 'Organización activa. El correo no se pudo enviar. Vuelve a intentar con los mismos datos.';
            }
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('platform.organizations.index');
    }
}
