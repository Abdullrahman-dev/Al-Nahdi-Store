<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Product extends Model
{
    use HasFactory, Notifiable,HasApiTokens;

    protected $fillable = [
        'name',
        'price',
        'categorie_id'
    ];

    public function categories():HasMany{
        return $this->hasMany(Categorie::class);
    }

    public function cart_items():HasMany{
        return $this->hasMany(CartItem::class);
    }

    public function reviews():HasMany{
        return $this->hasMany(Review::class);
    }
}
