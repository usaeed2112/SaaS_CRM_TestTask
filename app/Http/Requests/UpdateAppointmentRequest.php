<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id'   => 'sometimes|integer|exists:projects,id',
            'service_id'   => 'sometimes|integer|exists:services,id',
            'scheduled_at' => 'sometimes|date',
            'status'       => 'nullable|in:pending,confirmed,completed,cancelled',
            'notes'        => 'nullable|string|max:2000',
        ];
    }
}
