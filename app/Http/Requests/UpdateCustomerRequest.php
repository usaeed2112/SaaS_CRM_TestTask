<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $customerId = $this->route('customer');

        return [
            'name'  => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255|unique:customers,email,' . $customerId,
            'phone' => 'nullable|string|max:50',
        ];
    }
}
