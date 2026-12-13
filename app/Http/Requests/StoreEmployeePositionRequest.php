<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeePositionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */

    protected $errorBag = 'employeePosition';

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
            'position_id' => [
                'required',
                'exists:positions,id',
                Rule::unique('employee_position', 'position_id')
                    ->where(fn($q) => $q->where('employee_id', $employee->id)->whereNull('end_date')),
            ],
            'start_date' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'position_id.required' => '役職を選択してください。',
            'position_id.unique' => 'すでにこの役職に就いています。'
        ];
    }
}
