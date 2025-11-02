<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RolePermissionsSeeder extends Seeder
{
    // Массив, где ключ — это роль, а значение — это список разрешений
    private array $rolesWithPermissions = [
        'Manage permissions' => [
            'List permissions',
            'View permission',
            'Create permission',
            'Update permission',
            'Delete permission',
        ],
        'Manage roles' => [
            'List roles',
            'View role',
            'Create role',
            'Update role',
            'Delete role',
        ],
        'Manage users' => [
            'List users',
            'View user',
            'Create user',
            'Update user',
            'Delete user',
        ],
        'Manage project statuses' => [
            'List project statuses',
            'View project status',
            'Create project status',
            'Update project status',
            'Delete project status',
        ],
        'Manage projects' => [
            'List projects',
            'View project',
            'Create project',
            'Update project',
            'Delete project',
        ],
        'Manage ticket statuses' => [
            'List ticket statuses',
            'View ticket status',
            'Create ticket status',
            'Update ticket status',
            'Delete ticket status',
        ],
        'Manage tickets' => [
            'List tickets',
            'View ticket',
            'Create ticket',
            'Update ticket',
            'Delete ticket',
        ],
        'Manage ticket types' => [
            'List ticket types',
            'View ticket type',
            'Create ticket type',
            'Update ticket type',
            'Delete ticket type',
        ],
        'Manage ticket priorities' => [
            'List ticket priorities',
            'View ticket priority',
            'Create ticket priority',
            'Update ticket priority',
            'Delete ticket priority',
        ],
        'Manage event' => [
            'List events',
            'View event',
            'Create event',
            'Update event',
            'Delete event',
        ],
    ];

    public function run()
    {
        foreach ($this->rolesWithPermissions as $roleName => $permissions) {
            // Создаем роль, если её ещё нет
            $role = Role::firstOrCreate(['name' => $roleName]);

            // Назначаем разрешения этой роли
            foreach ($permissions as $permissionName) {
                // Находим разрешение, если его нет, оно создается
                $permission = Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);

                // Назначаем разрешение роли
                if (!$role->hasPermissionTo($permission)) {
                    $role->givePermissionTo($permission);
                }
            }
        }
    }
}
