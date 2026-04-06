<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles (skip if already exists)
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $procurementRole = Role::firstOrCreate(['name' => 'Procurement']);
        $financeRole = Role::firstOrCreate(['name' => 'Finance']);
        $hrRole = Role::firstOrCreate(['name' => 'HR']);

        // Create permissions (skip if already exists)
        $permissions = [
            'documents.upload',
            'documents.view',
            'documents.edit',
            'documents.delete',
            'documents.download',
            'admin.access',
            'users.manage',
            'audit.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles
        $adminRole->syncPermissions($permissions);
        $procurementRole->syncPermissions(['documents.upload', 'documents.view', 'documents.edit', 'documents.delete', 'documents.download']);
        $financeRole->syncPermissions(['documents.view', 'documents.download']);
        $hrRole->syncPermissions(['documents.view', 'documents.download']);
    }
}
