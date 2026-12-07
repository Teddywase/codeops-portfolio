<?php

declare(strict_types=1);

namespace App\Queries;

use App\Models\Department;
use App\Models\Student;
use App\Support\ApiQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

final class ListStudentsQuery
{
    public function execute(Request $request): LengthAwarePaginator
    {
        return Student::query()
            ->filter([
                'department_id' => $request->has('department_id') ? $request->int('department_id') : null,
                'search' => $request->string('search')->trim()->toString() ?: null,
            ])
            ->orderBy('student_number')
            ->paginate(ApiQuery::perPage($request));
    }
}