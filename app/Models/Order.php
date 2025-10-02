<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Order extends Model
{
    use HasFactory, Notifiable,HasApiTokens;

    protected $fillable = [
        'user_id'
    ] ;

    public function payments():HasOne{
        return $this->hasOne(Payment::class);
    }

    public function carts(): HasOne{
        return $this->hasOne(Cart::class);
    }

    public function user(): HasOne{
        return $this->hasOne(User::class);
    }
}
