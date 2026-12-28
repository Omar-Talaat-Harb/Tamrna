<?php

namespace App\Http\Controllers\Api\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\CreateCategoryRequest;
use App\Http\Requests\Api\Admin\UpdateCategoryRequest;
use App\Http\Resources\CategoryAdminResource;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\ImageService;

class CategoryController extends Controller
{

    public function __construct(protected ImageService $imageService){}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return CategoryAdminResource::collection(
            Category::with('translations')
            ->withCount('products')
            ->latest()->paginate(15)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateCategoryRequest $request)
     {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageService->uploadImage($request->image , 'categories');
        }

        $category = Category::create($data);

         return response()->json([
            'message' => 'category created successfully',
            'data' => new CategoryAdminResource($category->load('translations')),
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $category->load([
            'translations',
            'products' => fn ($q) => $q->active()->withTranslation(),
        ]);

        return new CategoryAdminResource($category);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
     {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->imageService->deleteOldImage($category->image);
            $new_image = $this->imageService->uploadImage($request->image , 'categories');
            $data['image']=$new_image;
        }

        $category->update($data);

        return new CategoryAdminResource($category->fresh('translations'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $this->imageService->deleteOldImage($category->image);

        $category->delete();

    }
}
