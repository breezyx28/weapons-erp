<?php

namespace App\Http\Concerns;

use Illuminate\Http\Request;

trait SortsTable
{
    protected function resolveSort(
        Request $request,
        array $sortable,
        string $default = 'created_at',
        string $defaultDirection = 'desc',
    ): array {
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString();

        if (! in_array($sort, $sortable, true)) {
            $sort = $default;
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = $defaultDirection;
        }

        return [$sort, $direction];
    }
}
