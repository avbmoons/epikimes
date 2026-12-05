<?php

namespace App\QueryBuilders;

use App\Models\User;
use App\Traits\HasSorting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;

final class UsersQueryBuilder extends QueryBuilder
{
  use HasSorting;

  public Builder $model;

  public function __construct()
  {
    $this->model = User::query();
  }

  public function getAll(): Collection
  {
    return $this->model->get();
  }

  public function getUserById(int $id): Collection
  {
    return User::query()->where('id', $id)->get();
  }

  public function getUsersWithPagination(int $quantity = 10): LengthAwarePaginator
    {
        $search = request()->query('search');
        $sort = request()->query('sort', 'default');    // + for sorting 

        //return User::query()
        $query = User::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function($inner) use ($search) {
                    $inner->where('id', $search)
                    ->orWhere('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('is_admin', 'LIKE', "%{$search}%")
                    ->orWhere('last_login_at', 'LIKE', "%{$search}%");
                });
            });

    match ($sort) {
      'name_asc' => $query->orderBy('name', 'asc'),
      'name_desc' => $query->orderBy('name', 'desc'),
      'isAdmin_asc' => $query->orderByRaw('CAST(is_admin as CHAR) ASC'),
      'isAdmin_desc' => $query->orderByRaw('CAST(is_admin as CHAR) DESC'),
      'lastLogin_desc' => $query->orderBy('last_login_at', 'desc'),
      'lastLogin_asc' => $query->orderBy('last_login_at', 'asc'),
      default => $this->applyBaseSort($query, $sort, 'desc'),
    };

    //$this->applyBaseSort($query, $sort, 'asc');
    //->orderBy('id', 'asc')

    /** @var LengthAwarePaginator $paginator */
    $paginator = $query->paginate($quantity);

    return $paginator
            //->orderBy('id', 'desc') // 'asc'
            //->paginate(10)
            ->withQueryString();

    }


}
