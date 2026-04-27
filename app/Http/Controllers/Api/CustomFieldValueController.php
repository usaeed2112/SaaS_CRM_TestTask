<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertCustomFieldValueRequest;
use App\Services\CustomFieldValueService;

class CustomFieldValueController extends Controller
{
    public function __construct(
        protected CustomFieldValueService $service
    ) {}

    /**
     * List all custom field values for a given entity.
     * GET /api/{entityType}/{entityId}/custom-field-values
     */
    public function index(string $entityType, int $entityId)
    {
        $values = $this->service->getForEntity($entityType, $entityId);

        return response()->json(['data' => $values]);
    }

    /**
     * Create or update a custom field value on an entity.
     * POST /api/{entityType}/{entityId}/custom-field-values
     */
    public function upsert(UpsertCustomFieldValueRequest $request, string $entityType, int $entityId)
    {
        $value = $this->service->upsert(
            $entityType,
            $entityId,
            $request->integer('schema_id'),
            $request->input('value'),
        );

        return response()->json([
            'message' => 'Custom field value saved successfully.',
            'data'    => $value->load('schema'),
        ], 201);
    }
}
