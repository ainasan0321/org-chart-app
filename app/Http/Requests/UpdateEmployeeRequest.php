<?php

namespace App\Http\Requests;

use App\Enums\EmployeeStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('employee'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employee = $this->route('employee');

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email','max:255', Rule::unique('employees', 'email')->ignore($employee)
            ],
        ];

        if ($this->user()->isHr()) {
            $rules += [
                'employee_code' => ['required', 'string', 'max:50', Rule::unique('employees', 'employee_code')->ignore($employee)
                ],
                'status' => ['required', Rule::enum(EmployeeStatus::class)],
                'joined_at' => ['nullable', 'date'],
                'retired_at' => ['nullable', 'date', 'after_or_equal:joined_at'],
            ];
        }
        return $rules;
    }
}
