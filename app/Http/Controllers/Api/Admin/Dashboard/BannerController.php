<?php

namespace App\Http\Controllers\Api\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\CreateBannerRequest;
use App\Http\Requests\Api\Admin\updateBannerRequest;
use App\Models\Banner;
use app\services\ImageService;


class BannerController extends Controller
{

    public function __construct(protected ImageService $imageService){}
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::paginate(10);
        return response()->json([
            'status' => 'success',
            'data' => $banners
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateBannerRequest $request)
    {
        
        $data = $request->validated();
        $data['user_id'] = auth('api')->id();
        if ($request->hasFile('image')) {
            $data['image'] = $this->imageService->uploadImage($request->image , 'banners');
        }
        $newBanner = Banner::create($data);
        return response()->json([
            'status'=>'success',
            'data' => $newBanner
        ]);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $banner)
    {
        return response()->json([
            'status' => 'success',
            'data' => $banner
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateBannerRequest $request, Banner $banner)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $this->imageService->deleteOldImage($banner->image);
            $new_image = $this->imageService->uploadImage($request->image , 'banners');
            $data['image']=$new_image;
        }
        $banner->update($data);

        return response()->json([
            'status' => 'success',
            'data' => $banner
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner)
    {
        $this->imageService->deleteOldImage($banner->image);

        $banner->delete();
    }
}
