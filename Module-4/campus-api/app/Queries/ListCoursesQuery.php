<?php

declare(strict_types=1);

namespace App\Queries;

use App\Models\Course;
use App\Support\ApiQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

final class ListCoursesQuery
{
    public function execute(Request $request): LengthAwarePaginator
    {
        $query = Course::query()
            ->with(['department:id,code,name,is_active'])
            ->withCount('students')
            ->when(
                $request->boolean('include_lecturers'),
                fn($q) => $q->with('lecturers:id,employee_number,first_name,last_name,status')
            )->filter([
                    'department_id' => $request->filled('department_id') ? $request->integer('department_id') : null,
                    'status' => $request->filled('status') ? $request->string('status')->toString() : null,
                    'search' => $request->filled('search') ? $request->string('search')->trim()->toString() : null,
                ]);
        ApiQuery::applySort($query, $request, ['id', 'code', 'title', 'credit_hours', 'capacity', 'created_at'], 'code');
        return $query->paginate(ApiQuery::perPage($request));
    }
}