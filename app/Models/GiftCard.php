<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCard extends Model
{
    protected $fillable = ['user_id', 'sender_name', 'sender_phone',
        'recipient_name', 'recipient_phone',
        'amount', 'code', 'status', 'stripe_session_id',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
