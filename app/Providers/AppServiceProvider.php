<?php

namespace App\Providers;

use App\Models\Mail;
use App\QueryBuilders\CategoriesQueryBuilder;
use App\QueryBuilders\ColorsQueryBuilder;
use App\QueryBuilders\ItemsQueryBuilder;
use App\QueryBuilders\NotificationsQueryBuilder;
use App\QueryBuilders\PageElementsQueryBuilder;
use App\QueryBuilders\QueryBuilder;
use App\QueryBuilders\UsersQueryBuilder;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(QueryBuilder::class, CategoriesQueryBuilder::class);
        $this->app->bind(QueryBuilder::class, ColorsQueryBuilder::class);
        $this->app->bind(QueryBuilder::class, ItemsQueryBuilder::class);
        $this->app->bind(QueryBuilder::class, PageElementsQueryBuilder::class);
        $this->app->bind(QueryBuilder::class, UsersQueryBuilder::class);
        $this->app->bind(QueryBuilder::class, NotificationsQueryBuilder::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFour();

        if($this->app->environment('production')) {
          URL::forceScheme('https');
        }

        View::composer(['components.header', 'components.footer', 'components.admin.header', 'components.admin.footer'], function($view) {
          $builder = new PageElementsQueryBuilder();
          
          $globalElements = $builder->getElementsForGlobalBlocks(['header', 'footer']);

          $view->with([
            'headerElements' => $globalElements->where('page', 'header')->keyBy('element_key'),
            'footerElements' => $globalElements->where('page', 'footer')->keyBy('element_key')
          ]);
        });

        Password::defaults(function() {
          return Password::min(8);
            // ->letters()
            // ->mixedCase()
            // ->numbers()
            // ->symbols();
        });

        View::composer(['components.admin.sidebar', 'admin.mails.index'],
        function ($view) {
          $view->with('activeMailsCount', Mail::where('status', 'active')->count());
        });

        View::composer(['layouts.admin', 'components.admin.footer'], function ($view) {
          $todayVisits = DB::table('site_visits')
            ->where('visit_date', now()->toDateString())
            ->value('visit_count') ?? 0;

          $totalVisits = DB::table('site_visits')->sum('visit_count');

          $view->with([
            'todayVisits' => $todayVisits,
            'totalVisits' => $totalVisits,
          ]);
        });
    }
}
