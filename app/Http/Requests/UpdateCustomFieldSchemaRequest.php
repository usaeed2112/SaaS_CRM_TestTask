<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomFieldSchemaRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'label' => 'sometimes|string|max:255',
            'field_type' => 'sometimes|in:text,select,date,number,boolean',
            'options' => 'nullable|array',
            'is_required' => 'nullable|boolean',
            'is_searchable' => 'nullable|boolean',
        ];
    }
}
