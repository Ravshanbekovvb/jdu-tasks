<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJobRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'featured' => $this->has('featured') ? true : false,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'salary' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'schedule' => 'nullable|string|max:255',
            'url' => 'nullable|url|max:255',
            'featured' => 'boolean',
            'employer_id' => 'required|exists:employers,id',
            'tags' => 'nullable|string',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'The job title is required.',
            'employer_id.required' => 'Please select an employer.',
            'employer_id.exists' => 'The selected employer is invalid.',
            'url.url' => 'The URL must be a valid URL.',
        ];
    }
}
