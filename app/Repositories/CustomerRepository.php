<?php

namespace App\Repositories;

use App\Interfaces\CustomerRepositoryInterface;
use App\Models\Customer;

class CustomerRepository implements CustomerRepositoryInterface
{
    public function getAll(array $filters = [])
    {
        $query = Customer::with(['customFieldValues.schema']);

        // Filter by regular fields
        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        if (!empty($filters['email'])) {
            $query->where('email', 'like', '%' . $filters['email'] . '%');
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
        return Customer::with(['customFieldValues.schema'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Customer::create($data);
    }

    public function update(int $id, array $data)
    {
        $customer = $this->findById($id);
        $customer->update($data);

        return $customer;
    }

    public function delete(int $id)
    {
        $customer = $this->findById($id);

        return $customer->delete();
    }
}
