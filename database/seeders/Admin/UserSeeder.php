<?php

namespace Database\Seeders\Admin;

use App\Constants\Constant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {


        DB::insert("
            INSERT INTO users (name, email, password, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?)
        ", [
            'Super Admin',
            'super_admin@gmail.com',
            Hash::make('SuperAdmin@123'),
            now(),
            now()
        ]);



        $superAdmin = User::where('email', 'super_admin@gmail.com')->first();

        $adminStaff = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'              => 'Admin User',
                'email_verified_at' => now(),
                'password'          => Hash::make('Admin@123'),
                'status'            => Constant::ACTIVE,
                'last_login_at'     => now(),
            ]
        );

        $memberUser = User::updateOrCreate(
            ['email' => 'member@gmail.com'],
            [
                'name'              => 'Member User',
                'email_verified_at' => now(),
                'password'          => Hash::make('Member@123'),
                'status'            => Constant::ACTIVE,
                'last_login_at'     => now(),
            ]
        );


        $salesUser = User::updateOrCreate(
            ['email' => 'sales@gmail.com'],
            [
                'name'              => 'Sales User',
                'email_verified_at' => now(),
                'password'          => Hash::make('Sales@123'),
                'status'            => Constant::ACTIVE,
                'last_login_at'     => now(),
            ]
        );








        $managerUser = User::updateOrCreate(
            ['email' => 'manager@gmail.com'],
            [
                'name'              => 'Manager User',
                'email_verified_at' => now(),
                'password'          => Hash::make('Manager@123'),
                'status'            => Constant::ACTIVE,
                'last_login_at'     => now(),
            ]
        );



        $superAdmin->assignRole('super_admin');
        $adminStaff->assignRole('admin');
        $memberUser->assignRole('member');
        $salesUser->assignRole('sales');
        $managerUser->assignRole('manager');
    }
}
