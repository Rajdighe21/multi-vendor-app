<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function itemsWithProducts()
    {
        return $this->hasMany(CartItem::class)->with('product.vendor');
    }

    public function totalAmount(): float
    {
        return $this->items->sum(fn($item) => $item->product->price * $item->quantity);
    }

    public function groupedByVendor(): \Illuminate\Support\Collection
    {
        return $this->itemsWithProducts
            ->get()
            ->groupBy(fn($item) => $item->product->vendor_id);
    }
}
