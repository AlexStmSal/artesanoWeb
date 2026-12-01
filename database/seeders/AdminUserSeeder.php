<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');

        // Comprobar que existe un email válido.
        if (!is_string($email) ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException(
                'Debes configurar un ADMIN_EMAIL válido.'
            );
        }

        // Si el usuario existe, no modificarlo.
        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = config('admin.password');

        // Exigir una contraseña segura para nuevos usuarios.
        if (!is_string($password) ||
            strlen($password) < 12) {
            throw new \RuntimeException(
                'ADMIN_PASSWORD debe tener al menos 12 caracteres.'
            );
        }

        // Crear el administrador únicamente si no existe.
        User::create([
            'name' => config('admin.name'),
            'email' => $email,
            'password' => Hash::make($password),
        ]);
    }
}

