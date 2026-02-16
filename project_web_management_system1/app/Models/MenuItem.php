<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'is_available',
        'stock_quantity',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'menu_item_ingredient')
            ->withPivot('quantity_needed');
    }

    public function isAvailableBasedOnIngredients()
    {
        foreach ($this->ingredients as $ingredient) {
            $quantityNeeded = $ingredient->pivot->quantity_needed;
            if ($ingredient->stock_quantity < $quantityNeeded) {
                return false;
            }
        }
        return true;
    }

    public function updateAvailabilityBasedOnIngredients()
    {
        $this->is_available = $this->isAvailableBasedOnIngredients();
        $this->save();
    }
}