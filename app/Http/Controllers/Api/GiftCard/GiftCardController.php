<?php

namespace App\Http\Controllers\Api\GiftCard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\GiftCard\CheckGiftCardCodeRequest;
use App\Http\Requests\Api\GiftCard\StoreGiftCardRequest;
use App\Http\Resources\UserGiftCardResource;
use App\Models\GiftCard;
use App\Services\CheckoutService;
use Stripe\StripeClient;

class GiftCardController extends Controller
{
    //public function __construct(private CheckoutService $service){}
    
        
    public function store(StoreGiftCardRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth('api')->id();
        $data['status'] = 'pending';
        $card = GiftCard::create($data);

        $stripe = new StripeClient(config('services.stripe.secret_key'));

        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => 'usd',
                    'unit_amount' => (int) round($card->amount * 100),
                    'product_data' => ['name' => 'Gift card for ' . $card->recipient_name],
                ],
            ]],
            'metadata' => [
                'type' => 'gift_card',
                'gift_card_id' => $card->id
            ],
            'success_url' => 'https://example.com/success',
            'cancel_url'  => 'https://example.com/cancel',
        ]);

        // $card->update(['stripe_session_id' => $session->id]);

        return response()->json(['url' => $session->url]);
    }

    // sender's cards, to show or print the code
    public function show(GiftCard $giftCard)
    {
        abort_unless($giftCard->user_id === auth('api')->id(), 403);

        return response()->json(new UserGiftCardResource($giftCard)
           // $giftCard
           );
    }

    // check a code before checkout
    // public function check(CheckGiftCardCodeRequest $request)
    // {

    //     return $this->service->checkcode($request->validated());

    //     // $card = GiftCard::where('code', )
    //     //     ->where('status', 'active')
    //     //     ->first();

    //     // abort_if(! $card, 422, 'Invalid or already used code');

    //     // return response()->json(['amount' => $card->amount]);
    // }
}
