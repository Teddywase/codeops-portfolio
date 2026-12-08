<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Lecturer;
use App\Http\Requests\Api\V1\StoreLecturerRequest;
use App\Http\Requests\Api\V1\UpdateLecturerRequest;
use App\Http\Resources\Api\V1\LecturerResource;
use App\Models\User;
use App\Queries\ListLecturersQuery;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LecturerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ListLecturersQuery $query): AnonymousResourceCollection
    {
        return LecturerResource::collection($query->execute($request));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLecturerRequest $request)
    {
        $user = User::create(
            [
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'password' => strtolower($request->first_name) . '12345',
                'role' => 'lecturer',
            ]
        );

        $lecturer = Lecturer::create(
            [
                'user_id' => $user->id,
                'department_id' => $request->department_id,
                'employee_number' => $request->employee_number,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'status' => "active",
            ]
        );
        return response()->json([
            'data' => LecturerResource::make($lecturer->load('department', 'user')),
            'message' => 'Lecturer created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Lecturer $lecturer)
    {
        return LecturerResource::make($lecturer->load('department', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLecturerRequest $request, Lecturer $lecturer)
    {
        $lecturer->update(
            [
                'department_id' => $request->department_id,
                'employee_number' => $request->employee_number,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'status' => $request->status,
            ]
        );

        return LecturerResource::make($lecturer->fresh()->load('department', 'user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lecturer $lecturer)
    {
        $lecturer->delete();
        return response()->noContent();
    }
}