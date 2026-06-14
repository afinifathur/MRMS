<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMachineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('machines', 'code')->ignore($this->route('machine')),
            ],
            'name' => ['required', 'string', 'max:150'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'controller' => ['nullable', 'string', 'max:100'],
            'manufacture_year' => ['nullable', 'integer', 'between:1950,' . (date('Y') + 1)],
            'status' => ['required', 'in:active,inactive'],
            'criticality' => ['required', 'in:critical,important,standard'],
        ];
    }
}
