<?php

namespace App\Models;

use App\Models\OrderItem;
use App\States\Order\CancelledState;
use App\States\Order\OrderState;
use App\States\Order\PaidState;
use App\States\Order\PendingState;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
        protected $fillable = ['user_id','address_id', 'cart_id','gift_card_id','total', 'status', 'stripe_session_id','discount'];
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function state(): OrderState
    {
        return match ($this->status) {
            'pending' => new PendingState($this),
            'paid' => new PaidState($this),
            'cancelled' => new CancelledState($this),
        };
    }
}
