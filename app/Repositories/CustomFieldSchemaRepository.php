<?php

namespace App\Repositories;

use App\Models\CustomFieldSchema;
use App\Interfaces\CustomFieldSchemaRepositoryInterface;

class CustomFieldSchemaRepository implements CustomFieldSchemaRepositoryInterface
{
    public function getAll()
    {
        return CustomFieldSchema::latest()->paginate(10);
    }

    public function findById(int $id)
    {
        return CustomFieldSchema::findOrFail($id);
    }

    public function create(array $data)
    {
        return CustomFieldSchema::create($data);
    }

    public function update(int $id, array $data)
    {
        $schema = $this->findById($id);
        $schema->update($data);

        return $schema;
    }

    public function delete(int $id)
    {
        $schema = $this->findById($id);

        return $schema->delete();
    }
}
