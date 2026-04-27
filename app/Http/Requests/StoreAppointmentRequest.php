<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id'   => 'required|integer|exists:projects,id',
            'service_id'   => 'required|integer|exists:services,id',
            'scheduled_at' => 'required|date',
            'status'       => 'nullable|in:pending,confirmed,completed,cancelled',
            'notes'        => 'nullable|string|max:2000',
        ];
    }
}
