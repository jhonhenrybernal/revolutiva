<?php

namespace App\Http\Controllers\Platform;

use App\Actions\Organizations\CreateClientOrganization;
use App\Actions\Organizations\TenantProvisioningException;
use App\Http\Requests\Platform\StoreOrganizationRequest;
use App\Models\OrganizationRegistrationRequest as Registration;
use App\Notifications\OrganizationActivated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Throwable;

class OrganizationRegistrationProvisionController
{
    public function __invoke(
        StoreOrganizationRequest $request,
        Registration $organizationRegistration,
        CreateClientOrganization $create,
    ): RedirectResponse {
        abort_unless($organizationRegistration->status === 'pending_review', 409);

        $data = $request->validated();
        $databaseConnection = config('tenancy.database.auto_create') ? null : [
            'host' => $data['database_host'],
            'port' => (int) $data['database_port'],
            'database' => $data['database_name'],
            'username' => $data['database_username'],
            'password' => $data['database_password'],
        ];

        try {
            [$organization] = $create->handle(
                $organizationRegistration->organization_name,
                $organizationRegistration->owner_name,
                $organizationRegistration->email,
                $databaseConnection,
            );
        } catch (TenantProvisioningException $exception) {
            throw ValidationException::withMessages(['tenant_database' => $exception->getMessage()]);
        }

        $organizationRegistration->update([
            'status' => 'activated',
            'organization_id' => $organization->id,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        try {
            Notification::route('mail', $organizationRegistration->email)
                ->notify(new OrganizationActivated($organizationRegistration, route('login')));
        } catch (Throwable $exception) {
            report($exception);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Organización preparada y activada.']);

        return to_route('platform.organization-registrations.index');
    }
}
