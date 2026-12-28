<?php

namespace App\Http\Controllers\Api\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\CreateProductRequest;
use App\Http\Requests\Api\Admin\UpdateProductRequest;
use App\Http\Resources\ProductAdminResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ImageService;

class ProductController extends Controller
{

    public function __construct(protected ImageService $imageService){}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ProductResource::collection(
            Product::active()->withTranslation()->latest()->paginate(10)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductRequest $request)
     {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageService->uploadImage($request->image , 'products');
        }

        $product = Product::create($data);

         return response()->json([
            'message' => 'product created successfully',
            'data' => new ProductAdminResource($product->load('translations')),
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        return new ProductResource($product->load('translations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
     {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->imageService->deleteOldImage($product->image);
            $new_image = $this->imageService->uploadImage($request->image , 'products');
            $data['image']=$new_image;
        }

        $product->update($data);

        return new ProductAdminResource($product->fresh('translations'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->imageService->deleteOldImage($product->image);

        $product->delete();

    }
}
