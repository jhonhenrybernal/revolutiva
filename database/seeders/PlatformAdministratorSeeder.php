<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class PlatformAdministratorSeeder extends Seeder
{
    public function run(): void
    {
        $name = trim((string) config('platform.admin.name'));
        $email = mb_strtolower(trim((string) config('platform.admin.email')));
        $password = (string) config('platform.admin.password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'password' => ['required', 'string', 'min:16'],
        ]);

        if ($validator->fails()) {
            throw new RuntimeException(
                'Configura PLATFORM_ADMIN_NAME, PLATFORM_ADMIN_EMAIL y una PLATFORM_ADMIN_PASSWORD de al menos 16 caracteres antes de ejecutar este seeder.'
            );
        }

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if ($user?->is_candidate) {
            throw new RuntimeException('El correo indicado pertenece a una cuenta de candidato; no se puede promover a superadministrador.');
        }

        if ($user) {
            $user->forceFill([
                'is_platform_admin' => true,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            $this->command?->info("La cuenta existente {$user->email} fue promovida a superadministrador. Su contraseña no fue modificada.");

            return;
        }

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $user->forceFill(['is_platform_admin' => true])->save();

        $this->command?->info("Se creó la cuenta superadministradora {$user->email}. Guarda las credenciales de forma segura y elimina PLATFORM_ADMIN_PASSWORD del entorno cuando termines.");
    }
}
