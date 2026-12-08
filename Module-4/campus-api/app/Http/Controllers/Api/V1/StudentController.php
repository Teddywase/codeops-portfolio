<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Students\RegisterStudentAction;
use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Http\Requests\Api\V1\StoreStudentRequest;
use App\Http\Requests\Api\V1\UpdateStudentRequest;
use App\Http\Resources\Api\V1\StudentResource;
use App\Models\User;
use App\Queries\ListStudentsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ListStudentsQuery $query): AnonymousResourceCollection
    {
        return StudentResource::collection($query->execute ($request));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request, RegisterStudentAction $registerStudentAction): JsonResponse
    {
        $user = User::create(
            [
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'password' => strtolower($request->first_name) . '12345',
                'role' => 'student',
            ]
        );

        $student = $registerStudentAction->execute($request->validated());

        return response()->json([
            'data' => StudentResource::make($student),
            'message' => 'Student created successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return StudentResource::make($student->load('department', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update(
            [
                'department_id' => $request->department_id,
                'student_number' => $request->student_number,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'date_of_birth' => $request->date_of_birth,
                'status' => $request->status,
            ]
        );

        return StudentResource::make($student->fresh()->load('department', 'user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return response()->noContent();
    }
}
