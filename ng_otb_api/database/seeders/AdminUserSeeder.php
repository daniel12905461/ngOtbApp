<?php

namespace Database\Seeders;

use App\Models\Persona;
use App\Models\Permiso;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea (o reutiliza) el usuario administrador con todos los permisos.
     *
     * Credenciales configurables con ADMIN_EMAIL y ADMIN_PASSWORD.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@otb.local');
        $password = env('ADMIN_PASSWORD', 'Admin1234!');

        $rol = Rol::firstOrCreate(
            ['nombre' => 'Administrador'],
            ['descripcion' => 'Acceso total al sistema', 'estado' => true]
        );

        $permisos = Permiso::pluck('id')->all();

        if ($permisos !== []) {
            $rol->permisos()->syncWithoutDetaching($permisos);
        }

        $persona = Persona::firstOrCreate(
            ['ci' => '00000000'],
            [
                'nombres' => 'Administrador',
                'apellido_paterno' => 'del Sistema',
                'apellido_materno' => null,
                'correo' => $email,
                'celular' => null,
                'direccion' => null,
                'barrio_zona' => null,
            ]
        );

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'persona_id' => $persona->id,
                'password' => $password,
                'estado' => true,
            ]
        );

        $user->roles()->syncWithoutDetaching([$rol->id]);
    }
}
