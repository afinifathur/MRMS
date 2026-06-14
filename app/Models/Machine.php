<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Machine extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'department_id',
        'brand',
        'model',
        'controller',
        'manufacture_year',
        'status',
        'criticality',
        'qr_token',
    ];

    protected static function booted(): void
    {
        static::creating(function (Machine $machine): void {
            if (blank($machine->qr_token)) {
                $machine->qr_token = (string) Str::uuid();
            }
        });
    }

    public static function statusOptions(): array
    {
        return [
            'active' => 'Active',
            'inactive' => 'Inactive',
        ];
    }

    public static function criticalityOptions(): array
    {
        return [
            'critical' => 'Critical',
            'important' => 'Important',
            'standard' => 'Standard',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(MachineDocument::class);
    }

    public function symptoms(): HasMany
    {
        return $this->hasMany(MachineSymptom::class);
    }
}
