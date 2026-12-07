<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

final class ApiQuery
{
    public static function perPage(Request $request): int
    {
        $default = (int) config('campus.pagination.default_per_page', 15);
        $max = (int) config('campus.pagination.max_per_page', 100);
        return min(max($request->integer('per_page', $default), 1), $max);
    }
    /**
     * @param list<string> $allowedSorts
     */
    public static function applySort(Builder $query, Request $request, array $allowedSorts, string $default = 'id'): void
    {
        $rawSort = $request->string('sort', $default)->toString();
        $direction = str_starts_with($rawSort, '-') ? 'desc' : 'asc';
        $column = ltrim($rawSort, '-');
        if (!in_array($column, $allowedSorts, true)) {
            $column = $default;
            $direction = 'asc';
        }
        $query->orderBy($column, $direction);
    }
}