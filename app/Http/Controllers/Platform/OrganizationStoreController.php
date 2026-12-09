<?php

namespace App\Http\Controllers\Platform;

use App\Actions\Organizations\CreateClientOrganization;
use App\Actions\Organizations\TenantProvisioningException;
use App\Http\Requests\Platform\StoreOrganizationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Throwable;

class OrganizationStoreController
{
    public function __invoke(StoreOrganizationRequest $request, CreateClientOrganization $create): RedirectResponse
    {
        $data = $request->validated();
        $databaseConnection = config('tenancy.database.auto_create')
            ? null
            : [
                'host' => $data['database_host'],
                'port' => (int) $data['database_port'],
                'database' => $data['database_name'],
                'username' => $data['database_username'],
                'password' => $data['database_password'],
            ];

        try {
            [, $owner] = $create->handle($data['name'], $data['owner_name'], $data['owner_email'], $databaseConnection);
        } catch (TenantProvisioningException $exception) {
            throw ValidationException::withMessages(['tenant_database' => $exception->getMessage()]);
        }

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
