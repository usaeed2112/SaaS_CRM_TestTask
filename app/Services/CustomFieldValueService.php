<?php

namespace App\Services;

use App\Interfaces\CustomFieldValueRepositoryInterface;
use App\Models\CustomFieldSchema;
use App\Models\Customer;
use App\Models\Project;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class CustomFieldValueService
{
    private array $entityModelMap = [
        'customers'    => Customer::class,
        'projects'     => Project::class,
        'appointments' => Appointment::class,
    ];

    // Maps URL segment (plural) to the entity_type stored in the DB (singular)
    private array $entityTypeMap = [
        'customers'    => 'customer',
        'projects'     => 'project',
        'appointments' => 'appointment',
    ];

    public function __construct(
        protected CustomFieldValueRepositoryInterface $repository
    ) {}

    public function getForEntity(string $entityType, int $entityId)
    {
        $this->resolveEntity($entityType, $entityId);

        return $this->repository->getForEntity($this->entityTypeMap[$entityType], $entityId);
    }

    public function upsert(string $entityType, int $entityId, int $schemaId, ?string $value)
    {
        $this->resolveEntity($entityType, $entityId);

        $dbEntityType = $this->entityTypeMap[$entityType];
        $schema = CustomFieldSchema::findOrFail($schemaId);

        if ($schema->entity_type !== $dbEntityType) {
            throw ValidationException::withMessages([
                'schema_id' => ["This schema belongs to '{$schema->entity_type}' entities, not '{$dbEntityType}'."],
            ]);
        }

        $this->validateValue($schema, $value);

        return $this->repository->upsert($schemaId, $dbEntityType, $entityId, $value);
    }

    private function resolveEntity(string $entityType, int $entityId): void
    {
        if (!array_key_exists($entityType, $this->entityModelMap)) {
            throw ValidationException::withMessages([
                'entity_type' => ["Invalid entity type '{$entityType}'."],
            ]);
        }

        $modelClass = $this->entityModelMap[$entityType];

        if (!$modelClass::find($entityId)) {
            throw (new ModelNotFoundException())->setModel($modelClass, $entityId);
        }
    }

    private function validateValue(CustomFieldSchema $schema, ?string $value): void
    {
        if ($schema->is_required && ($value === null || $value === '')) {
            throw ValidationException::withMessages([
                'value' => ["The field '{$schema->label}' is required."],
            ]);
        }

        if ($value === null) {
            return;
        }

        match ($schema->field_type) {
            'select'  => $this->validateSelectValue($schema, $value),
            'number'  => $this->validateNumberValue($schema, $value),
            'boolean' => $this->validateBooleanValue($schema, $value),
            'date'    => $this->validateDateValue($schema, $value),
            default   => null,
        };
    }

    private function validateSelectValue(CustomFieldSchema $schema, string $value): void
    {
        $options = $schema->options ?? [];

        // Support both ['opt1', 'opt2'] and [['value'=>'opt1','label'=>'Option 1'], ...]
        $validValues = is_array($options[0] ?? null)
            ? array_column($options, 'value')
            : $options;

        if (!in_array($value, $validValues, true)) {
            throw ValidationException::withMessages([
                'value' => ["Invalid option. Allowed values: " . implode(', ', $validValues)],
            ]);
        }
    }

    private function validateNumberValue(CustomFieldSchema $schema, string $value): void
    {
        if (!is_numeric($value)) {
            throw ValidationException::withMessages([
                'value' => ["The field '{$schema->label}' must be a number."],
            ]);
        }
    }

    private function validateBooleanValue(CustomFieldSchema $schema, string $value): void
    {
        if (!in_array($value, ['true', 'false', '1', '0'], true)) {
            throw ValidationException::withMessages([
                'value' => ["The field '{$schema->label}' must be a boolean (true/false/1/0)."],
            ]);
        }
    }

    private function validateDateValue(CustomFieldSchema $schema, string $value): void
    {
        if (\DateTime::createFromFormat('Y-m-d', $value) === false) {
            throw ValidationException::withMessages([
                'value' => ["The field '{$schema->label}' must be a valid date (Y-m-d)."],
            ]);
        }
    }
}
