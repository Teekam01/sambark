<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['super_admin', 'admin', 'member', 'sales', 'manager'];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role],
                [
                    'display_name' => Str::title(str_replace('_', ' ', $role)),
                    'guard_name'   => 'web',
                ]
            );
        }
    }
}
