<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(
        protected CustomerService $service
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['name', 'email', 'custom_fields']);

        return response()->json($this->service->getAll($filters));
    }

    public function store(StoreCustomerRequest $request)
    {
        $customer = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Customer created successfully.',
            'data'    => $customer,
        ], 201);
    }

    public function show(int $id)
    {
        return response()->json($this->service->findById($id));
    }

    public function update(UpdateCustomerRequest $request, int $id)
    {
        $customer = $this->service->update($id, $request->validated());

        return response()->json([
            'message' => 'Customer updated successfully.',
            'data'    => $customer,
        ]);
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Customer deleted successfully.',
        ]);
    }
}
