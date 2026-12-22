<?php

namespace App\Http\Controllers\Api\Cart;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Cart\AddCartItemsRequest;
use App\Http\Requests\Api\Cart\UpdateCartItemsRequest;

use App\Models\CartItem;
use App\Services\CartService;




class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function show()
    {
        return response()->json($this->cart->get(auth('api')->id()));
    }

    public function add(AddCartItemsRequest $request)
    {
        $this->cart->add(auth('api')->id(), $request->validated('product_id'), $request->validated('quantity'));

        return response()->json(['status' => 'success', 'message' => 'item added successfully']);
    }

    public function update(UpdateCartItemsRequest $request, CartItem $item)
    {
        return response()->json(
            $this->cart->update(auth('api')->id(), $item->id, $request->validated('quantity'))
        );
    }

    public function remove(CartItem $item )
    {
        return response()->json($this->cart->remove(auth('api')->id(), $item->id));
    }
}
