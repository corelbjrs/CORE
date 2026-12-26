<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobPostingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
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
            'job_id' => 'nullable|string|max:255',
            'job_type' => 'required|string|max:50',
            'rec_act' => ['required', 'in:sra,lra'],
            'overseas_country' => ['nullable', 'required_unless:rec_act,lra'],
            'job_category' => 'required|string|max:50',
            'course_id' => 'required|exists:courses,id',
            'skills_required' => 'required|array',

            // Hidden when rec_act is 'sra', required otherwise
            'province' => ['nullable', 'required_unless:rec_act,sra', 'string'],
            'town' => ['nullable', 'required_unless:rec_act,sra'],
            'barangay' => ['nullable', 'required_unless:rec_act,sra'],

            'latitude' => 'nullable|decimal:10,7',
            'longitude' => 'nullable|decimal:10,7',
            'sex_preference' => 'required|string|max:1',
            'num_positions' => 'required|integer',
        ];
    }

}
