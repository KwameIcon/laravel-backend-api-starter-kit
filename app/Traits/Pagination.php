<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

trait Pagination
{
    protected function paginate(
        Builder|Collection $query,
        ?int $perPage = null
    ): LengthAwarePaginator {
        $perPage = min(
            $perPage ?? (int) request('per_page', 15),
            20
        );

        if ($query instanceof Builder) {
            return $query->paginate($perPage);
        }

        return new LengthAwarePaginator(
            $query->forPage(request('page', 1), $perPage)->values(),
            $query->count(),
            $perPage
        );
    }
}