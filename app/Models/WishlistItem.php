<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WishlistItem extends Model
{
    protected $fillable = ['wishlist_id', 'name', 'image', 'price'];

    public function wishlist()
    {
        return $this->belongsTo(Wishlist::class);
    }
}

