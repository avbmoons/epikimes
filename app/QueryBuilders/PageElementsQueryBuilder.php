<?php

namespace App\QueryBuilders;

use App\Models\PageElement;
use App\Traits\HasSorting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

final class PageElementsQueryBuilder extends QueryBuilder
{
  use HasSorting;

  public Builder $model;

  public function __construct()
  {
    $this->model = PageElement::query();
  }

  public function getAll(): Collection
  {
    return $this->model->get(); //->groupBy('page');
  }

  public function getElementsForPage( string $page): Collection
  {
    return $this->model->where('page', $page)->get()->keyBy('element_key');
  }

  public function getElementsForGlobalBlocks(array $pages): Collection
  {
    return $this->model->whereIn('page', $pages)->get();
  }

  public function getElementsWithPagination(int $quantity = 10): LengthAwarePaginator
  {
    $search = request()->query('search');
    $sort = request()->query('sort', 'default');    // + for sorting 

    //return PageElement::query()
    $query = PageElement::query()
      ->when($search, function($q) use ($search) {
        $q->where(function($inner) use ($search) {
          if (is_numeric($search)) {
            $inner->where('id', $search);
          } else {
            $inner->whereRaw('1 = 0');
          }
              $inner->orWhere('page', 'LIKE', "%{$search}%")
              ->orWhere('title', 'LIKE', "%{$search}%")
              ->orWhere('title_ru', 'LIKE', "%{$search}%")
              ->orWhere('image_path', 'LIKE', "%{$search}%")
              ->orWhere('color', 'LIKE', "%{$search}%")
              ->orWhere('is_visible', 'LIKE', "%{$search}%")
              ->orWhereRaw("DATE_FORMAT(updated_at, '%d.%m.%Y %H:%i') LIKE CONCAT('%', ?, '%')", [$search]);
        });
      });

      match ($sort) {
      'page_asc' => $query->orderBy('page', 'asc'),
      'page_desc' => $query->orderBy('page', 'desc'),
      default => $this->applyBaseSort($query, $sort, 'asc'),
    };

    /** @var LengthAwarePaginator $paginator */
    $paginator = $query->paginate($quantity);


    return $paginator
      //->orderBy('id', 'asc')
      //->groupBy('page')
      //->paginate($quantity)
      ->withQueryString();
  }
}