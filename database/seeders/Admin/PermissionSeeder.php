<?php

namespace Database\Seeders\Admin;

use App\Constants\Constant;
use App\Models\PermissionGroup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissionGroups = [
            'Dashboard Management' => [
                ['name' => 'download_order_report', 'display_name' => 'Download Order Reports'],
            ],
        ];

        foreach ($permissionGroups as $groupName => $permissions) {

            $permissionGroup = PermissionGroup::updateOrCreate(
                ['name' => Str::slug($groupName)],
                [
                    'display_name' => ucwords($groupName),
                    'status'       => Constant::ACTIVE
                ]
            );

            foreach ($permissions as $permission) {
                Permission::updateOrCreate(
                    ['name' => $permission['name']],
                    [
                        'display_name' => $permission['display_name'],
                        'guard_name'   => 'web',
                        'permission_group_id'     => $permissionGroup->id,
                    ]
                );
            }
        }
    }
}
