<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSorting
{
  protected function applyBaseSort(Builder $query, ?string $sort, string $defaultDirection = 'desc'): Builder
  {
    return match ($sort) {
      'created_desc' => $query->orderBy('created_at', 'desc'),
      'created_asc' => $query->orderBy('created_at', 'asc'),
      'updated_desc' => $query->orderBy('updated_at', 'desc'),
      'updated_asc' => $query->orderBy('updated_at', 'asc'),
      default => $query->orderBy('id', $defaultDirection),
    };
  }
}
