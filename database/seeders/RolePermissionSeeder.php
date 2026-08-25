<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions Array
        $permissions = [
            'server.view', 'server.manage',
            'websites.view', 'websites.create', 'websites.update', 'websites.delete', 'websites.deploy',
            'domains.view', 'domains.create', 'domains.update', 'domains.delete',
            'databases.view', 'databases.create', 'databases.update', 'databases.delete',
            'ssl.view', 'ssl.issue', 'ssl.renew', 'ssl.revoke',
            'backups.view', 'backups.create', 'backups.restore', 'backups.delete',
            'deployments.view', 'deployments.create', 'deployments.cancel',
            'logs.view', 'settings.manage', 'users.manage', 'security.audit'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        // Super Admin gets all permissions via Gate in AppServiceProvider (or we can give all)
        
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $admin->givePermissionTo(Permission::all());

        $developer = Role::firstOrCreate(['name' => 'Developer']);
        $developer->givePermissionTo([
            'server.view',
            'websites.view', 'websites.create', 'websites.update', 'websites.deploy',
            'domains.view', 'domains.create', 'domains.update', 'domains.delete',
            'databases.view', 'databases.create', 'databases.update', 'databases.delete',
            'ssl.view', 'ssl.issue', 'ssl.renew',
            'backups.view', 'backups.create', 'backups.restore',
            'deployments.view', 'deployments.create', 'deployments.cancel',
            'logs.view'
        ]);

        $client = Role::firstOrCreate(['name' => 'Client']);
        $client->givePermissionTo([
            'websites.view', 'domains.view', 'databases.view', 'ssl.view', 'backups.view', 'deployments.view'
        ]);

        $viewer = Role::firstOrCreate(['name' => 'Viewer']);
        $viewer->givePermissionTo([
            'websites.view', 'domains.view', 'databases.view', 'ssl.view', 'backups.view', 'deployments.view', 'logs.view'
        ]);
    }
}
