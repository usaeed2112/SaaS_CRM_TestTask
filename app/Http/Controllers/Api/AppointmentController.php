<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Services\AppointmentService;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentService $service
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'project_id',
            'service_id',
            'status',
            'scheduled_from',
            'scheduled_to',
            'custom_fields',
        ]);

        return response()->json($this->service->getAll($filters));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $appointment = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Appointment created successfully.',
            'data'    => $appointment,
        ], 201);
    }

    public function show(int $id)
    {
        return response()->json($this->service->findById($id));
    }

    public function update(UpdateAppointmentRequest $request, int $id)
    {
        $appointment = $this->service->update($id, $request->validated());

        return response()->json([
            'message' => 'Appointment updated successfully.',
            'data'    => $appointment,
        ]);
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Appointment deleted successfully.',
        ]);
    }
}
