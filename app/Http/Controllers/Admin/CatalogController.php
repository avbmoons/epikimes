<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Currency;
use App\Enums\Palette;
use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Items\CreateRequest;
use App\Http\Requests\Items\EditRequest;
use App\Models\Item;
use App\QueryBuilders\CategoriesQueryBuilder;
use App\QueryBuilders\ColorsQueryBuilder;
use App\QueryBuilders\ItemsQueryBuilder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ItemsQueryBuilder $itemsQueryBuilder, CategoriesQueryBuilder $categoriesQueryBuilder): View | RedirectResponse
    {
        $itemsList = $itemsQueryBuilder->getItemsWithPagination(5);

        if ($itemsList->currentPage() > $itemsList->lastPage() && $itemsList->lastPage() > 0) {
            return redirect()->to(request()->fullUrlWithQuery(['page' => $itemsList->lastPage()]));
        }
        
        return \view('admin.catalog.index', [
            'itemsList' => $itemsList,
            'categories' => $categoriesQueryBuilder->getAll(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(CategoriesQueryBuilder $categoriesQueryBuilder, ColorsQueryBuilder $colorsQueryBuilder): View
    {
        return \view('admin.catalog.create', [
            'categories' => $categoriesQueryBuilder->getAll(),
            'colors' => $colorsQueryBuilder->getAll(),
            'statuses' => Status::all(),
            'palettes' => Palette::all(),
            'currency' => Currency::all(),
            'existingFiles' => $this->getStorageFiles(),    // the list of files from storage/app/public/catalog
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'new_images', 'existing_images', 'delete_images', 'main_image']);

        $data['is_new'] = $request->has('is_new') ? 1 : 0;
        
        if (!isset($data['year'])) {
            $data['year'] = date('Y');
        }

        // if ($request->hasFile('image')) {
        //     $file = $request->file('image');
        //     $fileName = $file->getClientOriginalName();

        //     $file->storeAs('catalog', $fileName, 'public');

        //     $data['file_path'] = $fileName;
        // }
        
        // $item = Item::create($data); //($request->validated());

        // if ($item->save()) {
        //     $item->colors()->attach($request->getColorIds());
        //     return redirect()->route('admin.catalog.index')->with('success', 'Item created success');
        // }
        // return back()->with('error', 'Item did not saved');
        try {
            DB::transaction(function () use ($data, $request) {
                $item = Item::create($data);
                $item->colors()->attach($request->getColorIds());
                $this->syncImages($item, $request);
            });

            return redirect()->route('admin.catalog.index')->with('success', 'Item created success');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Item did not saved: ' . $e->getMessage());
        }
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
    public function edit(Item $catalog, CategoriesQueryBuilder $categoriesQueryBuilder, ColorsQueryBuilder $colorsQueryBuilder): View
    {
        $statuses = Status::all();
        $palettes = Palette::all();
        $currency = Currency::all();

        $catalog->load('images');   //loading images

        return view('admin.catalog.edit', [
            'item' => $catalog,
            'categories' => $categoriesQueryBuilder->getAll(),
            'colors' => $colorsQueryBuilder->getAll(),
            'statuses' => $statuses,
            'palettes' => $palettes,
            'currency' => $currency,
            'existingFiles' => $this->getStorageFiles(),    //files list from storage
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EditRequest $request, Item $catalog): RedirectResponse
    {
        //dd($request->all(), $request->file('image'));

    
        $item = $catalog;
        $data = $request->safe()->except(['image', 'new_images', 'existing_images', 'delete_images', 'main_image', 'return_query']);

        $data['is_new'] = $request->has('is_new') ? 1 : 0;

        // if ($request->hasFile('image')) {
        //     // if ($item->file_path && Storage::disk('public')->exists('catalog/' . $item->file_path)) {
        //     //     Storage::disk('public')->delete('catalog/' . $item->file_path);
        //     // }
        //     $file = $request->file('image');
        //     $fileName = $file->getClientOriginalName();

        //     $file->storeAs('catalog', $fileName, 'public');

        //     $data['file_path'] = $fileName;            
        // } else {
        //     $data['file_path'] = $item->file_path;
        // }

        // //$item = $item->fill($request->validated());

        // //if ($item->save()) {
        // if ($item->update($data)) {
        //     $item->colors()->sync($request->getColorIds());

        //     return redirect()->route('admin.catalog.index')->with('success', 'Changes are successful');
        // }

        // return \back()->with('error', 'No changes made');

        try {
            DB::transaction(function () use ($item, $data, $request) {
                $item->update($data);
                $item->colors()->sync($request->getColorIds());
                $this->syncImages($item, $request);
            });
            // return redirect()->route('admin.catalog.index')->with('success', 'Changes are successful');
            return $this->redirectBackToList(
                'admin.catalog.index',
                $request->input('return_query'),
                'Changes are successful'
            );            
        } catch (\Exception $e) {
           return \back()->withInput()->with('error', 'No changes made: ' . $e->getMessage()); 
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $catalog)
    {
        try {
            $item = $catalog;   //->delete();

            // if ($item->file_path && Storage::disk('public')->exists('catalog/' . $item->file_path)) {
            //     Storage::disk('public')->delete('catalog/' . $item->file_path);
            // }

            // deleting only links? but images stay in storage
            
            $item->images()->delete();

            $item->colors()->detach();

            $item->delete();

            return \response()->json('ok');
        } catch (\Exception $exception) {
            //\Log::error($exception->getMessage(), [$exception]);

            return \response()->json(['ok' => false, 'error' => $exception->getMessage()], 500);
        }
    }

    /**
     * Get the list of filenames from storage/app/public/catalog/
     */
    private function getStorageFiles(): array
    {
        $files = Storage::disk('public')->files('catalog');
        return array_map(fn($file) => basename($file), $files);
    }

    /**
     * Sync for object's gallery and select the main image
     */
    private function syncImages(Item $item, Request $request): void
    {
        // 1. Detach the deleted images (actualy for editing)
        if ($request->filled('delete_images')) {
            $item->images()->whereIn('id', $request->input('delete_images'))->delete();
        }

        // Reset the main image flag for all current object's images
        $item->images()->update(['is_main' => false]);
        $mainSelector = $request->input('main_image');

        // 2. Load new files from local comp
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $index => $file) {
                $fileName = $file->getClientOriginalName();
                $file->storeAs('catalog', $fileName, 'public');

                // use updateOrCreate for already existing filename of this object
                $item->images()->updateOrCreate(
                    ['file_path' => $fileName],
                    ['is_main' => ($mainSelector === 'new_' . $index)]
                );
            }
        }

        // 3. Touch existing files selected from Storage
        if ($request->filled('existing_images')) {
            foreach ($request->input('existing_images') as $fileName) {
                $cleanName = basename($fileName);
                if (!Storage::disk('public')->exists('catalog/' . $cleanName)) {
                    continue;
                }

                $item->images()->updateOrCreate(
                    ['file_path' => $cleanName],
                    ['is_main' => ($mainSelector === 'file_' . $cleanName)]
                );
            }
        }

        // 4. If early touching image select
        if ($mainSelector && str_starts_with($mainSelector, 'id_')) {
            $imageId = (int) str_replace('id_', '', $mainSelector);
            $item->images()->where('id', $imageId)->update(['is_main' => true]);
        }

        // 5. If more than one image not selected as main? then select first of images
        if ($item->images()->where('is_main', true)->doesntExist()) {
            $firstImage = $item->images()->first();
            if ($firstImage) {
                $firstImage->update(['is_main' => true]);
            }
        }
    }



}
