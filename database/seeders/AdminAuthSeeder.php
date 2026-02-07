<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Domain\Admin\Auth\Users\AdminUser;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminAuthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = AdminUser::firstOrCreate(
            ['email' => 'admin@solusinet.com'],
            [
                'username' => 'admin',
                'name' => 'Super Administrator',
                'password' => Hash::make('Password123#'),
            ]
        );

        // Create Super Admin Role
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'admin']
        );

        // Create Permissions for each module
        $permissions = [
            'service.index',
            'service.create',
            'service.store',
            'service.show',
            'service.edit',
            'service.update',
            'service.delete',
            'product.index',
            'product.create',
            'product.store',
            'product.show',
            'product.edit',
            'product.update',
            'product.delete',
            'role.index',
            'role.create',
            'role.store',
            'role.show',
            'role.edit',
            'role.update',
            'role.delete',
            'permission.index',
            'permission.create',
            'permission.store',
            'permission.show',
            'permission.edit',
            'permission.update',
            'permission.delete',
            'admin-user.index',
            'admin-user.create',
            'admin-user.store',
            'admin-user.show',
            'admin-user.edit',
            'admin-user.update',
            'admin-user.delete',
            'news.index',
            'news.create',
            'news.store',
            'news.show',
            'news.edit',
            'news.update',
            'news.delete',
            'gallery.index',
            'gallery.create',
            'gallery.store',
            'gallery.show',
            'gallery.edit',
            'gallery.update',
            'gallery.delete',
        ];

        // Create all permissions
        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(
                ['name' => $permissionName, 'guard_name' => 'admin']
            );
        }

        // Assign all permissions to Super Admin role
        $superAdminRole->syncPermissions($permissions);

        // Assign Super Admin role to admin user
        $admin->assignRole($superAdminRole);

        $this->command->info('Admin user created successfully!');
        $this->command->info('Email: admin@solusinet.com');
        $this->command->info('Password: Password123#');
        $this->command->info('Super Admin role and permissions created!');
    }
}
