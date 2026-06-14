<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Machine;
use Illuminate\Database\Seeder;

class MachineSeeder extends Seeder
{
    public function run(): void
    {
        $productionDepartment = Department::query()->where('code', 'PRD')->first();

        $machines = [
            [
                'code' => 'CNC-07',
                'name' => 'CNC Lathe 07',
                'department_id' => $productionDepartment?->id,
                'brand' => 'Mazak',
                'model' => 'QT Compact 200',
                'controller' => 'Mazatrol',
                'manufacture_year' => 2018,
                'status' => 'active',
                'criticality' => 'critical',
            ],
            [
                'code' => 'DRL-01',
                'name' => 'Drilling Machine 01',
                'department_id' => $productionDepartment?->id,
                'brand' => 'Jet',
                'model' => 'JDP-17',
                'controller' => 'Manual',
                'manufacture_year' => 2016,
                'status' => 'active',
                'criticality' => 'standard',
            ],
        ];

        foreach ($machines as $machine) {
            Machine::query()->updateOrCreate(
                ['code' => $machine['code']],
                $machine,
            );
        }
    }
}
