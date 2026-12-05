<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Categories\CreateRequest;
use App\Http\Requests\Categories\EditRequest;
use App\Models\Category;
use App\QueryBuilders\CategoriesQueryBuilder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(CategoriesQueryBuilder $categoriesQueryBuilder): View | RedirectResponse
    {
        $categoriesList = $categoriesQueryBuilder->getCategoriesWithPagination();

        if ($categoriesList->currentPage() > $categoriesList->lastPage() && $categoriesList->lastPage() > 0) {
            return redirect()->to(request()->fullUrlWithQuery(['page' => $categoriesList->lastPage()]));
        }

        return \view('admin.categories.index', [
            //'categoriesList' => $categoriesQueryBuilder->getAll(),
            'categoriesList'=> $categoriesList
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.categories.create', [
            'statuses' => Status::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        $category = Category::create($request->validated());

        if ($category->save()) {
            return \redirect()->route('admin.categories.index');
        }
        return \back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): View
    {
        return \view('admin.categories.edit', [
            'category' => $category,
            'statuses' => Status::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EditRequest $request, Category $category): RedirectResponse
    {
        $data = $request->safe()->except(['return_query']);

        //$category = $category->fill($request->validated());        
        $category = $category->fill($data);

        if ($category->save()) {
            return $this->redirectBackToList(
                'admin.categories.index',
                $request->input('return_query'),
                'Category updayed successfully'
            );
            // return redirect()->route('admin.categories.index');
        }
        return back()->withInput();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();

            return \response()->json('ok');
        } catch (\Exception $exception) {
            //\Log::error($exception->getMessage(), [$exception]);

            return \response()->json('error', 400);
        }
    }
}
