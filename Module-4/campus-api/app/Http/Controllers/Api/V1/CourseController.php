<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Http\Requests\Api\V1\StoreCourseRequest;
use App\Http\Requests\Api\V1\UpdateCourseRequest;
use App\Http\Resources\Api\V1\CourseResource;
use App\Queries\ListCoursesQuery;
use App\Support\ApiQuery;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index(Request $request): AnonymousResourceCollection // GET courses?include_lecturers=true&department_id=1&status=active&search=test&sort=-id&per_page=10&page=1
    // {
    //     $query = Course::query()
    //         ->with(['department:id,code,name,is_active'])
    //         ->withCount('students')
    //         ->when($request->boolean('include_lecturers'), fn($q) => $q->with('lecturers:id,employee_number,first_name,last_name,status'))
    //         ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->integer('department_id')))
    //         ->when($request->filled('status'), fn($q) => $q->where('status', $request->string('status')->toString()))
    //         ->when($request->filled('search'), function ($q) use ($request): void {
    //             $term = '%' . addcslashes($request->string('search')->trim()->toString(), '%_\\') . '%';
    //             $q->where(fn($sub) => $sub->where('code', 'LIKE', $term)->orWhere('title', 'LIKE', $term));
    //         });
    //     ApiQuery::applySort($query, $request, ['id', 'code', 'title', 'credit_hours', 'capacity', 'created_at'], 'code');
    //     return CourseResource::collection($query->paginate(ApiQuery::perPage($request)));
    // }


    public function index(Request $request, ListCoursesQuery $listCoursesQuery): AnonymousResourceCollection // GET courses?include_lecturers=true&department_id=1&status=active&search=test&sort=-id&per_page=10&page=1
    {
        return CourseResource::collection($listCoursesQuery->execute($request));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourseRequest $request)
    { {
            // Gate::authorize('create', [Course::class, (int) $request->validated('department_id')]);

            $course = Course::create($request->validated());
            return CourseResource::make($course->load('department')->loadCount('students'))
                ->response()
                ->setStatusCode(201)
                ->header('Location', route('v1.courses.show', $course, absolute: false));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course): CourseResource
    {
        return CourseResource::make(
            $course->load(['department', 'lecturers'])->loadCount('students')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course): CourseResource
    {
        // Gate::authorize('update', $course);
        $course->update($request->validated());
        return CourseResource::make($course->fresh(['department', 'lecturers'])->loadCount('students'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->update(['status' => 'archived']);
        return response()->noContent();
    }
}