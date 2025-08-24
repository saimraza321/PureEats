<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded= [];
    public function cartItems()
{
    return $this->hasMany(Cart::class);
}
public function orders()
    {
        return $this->belongsTo(orders::class);
    }

    use HasFactory;
}
