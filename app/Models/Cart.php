<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Cart extends Model
{

    use HasFactory, Notifiable,HasApiTokens;

    protected $fillable = [
        'user_id'
    ];

    public function user():HasOne{
        return $this->hasOne(User::class);
    }

    public function cart_items(): HasOne{
        return $this->hasOne(CartItem::class);
    }

    public function orders(): HasOne{
        return $this->hasOne(Order::class);
    }

    public function payments(): HasOne{
        return $this->hasOne(Payment::class);
    }
}
