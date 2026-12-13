<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EndHistoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    protected $errorBag = 'endHistory';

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
        $history = $this->route('departmentHistory') ?? $this->route('employeePosition');

        $rules = ['required', 'date'];

        if ($history->start_date) {
            $rules[] = 'after_or_equal:' . $history->start_date->format('Y-m-d');
        }

        return ['end_date' => $rules];
    }
}
