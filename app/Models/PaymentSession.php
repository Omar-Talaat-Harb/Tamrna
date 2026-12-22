<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSession extends Model
{
    protected $fillable = ['user_id','order_id','status', 'session_url','stripe_session_id','expired_at'];
}
