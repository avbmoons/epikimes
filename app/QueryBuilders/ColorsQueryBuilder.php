<?php

namespace App\QueryBuilders;

use App\Models\Color;
use App\Traits\HasSorting;
use Brick\Math\BigInteger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

final class ColorsQueryBuilder extends QueryBuilder
{
  use HasSorting;

  public Builder $model;

  public function __construct()
  {
    $this->model = Color::query();
  }

  public function getAll(): Collection
  {
    return $this->model->get();
  }

  public function getColorById(int $id): Collection
  {
    return Color::query()->where('id', $id)->get();
  }

  public function getColorsWithPagination(int $quantity = 10): LengthAwarePaginator
  {
    $search = request()->query('search');
    $sort = request()->query('sort', 'default');    // + for sorting on front catalog
    //return Color::query()
    $query = Color::query()
    ->when($search, function($q) use ($search) {
      $q->where(function($inner) use ($search) {
        if (is_numeric($search)) {
          $inner->where('id', $search);
        } else {
          $inner->whereRaw('1 = 0');
        }
            $inner->orWhere('title', 'LIKE', "%{$search}%")
            ->orWhere('title_ru', 'LIKE', "%{$search}%")
            ->orWhere('description', 'LIKE', "%{$search}%")
            ->orWhere('updated_at', 'LIKE', "%{$search}%")
            ->orWhereRaw("DATE_FORMAT(updated_at, '%d.%m.%Y %H:%i') LIKE CONCAT('%', ?, '%')", [$search]);
            //->orWhere('status', 'LIKE', "%{$search}%");
      });
    });

    match ($sort) {
      // 'title_asc' => $query->orderBy('title', 'asc'),
      // 'title_desc' => $query->orderBy('title', 'desc'),
      default => $this->applyBaseSort($query, $sort, 'asc'),
    };

    //$this->applyBaseSort($query, $sort, 'asc');
    //->orderBy('id', 'asc')

    /** @var LengthAwarePaginator $paginator */
    $paginator = $query->paginate($quantity);
    //->orderBy('id', 'asc')
    //->paginate($quantity)
    return $paginator
    ->withQueryString();
    //return $this->model->paginate($quantity);
  }
}