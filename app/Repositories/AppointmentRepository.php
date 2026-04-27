<?php

namespace App\Repositories;

use App\Interfaces\AppointmentRepositoryInterface;
use App\Models\Appointment;

class AppointmentRepository implements AppointmentRepositoryInterface
{
    public function getAll(array $filters = [])
    {
        $query = Appointment::with(['project', 'service', 'customFieldValues.schema']);

        if (!empty($filters['project_id'])) {
            $query->where('project_id', $filters['project_id']);
        }

        if (!empty($filters['service_id'])) {
            $query->where('service_id', $filters['service_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['scheduled_from'])) {
            $query->where('scheduled_at', '>=', $filters['scheduled_from']);
        }

        if (!empty($filters['scheduled_to'])) {
            $query->where('scheduled_at', '<=', $filters['scheduled_to']);
        }

        // Filter by custom field values (only searchable fields are queried)
        if (!empty($filters['custom_fields']) && is_array($filters['custom_fields'])) {
            foreach ($filters['custom_fields'] as $fieldKey => $fieldValue) {
                $query->whereHas('customFieldValues', function ($q) use ($fieldKey, $fieldValue) {
                    $q->where('value', $fieldValue)
                      ->whereHas('schema', function ($sq) use ($fieldKey) {
                          $sq->where('field_key', $fieldKey)
                             ->where('is_searchable', true);
                      });
                });
            }
        }

        return $query->latest()->paginate(10);
    }

    public function findById(int $id)
    {
        return Appointment::with(['project', 'service', 'customFieldValues.schema'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Appointment::create($data);
    }

    public function update(int $id, array $data)
    {
        $appointment = $this->findById($id);
        $appointment->update($data);

        return $appointment;
    }

    public function delete(int $id)
    {
        $appointment = $this->findById($id);

        return $appointment->delete();
    }
}
