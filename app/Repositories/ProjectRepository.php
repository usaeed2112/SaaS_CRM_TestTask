<?php

namespace App\Repositories;

use App\Interfaces\ProjectRepositoryInterface;
use App\Models\Project;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function getAll(array $filters = [])
    {
        $query = Project::with(['customer', 'customFieldValues.schema']);

        if (!empty($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['title'])) {
            $query->where('title', 'like', '%' . $filters['title'] . '%');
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
        return Project::with(['customer', 'customFieldValues.schema'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Project::create($data);
    }

    public function update(int $id, array $data)
    {
        $project = $this->findById($id);
        $project->update($data);

        return $project;
    }

    public function delete(int $id)
    {
        $project = $this->findById($id);

        return $project->delete();
    }
}
