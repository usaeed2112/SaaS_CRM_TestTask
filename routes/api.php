<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\CustomFieldSchemaController;
use App\Http\Controllers\Api\CustomFieldValueController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {

    // ── Services (service catalog) ────────────────────────────────────────
    // GET    /api/v1/services          list
    // POST   /api/v1/services          create
    // GET    /api/v1/services/{id}     show
    // PUT    /api/v1/services/{id}     update
    // DELETE /api/v1/services/{id}     delete
    Route::apiResource('services', ServiceController::class);

    // ── Customers ─────────────────────────────────────────────────────────
    // GET    /api/v1/customers                  list — supports ?name=&email=&custom_fields[key]=val
    // POST   /api/v1/customers                  create
    // GET    /api/v1/customers/{id}              show (includes custom field values)
    // PUT    /api/v1/customers/{id}              update
    // DELETE /api/v1/customers/{id}              delete
    Route::apiResource('customers', CustomerController::class);

    // ── Projects ──────────────────────────────────────────────────────────
    // GET    /api/v1/projects                   list — supports ?customer_id=&status=&custom_fields[key]=val
    // POST   /api/v1/projects                   create
    // GET    /api/v1/projects/{id}              show (includes custom field values)
    // PUT    /api/v1/projects/{id}              update
    // DELETE /api/v1/projects/{id}              delete
    Route::apiResource('projects', ProjectController::class);

    // ── Appointments ──────────────────────────────────────────────────────
    // GET    /api/v1/appointments                list — supports ?project_id=&service_id=&status=&scheduled_from=&scheduled_to=&custom_fields[key]=val
    // POST   /api/v1/appointments                create
    // GET    /api/v1/appointments/{id}           show (includes custom field values)
    // PUT    /api/v1/appointments/{id}           update
    // DELETE /api/v1/appointments/{id}           delete
    Route::apiResource('appointments', AppointmentController::class);

    // ── Custom Field Schemas ──────────────────────────────────────────────
    // GET    /api/v1/custom-field-schemas          list (paginated)
    // POST   /api/v1/custom-field-schemas          create schema
    // GET    /api/v1/custom-field-schemas/{id}     show schema
    // PUT    /api/v1/custom-field-schemas/{id}     update schema
    // DELETE /api/v1/custom-field-schemas/{id}     delete schema
    Route::apiResource('custom-field-schemas', CustomFieldSchemaController::class);

    // ── Custom Field Values (generic — works for all entity types) ────────
    // GET  /api/v1/{entityType}/{entityId}/custom-field-values   list all values on an entity
    // POST /api/v1/{entityType}/{entityId}/custom-field-values   create or update a value
    //
    // entityType must be one of: customers | projects | appointments
    Route::prefix('{entityType}/{entityId}')
        ->where(['entityType' => 'customers|projects|appointments', 'entityId' => '[0-9]+'])
        ->group(function () {
            Route::get('custom-field-values', [CustomFieldValueController::class, 'index']);
            Route::post('custom-field-values', [CustomFieldValueController::class, 'upsert']);
        });
});
