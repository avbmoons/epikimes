<?php

namespace App\QueryBuilders;

use App\Models\Category;
use App\Models\Color;
use App\Models\Item;
use App\Traits\HasSorting;
use Brick\Math\BigInteger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

final class ItemsQueryBuilder extends QueryBuilder
{
  use HasSorting;

  public Builder $model;

  public function __construct()
  {
    $this->model = Item::query();
  }

  public function getAll(): Collection
  {
    //return $this->model->get();
    return $this->model->with(['mainImag', 'images'])->get();
  }

  public function getAllWithSearch(): Collection
  {
    $search = request()->query('search');
    $sort = request()->query('sort', 'default');    // + for sorting on front catalog
    $categoryColumn = app()->getLocale() === 'ru' && Schema::hasColumn('categories', 'title_ru')
      ? 'COALESCE(NULLIF(title_ru, ""), title)'
      : 'title';
    $isYearOnly = preg_match('/^\d{4}$/', trim($search));

    //return Item::query()
    $query = Item::query()

    ->with(['categories', 'colors', 'mainImage', 'images'])   // +  'mainImage', 'images'
    ->where('status', 'active') // + active item on front
    ->whereHas('categories', function ($q) {
      $q->where('status', 'active');
    })  //+ active categories on front
    ->when($search, function($q) use ($search, $isYearOnly) {
      $q->where(function($inner) use ($search, $isYearOnly) {
        if (is_numeric($search) && !$isYearOnly) {
          $inner->where('id', $search);
        } else {
          $inner->whereRaw('1 = 0');
        }
        
        if ($isYearOnly) {
          $inner->orWhere('year', '=', $search);
        } else {
        
            $inner->orWhere('title', 'LIKE', "%{$search}%")
            ->orWhere('title_ru', 'LIKE', "%{$search}%")
            ->orWhere('description', 'LIKE', "%{$search}%")
            ->orWhere('description_ru', 'LIKE', "%{$search}%")
            ->orWhere('palette', 'LIKE', "%{$search}%")
            ->orWhere('size', 'LIKE', "%{$search}%")
            ->orWhere('currency', 'LIKE', "%{$search}%")
            ->orWhere('cost', 'LIKE', "%{$search}%")
            ->orWhere('year', 'LIKE', "%{$search}%")
            ->orWhere('status', 'LIKE', "%{$search}%")
            // ->orWhereHas('categories', function($categoryQuery) use ($search) {
            //   $categoryQuery->where('title', 'LIKE', "%{$search}%");
            // })
            ->orWhereRaw("DATE_FORMAT(updated_at, '%d.%m.%Y %H:%i') LIKE CONCAT('%', ?, '%')", [$search])
            ->orWhereHas('categories', function($categoryQuery) use ($search) {
              $categoryQuery->where('title', 'LIKE', "%{$search}%")
                              ->orWhere('title_ru', 'LIKE', "%{$search}%");
            })
            ->orWhereHas('colors', function($colorQuery) use ($search) {
              $colorQuery->where('title', 'LIKE', "%{$search}%")
                          ->orWhere('title_ru', 'LIKE', "%{$search}%");
            });
          }  
      });
    });

    // Sorting by selected paremeter
    match ($sort) {
      'price_asc' => $query->orderBy('cost', 'asc'),
      'price_desc' => $query->orderBy('cost', 'desc'),
      'year_desc' => $query->orderBy('year', 'desc'),
      'year_asc' => $query->orderBy('year', 'asc'),
      'category_asc' => $query->orderBy(Category::selectRaw($categoryColumn)->whereColumn('categories.id', 'items.category_id'), 'asc'),
      'category_desc' => $query->orderBy(Category::selectRaw($categoryColumn)->whereColumn('categories.id', 'items.category_id'), 'desc'),
      // 'created_desc' => $query->orderBy('created_at', 'desc'),
      // 'created_asc' => $query->orderBy('created_at', 'asc'),
      // 'updated_desc' => $query->orderBy('updated_at', 'desc'),
      // 'updated_asc' => $query->orderBy('updated_at', 'asc'),
      //default => $query->orderBy('id', 'asc'),
      default => $this->applyBaseSort($query, $sort, 'asc'),  // 'desc' for Admin
    };


    //->orderBy('id', 'asc')
    //->orderBy('id', 'desc')
    //->get();
    return $query->get();
    //->paginate($quantity)
    //->withQueryString();
    //return $this->model->paginate($quantity);
  }

  public function getItemsByStatus(string $status): Collection
  {
    //return Item::query()->where('status', $status)->get();
    return Item::query()->with(['mainImage', 'images'])->where('status', $status)->get();
  }

  public function getItemsActive(): Collection
  {
    //return Item::query()->where('status', 'active')->get();
    return Item::query()->with(['mainImage', 'images'])->where('status', 'active')->get();
  }

  public function getItemsByColors(): Collection
  {
    return $this->model
        ->with(['mainImage', 'images']) // added
        ->join('item_has_colors', 'items.id', '=', 'item_has_colors.item_id')
        ->join('colors', 'item_has_colors.color_id', '=', 'colors.id')
        ->select('items.id', 'items.title', 'items.description', 'items.palette', 'items.size', 'items.currency', 'items.cost', 'items.year', 'items.file_path', 'items.category_id', 'items.is_new', 'items.status',)
        ->orderBy('items.id')
        ->get();
  }

  public function getItemsWithImages(): Collection
  {
    //return $this->model->whereNotNull('file_path')->get();
    return $this->model->with(['mainImage', 'images'])->whereHas('images')->get();
  }

