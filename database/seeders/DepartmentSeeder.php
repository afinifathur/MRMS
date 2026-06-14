<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['code' => 'PRD', 'name' => 'Production', 'description' => 'Production department', 'is_active' => true],
            ['code' => 'MNT', 'name' => 'Maintenance', 'description' => 'Maintenance department', 'is_active' => true],
            ['code' => 'PPIC', 'name' => 'PPIC', 'description' => 'Planning and inventory coordination', 'is_active' => true],
        ];

        foreach ($departments as $department) {
            Department::query()->updateOrCreate(
                ['code' => $department['code']],
                $department,
            );
        }
    }
}
