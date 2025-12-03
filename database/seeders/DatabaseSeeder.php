<?php

namespace Database\Seeders;

use Database\Seeders\Admin\PermissionSeeder;
use Database\Seeders\Admin\RoleSeeder;
use Database\Seeders\Admin\UserSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;


    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CompanySeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
        ]);
    }
}
