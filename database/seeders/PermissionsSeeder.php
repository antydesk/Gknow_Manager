<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PermissionsSeeder extends Seeder
{
    private array $modules = [
        'permission',
        'project',
        'project status',
        'role',
        'ticket',
        'ticket priority',
        'ticket status',
        'ticket type',
        'user',
        'event'
    ];

    private array $pluralActions = [
        'List'
    ];

    private array $singularActions = [
        'View',
        'Create',
        'Update',
        'Delete'
    ];

    private string $defaultRole = 'Default role';
    private string $superAdmin = 'Super Admin';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create profiles
        foreach ($this->modules as $module) {
            $plural = Str::plural($module);
            $singular = $module;
            foreach ($this->pluralActions as $action) {
                Permission::firstOrCreate([
                    'name' => $action . ' ' . $plural
                ]);
            }
            foreach ($this->singularActions as $action) {
                Permission::firstOrCreate([
                    'name' => $action . ' ' . $singular
                ]);
            }
        }

        // Create default role
        $roleDefault = Role::firstOrCreate([
            'name' => $this->defaultRole
        ]);

        $role = Role::firstOrCreate([
            'name' => $this->superAdmin
        ]);


        // Add all permissions to default role
        $role->syncPermissions(Permission::all()->pluck('name')->toArray());
        $roleDefault->syncPermissions(Permission::all()->pluck('name')->toArray());

        // Assign default role to first database user
        if ($user = User::first()) {
            $user->syncRoles([$this->defaultRole]);
        }
    }
}
