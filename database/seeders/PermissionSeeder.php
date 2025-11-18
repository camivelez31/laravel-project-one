<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('permissions')->insert([
            // Permisos para clientes
            ['name' => 'clientes.index'],
            ['name' => 'clientes.create'],
            ['name' => 'clientes.edit'],
            ['name' => 'clientes.delete'],

            // Permisos para mascotas
            ['name' => 'mascotas.index'],
            ['name' => 'mascotas.create'],
            ['name' => 'mascotas.edit'],
            ['name' => 'mascotas.delete'],
        ]);
    }
}
