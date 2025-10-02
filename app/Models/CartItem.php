<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CartItem extends Model
{
    use HasFactory, Notifiable,HasApiTokens;

    protected $fillable = [
        'product_id',
        'quntity',
        'cart_id'
    ];

    public function products():HasMany{
        return $this->hasMany(Product::class);
    }

    public function carts():HasOne{
        return $this->hasOne(Cart::class);
    }
}
