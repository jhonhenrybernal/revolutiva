<?php

namespace App\Http\Middleware;

use App\Models\ExternalConnection;
use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveExternalOrganization
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        abort_unless(is_string($token) && strlen($token) >= 32 && strlen($token) <= 256, 401);

        $connection = ExternalConnection::query()
            ->with('organization')
            ->where('token_hash', hash('sha256', $token))
            ->where('enabled', true)
            ->first();

        abort_unless($connection?->organization instanceof Organization, 401);
        abort_unless($connection->organization->status === 'ready', 503);

        $request->attributes->set('external_connection', $connection);

        return $next($request);
    }
}
