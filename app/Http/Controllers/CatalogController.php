<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\QueryBuilders\CategoriesQueryBuilder;
use App\QueryBuilders\ColorsQueryBuilder;
use App\QueryBuilders\ItemsQueryBuilder;
use App\QueryBuilders\PageElementsQueryBuilder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(ItemsQueryBuilder $itemsQueryBuilder, CategoriesQueryBuilder $categoriesQueryBuilder, ColorsQueryBuilder $colorsQueryBuilder):View
    {
        $itemsList = $itemsQueryBuilder->getAllWithSearch();

        $builder = new PageElementsQueryBuilder();
        $elements = $builder->getElementsForPage('catalog');

        return (\view('catalog.index', [
            'categories' => $categoriesQueryBuilder->getAll(),
            'colors' => $colorsQueryBuilder->getAll(),
            'itemsList' => $itemsList,
            'elements' => $elements,
        ]));
    }

    public function show(int $id, Item $item, CategoriesQueryBuilder $categoriesQueryBuilder, ColorsQueryBuilder $colorsQueryBuilder, ItemsQueryBuilder $itemsQueryBuilder): View
    {
        //$item = Item::findOrFail($id);
        $item = Item::with(['images', 'mainImage'])->findOrFail($id);

        $builder = new PageElementsQueryBuilder();
        $elements = $builder->getElementsForPage('catalog');

        return \view('catalog.show', [
            'item' => $item,
            'categories' => $categoriesQueryBuilder->getAll(),
            'colors' => $colorsQueryBuilder->getAll(),
            'elements' => $elements,
        ]);
    }
}
