<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCustomFieldSchemaRequest extends FormRequest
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
            'entity_type' => 'required|in:customer,project,appointment',
            'field_key' => 'required|string|max:255|alpha_dash',
            'field_type' => 'required|in:text,select,date,number,boolean',
            'label' => 'required|string|max:255',
            'options' => 'nullable|array',
            'is_required' => 'nullable|boolean',
            'is_searchable' => 'nullable|boolean',
        ];
    }
}
