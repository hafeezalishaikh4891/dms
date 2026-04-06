<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $procurementDept = Department::where('code', 'PROC')->first();
        $financeDept = Department::where('code', 'FIN')->first();
        $hrDept = Department::where('code', 'HR')->first();
        $adminDept = Department::where('code', 'ADMIN')->first();

        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@uitu-dms.local'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password123'),
                'department_id' => $adminDept->id,
                'is_active' => true,
            ]
        );
        $admin->assignRole('Admin');

        // Procurement users
        $procurement1 = User::firstOrCreate(
            ['email' => 'john.procurement@uitu-dms.local'],
            [
                'name' => 'John Procurement',
                'password' => Hash::make('password123'),
                'department_id' => $procurementDept->id,
                'is_active' => true,
            ]
        );
        $procurement1->assignRole('Procurement');

        $procurement2 = User::firstOrCreate(
            ['email' => 'jane.procurement@uitu-dms.local'],
            [
                'name' => 'Jane Procurement',
                'password' => Hash::make('password123'),
                'department_id' => $procurementDept->id,
                'is_active' => true,
            ]
        );
        $procurement2->assignRole('Procurement');

        // Finance users
        $finance = User::firstOrCreate(
            ['email' => 'manager@finance.uitu-dms.local'],
            [
                'name' => 'Finance Manager',
                'password' => Hash::make('password123'),
                'department_id' => $financeDept->id,
                'is_active' => true,
            ]
        );
        $finance->assignRole('Finance');

        // HR users
        $hr = User::firstOrCreate(
            ['email' => 'manager@hr.uitu-dms.local'],
            [
                'name' => 'HR Manager',
                'password' => Hash::make('password123'),
                'department_id' => $hrDept->id,
                'is_active' => true,
            ]
        );
        $hr->assignRole('HR');
    }
}
