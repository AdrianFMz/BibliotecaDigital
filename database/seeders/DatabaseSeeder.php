<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
    {
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // (Opcional) elimina el usuario de prueba si no lo necesitas
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // 1) Roles base
        $this->call(RoleSeeder::class);

        // 2) Libros de ejemplo
        $this->call(BookSeeder::class);

        // (Opcional) crear un admin de demo:
        // $admin = \App\Models\User::firstOrCreate(
        //   ['email' => 'admin@test.com'],
        //   ['name' => 'Admin', 'password' => bcrypt('admin12345')]
        // );
        // $admin->assignRole('admin');
    }
}

