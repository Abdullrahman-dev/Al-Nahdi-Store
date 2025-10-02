<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Payment extends Model
{
    use HasFactory, Notifiable,HasApiTokens;

    protected $fillable = [
        'pay_methode',
        'payment_status',
        'cart_id',
    ] ;

    public function orders():HasOne{
        return $this->hasOne(Order::class);
    }

    public function carts():HasOne{
        return $this->hasOne(Cart::class);
    }   
}
