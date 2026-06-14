<?php

namespace Database\Seeders;

use App\Models\Machine;
use App\Models\MachineSymptom;
use App\Models\User;
use Illuminate\Database\Seeder;

class MachineSymptomSeeder extends Seeder
{
    public function run(): void
    {
        $machine = Machine::query()->where('code', 'CNC-07')->first() ?? Machine::query()->first();
        $reporter = User::query()->where('status', 'active')->first();

        if (! $machine || ! $reporter) {
            return;
        }

        $symptoms = [
            [
                'machine_id' => $machine->id,
                'reported_by' => $reporter->id,
                'symptom_date' => now()->subDays(2)->setTime(8, 15),
                'severity' => 'high',
                'symptom_type' => 'abnormal_sound',
                'description' => 'Abnormal sound was heard from the spindle area during startup.',
                'photo_path' => null,
                'status' => 'under_review',
            ],
            [
                'machine_id' => $machine->id,
                'reported_by' => $reporter->id,
                'symptom_date' => now()->subDay()->setTime(14, 20),
                'severity' => 'critical',
                'symptom_type' => 'servo_alarm',
                'description' => 'Servo alarm appeared during cycle and machine stopped automatically.',
                'photo_path' => null,
                'status' => 'reported',
            ],
        ];

        foreach ($symptoms as $symptom) {
            MachineSymptom::query()->updateOrCreate(
                [
                    'machine_id' => $symptom['machine_id'],
                    'reported_by' => $symptom['reported_by'],
                    'symptom_date' => $symptom['symptom_date'],
                    'symptom_type' => $symptom['symptom_type'],
                ],
                $symptom,
            );
        }
    }
}
