<?php

namespace App\Services;

use App\Interfaces\CustomFieldSchemaRepositoryInterface;
use Illuminate\Validation\ValidationException;

class CustomFieldSchemaService
{
    public function __construct(
        protected CustomFieldSchemaRepositoryInterface $repository
    ) {}

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function findById(int $id)
    {
        return $this->repository->findById($id);
    }

    public function create(array $data)
    {
        $this->validateSelectOptions($data);

        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        $this->validateSelectOptions($data);

        return $this->repository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->repository->delete($id);
    }

    private function validateSelectOptions(array $data): void
    {
        if (($data['field_type'] ?? null) === 'select' && empty($data['options'])) {
            throw ValidationException::withMessages([
                'options' => ['Options are required for select fields.']
            ]);
        }
    }
}
