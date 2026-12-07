<?php

declare(strict_types=1);

namespace App\Queries;

use App\Models\Department;
use App\Support\ApiQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

final class ListDepartmentsQuery
{
    public function execute(Request $request): LengthAwarePaginator
    {
        return Department::query()
            ->filter([
                'is_active' => $request->has('is_active') ? $request->boolean('is_active') : null,
                'search' => $request->string('search')->trim()->toString() ?: null,
            ])
            ->orderBy('code')
            ->paginate(ApiQuery::perPage($request));
    }
}