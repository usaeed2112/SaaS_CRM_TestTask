<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomFieldSchemaRequest;
use App\Http\Requests\UpdateCustomFieldSchemaRequest;
use App\Services\CustomFieldSchemaService;

class CustomFieldSchemaController extends Controller
{
    public function __construct(
        protected CustomFieldSchemaService $service
    ) {}

    public function index()
    {
        return response()->json($this->service->getAll());
    }

    public function store(StoreCustomFieldSchemaRequest $request)
    {
        $schema = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Custom field created successfully.',
            'data' => $schema
        ], 201);
    }

    public function show(int $id)
    {
        return response()->json(
            $this->service->findById($id)
        );
    }

    public function update(UpdateCustomFieldSchemaRequest $request, int $id)
    {
        $schema = $this->service->update($id, $request->validated());

        return response()->json([
            'message' => 'Custom field updated successfully.',
            'data' => $schema
        ]);
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Custom field deleted successfully.'
        ]);
    }
}
