<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailVerificationToken extends Model
{
    use HasFactory;
    protected $fillable = ['email', 'token', 'expired_at'];

    protected $casts = [
        'token' => 'hashed',
        'expired_at' => 'datetime',
    ];

    public function isExpired(): bool
    {
        return $this->expired_at->isPast();
    }


}
