<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear permisos para productos
        $productPermissions = [
            'view products',      // Público (no se usa)
            'create products',    // Solo Admin
            'edit products',      // Solo Admin
            'delete products',    // Solo Admin
            'search products',    // Público (no se usa)
        ];

        // Crear permisos para decoraciones
        $decorationPermissions = [
            'view decorations',   // Solo Admin
            'create decorations', // Solo Admin
            'edit decorations',   // Solo Admin
            'delete decorations', // Solo Admin
            'manage decorations', // Solo Admin
        ];

        // Crear permisos para órdenes
        $orderPermissions = [
            'view orders',        // User y Admin
            'create orders',      // User y Admin
            'edit orders',        // Solo Admin
            'delete orders',      // Solo Admin
        ];

        // Crear todos los permisos
        $allPermissions = array_merge($productPermissions, $decorationPermissions, $orderPermissions);
        
        foreach ($allPermissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear rol User
        $userRole = Role::create(['name' => 'User']);
        
        // Asignar permisos al rol User (solo órdenes)
        $userRole->givePermissionTo([
            'view orders',
            'create orders',
        ]);

        // Crear rol Admin
        $adminRole = Role::create(['name' => 'Admin']);
        
        // Asignar todos los permisos al rol Admin
        $adminRole->givePermissionTo($allPermissions);

        // Asignar rol User por defecto a usuarios existentes
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            if (!$user->hasRole('Admin')) {
                $user->assignRole('User');
            }
        }
    }
}
