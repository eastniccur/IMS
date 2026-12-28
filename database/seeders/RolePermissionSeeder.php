<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        $permissions = [

            // Dashboard
            'view dashboard',

            // Categories
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',

            // Subcategories
            'view subcategories',
            'create subcategories',
            'edit subcategories',
            'delete subcategories',

            // Products
            'view products',
            'create products',
            'edit products',
            'delete products',

            // Inventory
            'view inventory',
            'manage inventory',

            // User Management
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Role Management
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = Role::findOrCreate(
            'Administrator',
            'web'
        );

        $storekeeper = Role::findOrCreate(
            'Storekeeper',
            'web'
        );

        // Administrator permissions
        $admin->syncPermissions($permissions);

        // Storekeeper permissions
        $storekeeper->syncPermissions([
            'view dashboard',
            'view categories',
            'view subcategories',
            'view products',
            'view inventory',
        ]);

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }
}
