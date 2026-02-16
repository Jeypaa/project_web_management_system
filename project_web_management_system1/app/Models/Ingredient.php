<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit',
        'stock_quantity',
        'reorder_level',
        'cost_per_unit',
        'description',
    ];

    protected $casts = [
        'stock_quantity' => 'decimal:2',
        'reorder_level' => 'decimal:2',
        'cost_per_unit' => 'decimal:2',
    ];

    public function menuItems()
    {
        return $this->belongsToMany(MenuItem::class, 'menu_item_ingredient')
            ->withPivot('quantity_needed');
    }

    public function isLowStock()
    {
        return $this->stock_quantity <= $this->reorder_level;
    }
}