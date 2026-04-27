<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Services\ServiceCatalogService;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceCatalogService $service
    ) {}

    public function index()
    {
        return response()->json($this->service->getAll());
    }

    public function store(StoreServiceRequest $request)
    {
        $service = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Service created successfully.',
            'data'    => $service,
        ], 201);
    }

    public function show(int $id)
    {
        return response()->json($this->service->findById($id));
    }

    public function update(UpdateServiceRequest $request, int $id)
    {
        $service = $this->service->update($id, $request->validated());

        return response()->json([
            'message' => 'Service updated successfully.',
            'data'    => $service,
        ]);
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Service deleted successfully.',
        ]);
    }
}
