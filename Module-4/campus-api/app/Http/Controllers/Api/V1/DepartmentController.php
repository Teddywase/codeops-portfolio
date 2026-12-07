<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreDepartmentRequest;
use App\Http\Requests\Api\V1\UpdateDepartmentRequest;
use App\Http\Resources\Api\V1\DepartmentResource;
use App\Models\Department;
use App\Queries\ListDepartmentsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request, ListDepartmentsQuery $query): AnonymousResourceCollection
    {
        return DepartmentResource::collection($query->execute($request));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDepartmentRequest $request): JsonResponse
    {
        $department = Department::create($request->validated());
        return DepartmentResource::make($department)
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('v1.departments.show', $department, absolute: false));
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department): DepartmentResource
    {
        return DepartmentResource::make($department);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDepartmentRequest $request, Department $department): DepartmentResource
    {
        $department->update($request->validated());
        return DepartmentResource::make($department->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department): Response
    {
        $department->delete();
        return response()->noContent();
    }
}