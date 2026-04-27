<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectService $service
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['customer_id', 'status', 'title', 'custom_fields']);

        return response()->json($this->service->getAll($filters));
    }

    public function store(StoreProjectRequest $request)
    {
        $project = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Project created successfully.',
            'data'    => $project,
        ], 201);
    }

    public function show(int $id)
    {
        return response()->json($this->service->findById($id));
    }

    public function update(UpdateProjectRequest $request, int $id)
    {
        $project = $this->service->update($id, $request->validated());

        return response()->json([
            'message' => 'Project updated successfully.',
            'data'    => $project,
        ]);
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Project deleted successfully.',
        ]);
    }
}
