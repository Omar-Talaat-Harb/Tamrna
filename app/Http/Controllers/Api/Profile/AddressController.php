<?php

namespace App\Http\Controllers\Api\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Profile\StoreAddressRequest;
use App\Http\Requests\Api\Profile\UpdateAddressRequest;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        return response()->json(
            auth('api')->user()->addresses()->orderByDesc('is_default')->get()
        );
    }

    public function store(StoreAddressRequest $request)
    {
        $data = $request->validated();

        $user = auth('api')->user();
        return response()->json($user->addresses()->create($data), 201);
    }

    public function show(int $id)
    {
        return response()->json(
            auth('api')->user()->addresses()->findOrFail($id)
        );
    }

    public function update(UpdateAddressRequest $request, int $id)
    {
        $address = auth('api')->user()->addresses()->findOrFail($id);
        $data = $request->validated();
        $address->update($data);

        return response()->json($address);
    }

    public function destroy(int $id)
    {
        $user = auth('api')->user();
        $address = $user->addresses()->findOrFail($id);
        $address->delete();
        return response()->json(['message' => 'Address deleted']);
    }
}