  public function getItemById(int $id): Collection
  {
    //return Item::query()->where('id', $id)->get();
    return Item::query()->with(['mainImage', 'images'])->where('id', $id)->get();
  }

  public function getNewItems(): Collection
  {
    return Item::query()
      ->with(['mainImage', 'images'])   // added
      ->where('is_new', true)
      ->where('status', 'active') // + active item on front
      ->whereHas('categories', function ($q) {
        $q->where('status', 'active');
      })  //+ active categories on front
      ->whereHas('images', function ($q) {
        $q->whereNotNull('file_path')->where('file_path', '!=', '');
      })
      // ->whereNotNull('file_path')
      // ->where('file_path', '!=', '')
      ->get();
  }

  public function getItemsWithPagination(int $quantity = 10): LengthAwarePaginator
  {
    $search = request()->query('search');
    $sort = request()->query('sort', 'default');    // + for sorting on front catalog
    $categoryColumn = app()->getLocale() === 'ru' && Schema::hasColumn('categories', 'title_ru')
      ? 'COALESCE(NULLIF(title_ru, ""), title)'
      : 'title';
    $isYearOnly = preg_match('/^\d{4}$/', trim($search));

    //return Item::query()
    $query = Item::query()
    ->with(['categories', 'colors', 'mainImage', 'images'])   // + 'mainImage', 'images'
    ->when($search, function($q) use ($search, $isYearOnly) {
      $q->where(function($inner) use ($search, $isYearOnly) {
        if (is_numeric($search) && !$isYearOnly) {
          $inner->where('id', $search);
        } else {
          $inner->whereRaw('1 = 0');
        }
        
        if ($isYearOnly) {
          $inner->orWhere('year', '=', $search);
        } else {
        
            $inner->orWhere('title', 'LIKE', "%{$search}%")
            ->orWhere('title_ru', 'LIKE', "%{$search}%")
            ->orWhere('description', 'LIKE', "%{$search}%")
            ->orWhere('description_ru', 'LIKE', "%{$search}%")
            ->orWhere('palette', 'LIKE', "%{$search}%")
            ->orWhere('size', 'LIKE', "%{$search}%")
            ->orWhere('currency', 'LIKE', "%{$search}%")
            ->orWhere('cost', 'LIKE', "%{$search}%")
            ->orWhere('year', 'LIKE', "%{$search}%")
            ->orWhere('status', 'LIKE', "%{$search}%")
            // ->orWhereHas('categories', function($categoryQuery) use ($search) {
            //   $categoryQuery->where('title', 'LIKE', "%{$search}%");
            // })
            ->orWhereRaw("DATE_FORMAT(updated_at, '%d.%m.%Y %H:%i') LIKE CONCAT('%', ?, '%')", [$search])
            ->orWhereHas('categories', function($categoryQuery) use ($search) {
              $categoryQuery->where('title', 'LIKE', "%{$search}%")
                              ->orWhere('title_ru', 'LIKE', "%{$search}%");
            })
            ->orWhereHas('colors', function($colorQuery) use ($search) {
              $colorQuery->where('title', 'LIKE', "%{$search}%")
                          ->orWhere('title_ru', 'LIKE', "%{$search}%");
            });
          }  
      });
    });

    // Sorting by selected parameter
    match ($sort) {
      // 'title_asc' => $query->orderBy('title', 'asc'),
      // 'title_desc' => $query->orderBy('title', 'desc'),
      'status_asc' => $query->orderByRaw('CAST(status as CHAR) ASC'),
      'status_desc' => $query->orderByRaw('CAST(status as CHAR) DESC'),
      'price_asc' => $query->orderBy('cost', 'asc'),
      'price_desc' => $query->orderBy('cost', 'desc'),
      'year_desc' => $query->orderBy('year', 'desc'),
      'year_asc' => $query->orderBy('year', 'asc'),
      'category_asc' => $query->orderBy(Category::selectRaw($categoryColumn)->whereColumn('categories.id', 'items.category_id'), 'asc'),
      'category_desc' => $query->orderBy(Category::selectRaw($categoryColumn)->whereColumn('categories.id', 'items.category_id'), 'desc'),
      'palette_asc' => $query->orderByRaw('CAST(palette as CHAR) ASC'),
      'palette_desc' => $query->orderByRaw('CAST(palette as CHAR) DESC'),
      // 'created_desc' => $query->orderBy('created_at', 'desc'),
      // 'created_asc' => $query->orderBy('created_at', 'asc'),
      // 'updated_desc' => $query->orderBy('updated_at', 'desc'),
      // 'updated_asc' => $query->orderBy('updated_at', 'asc'),
      //default => $query->orderBy('id', 'asc'),
      default => $this->applyBaseSort($query, $sort, 'desc'),  // 'desc' for Admin
    };

    //->orderBy('id', 'asc')

    /** @var LengthAwarePaginator $paginator */
    $paginator = $query->paginate($quantity);


    return $paginator
    //->paginate($quantity)
    ->withQueryString();




    //->orderBy('updated_at', 'desc')
    //->paginate($quantity)
    //->withQueryString();
    //return $this->model->paginate($quantity);
  }

  // public function getCoverUrlAttribute(): string
  // {
  //   $image = $this->mainImage ?? $this->images->first();

  //   return $image
  //     ? asset('storage/catalog/'.'$image->file_path')
  //     : asset('images/no-image.png');
  // }
}
