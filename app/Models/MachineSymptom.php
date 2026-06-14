<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MachineSymptom extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'reported_by',
        'symptom_date',
        'severity',
        'symptom_type',
        'description',
        'photo_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'symptom_date' => 'datetime',
        ];
    }

    public static function symptomTypeOptions(): array
    {
        return [
            'abnormal_sound' => 'Abnormal Sound',
            'excessive_vibration' => 'Excessive Vibration',
            'hydraulic_leak' => 'Hydraulic Leak',
            'electrical_alarm' => 'Electrical Alarm',
            'servo_alarm' => 'Servo Alarm',
            'accuracy_problem' => 'Accuracy Problem',
            'coolant_problem' => 'Coolant Problem',
            'temperature_increase' => 'Temperature Increase',
            'lubrication_issue' => 'Lubrication Issue',
            'other' => 'Other',
        ];
    }

    public static function severityOptions(): array
    {
        return [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'critical' => 'Critical',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'reported' => 'Reported',
            'under_review' => 'Under Review',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
