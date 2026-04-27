<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpsertCustomFieldValueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'schema_id' => 'required|integer|exists:custom_field_schemas,id',
            'value'     => 'nullable|string|max:1000',
        ];
    }
}
