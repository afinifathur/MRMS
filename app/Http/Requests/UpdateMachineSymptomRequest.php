<?php

namespace App\Http\Requests;

use App\Models\MachineSymptom;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMachineSymptomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'symptom_date' => ['required', 'date'],
            'severity' => ['required', Rule::in(array_keys(MachineSymptom::severityOptions()))],
            'symptom_type' => ['required', Rule::in(array_keys(MachineSymptom::symptomTypeOptions()))],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(array_keys(MachineSymptom::statusOptions()))],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
