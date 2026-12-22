<?php

namespace App\Http\Controllers\Api\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Profile\ChangePasswordRequest;
use App\Http\Requests\Api\Profile\UpdateProfileRequest;
use App\Http\Requests\Api\Profile\UpdateUserRequest;
use App\Http\Resources\UserOrdersResource;
use App\Models\Order;
use App\Models\Profile;
use App\Models\User;
use App\Services\PasswordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __construct(private PasswordService $service){}


    /**
     * change Logged User password
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        return $this->service->changePassword($request->validated());
    }
    public function getOrders(Request $request)
    {
        $orders = Order::with(['items.product.translations'])
        ->where('user_id',auth('api')->id())
        ->latest()
        ->paginate(10);
        //dd($orders);
        return UserOrdersResource::collection($orders);
    }

    /**
     * get the Authenticated user
     */
    public function me()
    {
        return response()->json(auth()->user());
    }

    // public function updateUser(UpdateUserRequest $requset)
    // {
    //     $validated = $requset->validated();
    //     $user = User::findOrFail(auth()->id());
    //     $user->update($validated);
    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Profile updated successfully'
    //     ]);
    // }

    // public function updateProfile(UpdateProfileRequest $request)
    // {
    //     $validated = $request->validated();
    //     $user = Auth::user();
    //     $user->profile->fill($validated)->save();
    //     return response()->json([
    //         'status'=>'success',
    //         'data'=> $user->profile
    //     ]);

    //     //dd($user->profile()->create($validated));
    //     // if($profile->user_id)  //will always have value-
    //     // {
    //     //     $user->profile->update($validated);
    //     // }else{
    //     //     $user->profile()->create($validated);
    //     // }

    // }

}
