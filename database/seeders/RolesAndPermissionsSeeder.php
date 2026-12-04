<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /** Every permission in the system. Later phases enforce these with policies. */
    private const PERMISSIONS = [
        'stories.create',
        'stories.view-own',
        'stories.view-any',
        'stories.edit-own',
        'stories.edit-any',
        'stories.submit',
        'stories.review',
        'stories.approve',
        'stories.schedule',
        'stories.publish',
        'stories.archive',
        'assets.upload',
        'assets.view',
        'assets.download',
        'users.manage',
        'audit.view',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $map = [
            UserRole::Admin->value => self::PERMISSIONS,
            UserRole::Editor->value => [
                'stories.view-any', 'stories.review', 'stories.approve',
                'stories.schedule', 'stories.publish', 'stories.archive',
                'assets.view', 'assets.download', 'audit.view',
            ],
            UserRole::SubEditor->value => [
                'stories.view-any', 'stories.edit-any', 'stories.review',
                'assets.view', 'assets.upload',
            ],
            UserRole::Reporter->value => [
                'stories.create', 'stories.view-own', 'stories.edit-own',
                'stories.submit', 'assets.upload', 'assets.view',
            ],
            UserRole::Producer->value => [
                'stories.view-any', 'stories.schedule', 'stories.publish',
                'assets.view', 'assets.download',
            ],
        ];

        foreach ($map as $roleName => $permissions) {
            Role::findOrCreate($roleName, 'web')->syncPermissions($permissions);
        }
    }
}
