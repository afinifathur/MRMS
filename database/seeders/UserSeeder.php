<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::query()->where('code', 'administrator')->first();
        $maintenanceDepartment = Department::query()->where('code', 'MNT')->first();

        User::query()->updateOrCreate(
            ['email' => 'admin@mrms.local'],
            [
                'role_id' => $adminRole?->id,
                'department_id' => $maintenanceDepartment?->id,
                'name' => 'MRMS Administrator',
                'status' => 'active',
                'password' => 'password123',
            ],
        );
    }
}
