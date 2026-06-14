<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machine_symptoms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('symptom_date');
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->enum('symptom_type', [
                'abnormal_sound',
                'excessive_vibration',
                'hydraulic_leak',
                'electrical_alarm',
                'servo_alarm',
                'accuracy_problem',
                'coolant_problem',
                'temperature_increase',
                'lubrication_issue',
                'other',
            ]);
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();
            $table->enum('status', ['reported', 'under_review', 'resolved', 'closed'])->default('reported');
            $table->timestamps();

            $table->index(['machine_id', 'symptom_date']);
            $table->index(['status', 'severity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_symptoms');
    }
};
