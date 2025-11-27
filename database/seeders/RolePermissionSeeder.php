<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Post permissions
            'view_posts',
            'create_posts',
            'edit_posts',
            'delete_posts',
            
            // Category permissions
            'view_categories',
            'create_categories',
            'edit_categories',
            'delete_categories',
            
            // User permissions (only for Administrator)
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            
            // Site Settings permissions (only for Administrator)
            'view_site_settings',
            'edit_site_settings',
            
            // Profile permissions (only for Administrator)
            'view_site_profiles',
            'create_site_profiles',
            'edit_site_profiles',
            'delete_site_profiles',
            
            // Dashboard permissions
            'view_dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        
        // Administrator - Full access
        $adminRole = Role::create(['name' => 'Administrator']);
        $adminRole->givePermissionTo(Permission::all());

        // Pelaksana - Limited access
        $pelaksanaRole = Role::create(['name' => 'Pelaksana']);
        $pelaksanaRole->givePermissionTo([
            // Can view and manage posts
            'view_posts',
            'create_posts',
            'edit_posts',
            // Note: NO delete_posts
            
            // Can view and manage categories
            'view_categories',
            'create_categories',
            'edit_categories',
            // Note: NO delete_categories
            
            // Can view dashboard
            'view_dashboard',
            
            // Can view and add profiles (but not delete)
            'view_site_profiles',
            'create_site_profiles',
            // Note: NO delete_site_profiles
        ]);

        // Assign Administrator role to existing admin user
        $adminUser = User::where('email', 'admin@ourotech.my.id')->first();
        if ($adminUser) {
            $adminUser->assignRole('Administrator');
            $this->command->info('Assigned Administrator role to admin@ourotech.my.id');
        }
    }
}
