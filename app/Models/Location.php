<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Location extends Model
{
    use HasFactory, Notifiable,HasApiTokens;

    protected $fillable=[
        'user_id',
        'url'
    ];

    public function users():HasOne{
        return $this->hasOne(User::class);
    }

}
