<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Dashboard
            'view dashboard',
            
            // Asset Management
            'view assets',
            'create assets',
            'edit assets',
            'delete assets',
            'assign assets',
            'transfer assets',
            'retire assets',
            
            // Category Management
            'view categories',
            'manage categories',
            
            // Location & Department
            'view locations',
            'manage locations',
            'view departments',
            'manage departments',
            
            // Maintenance
            'view maintenance',
            'schedule maintenance',
            'log maintenance',
            'report issues',
            
            // Requests & Procurement
            'view requests',
            'create requests',
            'approve requests',
            'manage purchase orders',
            'manage vendors',
            
            // Reports
            'view reports',
            'export reports',
            
            // Users & Roles
            'view users',
            'manage users',
            'view roles',
            'manage roles',
            'view audit logs',
            
            // Settings
            'manage system settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $employee = Role::firstOrCreate(['name' => 'Employee']);

        // Assign all permissions to Super Admin
        $superAdmin->syncPermissions(Permission::all());

        // Admin permissions
        $adminPermissions = [
            'view dashboard',
            'view assets', 'create assets', 'edit assets', 'delete assets', 'assign assets', 'transfer assets', 'retire assets',
            'view categories', 'manage categories',
            'view locations', 'manage locations', 'view departments', 'manage departments',
            'view maintenance', 'schedule maintenance', 'log maintenance', 'report issues',
            'view requests', 'create requests', 'approve requests', 'manage purchase orders', 'manage vendors',
            'view reports', 'export reports',
            'view users', 'manage users',
            'view audit logs',
        ];
        $admin->syncPermissions($adminPermissions);

        // Manager permissions
        $managerPermissions = [
            'view dashboard',
            'view assets',
            'assign assets',
            'transfer assets',
            'view categories',
            'view locations',
            'view departments',
            'view maintenance',
            'report issues',
            'view requests',
            'create requests',
            'approve requests',
            'view reports',
        ];
        $manager->syncPermissions($managerPermissions);

        // Employee permissions
        $employeePermissions = [
            'view dashboard',
            'view assets',
            'report issues',
            'view requests',
            'create requests',
        ];
        $employee->syncPermissions($employeePermissions);

        // Create default super admin user
        $superAdminUser = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Administrator',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
            ]
        );
        $superAdminUser->assignRole('Super Admin');

        // Create default admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
            ]
        );
        $adminUser->assignRole('Admin');

        // Create default manager user
        $managerUser = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Department Manager',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
            ]
        );
        $managerUser->assignRole('Manager');

        // Create default employee user
        $employeeUser = User::firstOrCreate(
            ['email' => 'employee@example.com'],
            [
                'name' => 'John Employee',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
            ]
        );
        $employeeUser->assignRole('Employee');

        $this->command->info('Roles, permissions, and default users created successfully!');
        $this->command->info('Super Admin: superadmin@example.com / password123');
        $this->command->info('Admin: admin@example.com / password123');
        $this->command->info('Manager: manager@example.com / password123');
        $this->command->info('Employee: employee@example.com / password123');
    }
}
