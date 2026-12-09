<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (User::where('role', 'admin')->exists()) {
            $this->command?->info('Ya existe un administrador principal');
            return;
        }

        User::create([
            'name' => 'Administrador',
            'email' => 'emarketing.contacto@gmail.com',
            'password' => '123456',
            'role' => 'admin',
        ]);

        $this->command?->info('Administrador inicial creado con exito!');
    }
}
