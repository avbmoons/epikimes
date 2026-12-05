<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

trait HasSorting
{
  protected function applyBaseSort(Builder $query, ?string $sort, string $defaultDirection = 'desc'): Builder
  {
    $table = $query->getModel()->getTable();
    $hasRuColumn = app()->getLocale() === 'ru' && Schema::hasColumn($table, 'title_ru');

    return match ($sort) {
      'title_asc' => $hasRuColumn
        ? $query->orderByRaw('COALESCE(NULLIF(title_ru, ""), title) ASC')
        : $query->orderBy('title', 'asc'),
      'title_desc' => $hasRuColumn
        ? $query->orderByRaw('COALESCE(NULLIF(title_ru, ""), title) DESC')
        : $query->orderBy('title', 'desc'),
      'created_desc' => $query->orderBy('created_at', 'desc'),
      'created_asc' => $query->orderBy('created_at', 'asc'),
      'updated_desc' => $query->orderBy('updated_at', 'desc'),
      'updated_asc' => $query->orderBy('updated_at', 'asc'),
      default => $query->orderBy('id', $defaultDirection),
    };
  }
}
