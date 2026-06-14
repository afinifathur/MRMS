<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['code' => 'administrator', 'name' => 'Administrator', 'description' => 'System administration access', 'is_active' => true],
            ['code' => 'maintenance_admin', 'name' => 'Maintenance Admin', 'description' => 'Coordinates maintenance information', 'is_active' => true],
            ['code' => 'maintenance_supervisor', 'name' => 'Maintenance Supervisor', 'description' => 'Owns diagnosis and repair execution', 'is_active' => true],
            ['code' => 'production_supervisor', 'name' => 'Production Supervisor', 'description' => 'Reports machine symptoms and inspections', 'is_active' => true],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['code' => $role['code']],
                $role,
            );
        }
    }
}
