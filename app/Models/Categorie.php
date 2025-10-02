<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Categorie extends Model
{
    use HasFactory, Notifiable,HasApiTokens;

    protected $fillable = [
        'name'
    ];

    public function products():HasMany{
        return $this->hasMany(Product::class);
    }
}
