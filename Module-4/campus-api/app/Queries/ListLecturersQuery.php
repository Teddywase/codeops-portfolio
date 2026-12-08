<?php

declare(strict_types=1);

namespace App\Queries;

use App\Models\Department;
use App\Models\Lecturer;
use App\Support\ApiQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

final class ListLecturersQuery
{
    public function execute(Request $request): LengthAwarePaginator
    {
        return Lecturer::query()
            ->filter([
                'department_id' => $request->has('department_id') ? $request->department_id : null,
                'search' => $request->string('search')->trim()->toString() ?: null,
            ])
            ->orderBy('employee_number')
            ->paginate(ApiQuery::perPage($request));
    }
}