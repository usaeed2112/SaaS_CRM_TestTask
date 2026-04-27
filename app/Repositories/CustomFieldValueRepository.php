<?php

namespace App\Repositories;

use App\Interfaces\CustomFieldValueRepositoryInterface;
use App\Models\CustomFieldValue;

class CustomFieldValueRepository implements CustomFieldValueRepositoryInterface
{
    public function getForEntity(string $entityType, int $entityId)
    {
        return CustomFieldValue::with('schema')
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->get();
    }

    public function upsert(int $schemaId, string $entityType, int $entityId, ?string $value)
    {
        return CustomFieldValue::updateOrCreate(
            [
                'schema_id'   => $schemaId,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
            ],
            ['value' => $value]
        );
    }
}
