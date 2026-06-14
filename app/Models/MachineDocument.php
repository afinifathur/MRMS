<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MachineDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'machine_id',
        'uploaded_by',
        'document_type',
        'title',
        'file_name',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
    ];

    public static function documentTypeOptions(): array
    {
        return [
            'manual' => 'Manual',
            'wiring_diagram' => 'Wiring Diagram',
            'hydraulic_diagram' => 'Hydraulic Diagram',
            'nameplate_photo' => 'Nameplate Photo',
            'other' => 'Other',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function isPreviewable(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'image/')
            || in_array($this->mime_type, ['application/pdf'], true);
    }
}
