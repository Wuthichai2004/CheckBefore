<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public const MATRIX = [
        'super-admin' => [
            'dashboard.platform',
            'schools.manage',
            'school-admins.manage',
            'central-forms.manage',
            'inspections.view',
            'password.change-own',
        ],
        'school-admin' => [
            'dashboard.school',
            'school-forms.manage',
            'branches.manage',
            'branch-admins.manage',
            'branch-forms.assign',
            'school-settings.manage',
            'reports.school',
            'inspections.view',
            'password.change-own',
        ],
        'branch-admin' => [
            'dashboard.branch',
            'vehicles.manage',
            'inspectors.manage',
            'inspections.view',
            'password.change-own',
        ],
        'inspector' => [
            'inspections.create',
            'inspections.view',
            'password.change-own',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::MATRIX as $roleName => $permissions) {
            foreach ($permissions as $permission) {
                Permission::findOrCreate($permission, 'web');
            }

            Role::findOrCreate($roleName, 'web')->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
