<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJobPostingRequest extends FormRequest
{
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
        return [
            // 'idno' => 'required|string|max:255',
            'job_title' => 'required|string|max:100',
            'job_summary' => 'required|string',
            'job_description' => 'required|string',
            'job_requirements' => 'required|string',
            'salary_range' => 'nullable|numeric|min:0',
        ];
    }
}
