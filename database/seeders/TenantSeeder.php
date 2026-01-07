<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Recuperamos el password que guardamos al crear el tenant
        // 'tenant()' nos da acceso al objeto Tenant actual
        $adminPassword = tenant('admin_password') ?? 'password'; 

        // 2. Crear el Usuario Administrador del Cliente
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@' . tenant('id') . '.com', // ej: admin@nike.com
            'password' => Hash::make($adminPassword),
        ]);

        // 3. Crear Productos de Ejemplo
        DB::table('products')->insert([
            ['name' => 'Producto A (Demo)', 'price' => 100, 'stock' => 50],
            ['name' => 'Producto B (Demo)', 'price' => 200, 'stock' => 30],
        ]);
    }
}