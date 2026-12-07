<?php

use App\Actions\Organizations\ProvisionOrganization;
use App\Enums\TeamRole;
use App\Models\Candidate;
use App\Models\ExternalConnection;
use App\Models\Organization;
use App\Models\Team;
use App\Models\User;
use GuzzleHttp\Client;
use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Str;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\Process\Process;

$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';

$_SERVER['APP_ENV'] = $_ENV['APP_ENV'] = 'testing';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! $app->environment('testing')
    || config('database.default') !== 'mysql'
    || config('database.connections.mysql.database') !== 'rvt_tenancy_testing'
    || filled(config('database.connections.mysql.url'))
    || config('tenancy.database.prefix') !== 'rvt_tenancy_testing_') {
    throw new RuntimeException('La prueba HTTP exige la base MySQL descartable.');
}

$port = (int) ($argv[1] ?? 18743);
$origin = "http://127.0.0.1:{$port}";
$server = new Process([PHP_BINARY, '-S', "127.0.0.1:{$port}", '-t', 'public', 'public/index.php'], $root, [
    'APP_ENV' => 'testing',
    'APP_URL' => $origin,
    'SESSION_DRIVER' => 'file',
    'SESSION_SECURE_COOKIE' => 'false',
    'CACHE_STORE' => 'file',
    'MAIL_MAILER' => 'array',
]);

$cookies = new CookieJar;
$client = new Client(['base_uri' => $origin, 'cookies' => $cookies, 'http_errors' => false, 'timeout' => 5]);
$expect = static function (bool $condition, string $step): void {
    if (! $condition) {
        throw new RuntimeException($step);
    }

    echo "OK {$step}\n";
};

$teams = [];
$organizations = [];
$operator = null;

try {
    $password = Str::random(24);
    $operator = User::factory()->create(['password' => $password]);

    foreach (['Alfa', 'Beta'] as $name) {
        $team = Team::factory()->create(['name' => $name.' '.Str::random(8)]);
        $teams[] = $team;
        $organizations[] = app(ProvisionOrganization::class)->handle($team);
    }

    [$alpha, $beta] = $organizations;
    $teams[0]->members()->attach($operator, ['role' => TeamRole::Owner->value]);
    $token = Str::random(64);
    ExternalConnection::create([
        'organization_id' => $beta->id,
        'name' => 'Integración ficticia',
        'token_hash' => hash('sha256', $token),
        'enabled' => true,
    ]);

    $server->start();
    $ready = $server->waitUntil(fn ($type, $output) => str_contains($output, 'Development Server'));
    $expect($ready && $server->isRunning(), 'Servidor HTTP local');
    $page = $client->get('/login');
    $expect($page->getStatusCode() === 200, 'Pantalla de acceso por HTTP ('.$page->getStatusCode().')');

    $post = static function (string $uri, array $data, ?string $bearer = null) use ($client, $cookies, $origin): ResponseInterface {
        $headers = ['Accept' => 'application/json', 'Origin' => $origin];
        if ($bearer !== null) {
            $headers['Authorization'] = 'Bearer '.$bearer;
        } elseif ($cookie = $cookies->getCookieByName('XSRF-TOKEN')) {
            $headers['X-XSRF-TOKEN'] = rawurldecode($cookie->getValue());
        }

        return $client->post($uri, ['headers' => $headers, 'json' => $data, 'allow_redirects' => false]);
    };

    $login = $post('/login', ['email' => $operator->email, 'password' => $password]);
    $expect(in_array($login->getStatusCode(), [200, 204, 302], true), 'Sesión real de Fortify ('.$login->getStatusCode().')');
    $candidate = ['name' => 'Candidato ficticio', 'email' => 'interior@example.test'];
    $internal = $post(route('candidates.store', $teams[0], false), $candidate);
    $expect($internal->getStatusCode() === 201, 'Alta interna en Alfa ('.$internal->getStatusCode().')');
    $denied = $post(route('candidates.store', $teams[1], false), $candidate);
    $expect($denied->getStatusCode() === 403, 'Acceso interno cruzado bloqueado ('.$denied->getStatusCode().')');

    $external = route('integrations.candidates.store', absolute: false);
    $payload = ['external_id' => 'http-e2e', 'name' => 'Candidato externo ficticio', 'email' => 'exterior@example.test'];
    $expect($post($external, $payload)->getStatusCode() === 401, 'Ingreso externo sin credencial bloqueado');
    $expect($post($external, $payload + ['organization_id' => $alpha->id], $token)->getStatusCode() === 422, 'Cambio de destino rechazado');
    $expect($post($external, $payload, $token)->getStatusCode() === 201, 'Ingreso externo en Beta');
    $expect($post($external, $payload, $token)->getStatusCode() === 200, 'Reenvío idéntico sin duplicado');
    $expect($post($external, [...$payload, 'name' => 'Otro nombre'], $token)->getStatusCode() === 409, 'Reenvío modificado en conflicto');
    $expect($alpha->run(fn () => Candidate::pluck('email')->all()) === [$candidate['email']], 'Persistencia aislada en Alfa');
    $expect($beta->run(fn () => Candidate::pluck('email')->all()) === [$payload['email']], 'Persistencia aislada en Beta');
} finally {
    $server->stop();

    foreach ($teams as $team) {
        $organization = Organization::query()->where('team_id', $team->id)->first();

        if ($organization) {
            $database = $organization->database();
            if (! preg_match('/^rvt_tenancy_testing_[a-f0-9-]{36}$/D', $database->getName())) {
                throw new RuntimeException('Nombre fuera de las bases descartables.');
            }

            if ($database->manager()->databaseExists($database->getName())) {
                $database->manager()->deleteDatabase($organization);
            }

            $organization->delete();
        }

        $team->delete();
    }

    $operator?->delete();
}
