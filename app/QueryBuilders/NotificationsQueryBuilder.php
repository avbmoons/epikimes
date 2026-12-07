<?php

namespace App\QueryBuilders;

use App\Traits\HasSorting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;

final class NotificationsQueryBuilder extends QueryBuilder
{
  use HasSorting;

  public Builder $model;

  public function __construct()
  {
    $this->model = DatabaseNotification::query();
  }

  public function getAll(): Collection
  {
    return $this->model->get();
  }

  public function getNotificationsWithPagination(int $quantity = 10): LengthAwarePaginator
  {
    $search = request()->query('search');
    $sort = request()->query('sort', 'default');    // + for sorting

    //return DatabaseNotification::query()
    $query = DatabaseNotification::query()
    ->when($search, function($q) use ($search) {
      $q->where(function($inner) use ($search) {
        $inner->when(is_numeric($search), function($sub) use ($search) {
          $sub->where('notifiable_id', $search);
        });
        // if (is_numeric($search)) {
        //   $inner->where('notifiable_id', $search);
        // } else {
        //   $inner->whereRaw('1 = 0');
        // }
            $inner->orWhere('data->title', 'LIKE', "%{$search}%")
            ->orWhere('data->message', 'LIKE', "%{$search}%")
            // ->orWhere('notifiable_id', 'LIKE', "%{$search}%")
            ->orWhereRaw("DATE_FORMAT(created_at, '%d.%m.%Y %H:%i') LIKE CONCAT('%', ?, '%')", [$search])
            ->orWhereHas('notifiable', function ($userQuery) use ($search) {
              $userQuery->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
            });
      });
    });

    match ($sort) {
      'subject_asc' => $query->orderByRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.title')) ASC"),
      'subject_desc' => $query->orderByRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.title')) DESC"),
      // 'status_asc' => $query->orderByRaw('CAST(status as CHAR) ASC'),
      // 'status_desc' => $query->orderByRaw('CAST(status as CHAR) DESC'),
      default => $this->applyBaseSort($query, $sort, 'desc'),
    };

    //$this->applyBaseSort($query, $sort, 'asc');
    //->orderBy('id', 'asc')

    /** @var LengthAwarePaginator $paginator */
    $paginator = $query->paginate($quantity);

    return $paginator
    //->orderBy('created_at', 'desc')
    //->paginate($quantity)
    ->withQueryString();
  }
}
