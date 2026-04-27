<?php

namespace App\Interfaces;

interface CustomFieldValueRepositoryInterface
{
    public function getForEntity(string $entityType, int $entityId);

    public function upsert(int $schemaId, string $entityType, int $entityId, ?string $value);
}
