<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDepartmentHistoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */

    protected $errorBag = 'departmentHistory';

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employee = $this->route('employee');

        return [
            'department_id' => [
                'required',
                'exists:departments,id',
                Rule::unique('department_histories','department_id')
                    ->where(fn($q) => $q->where('employee_id', $employee?->id)->whereNull('end_date')),
            ],
            'start_date' => ['required', 'date'],
            'change_reason' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'department_id.required' => '部署を選択してください。',
            'department_id.unique' => 'すでにこの部署に所属しています。'
        ];

    }
}
