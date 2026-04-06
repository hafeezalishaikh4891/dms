<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Procurement',
                'code' => 'PROC',
                'description' => 'Procurement Department - Uploads and manages documents',
            ],
            [
                'name' => 'Finance',
                'code' => 'FIN',
                'description' => 'Finance Department - Views financial documents',
            ],
            [
                'name' => 'Human Resources',
                'code' => 'HR',
                'description' => 'Human Resources Department - Views HR documents',
            ],
            [
                'name' => 'Administration',
                'code' => 'ADMIN',
                'description' => 'Administration Department - Full system access',
            ],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate(
                ['name' => $department['name']],
                $department
            );
        }
    }
}
